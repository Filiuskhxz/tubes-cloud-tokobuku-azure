<x-app-layout>
    @php
        $stats = $stats ?? [];

        $totalProducts = $stats['total_products'] ?? $totalProducts ?? $totalBooks ?? 0;
        $totalCustomers = $stats['total_customers'] ?? $totalCustomers ?? 0;
        $monthlySales = $stats['monthly_sales'] ?? $monthlySales ?? 0;
        $totalOrders = $stats['total_orders'] ?? $totalOrders ?? 0;
        $pendingOrders = $stats['pending_orders'] ?? $pendingOrders ?? 0;

        $adminName = auth()->user()->name ?? 'Admin';
        $initial = strtoupper(substr($adminName, 0, 1));
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- Header --}}
            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-slate-950 text-white flex items-center justify-center text-lg font-semibold shadow-sm">
                                {{ $initial }}
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                    Admin Dashboard
                                </p>

                                <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                    Halo, {{ $adminName }}
                                </h1>

                                <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                    Pantau operasional toko buku, produk, kategori, pelanggan, pesanan, donasi, dan reward dari satu panel.
                                </p>
                            </div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4">
                            <p class="text-xs text-slate-400 font-medium">
                                Hari ini
                            </p>

                            <p class="text-sm font-semibold text-slate-900 mt-1">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Stats --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Produk
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($totalProducts) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Buku aktif di katalog toko.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Pelanggan
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($totalCustomers) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Akun customer terdaftar.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Penjualan Bulan Ini
                            </p>

                            <h2 class="text-2xl font-semibold text-slate-950 mt-3">
                                Rp{{ number_format($monthlySales, 0, ',', '.') }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4" />
                                <circle cx="9" cy="20" r="1" />
                                <circle cx="18" cy="20" r="1" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 13l-1.5 6h13" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Akumulasi transaksi bulan berjalan.
                    </p>
                </div>

                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                                Pesanan
                            </p>

                            <h2 class="text-3xl font-semibold mt-3">
                                {{ number_format($totalOrders) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-white/10 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-white/50 mt-3">
                        {{ number_format($pendingOrders) }} pesanan pending.
                    </p>
                </div>
            </section>

            {{-- Main Content --}}
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                {{-- Left --}}
                <div class="xl:col-span-2 space-y-6">
                    <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                        <div class="px-6 md:px-7 py-5 border-b border-slate-100">
                            <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                                Menu Operasional
                            </h2>

                            <p class="text-slate-500 mt-1">
                                Akses cepat untuk mengelola data utama toko.
                            </p>
                        </div>

                        <div class="p-6 md:p-7 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('admin.ecommerce-products.index') }}"
                               class="group rounded-[24px] p-5 border border-slate-200 bg-white hover:bg-slate-50 transition">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                                        </svg>
                                    </div>

                                    <span class="text-slate-300 group-hover:text-slate-900 transition">
                                        →
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-slate-950 mt-5">
                                    Produk
                                </h3>

                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                    Tambah, ubah, hapus, dan atur stok buku di katalog.
                                </p>
                            </a>

                            <a href="{{ route('admin.categories.index') }}"
                               class="group rounded-[24px] p-5 border border-slate-200 bg-white hover:bg-slate-50 transition">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                        </svg>
                                    </div>

                                    <span class="text-slate-300 group-hover:text-slate-900 transition">
                                        →
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-slate-950 mt-5">
                                    Kategori
                                </h3>

                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                    Kelola kategori agar katalog lebih rapi dan mudah dicari.
                                </p>
                            </a>

                            <a href="{{ route('admin.customers.index') }}"
                               class="group rounded-[24px] p-5 border border-slate-200 bg-white hover:bg-slate-50 transition">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                    </div>

                                    <span class="text-slate-300 group-hover:text-slate-900 transition">
                                        →
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-slate-950 mt-5">
                                    Pelanggan
                                </h3>

                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                    Pantau akun pelanggan dan role pengguna.
                                </p>
                            </a>

                            <a href="{{ route('admin.donations.index') }}"
                               class="group rounded-[24px] p-5 border border-slate-200 bg-white hover:bg-slate-50 transition">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 19a5 5 0 01-1.5-9.77A7 7 0 0119 10.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22v-8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 18l4 4 4-4" />
                                        </svg>
                                    </div>

                                    <span class="text-slate-300 group-hover:text-slate-900 transition">
                                        →
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-slate-950 mt-5">
                                    Donasi Buku
                                </h3>

                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                    Kelola pengajuan donasi dan proses reward point dari LiteraPlus.
                                </p>
                            </a>

                            <a href="{{ route('admin.reward-books.index') }}"
                               class="group rounded-[24px] p-5 border border-slate-200 bg-white hover:bg-slate-50 transition md:col-span-2">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v5H2z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V7" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7H7.5A2.5 2.5 0 1110 4.5c0 1.5 2 2.5 2 2.5z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7h4.5A2.5 2.5 0 1014 4.5C14 6 12 7 12 7z" />
                                        </svg>
                                    </div>

                                    <span class="text-slate-300 group-hover:text-slate-900 transition">
                                        →
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-slate-950 mt-5">
                                    Reward Exchange
                                </h3>

                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                    Kelola buku reward yang bisa ditukar pengguna menggunakan poin.
                                </p>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right --}}
                <aside class="space-y-6">
                    <div class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div>
                                <h2 class="text-xl font-semibold text-slate-950">
                                    Status Sistem
                                </h2>

                                <p class="text-sm text-slate-500 mt-1">
                                    Ringkasan modul aktif.
                                </p>
                            </div>

                            <span class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_0_6px_rgba(16,185,129,0.12)]"></span>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-slate-600">Produk</p>
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">Active</span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-slate-600">Kategori</p>
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">Active</span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-slate-600">Pelanggan</p>
                                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">Active</span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-slate-600">Donasi Buku</p>
                                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">Integrated</span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm text-slate-600">Reward Exchange</p>
                                <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">Integrated</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-950 rounded-[28px] p-6 shadow-sm text-white">
                        <p class="text-xs uppercase tracking-[0.18em] text-white/40 font-semibold">
                            Catatan Admin
                        </p>

                        <h2 class="text-xl font-semibold mt-3">
                            Prioritas hari ini
                        </h2>

                        <p class="text-sm text-white/55 mt-3 leading-relaxed">
                            Cek stok produk, rapikan kategori, pantau pesanan pending, review pengajuan donasi, dan kelola reward exchange.
                        </p>
                    </div>
                </aside>
            </section>
        </div>
    </div>
</x-app-layout>