<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Dashboard Pelanggan
     */
    public function dashboard()
    {
        $user = Auth::user();
        // Tambahkan data seperti pesanan, favorit, dll. jika ada
        return view('customer.dashboard', compact('user'));
    }
}