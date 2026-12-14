<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminBarterController extends Controller
{
    private function baseUrl(): string
    {
        return rtrim(env('REWARD_SERVICE_URL', 'http://localhost:3000'), '/');
    }

    private function apiKey(): string
    {
        return env('LITERAPLUS_INTERNAL_API_KEY', 'litera-internal-secret');
    }

    private function api()
    {
        return Http::withHeaders([
            'Accept' => 'application/json',
            'X-LITERAPLUS-KEY' => $this->apiKey(),
        ]);
    }

    public function index(Request $request)
    {
        try {
            $response = $this->api()->get($this->baseUrl() . '/api/admin/barter-transactions');

            if (!$response->successful()) {
                return view('admin.barter.index', [
                    'transactions' => [],
                    'stats' => [
                        'total' => 0,
                        'waiting' => 0,
                        'received' => 0,
                        'shipping' => 0,
                        'completed' => 0,
                    ],
                    'error' => $response->json('message') ?? 'Gagal mengambil data barter dari LiteraPlus.',
                ]);
            }

            $data = $response->json();

            return view('admin.barter.index', [
                'transactions' => $data['data']['transactions'] ?? [],
                'stats' => $data['data']['stats'] ?? [
                    'total' => 0,
                    'waiting' => 0,
                    'received' => 0,
                    'shipping' => 0,
                    'completed' => 0,
                ],
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('admin.barter.index', [
                'transactions' => [],
                'stats' => [
                    'total' => 0,
                    'waiting' => 0,
                    'received' => 0,
                    'shipping' => 0,
                    'completed' => 0,
                ],
                'error' => 'LiteraPlus belum bisa dihubungi. Pastikan service Node berjalan di port 3000.',
            ]);
        }
    }

    public function markBookAReceived($id)
    {
        return $this->postAction($id, 'book-a-received', 'Buku A berhasil ditandai diterima.');
    }

    public function markBookBReceived($id)
    {
        return $this->postAction($id, 'book-b-received', 'Buku B berhasil ditandai diterima.');
    }

    public function ship(Request $request, $id)
    {
        try {
            $response = $this->api()->post($this->baseUrl() . "/api/admin/barter-transactions/{$id}/ship", [
                'tracking_to_user_a' => $request->tracking_to_user_a,
                'tracking_to_user_b' => $request->tracking_to_user_b,
            ]);

            if (!$response->successful()) {
                return back()->with('error', $response->json('message') ?? 'Gagal menyimpan resi pengiriman.');
            }

            return back()->with('success', 'Resi berhasil disimpan dan status barter diperbarui.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghubungi LiteraPlus.');
        }
    }

    public function complete($id)
    {
        return $this->postAction($id, 'complete', 'Transaksi barter berhasil diselesaikan.');
    }

    public function cancel($id)
    {
        return $this->postAction($id, 'cancel', 'Transaksi barter berhasil dibatalkan.');
    }

    private function postAction($id, string $action, string $successMessage)
    {
        try {
            $response = $this->api()->post($this->baseUrl() . "/api/admin/barter-transactions/{$id}/{$action}");

            if (!$response->successful()) {
                return back()->with('error', $response->json('message') ?? 'Aksi gagal diproses.');
            }

            return back()->with('success', $successMessage);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghubungi LiteraPlus.');
        }
    }
}