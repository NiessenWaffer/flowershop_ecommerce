<?php

namespace App\Http\Controllers;

use App\Models\Product;

class BestSellersController
{
    public function index()
    {
        $products = Product::where('category', 'Bestseller')->latest()->paginate(12);

        return view('best-sellers.index', compact('products'));
    }
}
