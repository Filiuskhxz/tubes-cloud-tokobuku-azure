<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductFrontController extends Controller
{
    public function landing()
    {
        // Get 3 newest books for the featured section
        $featuredProducts = \App\Models\Product::with('category')->latest()->take(3)->get();
        return view('ecommerce.landing', compact('featuredProducts'));
    }

    public function index(Request $request)
    {
        $query = \App\Models\Product::with('category');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->get();
        return view('ecommerce.products.index', compact('products'));
    }

    public function show($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return view('ecommerce.products.show', compact('product'));
    }
}
