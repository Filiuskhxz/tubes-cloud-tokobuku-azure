@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="flex items-center gap-4 mb-8 bg-white p-6 rounded-lg shadow">
        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="rounded-full w-16">
        <div>
            <h2 class="text-xl font-bold">{{ auth()->user()->name }}</h2>
            <p class="text-gray-500">Member Sejak: {{ auth()->user()->created_at->format('M Y') }}</p>
            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-bold">
                ⭐ {{ auth()->user()->loyalty_points ?? 0 }} Poin Reward
            </span>
        </div>
    </div>

    <h3 class="font-bold text-lg mb-4">Pesanan Saya</h3>
    @foreach($orders as $order)
    <div class="bg-white p-4 rounded shadow mb-4 border-l-4 {{ $order->status == 'dikirim' ? 'border-blue-500' : 'border-green-500' }}">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">No. Pesanan: #{{ $order->invoice_number }}</p>
                <h4 class="font-bold">{{ $order->book_title }}</h4>
            </div>
            <div class="text-right">
                <p class="font-bold text-orange-600">Rp {{ number_format($order->total_price) }}</p>
                <span class="text-xs uppercase px-2 py-1 bg-gray-100 rounded">{{ $order->status }}</span>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-t text-sm text-blue-600">
            <i class="fas fa-truck"></i> Posisi Terakhir: {{ $order->last_tracking_status ?? 'Sedang Diproses' }}
        </div>
    </div>
    @endforeach
</div>
@endsection