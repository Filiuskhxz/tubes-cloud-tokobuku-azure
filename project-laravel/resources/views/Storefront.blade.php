<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BukaBuku Clone - Toko Buku IAE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-[#FDFDFD]">

    <div class="bg-gray-50 border-b py-1 text-[11px] text-gray-500">
        <div class="container mx-auto px-4 flex justify-end gap-4">
            <a href="#">Kontak Kami</a>
            <a href="#">Cara Belanja</a>
            <a href="#">Konfirmasi Pembayaran</a>
            <a href="#">Status Pengiriman</a>
        </div>
    </div>

    <header class="bg-white py-4 shadow-sm">
        <div class="container mx-auto px-4 flex items-center gap-6">
            <div class="text-3xl font-bold text-[#5C3D2E]">bukabuku<span class="text-orange-500">.com</span></div>
            
            <div class="flex-grow flex items-center border rounded-sm overflow-hidden">
                <button class="bg-gray-100 px-4 py-2 text-sm border-r flex items-center gap-2">
                    Semua Kategori <i class="fas fa-caret-down"></i>
                </button>
                <input type="text" placeholder="Judul, Pengarang, ISBN..." class="flex-grow px-4 py-2 outline-none text-sm">
                <button class="bg-white px-4 py-2 text-gray-400"><i class="fas fa-search"></i></button>
            </div>

            <div class="flex items-center gap-4 text-sm font-semibold">
                @auth
                    <div class="flex items-center gap-2">
                        <i class="far fa-user text-xl"></i>
                        <div>{{ Auth::user()->name }}<br><span class="text-blue-500 font-normal">{{ Auth::user()->role === 'admin' ? 'Admin' : 'My Account' }}</span></div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 hover:text-orange-500 transition">
                        <i class="far fa-user text-xl"></i>
                        <div>Sign In<br><span class="text-blue-500 font-normal">My BukaBuku</span></div>
                    </a>
                @endauth
                @auth
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('shipping.tracking') }}" class="relative flex items-center gap-1 border-l pl-4 hover:text-orange-500 transition">
                            <i class="far fa-bell text-xl"></i>
                            <span class="absolute -top-1 left-3 bg-red-500 text-white text-[10px] px-1.5 rounded-full animate-pulse">3</span>
                            <span class="ml-2">Notifikasi</span>
                        </a>
                        <a href="{{ route('cart.index') }}" class="flex items-center gap-2 border-l pl-4 hover:text-orange-500 transition">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span class="bg-orange-500 text-white px-2 rounded-full">0</span>
                            <span>Keranjang</span>
                        </a>
                    @endif
                @else
                    <div class="flex items-center gap-2 border-l pl-4">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="bg-orange-500 text-white px-2 rounded-full">0</span>
                        <span>Keranjang</span>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    @auth
        @if(Auth::user()->isAdmin())
        <nav class="bg-[#FEF5E7] border-b py-2 text-xs font-bold text-[#5C3D2E]">
            <div class="container mx-auto px-4 flex gap-6 uppercase">
                <a href="#" class="hover:text-orange-500">Buku Terbaru</a>
                <a href="#" class="hover:text-orange-500">Buku Pre-Order</a>
                <a href="#" class="hover:text-orange-500">Best Seller</a>
                <a href="#" class="hover:text-orange-500">Promosi Hari Ini</a>
                <a href="#" class="hover:text-orange-500">Pojok Pengarang</a>
            </div>
        </nav>
        @endif
    @else
    <nav class="bg-[#FEF5E7] border-b py-2 text-xs font-bold text-[#5C3D2E]">
        <div class="container mx-auto px-4 flex gap-6 uppercase">
            <a href="#" class="hover:text-orange-500">Buku Terbaru</a>
            <a href="#" class="hover:text-orange-500">Buku Pre-Order</a>
            <a href="#" class="hover:text-orange-500">Best Seller</a>
            <a href="#" class="hover:text-orange-500">Promosi Hari Ini</a>
            <a href="#" class="hover:text-orange-500">Pojok Pengarang</a>
        </div>
    </nav>
    @endauth

    <main class="container mx-auto px-4 mt-6">
        <div class="flex gap-4">
            {{-- Sidebar Kategori: hanya untuk guest dan admin --}}
            @guest
            <aside class="w-64 border rounded-sm bg-white shrink-0">
                <div class="bg-gray-100 p-2 text-xs font-bold border-b">DAFTAR KATEGORI</div>
                <ul class="text-xs text-gray-600">
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Anak-Anak</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Bisnis & Manajemen</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Buku Sekolah</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Fiksi</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Kesehatan</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Komputer</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Non Fiksi</li>
                    <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Travel</li>
                    <li class="p-2 text-orange-600 font-bold hover:bg-orange-50 cursor-pointer">Kategori Lainnya</li>
                </ul>
            </aside>
            @endguest
            @auth
                @if(Auth::user()->isAdmin())
                <aside class="w-64 border rounded-sm bg-white shrink-0">
                    <div class="bg-gray-100 p-2 text-xs font-bold border-b">DAFTAR KATEGORI</div>
                    <ul class="text-xs text-gray-600">
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Anak-Anak</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Bisnis & Manajemen</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Buku Sekolah</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Fiksi</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Kesehatan</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Komputer</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Non Fiksi</li>
                        <li class="p-2 border-b hover:bg-orange-50 cursor-pointer">Travel</li>
                        <li class="p-2 text-orange-600 font-bold hover:bg-orange-50 cursor-pointer">Kategori Lainnya</li>
                    </ul>
                </aside>
                @endif
            @endauth

            <div class="flex-grow grid grid-cols-3 gap-2 h-[400px]">
                <div class="col-span-2 rounded-sm overflow-hidden relative">
                    <img src="https://via.placeholder.com/800x400/E3242B/FFFFFF?text=JELAJAH+MINYAK+BUMI" class="w-full h-full object-cover">
                    <div class="absolute bottom-4 left-4 bg-white/90 p-4 rounded shadow-lg">
                        <p class="text-xs font-bold text-gray-500">Harga Reguler</p>
                        <p class="text-xl font-bold text-orange-600">Rp 50.000</p>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="h-1/2 rounded-sm overflow-hidden">
                        <img src="https://via.placeholder.com/400x200/222222/FFFFFF?text=PROMO+1" class="w-full h-full object-cover">
                    </div>
                    <div class="h-1/2 rounded-sm overflow-hidden">
                        <img src="https://via.placeholder.com/400x200/F5A623/FFFFFF?text=PROMO+2" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <div class="border-b-2 border-blue-500 mb-6 flex items-center justify-between">
                <h2 class="bg-blue-500 text-white px-4 py-1 font-bold text-sm">Staff Picks</h2>
                <span class="text-xs text-blue-500 italic">Informasi Operasional Libur Lebaran 2026</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-6 gap-8">
                @forelse($books as $book)
                <div class="text-center group">
                    <div class="mb-3 relative inline-block">
                        <img src="https://via.placeholder.com/200x280/F3F4F6/333333?text=COVER" class="w-full h-48 object-cover shadow-md group-hover:shadow-xl transition">
                    </div>
                    <h3 class="text-xs font-bold text-gray-800 line-clamp-2 h-8 uppercase mb-1">{{ $book->title }}</h3>
                    <p class="text-[10px] text-gray-500 italic mb-2">oleh {{ $book->author }}</p>
                    <div class="text-[10px] text-gray-400 line-through">Rp {{ number_format($book->price * 1.2, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold text-red-600">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                    <button class="mt-3 bg-white border border-orange-500 text-orange-500 text-[10px] px-3 py-1 font-bold hover:bg-orange-500 hover:text-white transition">BELI SEKARANG</button>
                </div>
                @empty
                <p class="col-span-6 text-center text-gray-400 py-10">Data buku belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </main>

    <div class="fixed bottom-6 right-6 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center text-3xl shadow-2xl cursor-pointer hover:scale-110 transition">
        <i class="fab fa-whatsapp"></i>
    </div>

</body>
</html>