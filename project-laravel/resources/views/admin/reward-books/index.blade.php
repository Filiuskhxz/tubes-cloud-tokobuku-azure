<x-app-layout>
    @php
        $items = collect($rewardBooks ?? []);

        $totalReward = $items->count();
        $activeReward = $items->where('is_active', true)->count();
        $emptyStock = $items->filter(fn ($book) => (int) ($book['stock'] ?? 0) <= 0)->count();
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- HEADER --}}
            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Reward Exchange
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Produk Reward Exchange
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Kelola buku reward yang dapat ditukar oleh pengguna menggunakan poin LiteraPlus.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                                ← Dashboard
                            </a>

                            <a href="{{ route('admin.reward-books.create') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                                + Tambah Reward
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ALERT --}}
            @if(session('success'))
                <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->has('service'))
                <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 text-sm font-medium">
                    {{ $errors->first('service') }}
                </div>
            @elseif(isset($serviceStatus) && !$serviceStatus && !empty($serviceMessage))
                <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 text-sm font-medium">
                    {{ $serviceMessage }}
                </div>
            @endif

            {{-- STATS --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Total Reward
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($totalReward) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v5H2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V7" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Buku reward tersedia.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Aktif
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($activeReward) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Reward bisa ditukar.
                    </p>
                </div>

                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                                Stok Habis
                            </p>

                            <h2 class="text-3xl font-semibold mt-3">
                                {{ number_format($emptyStock) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-white/10 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-white/50 mt-3">
                        Perlu restock reward.
                    </p>
                </div>
            </section>

            {{-- TABLE --}}
            <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                <div class="px-6 md:px-7 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                            Daftar Reward Book
                        </h2>

                        <p class="text-slate-500 mt-1">
                            Total {{ number_format($totalReward) }} item reward.
                        </p>
                    </div>

                    <a href="{{ route('admin.reward-books.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                        + Tambah Reward
                    </a>
                </div>

                @if($items->count() === 0)
                    <div class="px-7 py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-slate-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v5H2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V7" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-slate-950">
                            Belum Ada Reward Book
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Tambahkan buku reward pertama agar pengguna bisa menukar poin.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Reward Book
                                    </th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Kategori
                                    </th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Poin
                                    </th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">
                                        Stok
                                    </th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em] text-right">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($items as $book)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4 min-w-[280px]">
                                                @if(!empty($book['image_url']))
                                                    <img src="{{ $book['image_url'] }}"
                                                         class="w-14 h-14 object-cover rounded-2xl border border-slate-200"
                                                         alt="{{ $book['title'] ?? 'Reward Book' }}">
                                                @else
                                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center">
                                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v10H4V12" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v5H2z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V7" />
                                                        </svg>
                                                    </div>
                                                @endif

                                                <div>
                                                    <p class="font-semibold text-slate-950">
                                                        {{ $book['title'] ?? '-' }}
                                                    </p>

                                                    <p class="text-sm text-slate-500 mt-1">
                                                        {{ $book['author'] ?? '-' }}
                                                    </p>

                                                    <span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-medium {{ ($book['is_active'] ?? true) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                        {{ ($book['is_active'] ?? true) ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">
                                                {{ $book['category'] ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5 font-semibold text-slate-950">
                                            {{ number_format((int) ($book['points_required'] ?? $book['required_points'] ?? 0)) }} poin
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ (int) ($book['stock'] ?? 0) <= 0 ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                {{ (int) ($book['stock'] ?? 0) <= 0 ? 'Habis' : $book['stock'] }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.reward-books.edit', $book['id']) }}"
                                                   class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 text-sm font-medium hover:bg-blue-100 transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.reward-books.destroy', $book['id']) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus reward ini?')">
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
                @endif
            </section>

        </div>
    </div>
</x-app-layout>