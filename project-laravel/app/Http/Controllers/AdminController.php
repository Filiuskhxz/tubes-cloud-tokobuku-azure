<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $safeCount = function (string $table, ?callable $queryCallback = null) {
            try {
                if (!\Illuminate\Support\Facades\Schema::hasTable($table)) {
                    return 0;
                }

                $query = \Illuminate\Support\Facades\DB::table($table);

                if ($queryCallback) {
                    $queryCallback($query);
                }

                return $query->count();
            } catch (\Throwable $e) {
                return 0;
            }
        };

        $safeSum = function (string $table, string $column, ?callable $queryCallback = null) {
            try {
                if (
                    !\Illuminate\Support\Facades\Schema::hasTable($table) ||
                    !\Illuminate\Support\Facades\Schema::hasColumn($table, $column)
                ) {
                    return 0;
                }

                $query = \Illuminate\Support\Facades\DB::table($table);

                if ($queryCallback) {
                    $queryCallback($query);
                }

                return (int) $query->sum($column);
            } catch (\Throwable $e) {
                return 0;
            }
        };

        $productsTable = \Illuminate\Support\Facades\Schema::hasTable('ecommerce_products')
            ? 'ecommerce_products'
            : 'products';

        $ordersTable = \Illuminate\Support\Facades\Schema::hasTable('orders')
            ? 'orders'
            : null;

        $stats = [
            'total_products' => $safeCount($productsTable),
            'total_customers' => $safeCount('users', function ($query) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
                    $query->where('role', 'user');
                }
            }),
            'monthly_sales' => $ordersTable
                ? $safeSum($ordersTable, 'total_amount', function ($query) use ($ordersTable) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn($ordersTable, 'created_at')) {
                        $query->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year);
                    }
                })
                : 0,
            'total_orders' => $ordersTable ? $safeCount($ordersTable) : 0,
            'pending_orders' => $ordersTable
                ? $safeCount($ordersTable, function ($query) use ($ordersTable) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn($ordersTable, 'status')) {
                        $query->where('status', 'pending');
                    }
                })
                : 0,
        ];

        $recentOrders = collect();

        try {
            if ($ordersTable && \Illuminate\Support\Facades\Schema::hasTable($ordersTable)) {
                $recentOrders = \Illuminate\Support\Facades\DB::table($ordersTable)
                    ->latest('created_at')
                    ->limit(5)
                    ->get();
            }
        } catch (\Throwable $e) {
            $recentOrders = collect();
        }

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    /**
     * Manajemen Inventori - Daftar Buku
     */
    public function inventoryIndex()
    {
        $books = Book::all();
        return view('admin.inventory.index', compact('books'));
    }

    /**
     * Form Tambah Buku
     */
    public function inventoryCreate()
    {
        return view('admin.inventory.create');
    }

    /**
     * Simpan Buku Baru
     */
    public function inventoryStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Book::create($request->all());
        return redirect()->route('admin.inventory.index')->with('success', 'Buku berhasil ditambahkan');
    }

    /**
     * Form Edit Buku
     */
    public function inventoryEdit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.inventory.edit', compact('book'));
    }

    /**
     * Update Buku
     */
    public function inventoryUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all());
        return redirect()->route('admin.inventory.index')->with('success', 'Buku berhasil diupdate');
    }

    /**
     * Hapus Buku
     */
    public function inventoryDestroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('admin.inventory.index')->with('success', 'Buku berhasil dihapus');
    }

    /**
     * Manajemen Pelanggan - Daftar User
     */
    public function customersIndex()
    {
        $users = User::all();
        return view('admin.customers.index', compact('users'));
    }

    /**
     * Form Tambah Pelanggan
     */
    public function customersCreate()
    {
        return view('admin.customers.create');
    }

    /**
     * Simpan Pelanggan Baru
     */
    public function customersStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    /**
     * Form Edit Pelanggan
     */
    public function customersEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.customers.edit', compact('user'));
    }

    /**
     * Update Pelanggan
     */
    public function customersUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email']));
        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan berhasil diupdate');
    }

    /**
     * Hapus Pelanggan
     */
    public function customersDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan berhasil dihapus');
    }
}