<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil semua data buku untuk ditampilkan di dashboard
        $books = Book::all();
        return view('admin.dashboard', compact('books'));
    }
}