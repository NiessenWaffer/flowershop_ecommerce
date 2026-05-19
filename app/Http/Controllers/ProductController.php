<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController
{
    // List all products with filters
    public function index(Request $request)
    {
        $query = Product::query();

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search filter
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        $categories = Product::select('category')->distinct()->pluck('category')->filter()->values();

        return view('products.index', compact('products', 'categories'));
    }

    // Show single product detail
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        // Related products (same category, excluding current)
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    // Quick view modal content (partial, no layout)
    public function quickView($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('products.partials.quick-view', compact('product'));
    }
}
