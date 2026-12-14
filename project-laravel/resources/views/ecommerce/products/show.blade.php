@extends('layouts.storefront')

@section('title', $product->name . ' - Toko Buku IAE')

@section('content')
<div class="bg-white min-h-screen pb-20">
    <div class="max-w-7xl mx-auto px-6 pt-8 pb-16">
        
        <!-- Premium Breadcrumb Navigation -->
        <nav class="mb-10 flex items-center text-sm font-semibold text-gray-500 overflow-x-auto whitespace-nowrap pb-2">
            <a href="{{ route('landing') }}" class="hover:text-blue-600 transition flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Home
            </a>
            <svg class="w-4 h-4 mx-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('ecommerce.products.index') }}" class="hover:text-blue-600 transition">Shop</a>
            <svg class="w-4 h-4 mx-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-900 truncate">{{ $product->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-12 lg:gap-20">
            <!-- Left: Large Product Image -->
            <div class="w-full lg:w-1/2">
                <div class="bg-gray-50 rounded-[2.5rem] p-10 md:p-16 flex items-center justify-center relative shadow-inner border border-gray-100 group">
                    <!-- Wishlist & Share floating -->
                    <div class="absolute top-6 right-6 flex flex-col gap-3 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-pink-500 hover:bg-pink-50 shadow-md transition-all tooltip" data-tip="Add to Wishlist">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                        <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-400 hover:text-blue-500 hover:bg-blue-50 shadow-md transition-all">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        </button>
                    </div>

                    <div class="relative w-full max-w-[400px] aspect-[4/5] flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="max-w-[75%] h-auto shadow-2xl rounded-r-2xl rounded-l-md hover:scale-105 transition-transform duration-500" alt="{{ $product->name }}">
                        @else
                            <div class="w-64 h-96 bg-gray-200 border border-gray-300 rounded-r-2xl rounded-l-md flex items-center justify-center text-gray-500 shadow-xl">Tanpa Sampul</div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Right: Premium Info -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight font-grotesk leading-tight">{{ $product->name }}</h1>
                    
                    <div class="flex items-center gap-4 flex-wrap">
                        <p class="text-sm font-semibold text-gray-700">Oleh <span class="text-blue-600 cursor-pointer hover:underline">{{ $product->author ?: 'Anonim' }}</span></p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-6 mb-8 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-gray-500 mb-1 tracking-widest uppercase">Harga Spesial</p>
                        <span class="text-4xl font-extrabold text-blue-600 tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-right">
                        @if($product->isOutOfStock())
                            <span class="inline-block px-3 py-1.5 bg-red-100 text-red-700 text-xs font-bold rounded-full uppercase tracking-wide">⚠ Stok Habis</span>
                        @elseif($product->stock <= 5)
                            <span class="inline-block px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Sisa {{ $product->stock }} buku</span>
                        @else
                            <span class="inline-block px-3 py-1.5 bg-green-100 text-green-700 text-xs font-bold rounded-full">Stok Tersedia</span>
                        @endif
                    </div>
                </div>

                <div class="prose prose-lg text-gray-600 mb-10">
                    <p class="leading-relaxed">{{ $product->description ?: 'Buku ini mengajak pembaca menyelami kisah dan pengetahuan mendalam. Direkomendasikan untuk Anda yang ingin memperluas wawasan.' }}</p>
                </div>
                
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

                <!-- Action Area -->
                @if($product->isOutOfStock())
                    <div class="mb-10 p-5 bg-red-50 border border-red-200 rounded-2xl text-center">
                        <span class="text-red-600 font-bold text-lg">😔 Stok Habis</span>
                        <p class="text-red-500 text-sm mt-1">Produk ini sedang tidak tersedia. Coba lagi nanti.</p>
                    </div>
                @else
                <form action="{{ route('cart.store') }}" method="POST" class="mb-10">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex flex-col sm:flex-row gap-4">
                        <!-- Modern Quantity -->
                        <div class="flex items-center w-full sm:w-auto bg-gray-50 border border-gray-200 rounded-2xl shadow-sm overflow-hidden p-1">
                            <button type="button" onclick="document.getElementById('qty').stepDown()" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-white hover:text-black hover:shadow-sm rounded-xl transition text-xl font-medium">&minus;</button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 h-12 bg-transparent text-center border-none focus:ring-0 font-bold text-gray-900 p-0 text-lg">
                            <button type="button" onclick="document.getElementById('qty').stepUp()" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-white hover:text-black hover:shadow-sm rounded-xl transition text-xl font-medium">&plus;</button>
                        </div>

                        <!-- Primary Main Button -->
                        <button type="submit" class="flex-grow py-4 px-8 bg-gray-900 text-white font-bold rounded-2xl shadow-xl hover:bg-black hover:shadow-2xl hover:scale-[1.02] transform transition-all flex items-center justify-center space-x-3 group relative overflow-hidden">
                            <!-- Shine effect -->
                            <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent group-hover:animate-[shine_1.5s_ease-in-out]"></div>
                            <svg class="w-6 h-6 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span class="text-lg">Add to Cart</span>
                        </button>
                    </div>
                </form>
                @endif
                
                <!-- Tech / Assurances Badges -->
                <div class="grid grid-cols-2 gap-4 border-t border-gray-100 pt-8">
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-emerald-50 text-emerald-500 rounded-xl">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Gratis Ongkir</p>
                            <p class="text-xs text-gray-500">Min. beli Rp 150.000</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-blue-50 text-blue-500 rounded-xl">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Original Bergaransi</p>
                            <p class="text-xs text-gray-500">Tukar baru jika rusak</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Related Products Placeholder -->
<section class="bg-gray-50 py-20 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 font-grotesk tracking-tight">Rekomendasi Lainnya</h2>
            <a href="{{ route('ecommerce.products.index') }}" class="text-blue-600 font-bold hover:underline">Lihat Semua</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 opacity-80 mix-blend-luminosity hover:mix-blend-normal transition-all duration-500">
            <!-- Mock related items -->
            @for($i=1; $i<=4; $i++)
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm cursor-pointer">
                <div class="bg-gray-100 w-full aspect-[4/5] rounded-xl mb-4 flex items-center justify-center text-gray-300">Book Cover</div>
                <h4 class="font-bold text-gray-800 line-clamp-1 mb-1">Judul Menarik {{ $i }}</h4>
                <p class="text-sm font-extrabold text-gray-900">Rp 85.000</p>
            </div>
            @endfor
        </div>
    </div>
</section>

<style>
@keyframes shine {
    100% {
        transform: translateX(100%);
    }
}
</style>
@endsection
