<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\RewardService;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melanjutkan checkout.');
        }

        $sessionId = $request->session()->getId();
        $cartItems = Cart::with('product')->where('session_id', $sessionId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu kosong, tambahkan produk terlebih dahulu.');
        }

        // Cek stok semua item di keranjang
        foreach ($cartItems as $item) {
            if (!$item->product || $item->product->stock < $item->quantity) {
                $nama = $item->product->name ?? 'Produk';
                return redirect()->route('cart.index')
                    ->with('error', "Stok \"$nama\" tidak mencukupi. Tersisa {$item->product->stock} buku.");
            }
        }

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('ecommerce.payment', compact('cartItems', 'totalPrice'));
    }

    public function processPayment(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $sessionId = $request->session()->getId();
        $cartItems = Cart::with('product')->where('session_id', $sessionId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu kosong!');
        }

        // Cek stok sekali lagi sebelum buat order (race condition protection)
        foreach ($cartItems as $item) {
            if (!$item->product || $item->product->stock < $item->quantity) {
                $nama = $item->product->name ?? 'Produk';
                return redirect()->route('cart.index')
                    ->with('error', "Stok \"$nama\" tidak mencukupi. Tersisa {$item->product->stock} buku.");
            }
        }

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // 1. Buat Order di database (status pending, stok BELUM dikurangi)
        $order = Order::create([
            'user_id'        => auth()->id(),
            'invoice_number' => 'INV-' . time() . '-' . strtoupper(uniqid()),
            'total_price'    => $totalPrice,
            'payment_status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
        }

        // 2. Hapus cart setelah order dibuat
        Cart::where('session_id', $sessionId)->delete();

        // 3. Kirim request ke Xendit
        $xenditSecretKey = config('services.xendit.secret_key', env('XENDIT_SECRET_KEY'));

        $params = [
            'external_id'          => $order->invoice_number,
            'amount'               => (int) $totalPrice,
            'currency'             => 'IDR',
            'description'          => 'Pembayaran Pesanan ' . $order->invoice_number,
            'payer_email'          => auth()->user()->email,
            'success_redirect_url' => route('order.success'),
            'failure_redirect_url' => route('order.error'),
        ];

        try {
            $response = Http::withBasicAuth($xenditSecretKey, '')
                ->timeout(30)
                ->post('https://api.xendit.co/v2/invoices', $params);

            if ($response->successful()) {
                $xenditData = $response->json();

                $order->update([
                    'xendit_external_id' => $xenditData['id'],
                    'xendit_invoice_url' => $xenditData['invoice_url'],
                ]);

                return redirect($xenditData['invoice_url']);
            } else {
                $order->delete();
                $errorBody = $response->json();
                $errorMsg  = $errorBody['message'] ?? $response->body();
                Log::error('Xendit payment failed', ['order' => $order->invoice_number, 'response' => $errorBody]);

                return redirect()->route('checkout')->with('error', 'Gagal memproses pembayaran: ' . $errorMsg);
            }
        } catch (\Exception $e) {
            $order->delete();
            Log::error('Xendit exception', ['message' => $e->getMessage()]);

            return redirect()->route('checkout')->with('error', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
        }
    }

    /**
     * Xendit Webhook — dipanggil Xendit saat status invoice berubah.
     * Stok dikurangi di sini, SETELAH pembayaran benar-benar sukses.
     */
    public function xenditWebhook(Request $request)
    {
        // Verifikasi token Xendit
        $callbackToken  = config('services.xendit.webhook_token', env('XENDIT_WEBHOOK_TOKEN'));
        $receivedToken  = $request->header('x-callback-token');

        if ($callbackToken && $receivedToken !== $callbackToken) {
            Log::warning('Xendit webhook: invalid token');
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data   = $request->all();
        $status = strtoupper($data['status'] ?? '');

        Log::info('Xendit webhook received', ['external_id' => $data['external_id'] ?? null, 'status' => $status]);

        // Cari order berdasarkan invoice_number (external_id)
        $order = Order::where('invoice_number', $data['external_id'] ?? '')->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($status === 'PAID') {
            // Update status order menjadi paid
            $order->update(['payment_status' => 'paid']);

            // Cegah stok dikurangi dobel kalau webhook Xendit kepanggil lebih dari sekali
            if (!$order->stock_reduced_at) {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);

                    if ($product) {
                        $newStock = max(0, $product->stock - $item->quantity);
                        $product->update(['stock' => $newStock]);
                    }
                }

                $order->update([
                    'stock_reduced_at' => now(),
                ]);

                Log::info('Xendit PAID: stok berhasil dikurangi', [
                    'order' => $order->invoice_number,
                ]);
            }

            // Kirim data pembelian ke microservice reward
            // Cegah poin masuk dobel
            if (!$order->reward_points_sent_at) {
                $rewardResult = app(RewardService::class)->sendPurchasePoints($order);

                $order->update([
                    'reward_points_sent_at' => $rewardResult['success'] ? now() : null,
                    'reward_points_status' => $rewardResult['success'] ? 'success' : 'failed',
                    'reward_points_response' => json_encode($rewardResult),
                ]);

                Log::info('Reward points process result', [
                    'order' => $order->invoice_number,
                    'result' => $rewardResult,
                ]);
            }
        }

        return response()->json(['message' => 'OK']);
    }

    public function success(Request $request)
    {
        return view('ecommerce.success');
    }

    public function pending(Request $request)
    {
        return view('ecommerce.success')->with('message', 'Pesanan Anda sedang diproses. Silakan selesaikan pembayaran.');
    }

    public function error(Request $request)
    {
        return redirect()->route('ecommerce.products.index')->with('error', 'Terjadi kesalahan saat memproses pembayaran.');
    }
}
