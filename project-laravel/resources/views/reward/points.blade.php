@extends('layouts.storefront')

@section('title', 'Poin Saya - IAE Store')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 py-14 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 md:px-6">

        <div class="mb-10">
            <p class="text-sm font-bold text-purple-600 uppercase tracking-wider mb-2">
                Member Reward
            </p>

            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-3">
                Poin Saya
            </h1>

            <p class="text-gray-600 max-w-2xl">
                Kumpulkan poin dari pembelian dan donasi buku. Semakin banyak poin yang kamu punya,
                semakin tinggi level member dan semakin banyak benefit yang bisa kamu dapatkan.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-white/80 p-6 md:p-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-2">
                            Total Poin Kamu
                        </p>

                        <div class="flex items-end gap-3">
                            <h2 class="text-5xl md:text-6xl font-extrabold text-gradient">
                                {{ $pointData['total_points'] ?? 0 }}
                            </h2>
                            <span class="text-gray-500 font-bold mb-2">
                                poin
                            </span>
                        </div>
                    </div>

                    <div class="bg-gradient-hero text-white rounded-2xl px-6 py-4 shadow-lg shadow-purple-500/30">
                        <p class="text-white/80 text-sm font-medium">
                            Level Member
                        </p>
                        <p class="text-2xl font-extrabold">
                            {{ $pointData['member_level'] ?? 'Bronze' }}
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="text-sm text-gray-500 font-semibold">
                                Progress ke level berikutnya
                            </p>
                            <p class="font-bold text-gray-800">
                                {{ $pointData['member_level'] ?? 'Bronze' }}
                                ke
                                {{ $pointData['next_level'] ?? 'Silver' }}
                            </p>
                        </div>

                        <p class="text-sm font-bold text-purple-600">
                            {{ $pointData['points_to_next_level'] ?? 0 }} poin lagi
                        </p>
                    </div>

                    <div class="w-full h-4 bg-gray-200 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-gradient-hero rounded-full transition-all duration-700"
                            style="width: {{ $pointData['progress_percentage'] ?? 0 }}%"
                        ></div>
                    </div>

                    <div class="flex justify-between mt-2 text-xs text-gray-500 font-semibold">
                        <span>{{ $pointData['current_level_min'] ?? 0 }} poin</span>
                        <span>{{ $pointData['next_level_min'] ?? 100 }} poin</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-white/80 p-6 md:p-8">
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center mb-5">
                    ⭐
                </div>

                <h3 class="text-xl font-extrabold text-gray-900 mb-2">
                    Benefit Level {{ $pointData['member_level'] ?? 'Bronze' }}
                </h3>

                <p class="text-sm text-gray-500 mb-5">
                    Benefit yang sedang aktif di akun kamu.
                </p>

                <ul class="space-y-3">
                    @foreach(($pointData['benefits'] ?? []) as $benefit)
                        <li class="flex items-start gap-3">
                            <span class="mt-1 w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                                ✓
                            </span>
                            <span class="text-sm text-gray-700 font-medium">
                                {{ $benefit }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">
                <p class="text-sm text-gray-500 font-semibold mb-2">
                    Dari Pembelian
                </p>
                <p class="text-3xl font-extrabold text-blue-600">
                    {{ $pointData['stats']['points_from_purchase'] ?? 0 }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Poin dari transaksi buku
                </p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">
                <p class="text-sm text-gray-500 font-semibold mb-2">
                    Dari Donasi
                </p>
                <p class="text-3xl font-extrabold text-purple-600">
                    {{ $pointData['stats']['points_from_donation'] ?? 0 }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Poin dari donasi buku
                </p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">
                <p class="text-sm text-gray-500 font-semibold mb-2">
                    Poin Ditukar
                </p>
                <p class="text-3xl font-extrabold text-pink-600">
                    {{ $pointData['stats']['redeemed_points'] ?? 0 }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Total poin yang sudah dipakai
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <a href="{{ route('donation.redirect') }}" class="group bg-white rounded-3xl p-6 shadow-lg border border-gray-100 hover-card">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-3xl">
                        📚
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900">
                            Donasi Buku
                        </h3>
                        <p class="text-sm text-gray-500">
                            Donasikan buku layak baca dan dapatkan tambahan poin.
                        </p>
                    </div>
                </div>
            </a>

            <a href="{{ route('reward.redirect') }}" class="group bg-white rounded-3xl p-6 shadow-lg border border-gray-100 hover-card">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-pink-100 text-pink-600 flex items-center justify-center text-3xl">
                        🎁
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-gray-900">
                            Reward Exchange
                        </h3>
                        <p class="text-sm text-gray-500">
                            Tukarkan poin kamu dengan buku reward pilihan.
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="px-6 md:px-8 py-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h3 class="text-xl font-extrabold text-gray-900">
                        Riwayat Poin
                    </h3>
                    <p class="text-sm text-gray-500">
                        Aktivitas poin terbaru dari pembelian dan donasi.
                    </p>
                </div>

                <span class="text-xs font-bold text-purple-600 bg-purple-50 px-4 py-2 rounded-full">
                    {{ ($pointData['is_dummy'] ?? false) ? 'Data sementara / dummy' : 'Data dari microservice' }}
                </span>
            </div>

            @if(empty($pointData['histories']))
                <div class="px-6 md:px-8 py-10 text-center">
                    <p class="text-gray-500 font-medium">
                        Belum ada riwayat poin.
                    </p>
                    <p class="text-sm text-gray-400 mt-1">
                        Riwayat akan muncul setelah kamu membeli buku, donasi, atau menukar poin.
                    </p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($pointData['histories'] as $history)
                        <div class="px-6 md:px-8 py-5 flex items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                    {{ ($history['source'] ?? '') === 'Donasi Buku' ? '📚' : '🛒' }}
                                </div>

                                <div>
                                    <p class="font-bold text-gray-900">
                                        {{ $history['source'] ?? '-' }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        {{ $history['description'] ?? '-' }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $history['date'] ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-lg font-extrabold {{ ($history['points'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ($history['points'] ?? 0) >= 0 ? '+' : '' }}{{ $history['points'] ?? 0 }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    poin
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</section>
@endsection