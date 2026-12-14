@extends('layouts.storefront')

@section('title', 'Shop - Toko Buku IAE')

@section('content')
<div class="bg-[#f8fafc] min-h-screen pb-24">
    <!-- Clean Shop Header -->
    <section class="bg-white border-b border-gray-100 pt-10 pb-12">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2 font-grotesk tracking-tight">Koleksi <span class="text-gradient">Lengkap</span></h1>
            <p class="text-gray-500">Temukan buku-buku terbaik dari berbagai kategori.</p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-6 pt-10">
        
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

        <div class="flex flex-col lg:flex-row gap-10">
            <!-- Sidebar: Filters (Categories & Price) -->
            <aside class="w-full lg:w-72 flex-shrink-0">
                <div class="sticky top-28 space-y-6">
                    <!-- Filter Kategori -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                        <h2 class="text-sm font-bold text-gray-900 mb-5 tracking-wide flex items-center justify-between">
                            KATEGORI
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </h2>
                        <ul class="space-y-1.5">
                            <li>
                                <a href="{{ route('ecommerce.products.index', request()->only('search')) }}" class="flex items-center px-3 py-2.5 rounded-xl transition-all {{ !request('category') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <span class="w-2 h-2 rounded-full mr-3 {{ !request('category') ? 'bg-white' : 'bg-gray-300' }}"></span>
                                    Semua Kategori
                                </a>
                            </li>
                            @php $categories = \App\Models\Category::all(); @endphp
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('ecommerce.products.index', array_merge(request()->only('search'), ['category' => $category->id])) }}" class="flex items-center px-3 py-2.5 rounded-xl transition-all {{ (int)request('category') === $category->id ? 'bg-gray-900 text-white font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                        <span class="w-2 h-2 rounded-full mr-3 {{ (int)request('category') === $category->id ? 'bg-white' : 'bg-gray-300' }}"></span>
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </aside>

            <!-- Main Product Grid -->
            <div class="flex-grow">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <p class="text-gray-500 font-medium badge text-sm bg-white px-4 py-2 rounded-full shadow-sm border border-gray-100">Menampilkan <span class="text-gray-900 font-bold">{{ $products->count() }}</span> produk</p>
                    
                    <div class="flex items-center bg-white p-1 rounded-xl shadow-sm border border-gray-100">
                        <span class="pl-3 pr-2 text-sm text-gray-400">Sort by:</span>
                        <select class="bg-transparent border-none text-gray-700 text-sm font-semibold focus:ring-0 cursor-pointer pr-8 py-2">
                            <option>Paling Relevan</option>
                            <option>Terbaru</option>
                            <option>Harga: Rendah ke Tinggi</option>
                            <option>Harga: Tinggi ke Rendah</option>
                        </select>
                    </div>
                </div>

                @if($products->isEmpty())
                    <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-gray-100 flex flex-col items-center">
                        <div class="w-24 h-24 mb-6 bg-gray-50 rounded-full flex items-center justify-center text-4xl">🔍</div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ditemukan</h3>
                        <p class="text-gray-500 max-w-sm mx-auto mb-8">Maaf, kami tidak menemukan buku yang Anda cari dengan filter tersebut.</p>
                        <a href="{{ route('ecommerce.products.index') }}" class="px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition shadow">Reset Semua Filter</a>
                    </div>
                @else
                    <!-- Responsive Grid: 1 col on mobile, 2 on tablet, 3 on desktop -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="bg-white rounded-3xl p-4 border border-gray-100 hover:border-gray-200 hover-card group shadow-sm flex flex-col h-full relative">
                            <!-- Image -->
                            <div class="relative w-full aspect-[4/5] rounded-2xl overflow-hidden bg-gray-100 mb-5">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 max-w-[80%] mx-auto shadow-xl my-4" alt="{{ $product->name }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300 italic bg-gray-50">No Cover</div>
                                @endif
                                <!-- Add to cart overlay (quick action) -->
                                <div class="absolute inset-0 bg-black/5 group-hover:bg-black/10 transition-colors duration-300"></div>

                                @if($product->isOutOfStock())
                                    {{-- Badge stok habis --}}
                                    <div class="absolute top-3 left-3">
                                        <span class="px-2 py-1 bg-red-600 text-white text-[10px] font-bold rounded-full uppercase tracking-wide">Stok Habis</span>
                                    </div>
                                @else
                                    <form action="{{ route('cart.store') }}" method="POST" class="absolute bottom-4 left-1/2 -translate-x-1/2 translate-y-10 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white rounded-full text-sm font-bold shadow-lg hover:bg-black whitespace-nowrap flex items-center space-x-2">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span>Add to Cart</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            
                            <!-- Info -->
                            <div class="flex-grow flex flex-col px-1">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-bold text-purple-600 uppercase tracking-widest bg-purple-50 px-2 py-0.5 rounded-full">
                                        {{ optional($product->category)->name ?: 'UNSORTED' }}
                                    </span>
                                </div>
                                
                                <h2 class="text-lg font-bold text-gray-900 mb-1 leading-snug line-clamp-2 title-hover group-hover:text-blue-600 transition-colors cursor-pointer" onclick="window.location.href='{{ route('ecommerce.products.show', $product->id) }}'">{{ $product->name }}</h2>
                                <p class="text-gray-500 text-sm mb-4 font-medium flex-grow">{{ $product->author ?: '-' }}</p>
                                
                                <div class="mt-auto pt-4 flex items-end justify-between border-t border-gray-50">
                                    <span class="text-xl font-extrabold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
