<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController
{
    // Show the current user's cart
    public function index()
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect()->route('login.create')
                ->with('error', 'Please log in to view your cart');
        }

        $cart = Cart::with('items.product')->where('user_id', $userId)->first();
        $items = $cart ? $cart->items : collect();

        return view('cart.index', compact('items'));
    }

    // Add a product to the user's cart
    public function add(Request $request, Product $product)
    {
        if (!session('user_id')) {
            return redirect()->route('login.create')->with('error', 'Please login to add items to cart.');
        }

        $cart = Cart::firstOrCreate(['user_id' => session('user_id')]);

        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $existingItem->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->final_price,
            ]);
        }

        return redirect()->back()->with('success', "{$product->name} added to cart!");
    }

    // Remove an item from the cart
    public function remove(CartItem $item)
    {
        $userId = Session::get('user_id');

        if (!$userId || $item->cart->user_id !== $userId) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed');
    }
}
