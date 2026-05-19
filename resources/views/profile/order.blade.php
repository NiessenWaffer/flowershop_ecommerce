<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Order #{{ $order->id }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Back Link --}}
        <a href="{{ route('profile.index') }}" class="text-sm text-gray-600 hover:text-[#d4a050] mb-6 inline-block">
            ← Back to Profile
        </a>

        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">Order #{{ $order->id }}</h1>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Order Info --}}
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Order Details</h2>
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="text-gray-500">Status:</span>
                        <span class="{{ $order->status_badge }} px-2 py-0.5 rounded text-xs uppercase ml-2">
                            {{ $order->status }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-500">Date:</span>
                        <span class="text-gray-900 ml-2">{{ $order->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Total:</span>
                        <span class="text-gray-900 font-semibold ml-2">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Shipping Address</h3>
                    <p class="text-sm text-gray-600">{{ $order->shipping_address }}</p>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Items</h2>
                <div class="divide-y">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center gap-4">
                            <img
                                src="{{ $item->product->image_path ?? asset('images/Cover_home.jpg') }}"
                                alt="{{ $item->product->name }}"
                                class="w-16 h-16 object-cover rounded"
                            >
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $item->product->name }}</div>
                                <div class="text-sm text-gray-500">
                                    ${{ number_format($item->price_at_order, 2) }} × {{ $item->quantity }}
                                </div>
                            </div>
                            <div class="font-semibold text-gray-900">
                                ${{ number_format($item->subtotal, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </main>

    <x-footer />
</body>
</html>
