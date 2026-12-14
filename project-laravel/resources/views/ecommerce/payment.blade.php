@extends('layouts.storefront')

@section('title', 'Selesaikan Pembayaran - Toko Buku IAE')

@push('styles')
<style>
    .book-title { font-family: 'Crimson Pro', serif; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="max-w-3xl mx-auto px-6">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight font-serif mb-2">Penyelesaian Pesanan</h1>
            <p class="text-gray-500">Satu langkah lagi untuk mendapatkan buku impian Anda.</p>
        </div>

        {{-- Error Alert --}}
        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-8 rounded-2xl flex items-start space-x-3">
            <svg class="h-5 w-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="font-semibold">{{ session('error') }}</p>
        </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-100">
            <div class="p-8 md:p-12">
                <div class="flex items-center justify-between mb-8 pb-8 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight">Ringkasan Pesanan</h2>
                    <span class="px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-xs font-bold uppercase tracking-wider">Menunggu Pembayaran</span>
                </div>

                <div class="space-y-4 mb-10">
                    @foreach($cartItems as $item)
                    <div class="flex justify-between items-center group p-3 hover:bg-gray-50 rounded-2xl transition">
                        <div class="flex items-center space-x-4">
                            <div class="bg-blue-100 text-blue-700 w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shadow-sm">{{ $item->quantity }}x</div>
                            <div>
                                <h3 class="font-bold text-gray-800 group-hover:text-blue-600 transition">{{ $item->product->name }}</h3>
                                <p class="text-xs text-gray-500 font-medium mt-0.5">Rp {{ number_format($item->product->price, 0, ',', '.') }} per item</p>
                            </div>
                        </div>
                        <span class="font-bold text-gray-800">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 mb-10">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-500 font-medium">Subtotal</span>
                        <span class="font-bold text-gray-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-200">
                        <span class="text-gray-500 font-medium">Biaya Penanganan</span>
                        <span class="font-bold text-gray-700">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-800">Total Pembayaran</span>
                        <span class="text-3xl font-black text-blue-600 tracking-tight">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <form action="{{ route('order.process') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-600/30 hover:bg-blue-700 transition transform hover:-translate-y-1 flex items-center justify-center space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Lanjut ke Pembayaran Xendit</span>
                        </button>
                    </form>
                    <a href="{{ route('cart.index') }}" class="block w-full py-4 text-center text-gray-500 font-bold hover:text-gray-800 hover:bg-gray-50 rounded-2xl transition">Batal & Kembali ke Keranjang</a>
                </div>
                
                <div class="mt-10 flex items-center justify-center space-x-2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em]">Secured by Xendit Payment Gateway</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
