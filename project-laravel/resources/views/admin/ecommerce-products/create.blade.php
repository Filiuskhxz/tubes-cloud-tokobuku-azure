<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                New Product
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Tambah Produk Baru
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Tambahkan buku baru ke katalog toko lengkap dengan harga, stok, kategori, deskripsi, dan gambar cover.
                            </p>
                        </div>

                        <a href="{{ route('admin.ecommerce-products.index') }}"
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

            <form action="{{ route('admin.ecommerce-products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <section class="lg:col-span-2 bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                        <div class="px-6 md:px-7 py-5 border-b border-slate-100">
                            <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                                Informasi Buku
                            </h2>

                            <p class="text-slate-500 mt-1">
                                Isi detail utama produk yang akan tampil di halaman toko.
                            </p>
                        </div>

                        <div class="p-6 md:p-7 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Buku</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required
                                           placeholder="Contoh: Atomic Habits"
                                           class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Penulis</label>
                                    <input type="text" name="author" value="{{ old('author') }}" required
                                           placeholder="Contoh: James Clear"
                                           class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Genre <span class="text-slate-400 font-normal">(opsional)</span>
                                    </label>
                                    <input type="text" name="genre" value="{{ old('genre') }}"
                                           placeholder="Fiksi, Romansa, Sains"
                                           class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                                    <select name="category_id" required
                                            class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 focus:border-slate-950 focus:ring-slate-950">
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Harga</label>
                                    <input type="number" name="price" value="{{ old('price') }}" required min="0"
                                           placeholder="Contoh: 75000"
                                           class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">Stok Awal</label>
                                    <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0"
                                           class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi Lengkap</label>
                                <textarea name="description" rows="6" required
                                          placeholder="Tuliskan sinopsis, ringkasan, atau detail penting tentang buku ini..."
                                          class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-950 focus:ring-slate-950">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <aside class="space-y-6">
                        <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100">
                                <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                                    Cover Buku
                                </h2>

                                <p class="text-slate-500 mt-1">
                                    Upload gambar produk.
                                </p>
                            </div>

                            <div class="p-6">
                                <label for="image_file"
                                       class="cursor-pointer border border-dashed border-slate-300 rounded-[24px] bg-slate-50 min-h-[260px] flex flex-col items-center justify-center text-center px-6 py-8 hover:bg-slate-100 transition">
                                    <img id="preview-image" src="" alt="" class="hidden w-full max-h-[240px] object-contain rounded-2xl mb-4">

                                    <div id="preview-placeholder" class="flex flex-col items-center">
                                        <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 text-indigo-600 flex items-center justify-center mb-4">
                                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4.5A2.5 2.5 0 016.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15z" />
                                            </svg>
                                        </div>

                                        <p class="text-sm font-medium text-slate-500">
                                            Preview cover
                                        </p>
                                    </div>
                                </label>

                                <div class="mt-5 flex items-center gap-3">
                                    <label for="image_file"
                                           class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-slate-950 text-white text-sm font-semibold hover:bg-slate-800 transition cursor-pointer">
                                        Pilih File
                                    </label>

                                    <span id="file-name" class="text-sm text-slate-400">
                                        Tidak ada file yang dipilih
                                    </span>
                                </div>

                                <input id="image_file" type="file" name="image_file" accept="image/*" class="hidden">
                            </div>
                        </section>

                        <section class="bg-slate-950 rounded-[28px] p-6 shadow-sm text-white">
                            <p class="text-xs uppercase tracking-[0.18em] text-white/40 font-semibold">
                                Catatan
                            </p>

                            <p class="text-sm text-white/60 mt-3 leading-relaxed">
                                Pastikan data buku, harga, kategori, dan stok sudah benar sebelum produk ditampilkan di katalog.
                            </p>
                        </section>
                    </aside>
                </div>

                <div class="mt-6 bg-white border border-slate-200 rounded-[24px] shadow-sm px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-slate-500">
                        Produk baru akan langsung masuk ke katalog toko.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('admin.ecommerce-products.index') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white border border-slate-200 text-slate-700 font-medium hover:bg-slate-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-slate-950 text-white font-semibold hover:bg-slate-800 transition">
                            Simpan Produk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('image_file');
        const fileName = document.getElementById('file-name');
        const previewImage = document.getElementById('preview-image');
        const previewPlaceholder = document.getElementById('preview-placeholder');

        fileInput?.addEventListener('change', function () {
            const file = this.files?.[0];

            if (!file) {
                fileName.textContent = 'Tidak ada file yang dipilih';
                previewImage.classList.add('hidden');
                previewPlaceholder.classList.remove('hidden');
                return;
            }

            fileName.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewImage.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
</x-app-layout>