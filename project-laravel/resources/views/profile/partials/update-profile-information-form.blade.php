<section>
    <header class="mb-7">
        <p class="text-sm font-extrabold uppercase tracking-[0.16em] text-purple-500">
            Informasi Akun
        </p>

        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-2">
            Profile Information
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Update nama dan email yang digunakan pada akun toko buku kamu.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-extrabold text-gray-700 mb-2">
                Nama
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-400 transition"
            >

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-extrabold text-gray-700 mb-2">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-gray-900 focus:bg-white focus:outline-none focus:ring-4 focus:ring-purple-100 focus:border-purple-400 transition"
            >

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-2xl bg-yellow-50 border border-yellow-200 p-4">
                    <p class="text-sm text-yellow-800">
                        Email kamu belum diverifikasi.

                        <button
                            form="send-verification"
                            class="font-extrabold underline hover:text-yellow-900"
                        >
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-sm text-green-600">
                            Link verifikasi baru sudah dikirim ke email kamu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-gradient-hero text-white text-sm font-extrabold hover:opacity-90 transition shadow-lg shadow-purple-500/25"
            >
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-green-600"
                >
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>