<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku IAE - Dunia Ilmu di Genggamanmu</title>
    <meta name="description" content="Toko Buku IAE - Temukan ribuan koleksi buku terbaik dari berbagai genre. Pengiriman cepat ke seluruh Indonesia.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-2deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        
        .float-animation-delay {
            animation: float2 7s ease-in-out infinite;
        }
        @keyframes float2 {
            0%, 100% { transform: translateY(0px) rotate(3deg); }
            50% { transform: translateY(-15px) rotate(-1deg); }
        }
        
        .pulse-glow {
            animation: pulseGlow 3s ease-in-out infinite;
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.6); }
        }
        
        .slide-up {
            animation: slideUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }
        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-up-delay-1 { animation-delay: 0.2s; }
        .slide-up-delay-2 { animation-delay: 0.4s; }
        .slide-up-delay-3 { animation-delay: 0.6s; }
        
        .category-card:hover .category-icon {
            transform: scale(1.15) rotate(5deg);
        }
        
        .book-hover:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .marquee {
            animation: marquee 30s linear infinite;
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
    </style>
</head>
<body class="bg-white overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-indigo-500/50 transition-all duration-300">
                    <span class="text-white font-bold text-lg">B</span>
                </div>
                <span class="text-xl font-extrabold text-white tracking-tight">TOKO BUKU <span class="text-indigo-400">IAE</span></span>
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="text-gray-300 hover:text-white font-medium transition">Fitur</a>
                <a href="#categories" class="text-gray-300 hover:text-white font-medium transition">Kategori</a>
                <a href="#bestseller" class="text-gray-300 hover:text-white font-medium transition">Best Seller</a>
                <a href="{{ route('ecommerce.products.index') }}" class="text-gray-300 hover:text-white font-medium transition">Katalog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-full font-semibold hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white font-medium transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-full font-semibold hover:shadow-lg hover:shadow-indigo-500/30 transition-all duration-300">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-600/5 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-6 py-32 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="slide-up">
                        <span class="inline-flex items-center px-4 py-1.5 bg-indigo-500/20 text-indigo-300 text-sm font-semibold rounded-full mb-8 border border-indigo-500/30">
                            <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                            Baru — Koleksi 2026 Telah Hadir
                        </span>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6 slide-up slide-up-delay-1">
                        Dunia <span class="font-display gradient-text">Ilmu</span><br>
                        di Genggamanmu.
                    </h1>
                    <p class="text-xl text-gray-400 mb-10 max-w-lg leading-relaxed slide-up slide-up-delay-2">
                        Jelajahi ribuan koleksi buku dari penulis terbaik dunia. Dari fiksi hingga sains, semuanya ada di sini.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 slide-up slide-up-delay-3">
                        <a href="{{ route('ecommerce.products.index') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl font-bold text-lg hover:shadow-2xl hover:shadow-indigo-500/30 transition-all duration-300 text-center pulse-glow">
                            Jelajahi Koleksi →
                        </a>
                        @guest
                        <a href="{{ route('register') }}" class="px-8 py-4 glass-card text-white rounded-2xl font-bold text-lg hover:bg-white/15 transition-all duration-300 text-center">
                            Buat Akun Gratis
                        </a>
                        @endguest
                    </div>

                    <!-- Stats -->
                    <div class="flex gap-10 mt-14 slide-up slide-up-delay-3">
                        <div>
                            <p class="text-3xl font-extrabold text-white">{{ $totalBooks }}+</p>
                            <p class="text-gray-500 text-sm font-medium">Koleksi Buku</p>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-white">{{ $totalCategories }}</p>
                            <p class="text-gray-500 text-sm font-medium">Genre Tersedia</p>
                        </div>
                        <div>
                            <p class="text-3xl font-extrabold text-white">{{ $totalUsers }}</p>
                            <p class="text-gray-500 text-sm font-medium">Pembaca Aktif</p>
                        </div>
                    </div>
                </div>

                <!-- Floating Book Cards -->
                <div class="hidden lg:flex justify-center items-center relative h-[500px]">
                    @if($featuredBooks->count() >= 2)
                        <div class="absolute z-10 float-animation">
                            <div class="w-56 h-80 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl shadow-2xl shadow-indigo-500/30 p-6 flex flex-col justify-end">
                                <div class="w-full h-40 bg-white/10 rounded-2xl mb-4"></div>
                                <h3 class="text-white font-bold text-lg leading-tight">{{ $featuredBooks[0]->name }}</h3>
                                <p class="text-indigo-200 text-sm mt-1">{{ $featuredBooks[0]->author ?: 'Unknown' }}</p>
                                <p class="text-white font-extrabold mt-2">Rp {{ number_format($featuredBooks[0]->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="absolute z-0 translate-x-32 translate-y-16 float-animation-delay">
                            <div class="w-48 h-72 bg-gradient-to-br from-pink-500 to-rose-600 rounded-3xl shadow-2xl shadow-pink-500/20 p-5 flex flex-col justify-end opacity-80">
                                <div class="w-full h-36 bg-white/10 rounded-2xl mb-3"></div>
                                <h3 class="text-white font-bold text-base leading-tight">{{ $featuredBooks[1]->name }}</h3>
                                <p class="text-pink-200 text-xs mt-1">{{ $featuredBooks[1]->author ?: 'Unknown' }}</p>
                            </div>
                        </div>
                    @else
                        <div class="absolute z-10 float-animation">
                            <div class="w-56 h-80 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl shadow-2xl shadow-indigo-500/30 p-6 flex flex-col justify-end">
                                <div class="w-full h-40 bg-white/10 rounded-2xl mb-4"></div>
                                <h3 class="text-white font-bold text-lg">Koleksi Terbaru</h3>
                                <p class="text-indigo-200 text-sm mt-1">Segera Hadir</p>
                            </div>
                        </div>
                        <div class="absolute z-0 translate-x-32 translate-y-16 float-animation-delay">
                            <div class="w-48 h-72 bg-gradient-to-br from-pink-500 to-rose-600 rounded-3xl shadow-2xl shadow-pink-500/20 p-5 opacity-80">
                                <div class="w-full h-36 bg-white/10 rounded-2xl mb-3"></div>
                                <h3 class="text-white font-bold text-base">Best Seller</h3>
                                <p class="text-pink-200 text-xs mt-1">Pilihan Terbaik</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Wave divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-600 text-sm font-semibold rounded-full mb-4">Mengapa Kami?</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Pengalaman Belanja <span class="gradient-text">Terbaik</span></h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Kami berkomitmen menghadirkan pengalaman berbelanja buku yang tak tertandingi</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-500">
                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-indigo-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Koleksi Lengkap</h3>
                    <p class="text-gray-500 leading-relaxed">Ribuan judul buku dari berbagai genre dan penerbit ternama tersedia untuk Anda.</p>
                </div>
                
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-emerald-100 hover:shadow-xl hover:shadow-emerald-100/50 transition-all duration-500">
                    <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-emerald-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pengiriman Cepat</h3>
                    <p class="text-gray-500 leading-relaxed">Pesanan diproses dalam 24 jam dan dikirim langsung ke depan pintu rumah Anda.</p>
                </div>
                
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-amber-100 hover:shadow-xl hover:shadow-amber-100/50 transition-all duration-500">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-amber-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">100% Original</h3>
                    <p class="text-gray-500 leading-relaxed">Semua buku yang kami jual dijamin asli langsung dari penerbit resmi.</p>
                </div>
                
                <div class="group p-8 rounded-3xl border border-gray-100 hover:border-rose-100 hover:shadow-xl hover:shadow-rose-100/50 transition-all duration-500">
                    <div class="w-14 h-14 bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-rose-500/20">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Lacak Pengiriman</h3>
                    <p class="text-gray-500 leading-relaxed">Pantau status pengiriman pesanan Anda secara real-time dari mana saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1.5 bg-purple-50 text-purple-600 text-sm font-semibold rounded-full mb-4">Jelajahi Genre</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Temukan <span class="gradient-text">Genre</span> Favoritmu</h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Dari fiksi hingga non-fiksi, temukan buku yang sempurna untukmu</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @php
                    $gradients = [
                        'from-violet-500 to-purple-600',
                        'from-blue-500 to-cyan-600',
                        'from-emerald-500 to-teal-600',
                        'from-amber-500 to-orange-600',
                        'from-rose-500 to-pink-600',
                        'from-indigo-500 to-blue-600',
                        'from-fuchsia-500 to-purple-600',
                        'from-teal-500 to-emerald-600',
                    ];
                    $emojis = ['📚', '💻', '👗', '🍳', '📖', '🔬', '🎨', '🌍'];
                @endphp
                @foreach($categories as $index => $category)
                    <a href="{{ route('ecommerce.products.index', ['category' => $category->id]) }}" class="category-card group relative p-6 bg-white rounded-3xl border border-gray-100 hover:shadow-xl transition-all duration-500 overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br {{ $gradients[$index % count($gradients)] }} rounded-bl-[80px] opacity-10 group-hover:opacity-20 transition-opacity"></div>
                        <div class="category-icon text-4xl mb-4 transition-transform duration-300">{{ $emojis[$index % count($emojis)] }}</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-400">{{ $category->products_count ?? 0 }} buku</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Best Seller Section -->
    <section id="bestseller" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16">
                <div>
                    <span class="inline-block px-4 py-1.5 bg-amber-50 text-amber-600 text-sm font-semibold rounded-full mb-4">Paling Populer</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">Best <span class="gradient-text">Seller</span></h2>
                </div>
                <a href="{{ route('ecommerce.products.index') }}" class="mt-6 md:mt-0 px-6 py-3 border-2 border-gray-200 text-gray-600 rounded-2xl font-semibold hover:border-indigo-500 hover:text-indigo-600 transition-all duration-300">
                    Lihat Semua →
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredBooks as $book)
                    <a href="{{ route('ecommerce.products.show', $book->id) }}" class="book-hover bg-white rounded-3xl border border-gray-100 overflow-hidden transition-all duration-500 group">
                        <div class="relative h-64 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $book->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-6xl opacity-30">📕</span>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur text-xs font-bold rounded-full text-indigo-600 uppercase tracking-wider shadow-sm">{{ optional($book->category)->name ?: 'Buku' }}</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2 leading-tight">{{ $book->name }}</h3>
                            <p class="text-sm text-gray-400 mb-4 italic">{{ $book->author ?: 'Unknown' }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-extrabold text-indigo-600">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                <span class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 hero-gradient"></div>
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-10 left-20 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
        </div>
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
            <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                Siap Untuk Petualangan<br>
                <span class="font-display gradient-text">Membaca</span> Baru?
            </h2>
            <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto">Bergabung dengan ribuan pembaca lainnya. Daftar sekarang dan dapatkan rekomendasi buku personal.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('ecommerce.products.index') }}" class="px-10 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl font-bold text-lg hover:shadow-2xl hover:shadow-indigo-500/30 transition-all duration-300">
                    Mulai Belanja Sekarang
                </a>
                @guest
                <a href="{{ route('register') }}" class="px-10 py-4 glass-card text-white rounded-2xl font-bold text-lg hover:bg-white/15 transition-all duration-300">
                    Daftar Gratis →
                </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-950 text-white pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-lg">B</span>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight">TOKO BUKU IAE</span>
                    </div>
                    <p class="text-gray-500 max-w-sm leading-relaxed mb-6">Solusi cerdas untuk semua kebutuhan bacaan Anda. Pengiriman cepat dan aman ke seluruh Indonesia.</p>
                </div>
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-widest text-gray-400 mb-6">Navigasi</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('ecommerce.products.index') }}" class="text-gray-500 hover:text-white transition">Katalog Buku</a></li>
                        <li><a href="#categories" class="text-gray-500 hover:text-white transition">Kategori</a></li>
                        <li><a href="#bestseller" class="text-gray-500 hover:text-white transition">Best Seller</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-widest text-gray-400 mb-6">Bantuan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-500 hover:text-white transition">Cara Belanja</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-white transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-600 text-sm">&copy; 2026 Toko Buku IAE. All rights reserved.</p>
                <p class="text-gray-700 text-sm mt-2 md:mt-0">Made with ❤️ for book lovers</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-gray-900/95', 'backdrop-blur-lg', 'shadow-lg');
            } else {
                navbar.classList.remove('bg-gray-900/95', 'backdrop-blur-lg', 'shadow-lg');
            }
        });
    </script>
</body>
</html>
