@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Manajemen Inventori</h1>

    <a href="{{ route('admin.inventory.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Tambah Buku</a>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="p-3 border">Judul</th>
                    <th class="p-3 border">Penulis</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Stok</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border font-semibold">{{ $book->title }}</td>
                    <td class="p-3 border">{{ $book->author }}</td>
                    <td class="p-3 border text-red-600 font-bold">Rp {{ number_format($book->price) }}</td>
                    <td class="p-3 border">{{ $book->stock }}</td>
                    <td class="p-3 border text-sm">
                        <a href="{{ route('admin.inventory.edit', $book->id) }}" class="text-blue-500 mr-2">Edit</a>
                        <form action="{{ route('admin.inventory.destroy', $book->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-10 text-center text-gray-500 italic">
                        Belum ada buku di inventori.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection