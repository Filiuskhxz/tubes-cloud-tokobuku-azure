@extends('layouts.storefront')

@section('title', 'Donasi Buku - IAE Store')

@section('content')
<section class="bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 py-14 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 md:px-6">

        <div class="mb-10">
            <p class="text-sm font-bold text-purple-600 uppercase tracking-wider mb-2">
                Donasi Buku
            </p>

            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-3">
                Donasikan Buku, Dapatkan Poin
            </h1>

            <p class="text-gray-600 max-w-2xl">
                Donasikan buku layak baca dan dapatkan poin setelah donasi kamu disetujui oleh admin.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-4 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4">
                <p class="font-bold mb-2">Ada input yang perlu diperbaiki:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-gray-100 p-6 md:p-8">
                <h2 class="text-2xl font-extrabold text-gray-900 mb-6">
                    Form Donasi Buku
                </h2>

                <form action="{{ route('donation.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Judul Buku
                        </label>
                        <input
                            type="text"
                            name="book_title"
                            value="{{ old('book_title') }}"
                            placeholder="Contoh: Laskar Pelangi"
                            class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                            required
                        >
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Kategori Buku
                            </label>
                            <select
                                name="category"
                                class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                                required
                            >
                                <option value="">Pilih kategori</option>
                                <option value="Buku Pelajaran" {{ old('category') === 'Buku Pelajaran' ? 'selected' : '' }}>Buku Pelajaran</option>
                                <option value="Novel" {{ old('category') === 'Novel' ? 'selected' : '' }}>Novel</option>
                                <option value="Komik" {{ old('category') === 'Komik' ? 'selected' : '' }}>Komik</option>
                                <option value="Teknologi" {{ old('category') === 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                                <option value="Self Improvement" {{ old('category') === 'Self Improvement' ? 'selected' : '' }}>Self Improvement</option>
                                <option value="Buku Langka" {{ old('category') === 'Buku Langka' ? 'selected' : '' }}>Buku Langka</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Kondisi Buku
                            </label>
                            <select
                                name="condition"
                                class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                                required
                            >
                                <option value="">Pilih kondisi</option>
                                <option value="Sangat Baik" {{ old('condition') === 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                                <option value="Baik" {{ old('condition') === 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Cukup" {{ old('condition') === 'Cukup' ? 'selected' : '' }}>Cukup</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Jumlah Buku
                        </label>
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            value="{{ old('quantity', 1) }}"
                            class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Alamat Pengambilan / Pengiriman
                        </label>
                        <textarea
                            name="address"
                            rows="3"
                            placeholder="Masukkan alamat lengkap"
                            class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Deskripsi Tambahan
                        </label>
                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Contoh: buku masih lengkap, tidak ada halaman sobek"
                            class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-200"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-hero text-white font-bold hover:opacity-90 transition shadow-lg shadow-purple-500/30">
                        Kirim Donasi
                    </button>

                    <p class="text-xs text-gray-500 text-center">
                        Donasi akan masuk dengan status pending dan menunggu approval admin.
                    </p>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 md:p-8 h-fit">
                <h3 class="text-xl font-extrabold text-gray-900 mb-4">
                    Aturan Poin Donasi
                </h3>

                <div class="space-y-4">
                    <div class="p-4 rounded-2xl bg-purple-50">
                        <p class="font-bold text-purple-700">Buku biasa</p>
                        <p class="text-sm text-gray-600">+10 poin</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-blue-50">
                        <p class="font-bold text-blue-700">Buku pelajaran</p>
                        <p class="text-sm text-gray-600">+15 poin</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-pink-50">
                        <p class="font-bold text-pink-700">Kondisi sangat baik</p>
                        <p class="text-sm text-gray-600">Bonus +5 poin</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-orange-50">
                        <p class="font-bold text-orange-700">Buku langka/berkualitas</p>
                        <p class="text-sm text-gray-600">+25 poin</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="px-6 md:px-8 py-6 border-b border-gray-100">
                <h3 class="text-xl font-extrabold text-gray-900">
                    Riwayat Donasi
                </h3>
                <p class="text-sm text-gray-500">
                    Data donasi diambil dari microservice Node.js.
                </p>
            </div>

            @if(empty($donationHistories))
                <div class="px-6 md:px-8 py-10 text-center">
                    <p class="text-gray-500 font-medium">
                        Belum ada riwayat donasi.
                    </p>
                    <p class="text-sm text-gray-400 mt-1">
                        Donasi yang kamu ajukan akan muncul di sini.
                    </p>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($donationHistories as $donation)
                        @php
                            $status = strtolower($donation['status'] ?? 'pending');

                            $statusClass = match ($status) {
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-yellow-100 text-yellow-700',
                            };

                            $statusLabel = match ($status) {
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                default => 'Pending',
                            };
                        @endphp

                        <div class="px-6 md:px-8 py-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div>
                                <p class="font-bold text-gray-900">
                                    {{ $donation['title'] }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $donation['category'] }} • {{ $donation['condition'] }} • {{ $donation['date'] }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                                <span class="font-extrabold text-purple-600">
                                    +{{ $donation['points'] }} poin
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</section>
@endsection