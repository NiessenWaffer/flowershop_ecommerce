<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 79.98,
            'status' => 'delivered',
            'shipping_address' => '123 Flower Street, Garden City, GC 12345',
        ]);

        $products = Product::take(2)->get();

        foreach ($products as $product) {
            $quantity = 1;
            $price = $product->final_price;
            $subtotal = $price * $quantity;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_order' => $price,
                'subtotal' => $subtotal,
            ]);
        }
    }
}
