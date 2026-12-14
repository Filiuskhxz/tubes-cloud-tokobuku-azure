<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function tracking(Request $request)
    {
        // Mocked chronological shipping statuses
        $statuses = [
            [
                'title' => 'Pesanan Diproses',
                'description' => 'Pesanan Anda sedang diproses oleh penjual.',
                'timestamp' => now()->subDays(2)->format('d M Y, H:i'),
                'icon' => '<svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
                'done' => true,
                'is_error' => false,
            ],
            [
                'title' => 'Dikirim',
                'description' => 'Pesanan telah diserahkan ke pihak logistik.',
                'timestamp' => now()->subDay(1)->format('d M Y, H:i'),
                'icon' => '<svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>',
                'done' => true,
                'is_error' => false,
            ],
            [
                'title' => 'Dalam Perjalanan',
                'description' => 'Pesanan sedang dalam perjalanan ke lokasi transit terdekat.',
                'timestamp' => now()->subHours(5)->format('d M Y, H:i'),
                'icon' => '<svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
                'done' => true,
                'is_error' => false,
            ],
        ];

        // "lakukan test jjika gagal muncul icon" 
        $failTest = $request->query('fail') === '1';
        $isError = false;

        if ($failTest) {
            $statuses[] = [
                'title' => 'Gagal Memperbarui Status',
                'description' => 'Terjadi masalah pada koneksi ke server logistik. Silakan coba lagi nanti.',
                'timestamp' => now()->format('d M Y, H:i'),
                'icon' => '<svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                'done' => false,
                'is_error' => true,
            ];
            $isError = true;
        } else {
            $statuses[] = [
                'title' => 'Tiba di Tujuan',
                'description' => 'Pesanan Anda telah tiba dan siap diambil/diterima.',
                'timestamp' => null, // Not yet reached
                'icon' => '<svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                'done' => false,
                'is_error' => false,
            ];
        }

        // Just an unread badge simulation
        $unreadCount = rand(1, 4);

        return view('ecommerce.tracking', compact('statuses', 'unreadCount', 'isError', 'failTest'));
    }
}
