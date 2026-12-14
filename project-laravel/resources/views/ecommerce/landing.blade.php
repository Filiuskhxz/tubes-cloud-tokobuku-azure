@extends('layouts.storefront')

@section('title', 'IAE Store - Premium Tech & Books')

@section('content')
    <!-- Hero Section with Gradient Blur Background -->
    <section class="relative pt-24 pb-32 lg:pt-36 lg:pb-48 overflow-hidden bg-gray-50 flex items-center min-h-[90vh]">
        <div class="absolute inset-0 z-0 overflow-hidden">
            <!-- Dynamic Glowing Orbs -->
            <div class="absolute top-0 -left-10 w-[500px] h-[500px] bg-blue-500 rounded-full mix-blend-multiply filter blur-[120px] opacity-40 animate-pulse"></div>
            <div class="absolute top-10 right-0 w-[500px] h-[500px] bg-purple-500 rounded-full mix-blend-multiply filter blur-[120px] opacity-40" style="animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></div>
            <div class="absolute -bottom-32 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-pink-500 rounded-full mix-blend-multiply filter blur-[120px] opacity-30"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 w-full flex flex-col lg:flex-row items-center gap-16">
            <!-- Left Content -->
            <div class="w-full lg:w-1/2 text-center lg:text-left">
                <div class="inline-flex items-center px-4 py-2 mb-6 rounded-full bg-white/60 backdrop-blur border border-white/80 shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-blue-600 mr-2 animate-ping"></span>
                    <span class="text-sm font-bold text-gray-800 tracking-wide">Koleksi Terbaru 2026</span>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold text-gray-900 mb-6 leading-[1.1] tracking-tighter font-grotesk">
                    Perluas Wawasan <br />
                    <span class="text-gradient">Tanpa Batas.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                    Temukan buku inspiratif, novel best-seller, dan literatur premium untuk menemani setiap langkah dan perjalanan imajinasimu.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('ecommerce.products.index') }}" class="w-full sm:w-auto px-8 py-4 bg-gray-900 text-white rounded-full font-bold text-lg hover:bg-black transition-all shadow-[0_10px_40px_-10px_rgba(0,0,0,0.5)] hover:-translate-y-1 transform duration-300">
                        Mulai Jelajah
                    </a>
                    <a href="#featured" class="w-full sm:w-auto px-8 py-4 bg-white/80 backdrop-blur text-gray-800 rounded-full font-bold text-lg hover:bg-white border border-gray-200 transition-all shadow-sm hover:shadow-md">
                        Lihat Koleksi Terbaik
                    </a>
                </div>
            </div>
            
            <!-- Right Content (Mockup/Visual) -->
            <div class="w-full lg:w-1/2 relative hidden lg:flex justify-center items-center">
                <div class="relative w-full max-w-md aspect-[4/5]">
                    <!-- Floating Book 1 -->
                    <div class="absolute right-0 top-0 w-3/4 h-[90%] rounded-2xl bg-white shadow-2xl p-2 rotate-6 transform hover:rotate-0 transition-transform duration-500 z-20 border border-gray-50/50">
                        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Book" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <!-- Floating Book 2 -->
                    <div class="absolute left-0 bottom-0 w-2/3 h-3/4 rounded-2xl bg-white shadow-xl p-2 -rotate-12 transform hover:-rotate-0 transition-transform duration-500 z-10 border border-gray-50/50">
                        <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Book" class="w-full h-full object-cover rounded-xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products / Premium Grid -->
    <section id="featured" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 font-grotesk tracking-tight">Koleksi <span class="text-gradient">Terbaik</span></h2>
                    <p class="text-lg text-gray-500">Pilihan premium yang memadukan konten esensial dan desain elegan.</p>
                </div>
                <a href="{{ route('ecommerce.products.index') }}" class="hidden md:inline-flex items-center text-blue-600 font-bold hover:text-blue-800 transition">
                    Lihat Semua <svg class="w-5 h-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            @if(isset($featuredProducts) && $featuredProducts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts->take(8) as $product)
                    <div class="bg-white rounded-3xl p-4 border border-gray-100 hover:border-blue-100 hover-card group flex flex-col h-full shadow-sm relative overflow-hidden">
                        
                        <!-- Badges -->
                        <div class="absolute top-6 left-6 z-20 flex flex-col gap-2">
                            <span class="bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold text-gray-800 uppercase tracking-widest shadow-sm">
                                {{ optional($product->category)->name ?: 'BUKU' }}
                            </span>
                        </div>

                        <!-- Image Container with Hover Scale -->
                        <div class="relative w-full aspect-[4/5] rounded-2xl overflow-hidden bg-gray-100 mb-5">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out" alt="{{ $product->name }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out opacity-80 mix-blend-multiply" alt="Mockup">
                            @endif
                            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors duration-300"></div>
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-grow flex flex-col px-2">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 leading-snug line-clamp-2">{{ $product->name }}</h3>
                            <p class="text-gray-500 text-sm mb-4 font-medium flex-grow">{{ $product->author ?: 'Penulis Terbaik' }}</p>
                            
                            <div class="flex items-end justify-between pt-4 border-t border-gray-50 mt-auto">
                                <span class="text-xl font-extrabold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('ecommerce.products.show', $product->id) }}" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 group-hover:bg-gray-900 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm">
                    <p class="text-xl text-gray-500 font-medium pb-4">Belum ada katalog buku saat ini.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
