<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl tracking-tight mb-1">
            {{ __('Dashboard') }}
        </h2>
        <p class="text-sm font-medium text-white/70">Aktivitas dan ringkasan akun pelanggan Anda.</p>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-100">
            <div class="p-8 sm:p-12">
                
                <div class="flex items-center space-x-4 mb-8 pb-8 border-b border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-full flex items-center justify-center text-2xl font-bold shadow-md">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-gray-900">Halo, {{ $user->name }}!</h3>
                        <p class="text-gray-500 font-medium mt-1">Senang melihat Anda kembali di Toko Buku IAE</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6">
                        <div class="text-3xl mb-3">📧</div>
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Email Akun</h4>
                        <p class="font-bold text-gray-800">{{ $user->email }}</p>
                    </div>
                    
                    <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6">
                        <div class="text-3xl mb-3">🗓️</div>
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Bergabung Sejak</h4>
                        <p class="font-bold text-gray-800">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-10 group-hover:scale-110 transition">💎</div>
                        <div class="text-3xl mb-3 relative z-10">🎟️</div>
                        <h4 class="text-sm font-bold text-blue-400 uppercase tracking-widest mb-1 relative z-10">Status Member</h4>
                        <p class="font-extrabold text-blue-700 relative z-10">Reguler</p>
                    </div>
                </div>
                
                <h3 class="text-lg font-bold text-gray-800 mb-6 uppercase tracking-widest">Aktivitas Anda</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <a href="{{ route('ecommerce.products.index') }}" class="group block p-5 rounded-2xl border border-gray-200 hover:border-blue-400 hover:bg-blue-50 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-xl shadow-sm text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition">📚</div>
                            <div class="font-bold text-gray-800 group-hover:text-blue-600">Lanjut Belanja</div>
                        </div>
                    </a>
                    <a href="{{ route('cart.index') }}" class="group block p-5 rounded-2xl border border-gray-200 hover:border-blue-400 hover:bg-blue-50 transition">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-white rounded-xl shadow-sm text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition">🛒</div>
                            <div class="font-bold text-gray-800 group-hover:text-blue-600">Lihat Keranjang</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>