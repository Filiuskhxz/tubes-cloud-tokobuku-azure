<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Menampilkan halaman utama toko (Storefront)
     */
    public function index()
    {
        // Ambil semua buku dari database
        $books = Book::all();

        // Kirim data buku ke view 'storefront.blade.php'
        return view('storefront', compact('books'));
    }

    /**
     * Menampilkan detail satu buku (Opsional, buat nanti kalau diklik)
     */
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('book-detail', compact('book'));
    }
}