<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs md:text-sm font-semibold tracking-[0.25em] uppercase text-slate-400">
                    Edit Reward Book
                </p>
                <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-950">
                    Edit Reward Book
                </h1>
                <p class="mt-3 text-sm md:text-lg text-slate-500 max-w-2xl">
                    Perbarui detail buku reward, poin penukaran, status, stok, dan cover.
                </p>
            </div>

            <a href="{{ route('admin.reward-books.index') }}"
               class="inline-flex items-center justify-center px-6 py-3 rounded-full border border-slate-200 bg-white text-slate-700 font-bold hover:bg-slate-50 transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <form action="{{ route('admin.reward-books.update', $rewardBook['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-rose-700">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 rounded-[2rem] border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="px-7 py-5 border-b border-slate-100 flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Detail Reward</h2>
                        <p class="mt-1 text-slate-500">Reward ID: #{{ $rewardBook['id'] }}</p>
                    </div>

                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $rewardBook['is_active'] ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">
                        {{ $rewardBook['is_active'] ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Judul Buku</label>
                        <input type="text" name="title" value="{{ old('title', $rewardBook['title']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Penulis</label>
                        <input type="text" name="author" value="{{ old('author', $rewardBook['author']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $rewardBook['category']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Poin Penukaran</label>
                        <input type="number" name="points_required" value="{{ old('points_required', $rewardBook['points_required']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none"
                               min="0" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $rewardBook['stock']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none"
                               min="0" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">URL Gambar</label>
                        <input type="text" name="image_url" value="{{ old('image_url', $rewardBook['image_url']) }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none"
                               placeholder="https://...">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="6"
                                  class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 outline-none">{{ old('description', $rewardBook['description']) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-3">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $rewardBook['is_active']) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                            <span class="text-sm font-medium text-slate-700">Reward aktif dan dapat ditukar oleh pengguna.</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="px-7 py-5 border-b border-slate-100">
                    <h2 class="text-2xl font-black text-slate-950">Cover Reward</h2>
                    <p class="mt-1 text-slate-500">Upload atau ganti cover reward.</p>
                </div>

                <div class="p-7">
                    <div class="rounded-[2rem] border-2 border-dashed border-slate-200 bg-slate-50 min-h-[320px] flex items-center justify-center overflow-hidden">
                        @if ($rewardBook['image_url'])
                            <img id="preview-image" src="{{ old('image_url', $rewardBook['image_url']) }}" class="w-full h-full object-cover" alt="Preview cover">
                            <div id="empty-preview" class="hidden text-center px-6">
                                <div class="mx-auto w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-sm">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 16 5-5 4 4 5-6 4 5M14 7h.01M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                                    </svg>
                                </div>
                                <p class="mt-4 font-semibold text-slate-500">Preview cover</p>
                            </div>
                        @else
                            <img id="preview-image" src="" class="hidden w-full h-full object-cover" alt="Preview cover">
                            <div id="empty-preview" class="text-center px-6">
                                <div class="mx-auto w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-sm">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 16 5-5 4 4 5-6 4 5M14 7h.01M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                                    </svg>
                                </div>
                                <p class="mt-4 font-semibold text-slate-500">Preview cover</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Upload File Cover</label>
                        <input type="file" name="image_file" id="image_file" accept="image/*"
                               class="block w-full text-sm text-slate-600 file:mr-4 file:py-3 file:px-5 file:rounded-full file:border-0 file:bg-slate-950 file:text-white file:font-bold hover:file:bg-slate-800">
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-[2rem] border border-slate-200 bg-white shadow-sm px-7 py-5 flex items-center justify-between">
            <p class="text-sm text-slate-500">Perubahan reward akan langsung memengaruhi halaman Reward Exchange.</p>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reward-books.index') }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-full border border-slate-200 bg-white text-slate-700 font-bold hover:bg-slate-50 transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-7 py-3 rounded-full bg-slate-950 text-white font-bold hover:bg-slate-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    <script>
        const imageInput = document.getElementById('image_file');
        const previewImage = document.getElementById('preview-image');
        const emptyPreview = document.getElementById('empty-preview');

        if (imageInput) {
            imageInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                    previewImage.classList.remove('hidden');
                    emptyPreview.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-app-layout>