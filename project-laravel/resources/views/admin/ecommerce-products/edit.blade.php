<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F2]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <section class="mb-6">
                <div class="bg-white border border-slate-200 rounded-[28px] shadow-sm px-6 py-6 md:px-7">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] text-slate-400 font-semibold">
                                Edit Product
                            </p>

                            <h1 class="text-3xl md:text-4xl font-semibold tracking-tight text-slate-950 mt-2">
                                Edit Produk
                            </h1>

                            <p class="text-slate-500 mt-2 max-w-2xl leading-relaxed">
                                Perbarui informasi buku, harga, stok, kategori, deskripsi, dan gambar cover produk.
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

            <form action="{{ route('admin.ecommerce-products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Main Form --}}
                    <section class="lg:col-span-2 bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                        <div class="px-6 md:px-7 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div>
                                <h2 class="text-2xl font-semibold tracking-tight text-slate-950">
                                    Detail Buku
                                </h2>

                                <p class="text-slate-500 mt-1">
                                    ID Produk: #{{ $product->id }}
                                </p>
                            </div>

                            <span class="inline-flex w-fit px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">
                                {{ optional($product->category)->name ?: 'Tanpa Kategori' }}
                            </span>
                        </div>

                        <div class="p-6 md:p-7 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Nama Buku
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $product->name) }}"
                                        required
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Penulis
                                    </label>

                                    <input
                                        type="text"
                                        name="author"
                                        value="{{ old('author', $product->author) }}"
                                        required
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Genre
                                        <span class="text-slate-400 font-normal">(opsional)</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="genre"
                                        value="{{ old('genre', $product->genre) }}"
                                        placeholder="Fiksi, Romansa, Sains"
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Kategori
                                    </label>

                                    <select
                                        name="category_id"
                                        required
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Harga
                                    </label>

                                    <input
                                        type="number"
                                        name="price"
                                        value="{{ old('price', $product->price) }}"
                                        required
                                        min="0"
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Stok
                                    </label>

                                    <input
                                        type="number"
                                        name="stock"
                                        value="{{ old('stock', $product->stock) }}"
                                        min="0"
                                        required
                                        class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Deskripsi Lengkap
                                </label>

                                <textarea
                                    name="description"
                                    rows="6"
                                    required
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-slate-900"
                                >{{ old('description', $product->description) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- Side Upload --}}
                    <aside class="space-y-6">
                        <section class="bg-white border border-slate-200 rounded-[28px] shadow-sm overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100">
                                <h2 class="text-xl font-semibold text-slate-950">
                                    Cover Buku
                                </h2>

                                <p class="text-sm text-slate-500 mt-1">
                                    Ganti gambar hanya bila diperlukan.
                                </p>
                            </div>

                            <div class="p-6">
                                <div class="w-full aspect-[3/4] rounded-[24px] bg-slate-50 border border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
                                    @if($product->image)
                                        <img id="imagePreview"
                                             src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-full h-full object-cover">

                                        <div id="emptyPreview" class="hidden text-center px-5">
                                            <div class="text-4xl mb-2">📚</div>
                                            <p class="text-sm text-slate-400 font-medium">
                                                Preview cover
                                            </p>
                                        </div>
                                    @else
                                        <img id="imagePreview" src="" alt="Preview" class="hidden w-full h-full object-cover">

                                        <div id="emptyPreview" class="text-center px-5">
                                            <div class="text-4xl mb-2">📚</div>
                                            <p class="text-sm text-slate-400 font-medium">
                                                Belum ada gambar
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <input
                                    id="imageInput"
                                    type="file"
                                    name="image_file"
                                    accept="image/*"
                                    class="mt-4 block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-slate-950 file:text-white hover:file:bg-slate-800"
                                >

                                <p class="text-xs text-slate-400 mt-3 leading-relaxed">
                                    File baru akan menggantikan cover produk yang sedang digunakan.
                                </p>
                            </div>
                        </section>

                        <section class="bg-slate-950 rounded-[28px] p-6 text-white">
                            <p class="text-xs uppercase tracking-[0.18em] text-white/40 font-semibold">
                                Status Produk
                            </p>

                            <h3 class="text-xl font-semibold mt-3">
                                {{ $product->name }}
                            </h3>

                            <p class="text-sm text-white/55 mt-3 leading-relaxed">
                                Stok saat ini: {{ $product->stock }} buku.
                            </p>
                        </section>
                    </aside>
                </div>

                <div class="mt-6 bg-white border border-slate-200 rounded-[24px] shadow-sm px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-slate-500">
                        Perubahan akan langsung memengaruhi data produk di toko utama.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('admin.ecommerce-products.index') }}"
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

    <script>
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const emptyPreview = document.getElementById('emptyPreview');

        imageInput?.addEventListener('change', function () {
            const file = this.files?.[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('hidden');
                emptyPreview.classList.add('hidden');
            };

            reader.readAsDataURL(file);
        });
    </script>
</x-app-layout>