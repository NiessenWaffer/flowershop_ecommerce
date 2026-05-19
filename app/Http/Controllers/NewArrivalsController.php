<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class NewArrivalsController
{
    public function index()
    {
        $products = Product::where('category', 'New')->latest()->paginate(12);

        // Countdown target: end of current month
        $targetDate = now()->endOfMonth();

        return view('new-arrivals.index', compact('products', 'targetDate'));
    }
}
