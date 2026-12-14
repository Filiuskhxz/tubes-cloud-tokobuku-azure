<section>
    <header class="mb-7">
        <p class="text-sm font-extrabold uppercase tracking-[0.16em] text-blue-500">
            Keamanan
        </p>

        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-2">
            Update Password
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Gunakan password yang panjang dan unik agar akun kamu tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-extrabold text-gray-700 mb-2">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition"
            >

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-extrabold text-gray-700 mb-2">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition"
            >

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-extrabold text-gray-700 mb-2">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition"
            >

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gray-900 text-white text-sm font-extrabold hover:bg-gray-800 transition shadow-lg shadow-gray-900/10"
            >
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-green-600"
                >
                    Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>