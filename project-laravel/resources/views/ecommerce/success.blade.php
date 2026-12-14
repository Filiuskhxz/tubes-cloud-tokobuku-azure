@extends('layouts.storefront')

@section('title', 'Pesanan Diterima - Toko Buku IAE')

@section('content')
<div class="bg-gray-50 min-h-[80vh] flex items-center justify-center py-16 px-6 relative overflow-hidden">
    <!-- Confetti Background Elements -->
    <div class="absolute top-10 left-10 w-24 h-24 bg-blue-200 rounded-full mix-blend-multiply opacity-50 blur-xl animate-blob"></div>
    <div class="absolute bottom-20 right-20 w-32 h-32 bg-purple-200 rounded-full mix-blend-multiply opacity-50 blur-xl animate-blob animation-delay-2000"></div>

    <div class="max-w-lg w-full bg-white p-12 rounded-3xl shadow-xl shadow-gray-200/50 text-center border border-gray-100 relative z-10 inner-shadow">
        
        <div class="mx-auto w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mb-8 relative">
            <span class="text-5xl relative z-10 animate-bounce">🎉</span>
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-50"></div>
        </div>
        
        <h1 class="text-3xl font-extrabold text-gray-900 mb-4 font-serif">Selamat!</h1>
        <h2 class="text-xl font-bold text-gray-800 mb-6">Pesanan Anda Berhasil</h2>
        
        <p class="text-gray-500 mb-10 leading-relaxed">
            @if(isset($message))
                {{ $message }}
            @else
                Buku impian Anda sedang kami kemas dengan penuh cinta. Kami akan memberikan pembaruan status pengiriman melalui email Anda.
            @endif
        </p>
        
        <div class="space-y-4">
            <a href="{{ route('ecommerce.products.index') }}" class="block w-full py-4 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 hover:bg-blue-700 transition transform hover:-translate-y-1">Belanja Lagi</a>
            
            <a href="{{ route('dashboard') }}" class="block w-full py-4 bg-gray-50 text-gray-700 font-bold rounded-xl border border-gray-200 hover:bg-gray-100 transition">Cek Dashboard Saya</a>
        </div>
    </div>
</div>
@endsection
