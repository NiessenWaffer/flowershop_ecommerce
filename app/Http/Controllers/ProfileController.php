<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Session;

class ProfileController
{
    public function index()
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect()->route('login.create')
                ->with('error', 'Please log in to view your profile');
        }

        $user = \App\Models\User::with('orders.items.product')->find($userId);

        return view('profile.index', compact('user'));
    }

    public function showOrder(Order $order)
    {
        $userId = Session::get('user_id');

        if (!$userId || $order->user_id !== $userId) {
            abort(403);
        }

        $order->load('items.product');

        return view('profile.order', compact('order'));
    }
}
