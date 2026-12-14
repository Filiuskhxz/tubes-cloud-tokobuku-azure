<x-guest-layout>
    <div class="text-center mb-10">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight font-grotesk">Buat Akun Baru</h2>
        <p class="text-gray-500 mt-3 text-sm font-medium">Langkah awal membuka wawasan luas tanpa batas.</p>
    </div>

    {{-- Tombol Login Google Premium --}}
    <div class="mb-8">
        <a href="{{ route('auth.google') }}"
           class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-white/50 border border-gray-200 rounded-2xl text-gray-700 font-bold hover:bg-white hover:border-gray-300 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-blue-50 to-pink-50 opacity-0 group-hover:opacity-100 transition-opacity -z-10"></div>
            {{-- Google Icon SVG --}}
            <svg class="w-6 h-6 flex-shrink-0" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span class="group-hover:text-blue-700 transition-colors">Daftar Instan via Google</span>
        </a>
    </div>

    {{-- Divider --}}
    <div class="relative flex items-center mb-8">
        <div class="flex-grow border-t border-gray-200"></div>
        <span class="flex-shrink mx-4 text-xs text-gray-400 font-bold uppercase tracking-widest bg-[#f8fafc]/50 px-2 rounded-lg">atau manual</span>
        <div class="flex-grow border-t border-gray-200"></div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5 relative z-10">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-extrabold text-gray-800 mb-1.5 tracking-wider uppercase">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full px-5 py-3.5 bg-white/50 backdrop-blur-sm border border-gray-200 rounded-2xl focus:border-pink-400 focus:ring-4 focus:ring-pink-400/20 focus:bg-white transition-all outline-none text-gray-900 font-medium placeholder-gray-400 shadow-sm" placeholder="Nama Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm font-bold" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-extrabold text-gray-800 mb-1.5 tracking-wider uppercase">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full px-5 py-3.5 bg-white/50 backdrop-blur-sm border border-gray-200 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 focus:bg-white transition-all outline-none text-gray-900 font-medium placeholder-gray-400 shadow-sm" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm font-bold" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-extrabold text-gray-800 mb-1.5 tracking-wider uppercase">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full px-5 py-3.5 bg-white/50 backdrop-blur-sm border border-gray-200 rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-500/20 focus:bg-white transition-all outline-none text-gray-900 font-medium placeholder-gray-400 shadow-sm" placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm font-bold" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-extrabold text-gray-800 mb-1.5 tracking-wider uppercase">Ulangi Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-5 py-3.5 bg-white/50 backdrop-blur-sm border border-gray-200 rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-500/20 focus:bg-white transition-all outline-none text-gray-900 font-medium placeholder-gray-400 shadow-sm" placeholder="••••••••">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm font-bold" />
            </div>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full py-4 bg-gray-900 text-white font-extrabold rounded-2xl shadow-xl shadow-gray-900/20 hover:bg-black hover:shadow-2xl hover:scale-[1.02] transform transition-all duration-300 flex justify-center items-center text-lg">
                Daftar Sekarang
            </button>
        </div>
        
        <div class="text-center pt-6 border-t border-gray-100/60 mt-8">
            <p class="text-sm text-gray-500 font-medium tracking-wide">Sudah punya akun? <a href="{{ route('login') }}" class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-orange-500 hover:from-pink-600 hover:to-orange-600 transition">Masuk di sini</a></p>
        </div>
    </form>
</x-guest-layout>
