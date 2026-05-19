<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController
{
    public function index(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return redirect()->route('products.index');
        }

        $products = Product::where('name', 'like', '%' . $query . '%')
            ->latest()
            ->paginate(12);

        return view('search.index', compact('products', 'query'));
    }
}
