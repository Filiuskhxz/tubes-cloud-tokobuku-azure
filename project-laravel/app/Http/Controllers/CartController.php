<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $sessionId = $request->session()->getId();
        $cartItems = Cart::with('product')->where('session_id', $sessionId)->get();

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('ecommerce.cart', compact('cartItems', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product  = Product::findOrFail($request->product_id);
        $qty      = (int) $request->input('quantity');

        // Blokir jika stok habis
        if ($product->isOutOfStock()) {
            return redirect()->back()->with('error', "Maaf, stok \"{$product->name}\" sudah habis.");
        }

        $sessionId = $request->session()->getId();

        // Hitung total quantity di keranjang + yang mau ditambah
        $existing = Cart::where('session_id', $sessionId)
                        ->where('product_id', $product->id)
                        ->first();

        $currentQty = $existing ? $existing->quantity : 0;
        $totalQty   = $currentQty + $qty;

        if ($totalQty > $product->stock) {
            return redirect()->back()->with('error',
                "Stok \"{$product->name}\" tidak mencukupi. Tersisa {$product->stock} buku (sudah ada {$currentQty} di keranjang)."
            );
        }

        if ($existing) {
            $existing->quantity = $totalQty;
            $existing->save();
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'quantity'   => $qty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart    = Cart::with('product')->findOrFail($id);
        $product = $cart->product;
        $qty     = (int) $request->quantity;

        if ($qty > $product->stock) {
            return redirect()->route('cart.index')
                ->with('error', "Stok \"{$product->name}\" hanya tersisa {$product->stock}.");
        }

        $cart->update(['quantity' => $qty]);

        return redirect()->route('cart.index')->with('success', 'Jumlah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Buku dihapus dari keranjang!');
    }
}
