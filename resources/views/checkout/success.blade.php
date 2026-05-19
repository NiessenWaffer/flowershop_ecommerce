<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Order Placed</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">

        <div class="bg-white border border-gray-200 rounded-lg p-8">
            <div class="text-[#d4a050] text-6xl mb-4">✓</div>
            <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Order Placed Successfully!</h1>
            <p class="text-gray-600 mb-6">Thank you for your purchase. Your order #{{ $order->id }} has been received.</p>

            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                <div class="text-sm text-gray-500 mb-1">Order Total</div>
                <div class="font-serif text-2xl font-bold text-gray-900">${{ number_format($order->total, 2) }}</div>
            </div>

            <div class="flex justify-center gap-4">
                <a href="{{ route('profile.index') }}"
                    class="bg-[#d4a050] hover:bg-[#e8b86a] text-[#1a1008] font-semibold px-6 py-2 rounded transition-colors">
                    View Order
                </a>
                <a href="{{ route('home') }}"
                    class="border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold px-6 py-2 rounded transition-colors">
                    Continue Shopping
                </a>
            </div>
        </div>

    </main>

    <x-footer />
</body>
</html>
