@extends('layouts.storefront')

@section('title', 'Lacak Pengiriman - IAE Store')

@section('content')
<div class="bg-[#f8fafc] min-h-screen py-10 lg:py-16 relative overflow-hidden">
    <!-- Abstract blurred orbs in background -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-bl from-blue-400/20 to-purple-400/20 mix-blend-multiply filter blur-[100px] pointer-events-none rounded-full"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gradient-to-tr from-pink-400/20 to-orange-300/20 mix-blend-multiply filter blur-[100px] pointer-events-none rounded-full"></div>

    <div class="max-w-4xl mx-auto px-6 relative z-10">
        
        <!-- Premium Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 pb-8 border-b border-gray-200/60">
            <div class="flex flex-col sm:flex-row sm:items-center space-y-5 sm:space-y-0 sm:space-x-6">
                <!-- Shipping Fast Icon (Gradient Glow) -->
                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/30 flex-shrink-0 transform -rotate-6 hover:rotate-0 transition-transform duration-300">
                    <svg class="w-10 h-10 drop-shadow-md" viewBox="0 0 640 512" fill="currentColor">
                        <!-- Font Awesome Free by @fontawesome - CC BY 4.0 -->
                        <path d="M112 0C85.5 0 64 21.5 64 48V96H16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 272c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 48c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 240c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 208c8.8 0 16 7.2 16 16s-7.2 16-16 16H64V416c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H112zM544 237.3V256H416V160h50.7L544 237.3zM160 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96zm272 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-3 font-grotesk tracking-tight">Status <span class="text-gradient">Pengiriman</span></h1>
                    <p class="text-gray-500 text-lg font-medium">Lacak perjalanan buku pesanan Anda secara real-time.</p>
                </div>
            </div>
            
            @if($unreadCount > 0)
                <div class="mt-6 md:mt-0 flex items-center space-x-2 px-5 py-2.5 bg-pink-50 text-pink-600 rounded-full font-bold text-sm border border-pink-100 shadow-sm animate-pulse w-max">
                    <span class="w-2.5 h-2.5 rounded-full bg-pink-500"></span>
                    <span>{{ $unreadCount }} Notifikasi Baru</span>
                </div>
            @endif
        </div>

        <!-- Controls: Invoice & Exp -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-center bg-white/80 backdrop-blur-xl p-6 sm:p-8 rounded-[2rem] shadow-lg shadow-gray-200/50 border border-white">
            <div class="text-sm md:text-base text-gray-600 mb-6 md:mb-0 w-full md:w-auto">
                <p class="mb-2 uppercase tracking-wide text-xs font-bold text-gray-400">DETAIL RESI</p>
                <div class="flex flex-col gap-1.5">
                    <p class="font-medium text-gray-500">Invoice: <span class="font-extrabold text-gray-900 tracking-wider bg-gray-100 px-2 py-0.5 rounded ml-1">INV-{{ strtoupper(date('YM')) }}-8921</span></p>
                    <p class="font-medium text-gray-500">Layanan Kurir: <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded ml-1">JNE Express Reguler</span></p>
                </div>
            </div>
            <div class="flex space-x-3 w-full md:w-auto">
                <a href="{{ route('shipping.tracking') }}" class="flex-1 md:flex-none inline-flex justify-center items-center px-6 py-3 bg-gray-900 hover:bg-black text-white text-sm font-bold rounded-2xl transition shadow-lg shadow-gray-900/20 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    Refresh Status
                </a>
                
                @if($failTest)
                    <a href="{{ route('shipping.tracking') }}" class="flex-1 md:flex-none inline-flex justify-center items-center px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 text-sm font-bold rounded-2xl transition border border-gray-200 shadow-sm hover:-translate-y-0.5">
                        Normalisasi Server
                    </a>
                @else
                    <a href="{{ route('shipping.tracking', ['fail' => 1]) }}" class="flex-1 md:flex-none inline-flex justify-center items-center px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 text-sm font-bold rounded-2xl transition border border-red-200 hover:-translate-y-0.5" title="Alat pengujian dev">
                        Tes API Gagal
                    </a>
                @endif
            </div>
        </div>

        <!-- Tracking Timeline Area -->
        <div class="bg-white/90 backdrop-blur-md overflow-hidden shadow-xl shadow-gray-200/40 rounded-[2.5rem] border border-white">
            <div class="p-8 sm:p-12 relative">
                
                @if($isError)
                    <div class="mb-10 bg-gradient-to-r from-red-50 to-orange-50 border border-red-100 p-6 rounded-3xl flex items-start sm:items-center shadow-inner">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-md mr-5 flex-shrink-0 animate-pulse">
                            <span class="text-2xl">⚠️</span>
                        </div>
                        <div>
                            <h4 class="text-lg font-black text-red-800 font-grotesk">Koneksi API Terputus</h4>
                            <p class="text-sm text-red-600/80 mt-1 font-medium">Sistem ekspedisi tidak menjawab. Kami menampilkan rekam jejak pengiriman terakhir yang berhasil dimuat oleh server.</p>
                        </div>
                    </div>
                @endif

                <div class="relative min-h-[400px]">
                    <!-- Vertical Timeline Track -->
                    <div class="absolute w-1 lg:w-1.5 bg-gradient-to-b from-blue-100 via-purple-100 to-gray-100 h-[calc(100%-5rem)] left-8 sm:left-12 top-6 transform -translate-x-1/2 rounded-full z-0"></div>
                    
                    <div class="space-y-12 relative z-10 pb-8">
                        @foreach($statuses as $index => $status)
                            @php
                                $isLatestDone = $status['done'] && (!isset($statuses[$index+1]) || !$statuses[$index+1]['done']);
                                $isPending = !$status['done'];
                                
                                // Enhanced Gradient icon styling
                                if ($status['is_error']) {
                                    $iconBgClass = 'bg-gradient-to-br from-red-500 to-orange-500 shadow-red-200/50 border-4 border-white';
                                    $iconColorClass = 'text-white';
                                } elseif ($isLatestDone) {
                                    $iconBgClass = 'bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 shadow-purple-300/50 border-4 border-white animate-[bounce-slight_2.5s_infinite]';
                                    $iconColorClass = 'text-white';
                                } elseif ($status['done']) {
                                    $iconBgClass = 'bg-gradient-to-br from-emerald-400 to-teal-500 shadow-emerald-200/50 border-4 border-white';
                                    $iconColorClass = 'text-white';
                                } else {
                                    $iconBgClass = 'bg-gray-100 border-4 border-white shadow-none opacity-60';
                                    $iconColorClass = 'text-gray-400';
                                }
                            @endphp

                            <div class="relative flex items-start group">
                                <!-- Marker Icon -->
                                <div class="absolute left-8 sm:left-12 transform -translate-x-1/2 flex items-center justify-center w-16 h-16 rounded-2xl {{ $iconBgClass }} shadow-xl transition-all duration-300 {{ $isLatestDone ? 'scale-110' : 'group-hover:scale-105' }} {{ $isPending ? 'rotate-12' : ($isLatestDone ? '-rotate-6' : '') }}">
                                    <div class="[&>svg]:w-6 [&>svg]:h-6 {{ $iconColorClass }} drop-shadow-sm">
                                        {!! $status['icon'] !!}
                                    </div>
                                </div>
                                
                                <!-- Content Block (Glass Card) -->
                                <div class="ml-24 sm:ml-32 w-full flex-1 pt-1.5">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-2.5">
                                        <h3 class="text-xl font-extrabold font-grotesk {{ $isLatestDone ? 'text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600' : ($status['is_error'] ? 'text-red-600' : ($isPending ? 'text-gray-400' : 'text-gray-900')) }} tracking-tight">
                                            {{ $status['title'] }}
                                            @if($isLatestDone)
                                                <span class="inline-flex items-center ml-3 px-3 py-1 rounded-full text-[10px] font-black bg-blue-50 text-blue-600 uppercase tracking-widest shadow-sm border border-blue-100 align-text-bottom">Up to Date</span>
                                            @endif
                                        </h3>
                                        @if($status['timestamp'])
                                            <span class="text-sm font-bold {{ $isPending ? 'text-gray-400' : 'text-gray-500' }} mt-1.5 sm:mt-0 flex items-center px-4 py-1.5 rounded-xl border border-gray-100 shadow-sm bg-white/50 backdrop-blur-sm w-max">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                {{ $status['timestamp'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="{{ $isPending ? 'bg-transparent opacity-60' : 'bg-gray-50/50 backdrop-blur-sm border border-gray-100 shadow-sm' }} rounded-2xl p-5 sm:p-6 transition-all duration-300 {{ !$isPending ? 'hover:shadow-md hover:border-blue-100' : '' }}">
                                        <p class="text-gray-600 font-medium leading-relaxed {{ $isPending ? 'italic text-gray-500' : '' }}">
                                            {{ $status['description'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

@push('styles')
<style>
    @keyframes bounce-slight {
        0%, 100% { transform: translateY(-3%) translateX(-50%) rotate(0deg); }
        50% { transform: translateY(3%) translateX(-50%) rotate(3deg); }
    }
</style>
@endpush
@endsection
