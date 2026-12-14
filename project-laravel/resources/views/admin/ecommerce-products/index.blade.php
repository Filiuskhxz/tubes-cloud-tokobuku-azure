<x-app-layout>
    @php
        $isPaginator = isset($products) && method_exists($products, 'items');
        $productItems = $isPaginator ? collect($products->items()) : collect($products ?? []);

        $get = function ($item, $key, $default = null) {
            return is_array($item) ? ($item[$key] ?? $default) : ($item->{$key} ?? $default);
        };

        $totalProducts = $isPaginator ? $products->total() : $productItems->count();
        $lowStock = $productItems->filter(fn ($product) => (int) $get($product, 'stock', 0) > 0 && (int) $get($product, 'stock', 0) <= 5)->count();
        $emptyStock = $productItems->filter(fn ($product) => (int) $get($product, 'stock', 0) === 0)->count();
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Product Management
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Manajemen Produk
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Kelola katalog buku, harga, stok, gambar, dan kategori produk yang tampil di toko utama.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                                ← Dashboard
                            </a>

                            <a href="{{ route('admin.ecommerce-products.create') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                                + Tambah Produk
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Total Produk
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
                        Buku terdaftar.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Stok Menipis
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($lowStock) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Stok 1 sampai 5.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Stok Habis
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($emptyStock) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Perlu restock.
                    </p>
                </div>

                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                                Modul
                            </p>

                            <h2 class="text-2xl font-semibold mt-3">
                                Produk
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
                        Katalog toko utama.
                    </p>
                </div>
            </section>

            <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                <div class="px-6 md:px-7 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                            Daftar Produk
                        </h2>

                        <p class="text-slate-500 mt-1">
                            Total {{ number_format($totalProducts) }} produk terdaftar.
                        </p>
                    </div>

                    <a href="{{ route('admin.ecommerce-products.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                        + Tambah Produk
                    </a>
                </div>

                @if($productItems->count() === 0)
                    <div class="px-7 py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-slate-100 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-slate-950">
                            Belum Ada Produk
                        </h3>

                        <p class="text-slate-500 mt-2 max-w-md mx-auto">
                            Tambahkan buku pertama agar katalog toko mulai terisi.
                        </p>

                        <a href="{{ route('admin.ecommerce-products.create') }}"
                           class="mt-6 inline-flex items-center justify-center px-6 py-3 rounded-full bg-slate-950 text-white font-semibold hover:bg-slate-800 transition">
                            Tambah Produk
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Produk</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Kategori</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Harga</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Stok</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em] text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($productItems as $product)
                                    @php
                                        $image = $get($product, 'image');
                                        $stock = (int) $get($product, 'stock', 0);
                                    @endphp

                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4 min-w-[280px]">
                                                @if($image)
                                                    <img src="{{ asset('storage/' . $image) }}"
                                                         class="w-14 h-14 object-cover rounded-2xl border border-slate-200"
                                                         alt="{{ $get($product, 'name') }}">
                                                @else
                                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-indigo-600 flex items-center justify-center">
                                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                                                        </svg>
                                                    </div>
                                                @endif

                                                <div>
                                                    <p class="font-semibold text-slate-950">
                                                        {{ $get($product, 'name', '-') }}
                                                    </p>

                                                    <p class="text-sm text-slate-500 mt-1">
                                                        {{ $get($product, 'author', 'Penulis belum diisi') }}
                                                    </p>

                                                    @if($get($product, 'genre'))
                                                        <p class="text-xs text-slate-400 mt-1">
                                                            {{ $get($product, 'genre') }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">
                                                {{ $product->category->name ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5">
                                            <p class="font-semibold text-slate-950">
                                                Rp{{ number_format((int) $get($product, 'price', 0), 0, ',', '.') }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                                                {{ $stock <= 0 ? 'bg-red-50 text-red-700' : ($stock <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                                {{ $stock <= 0 ? 'Habis' : $stock }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.ecommerce-products.edit', $get($product, 'id')) }}"
                                                   class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 text-sm font-medium hover:bg-blue-100 transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.ecommerce-products.destroy', $get($product, 'id')) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-4 py-2 rounded-full bg-red-50 text-red-600 text-sm font-medium hover:bg-red-100 transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($isPaginator)
                        <div class="px-6 py-5 border-t border-slate-100">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-app-layout>