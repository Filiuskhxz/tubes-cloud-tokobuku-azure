<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Edit Customer
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Edit Pelanggan
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Perbarui informasi akun pelanggan, role, atau password bila diperlukan.
                            </p>
                        </div>

                        <a href="{{ route('admin.customers.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium text-sm hover:bg-slate-50 transition">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </section>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm">
                    <p class="font-semibold mb-2">Ada data yang perlu diperbaiki:</p>

                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                    <div class="px-6 md:px-7 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                                Detail Akun
                            </h2>

                            <p class="text-slate-500 mt-1">
                                User ID: #{{ $customer->id }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-medium
                            {{ ($customer->role ?? 'user') === 'admin'
                                ? 'bg-purple-50 text-purple-700'
                                : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $customer->role ?? 'user' }}
                        </span>
                    </div>

                    <div class="p-6 md:p-7 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $customer->name) }}"
                                    required
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $customer->email) }}"
                                    required
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Kosongkan jika tidak diubah"
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                >

                                <p class="text-sm text-slate-400 mt-2">
                                    Kosongkan field ini jika password tidak ingin diganti.
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Konfirmasi Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Role
                                </label>

                                <select
                                    name="role"
                                    required
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 focus:border-slate-900 focus:ring-slate-900"
                                >
                                    <option value="user" {{ old('role', $customer->role ?? 'user') === 'user' ? 'selected' : '' }}>
                                        User / Customer
                                    </option>

                                    <option value="admin" {{ old('role', $customer->role ?? 'user') === 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="mt-6 bg-white border border-slate-200 rounded-[24px] shadow-sm px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-slate-500">
                        Perubahan role dapat memengaruhi akses pengguna di sistem.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('admin.customers.index') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium hover:bg-slate-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-slate-950 text-white font-semibold hover:bg-slate-800 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>