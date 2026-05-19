<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->latest()->take(8)->get();
        $newArrivals = Product::where('category', 'New')->latest()->take(4)->get();
        $bestSellers = Product::where('category', 'Bestseller')->latest()->take(4)->get();

        return view('home', compact('featuredProducts', 'newArrivals', 'bestSellers'));
    }
}
