<x-app-layout>
    @php
        $isPaginator = isset($customers) && method_exists($customers, 'items');
        $customerItems = $isPaginator ? collect($customers->items()) : collect($customers ?? []);

        $get = function ($item, $key, $default = null) {
            return is_array($item) ? ($item[$key] ?? $default) : ($item->{$key} ?? $default);
        };

        $totalAccounts = $isPaginator ? $customers->total() : $customerItems->count();
        $customerCount = $customerItems->filter(fn ($user) => in_array($get($user, 'role'), ['user', 'customer', null]))->count();
        $adminCount = $customerItems->filter(fn ($user) => $get($user, 'role') === 'admin')->count();
    @endphp

    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Customer Management
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Data Pelanggan
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Kelola akun pelanggan, role pengguna, dan data dasar user yang terdaftar di Toko Buku Pintar.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                                ← Dashboard
                            </a>

                            <a href="{{ route('admin.customers.create') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                                + Tambah Pelanggan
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

            <section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Total Akun
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($totalAccounts) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Seluruh akun terdaftar.
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-[24px] p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-slate-400 font-semibold">
                                Customer
                            </p>

                            <h2 class="text-3xl font-semibold text-slate-950 mt-3">
                                {{ number_format($customerCount) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mt-3">
                        Akun dengan role user.
                    </p>
                </div>

                <div class="bg-slate-950 rounded-[24px] p-5 shadow-sm text-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.16em] text-white/40 font-semibold">
                                Administrator
                            </p>

                            <h2 class="text-3xl font-semibold mt-3">
                                {{ number_format($adminCount) }}
                            </h2>
                        </div>

                        <div class="w-11 h-11 rounded-2xl bg-white/10 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-sm text-white/50 mt-3">
                        Akun dengan akses admin.
                    </p>
                </div>
            </section>

            <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                <div class="px-6 md:px-7 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                            Daftar Pelanggan
                        </h2>

                        <p class="text-slate-500 mt-1">
                            Total {{ number_format($totalAccounts) }} akun pelanggan terdaftar.
                        </p>
                    </div>

                    <a href="{{ route('admin.customers.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white font-semibold text-sm hover:bg-slate-800 transition">
                        + Tambah Pelanggan
                    </a>
                </div>

                @if($customerItems->count() === 0)
                    <div class="px-7 py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-slate-100 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-slate-950">
                            Belum Ada Pelanggan
                        </h3>

                        <p class="text-slate-500 mt-2 max-w-md mx-auto">
                            Data pelanggan akan muncul setelah user melakukan registrasi.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">User</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Email</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Role</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em]">Tanggal Daftar</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-[0.14em] text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($customerItems as $customer)
                                    @php
                                        $name = $get($customer, 'name', '-');
                                        $role = $get($customer, 'role', 'user');
                                        $createdAt = $get($customer, 'created_at');
                                    @endphp

                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="w-11 h-11 rounded-2xl bg-slate-950 text-white flex items-center justify-center text-sm font-semibold">
                                                    {{ strtoupper(substr($name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <p class="font-semibold text-slate-950">
                                                        {{ $name }}
                                                    </p>

                                                    <p class="text-sm text-slate-400">
                                                        ID: {{ $get($customer, 'id', '-') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-5 text-slate-600">
                                            {{ $get($customer, 'email', '-') }}
                                        </td>

                                        <td class="px-6 py-5">
                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $role === 'admin' ? 'bg-slate-950 text-white' : 'bg-emerald-50 text-emerald-700' }}">
                                                {{ ucfirst($role ?? 'user') }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-5 text-slate-500">
                                            {{ $createdAt ? \Carbon\Carbon::parse($createdAt)->format('d M Y') : '-' }}
                                        </td>

                                        <td class="px-6 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.customers.edit', $get($customer, 'id')) }}"
                                                   class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 text-sm font-medium hover:bg-blue-100 transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.customers.destroy', $get($customer, 'id')) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                            {{ $customers->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-app-layout>