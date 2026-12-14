<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::with('category')->get();
        return view('admin.ecommerce-products.index', compact('products'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.ecommerce-products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'genre'       => 'nullable|string|max:100',
            'image_file'  => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image_file');

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $data['image'] = $path;
        }

        \App\Models\Product::create($data);

        return redirect()->route('admin.ecommerce-products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product    = \App\Models\Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('admin.ecommerce-products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'genre'       => 'nullable|string|max:100',
            'image_file'  => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image_file');

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.ecommerce-products.index')->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Tambah atau kurangi stok produk langsung dari halaman index.
     */
    public function adjustStock(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $request->validate([
            'action' => 'required|in:add,subtract',
            'amount' => 'required|integer|min:1',
        ]);

        if ($request->action === 'add') {
            $product->increment('stock', $request->amount);
        } else {
            $newStock = $product->stock - $request->amount;
            $product->update(['stock' => max(0, $newStock)]);
        }

        return redirect()->route('admin.ecommerce-products.index')
            ->with('success', "Stok \"{$product->name}\" berhasil diperbarui menjadi {$product->stock}.");
    }

    public function destroy($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.ecommerce-products.index')->with('success', 'Produk berhasil dihapus');
    }
}
