<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-blue-50 p-4 rounded border border-blue-100">
                            <p class="text-sm text-blue-600 font-semibold">Total Produk</p>
                            <p class="text-3xl font-bold">{{ \App\Models\Product::count() }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded border border-green-100">
                            <p class="text-sm text-green-600 font-semibold">Total Kategori</p>
                            <p class="text-3xl font-bold">{{ \App\Models\Category::count() }}</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('admin.ecommerce-products.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Manajemen Produk</a>
                        <a href="{{ route('ecommerce.products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Lihat Toko</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
