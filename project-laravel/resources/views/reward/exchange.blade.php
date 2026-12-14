@extends('layouts.storefront')

@section('title', 'Reward Exchange - IAE Store')

@section('content')
@php
    $currentPoints = $pointData['total_points'] ?? $userPoints ?? 0;
@endphp

<section class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 py-14 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 md:px-6">

        <div class="mb-10">
            <p class="text-sm font-bold text-pink-600 uppercase tracking-wider mb-2">
                Reward Exchange
            </p>

            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-3">
                Tukarkan Poin dengan Buku
            </h1>

            <p class="text-gray-600 max-w-2xl">
                Pilih buku reward yang tersedia dan tukarkan dengan poin yang sudah kamu kumpulkan.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-4 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 md:p-8 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <p class="text-gray-500 text-sm font-semibold mb-2">
                        Total Poin Kamu
                    </p>

                    <div class="flex items-end gap-3">
                        <h2 class="text-5xl font-extrabold text-gradient">
                            {{ $currentPoints }}
                        </h2>

                        <span class="text-gray-500 font-bold mb-2">
                            poin
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2 text-xs">
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-bold">
                            Pembelian: {{ $pointData['stats']['points_from_purchase'] ?? 0 }}
                        </span>

                        <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-bold">
                            Donasi: {{ $pointData['stats']['points_from_donation'] ?? 0 }}
                        </span>

                        <span class="px-3 py-1 rounded-full bg-pink-50 text-pink-700 font-bold">
                            Ditukar: {{ $pointData['stats']['redeemed_points'] ?? 0 }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('points.redirect') }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gradient-hero text-white font-bold shadow-lg shadow-purple-500/30 hover:opacity-90 transition">
                    Lihat Poin Saya
                </a>
            </div>
        </div>

        @if(empty($rewardBooks))
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-10 text-center">
                <div class="w-20 h-20 rounded-3xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v5H2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V7" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7H8.5a2.5 2.5 0 1 1 0-5C10.5 2 12 4.5 12 7z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7h3.5a2.5 2.5 0 1 0 0-5C13.5 2 12 4.5 12 7z" />
                    </svg>
                </div>

                <h3 class="text-xl font-extrabold text-gray-900 mb-2">
                    Belum Ada Reward Book
                </h3>

                <p class="text-gray-500">
                    Data reward book belum tersedia atau microservice belum mengirim data.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($rewardBooks as $book)
                    @php
                        $bookId = $book['id'] ?? null;
                        $title = $book['title'] ?? 'Judul Buku';
                        $author = $book['author'] ?? '-';
                        $requiredPoints = $book['required_points'] ?? $book['points_required'] ?? $book['points'] ?? 0;
                        $stock = $book['stock'] ?? 0;
                        $imageUrl = $book['image_url'] ?? $book['cover_url'] ?? $book['image'] ?? null;
                        $canRedeem = $currentPoints >= $requiredPoints && $stock > 0;
                    @endphp

                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden hover-card">
                        <div class="h-56 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                            @if(!empty($imageUrl))
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $title }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-28 h-36 rounded-2xl bg-white shadow-xl flex items-center justify-center">
                                    <svg class="w-14 h-14 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h8" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h6" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="font-extrabold text-gray-900 text-lg mb-1 line-clamp-2">
                                {{ $title }}
                            </h3>

                            <p class="text-sm text-gray-500 mb-4">
                                {{ $author }}
                            </p>

                            <div class="flex items-center justify-between mb-4">
                                <span class="text-sm font-bold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">
                                    {{ $requiredPoints }} poin
                                </span>

                                <span class="text-xs text-gray-500">
                                    Stok: {{ $stock }}
                                </span>
                            </div>

                            @if($canRedeem)
                                <form action="{{ route('reward.redeem') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="reward_book_id" value="{{ $bookId }}">

                                    <button type="submit"
                                            class="w-full py-3 rounded-xl bg-gradient-hero text-white font-bold hover:opacity-90 transition">
                                        Tukar Sekarang
                                    </button>
                                </form>
                            @else
                                <button type="button"
                                        disabled
                                        class="w-full py-3 rounded-xl bg-gray-200 text-gray-500 font-bold cursor-not-allowed">
                                    {{ $stock <= 0 ? 'Stok Habis' : 'Poin Belum Cukup' }}
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8 bg-white/80 border border-purple-100 text-gray-700 rounded-2xl p-5 text-sm">
            <strong>Info:</strong> Data poin, reward book, dan proses penukaran poin sudah diambil dari microservice Node.js.
        </div>

    </div>
</section>
@endsection