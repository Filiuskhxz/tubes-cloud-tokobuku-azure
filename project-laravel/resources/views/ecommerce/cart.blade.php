@extends('layouts.storefront')

@section('title', 'Keranjang Belanja - IAE Store')

@section('content')
<div class="bg-[#f8fafc] min-h-screen py-10 lg:py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Premium Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 lg:mb-12 border-b border-gray-200 pb-6">
            <div>
                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-3 font-grotesk tracking-tight">Shopping <span class="text-gradient">Cart</span></h1>
                <p class="text-gray-500 text-lg">Periksa kembali item yang ingin Anda miliki.</p>
            </div>
            <a href="{{ route('ecommerce.products.index') }}" class="mt-6 md:mt-0 px-6 py-3 bg-white border border-gray-200 text-gray-700 hover:text-black hover:border-black rounded-full font-bold transition shadow-sm flex items-center space-x-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                <span>Lanjut Cari Buku</span>
            </a>
        </div>
        
        @if(session('success'))
            <!-- Toast Notification -->
            <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 mb-8 rounded-2xl shadow-sm flex justify-between items-center animate-[fade-in-down_0.5s_ease-out]">
                <div class="flex items-center space-x-3">
                    <div class="p-1.5 bg-blue-100 rounded-full text-blue-600">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                    </div>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-blue-400 hover:text-blue-700 transition font-bold text-xl">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <!-- Error Notification -->
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-8 rounded-2xl shadow-sm flex justify-between items-center animate-[fade-in-down_0.5s_ease-out]">
                <div class="flex items-center space-x-3">
                    <div class="p-1.5 bg-red-100 rounded-full text-red-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-700 transition font-bold text-xl">&times;</button>
            </div>
        @endif

        @if($cartItems->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-sm border border-gray-100 mt-8 hover-card">
                <div class="w-40 h-40 mx-auto bg-gradient-to-br from-gray-50 to-gray-100 rounded-[2.5rem] shadow-inner border border-white flex items-center justify-center mb-8 transform -rotate-6">
                    <span class="text-7xl">🛒</span>
                </div>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-4 font-grotesk">Keranjang Masih Kosong</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-10 text-lg leading-relaxed">Saatnya menambahkan koleksi buku terbaik dan literatur premium ke dalam lemari bacamu.</p>
                <a href="{{ route('ecommerce.products.index') }}" class="inline-block px-10 py-5 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition shadow-2xl hover:scale-105 transform duration-300">
                    Mulai Belanja Sekarang
                </a>
            </div>
        @else
            <!-- Cart & Summary Grid -->
            <div class="flex flex-col lg:flex-row gap-10">
                
                <!-- Left: Items List -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                        
                        <div class="hidden md:grid grid-cols-12 gap-4 px-8 py-5 bg-gray-50/50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-widest">
                            <div class="col-span-6">Produk</div>
                            <div class="col-span-3 text-center">Kuantitas</div>
                            <div class="col-span-3 text-right">Subtotal</div>
                        </div>

                        <div class="p-6 md:p-8 flex flex-col space-y-8">
                            @foreach($cartItems as $item)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center group relative">
                                    
                                    <!-- Image & Details -->
                                    <div class="md:col-span-6 flex items-start gap-5">
                                        <div class="w-24 md:w-28 flex-shrink-0 relative">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full aspect-[3/4] object-cover rounded-xl shadow border border-gray-100 group-hover:scale-105 transition-transform duration-300" alt="{{ $item->product->name }}">
                                            @else
                                                <div class="w-full aspect-[3/4] bg-gray-100 rounded-xl border border-gray-200 flex items-center justify-center text-xs text-gray-400">Sampul</div>
                                            @endif
                                        </div>
                                        
                                        <div class="flex-grow flex flex-col py-1">
                                            <!-- Remove Action (Mobile) placed top right -->
                                            <div class="flex justify-between items-start md:block">
                                                <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-1 leading-tight font-grotesk pr-6 md:pr-0">{{ $item->product->name }}</h4>
                                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="md:hidden">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-600"><svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg></button>
                                                </form>
                                            </div>
                                            <p class="text-sm font-medium text-gray-500 mb-3">{{ $item->product->author ?: 'Penulis' }}</p>
                                            <p class="text-blue-600 font-extrabold">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>

                                    <!-- Quantity (Desktop + Mobile inline) -->
                                    <div class="md:col-span-3 flex justify-center md:block">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="w-max mx-auto">
                                            @csrf
                                            @method('PUT')
                                            <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl p-1 shadow-sm focus-within:border-blue-300 focus-within:ring-2 focus-within:ring-blue-100 transition-all">
                                                <button type="button" onclick="const i=this.nextElementSibling; i.stepDown(); i.form.submit();" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-white rounded-lg transition font-bold">&minus;</button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-10 text-center text-sm font-bold text-gray-800 border-none focus:ring-0 p-0 bg-transparent" onchange="this.form.submit()">
                                                <button type="button" onclick="const i=this.previousElementSibling; i.stepUp(); i.form.submit();" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-white rounded-lg transition font-bold">&plus;</button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                    <!-- Subtotal & Remove Desktop -->
                                    <div class="hidden md:flex md:col-span-3 flex-col items-end justify-center relative">
                                        <span class="font-extrabold text-gray-900 text-lg">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                        
                                        <!-- Absolute Remove Button Desktop (Left on hover) -->
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="mt-4">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-gray-400 hover:text-red-500 transition underline decoration-dashed uppercase tracking-widest">Remove</button>
                                        </form>
                                    </div>
                                </div>
                                <hr class="border-gray-100 last:hidden">
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary Sidebar -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-gray-900 text-white rounded-3xl shadow-2xl p-8 sticky top-28 overflow-hidden relative">
                        <!-- Abstract Background element -->
                        <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-hero rounded-bl-[100%] opacity-20 pointer-events-none"></div>

                        <h3 class="text-xl font-bold mb-8 font-grotesk tracking-widest uppercase text-gray-200">Order Summary</h3>
                        
                        <div class="space-y-5 mb-8 text-sm">
                            <div class="flex justify-between items-center text-gray-300">
                                <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                                <span class="font-medium">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-300">
                                <span>Estimasi Ongkir</span>
                                <span class="font-medium text-emerald-400">Menyusul</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-300">
                                <span>Pajak (Termasuk)</span>
                                <span class="font-medium">Rp 0</span>
                            </div>
                            <div class="pt-5 border-t border-gray-700/50 mt-5"></div>
                            
                            <div class="flex justify-between items-end">
                                <span class="text-gray-400 uppercase tracking-widest font-bold">Total</span>
                                <div class="text-right">
                                    <span class="block text-3xl font-extrabold text-white tracking-tighter">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-4 px-6 bg-gradient-hero text-white font-bold rounded-2xl shadow-xl shadow-purple-500/30 hover:shadow-2xl hover:scale-[1.02] transition transform duration-300 flex items-center justify-center space-x-2 relative group uppercase tracking-widest text-sm">
                                <span>Checkout Sekarang</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>

                        <!-- Safe Checkout -->
                        <div class="mt-8 pt-6 border-t border-gray-800">
                            <p class="text-center text-xs text-gray-500 font-bold tracking-widest mb-4 uppercase">Pembayaran Aman</p>
                            <div class="flex justify-center gap-4 opacity-50 grayscale hover:grayscale-0 transition-all duration-300">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/1/16/Former_Visa_%28company%29_logo.svg" alt="Visa" class="h-6 object-contain">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b7/MasterCard_Logo.svg" alt="MasterCard" class="h-6 object-contain">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
