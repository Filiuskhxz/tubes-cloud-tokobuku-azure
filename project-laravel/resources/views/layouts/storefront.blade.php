<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Buku IAE - Premium Bookstore')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        .font-grotesk {
            font-family: 'Space Grotesk', sans-serif;
        }

        .bg-gradient-hero {
            background: linear-gradient(135deg, #2563eb 0%, #9333ea 50%, #ec4899 100%);
        }

        .bg-gradient-promo {
            background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
        }

        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #2563eb, #9333ea);
        }

        .text-gradient-pink {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, #ec4899, #f97316);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .hover-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50 antialiased selection:bg-purple-500 selection:text-white flex flex-col min-h-screen">

    <!-- Header / Navigation -->
    <header class="glass-nav sticky top-0 z-50 transition-all duration-300 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-6 h-20 flex justify-between items-center gap-4">

            <!-- Logo -->
            <a href="{{ route('landing') }}" class="flex items-center space-x-2 group shrink-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-hero flex items-center justify-center text-white font-grotesk font-bold text-xl shadow-lg shadow-purple-500/30 transform group-hover:rotate-12 transition duration-300">
                    B.
                </div>

                <span class="text-xl font-extrabold tracking-tight hidden sm:block text-gradient">
                    IAE <span class="font-light text-gray-800">STORE</span>
                </span>
            </a>

            <!-- Search Bar Desktop -->
            <div class="hidden md:flex flex-1 max-w-md mx-6">
                <form action="{{ route('ecommerce.products.index') }}" method="GET" class="w-full relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari judul buku favoritmu..."
                        class="w-full py-2.5 pl-11 pr-4 bg-gray-100/80 border-transparent rounded-full focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-sm font-medium transition-all shadow-inner placeholder-gray-400"
                    >
                </form>
            </div>

            <!-- Navigation Links -->
            <nav class="flex items-center space-x-1 sm:space-x-3 shrink-0">

                <a href="{{ route('landing') }}" class="hidden lg:block font-medium text-gray-600 hover:text-blue-600 transition px-3">
                    Home
                </a>

                <a href="{{ route('ecommerce.products.index') }}" class="hidden lg:block font-medium text-gray-600 hover:text-blue-600 transition px-3">
                    Shop
                </a>

                @auth
                    @if(Auth::user()->isUser())
                        <a href="{{ route('reward.redirect') }}" class="hidden lg:block font-medium text-gray-600 hover:text-pink-600 transition px-3">
                            Reward Exchange
                        </a>

                        <a href="{{ route('donation.redirect') }}" class="hidden lg:block font-medium text-gray-600 hover:text-purple-600 transition px-3">
                            Donasi Buku
                        </a>

                        <div class="hidden lg:block h-6 w-px bg-gray-200 mx-1"></div>

                        <a
                            href="{{ route('literaplus.redirect') }}"
                            class="hidden lg:flex items-center gap-3 px-4 py-2 rounded-2xl bg-gray-900 text-white hover:bg-gray-800 transition shadow-lg shadow-gray-900/10"
                            title="Masuk ke LiteraPlus Microservice"
                        >
                            <span class="w-8 h-8 rounded-xl bg-white text-gray-900 flex items-center justify-center text-xs font-extrabold">
                                L+
                            </span>

                            <span class="text-left leading-tight">
                                <span class="block text-sm font-extrabold">
                                    LiteraPlus ↗
                                </span>
                                <span class="block text-[10px] text-gray-300 font-medium">
                                    Donasi • Poin • Reward
                                </span>
                            </span>
                        </a>
                    @endif
                @endauth

                <div class="h-6 w-px bg-gray-200 mx-1 hidden md:block"></div>

                <!-- Account Dropdown / Guest CTA -->
                @auth
                    <div class="relative group">
                        <a href="{{ route('dashboard') }}" class="p-2.5 rounded-full hover:bg-gray-100 transition flex items-center text-gray-700" title="Akun Saya">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </a>

                        <!-- Hover menu for account -->
                        <div class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl py-2 border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right scale-95 group-hover:scale-100">
                            <div class="px-4 py-2 border-b border-gray-50 mb-2">
                                <p class="text-sm font-bold truncate text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                Dashboard
                            </a>

                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600">
                                Profil & Poin Saya
                            </a>

                            @if(Auth::user()->isUser())
                                <div class="px-4 pt-3 pb-1">
                                    <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">
                                        Fitur Web Utama
                                    </p>
                                </div>

                                <a href="{{ route('reward.redirect') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-600">
                                    Reward Exchange
                                </a>

                                <a href="{{ route('donation.redirect') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-600">
                                    Donasi Buku
                                </a>

                                <div class="px-4 pt-3 pb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-gray-900 text-white flex items-center justify-center text-[10px] font-extrabold">
                                            L+
                                        </span>

                                        <span class="text-[11px] uppercase tracking-widest text-gray-400 font-bold">
                                            Microservice
                                        </span>
                                    </div>
                                </div>

                                <a href="{{ route('literaplus.redirect') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900">
                                    <span>LiteraPlus</span>
                                    <span class="text-xs text-gray-400">↗</span>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest Login / Register CTA -->
                    <div class="hidden sm:flex items-center gap-2">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gray-900 text-white text-sm font-bold hover:bg-gray-800 transition shadow-lg shadow-gray-900/10"
                        >
                            <span>Masuk</span>
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="hidden lg:inline-flex items-center px-4 py-2.5 rounded-full bg-white border border-gray-200 text-gray-700 text-sm font-bold hover:bg-gray-50 hover:border-gray-300 transition shadow-sm"
                        >
                            Daftar
                        </a>
                    </div>

                    <!-- Mobile Login Icon -->
                    <a
                        href="{{ route('login') }}"
                        class="sm:hidden p-2.5 rounded-full bg-gray-900 text-white hover:bg-gray-800 transition flex items-center"
                        title="Masuk"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5m0 0l-5-5m5 5H3" />
                        </svg>
                    </a>
                @endauth

                <!-- Mobile Menu Button Dummy -->
                <button class="md:hidden p-2 text-gray-600 hover:text-blue-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </nav>
        </div>

        <!-- Mobile Search -->
        <div class="md:hidden px-4 pb-3">
            <form action="{{ route('ecommerce.products.index') }}" method="GET" class="w-full relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari buku..."
                    class="w-full py-2 pl-10 pr-4 bg-gray-100 border-none rounded-full focus:bg-white text-sm focus:ring-2 focus:ring-blue-400"
                >
            </form>

            @guest
                <div class="mt-3 rounded-2xl bg-white border border-gray-200 p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-extrabold text-gray-900">
                                Masuk untuk pengalaman lengkap
                            </p>

                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Akses reward, donasi buku, poin, dan fitur member.
                            </p>
                        </div>

                        <a
                            href="{{ route('login') }}"
                            class="shrink-0 px-4 py-2 rounded-full bg-gray-900 text-white text-xs font-bold"
                        >
                            Masuk
                        </a>
                    </div>
                </div>
            @endguest

            @auth
                @if(Auth::user()->isUser())
                    <div class="mt-3 rounded-2xl bg-white border border-gray-200 p-3 shadow-sm">
                        <div class="flex items-center justify-between gap-3 mb-3">
                            <div>
                                <p class="text-xs font-extrabold text-gray-900">
                                    Fitur Web Utama
                                </p>
                                <p class="text-[10px] text-gray-400">
                                    Reward dan donasi tersedia di toko utama
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
                            <a href="{{ route('reward.redirect') }}" class="shrink-0 px-4 py-2 rounded-full bg-gray-100 text-gray-800 text-xs font-bold">
                                Reward Exchange
                            </a>

                            <a href="{{ route('donation.redirect') }}" class="shrink-0 px-4 py-2 rounded-full bg-gray-100 text-gray-800 text-xs font-bold">
                                Donasi Buku
                            </a>

                            <a href="{{ route('literaplus.redirect') }}" class="shrink-0 px-4 py-2 rounded-full bg-gray-900 text-white text-xs font-bold">
                                LiteraPlus ↗
                            </a>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-20 pb-10 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

                <!-- Brand & Newsletter -->
                <div class="lg:col-span-2">
                    <a href="{{ route('landing') }}" class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-hero flex items-center justify-center text-white font-grotesk font-bold text-xl">
                            B.
                        </div>

                        <span class="text-2xl font-extrabold tracking-tight">
                            IAE <span class="font-light">STORE</span>
                        </span>
                    </a>

                    <p class="text-gray-400 max-w-sm mb-8 leading-relaxed">
                        Destinasi belanja buku premium dan modern. Kami menyediakan koleksi terbaik untuk pengalaman literasi maksimal Anda.
                    </p>

                    <form class="flex max-w-md">
                        <input
                            type="email"
                            placeholder="Email Anda untuk newsletter"
                            class="bg-gray-800 border-gray-700 text-white px-4 py-3 rounded-l-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent flex-grow outline-none border-none"
                        >

                        <button type="button" class="bg-gradient-hero px-6 py-3 rounded-r-xl font-bold hover:opacity-90 transition shadow-lg shadow-purple-500/30">
                            Subscribe
                        </button>
                    </form>
                </div>

                <!-- Links 1 -->
                <div>
                    <h4 class="font-grotesk font-bold text-lg mb-6 tracking-wide">
                        Jelajahi
                    </h4>

                    <ul class="space-y-4 text-gray-400">
                        <li>
                            <a href="{{ route('landing') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('ecommerce.products.index') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                Katalog Penuh
                            </a>
                        </li>

                        @auth
                            @if(Auth::user()->isUser())
                                <li>
                                    <a href="{{ route('reward.redirect') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                        Reward Exchange
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('donation.redirect') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                        Donasi Buku
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('literaplus.redirect') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                        LiteraPlus ↗
                                    </a>
                                </li>
                            @endif
                        @else
                            <li>
                                <a href="{{ route('login') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                    Masuk
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('register') }}" class="hover:text-purple-400 transition inline-block hover:translate-x-1">
                                    Daftar
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>

                <!-- Links 2 -->
                <div>
                    <h4 class="font-grotesk font-bold text-lg mb-6 tracking-wide">
                        Bantuan
                    </h4>

                    <ul class="space-y-4 text-gray-400">
                        <li>
                            <a href="#" class="hover:text-pink-400 transition inline-block hover:translate-x-1">
                                Cara Pemesanan
                            </a>
                        </li>

                        <li>
                            <a href="#" class="hover:text-pink-400 transition inline-block hover:translate-x-1">
                                Syarat & Ketentuan
                            </a>
                        </li>

                        <li>
                            <a href="#" class="hover:text-pink-400 transition inline-block hover:translate-x-1">
                                Hubungi Kami
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-gray-500 text-sm font-medium">
                    &copy; 2026 IAE Store. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>