<section>
    <header class="mb-7">
        <p class="text-sm font-extrabold uppercase tracking-[0.16em] text-red-500">
            Danger Zone
        </p>

        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-2">
            Hapus Akun
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Setelah akun dihapus, seluruh data akun akan dihapus secara permanen. Pastikan kamu yakin sebelum melanjutkan.
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5">
        @csrf
        @method('delete')

        <div>
            <label for="password" class="block text-sm font-extrabold text-gray-700 mb-2">
                Konfirmasi Password
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="Masukkan password untuk konfirmasi"
                class="w-full rounded-2xl border border-red-100 bg-red-50/40 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-100 focus:border-red-300 transition"
            >

            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
        </div>

        <button
            type="submit"
            onclick="return confirm('Yakin ingin menghapus akun ini? Tindakan ini tidak bisa dibatalkan.')"
            class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-red-600 text-white text-sm font-extrabold hover:bg-red-700 transition shadow-lg shadow-red-500/20"
        >
            Hapus Akun
        </button>
    </form>
</section>