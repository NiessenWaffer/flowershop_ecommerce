<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckoutController
{
    public function index()
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect()->route('login.create')
                ->with('error', 'Please log in to checkout');
        }

        $cart = Cart::with('items.product')->where('user_id', $userId)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        $total = $cart->items->sum(fn($item) => $item->product->final_price * $item->quantity);

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect()->route('login.create')
                ->with('error', 'Please log in to checkout');
        }

        $request->validate([
            'shipping_address' => 'required|string|min:10',
        ]);

        $cart = Cart::with('items.product')->where('user_id', $userId)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        $total = 0;
        $orderItems = [];

        foreach ($cart->items as $item) {
            $subtotal = $item->product->final_price * $item->quantity;
            $total += $subtotal;

            $orderItems[] = [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price_at_order' => $item->product->final_price,
                'subtotal' => $subtotal,
            ];
        }

        $order = Order::create([
            'user_id' => $userId,
            'total' => $total,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);
        }

        // Clear cart
        $cart->items()->delete();
        $cart->delete();

        return redirect()->route('checkout.success', $order->id);
    }

    public function success(Order $order)
    {
        $userId = Session::get('user_id');

        if (!$userId || $order->user_id !== $userId) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }
}
