<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Checkout</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Shipping Address --}}
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">Shipping Address</h2>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="shipping_address" required rows="4"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                            placeholder="Enter your full shipping address"></textarea>
                        @error('shipping_address')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">Order Summary</h2>
                    <div class="divide-y">
                        @foreach ($cart->items as $item)
                            <div class="py-3 flex items-center gap-3">
                                <img
                                    src="{{ $item->product->image_path ?? asset('images/Cover_home.jpg') }}"
                                    alt="{{ $item->product->name }}"
                                    class="w-12 h-12 object-cover rounded"
                                >
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        ${{ number_format($item->product->final_price, 2) }} × {{ $item->quantity }}
                                    </div>
                                </div>
                                <div class="text-sm font-semibold text-gray-900">
                                    ${{ number_format($item->product->final_price * $item->quantity, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Total</span>
                        <span class="font-serif text-2xl font-bold text-gray-900">${{ number_format($total, 2) }}</span>
                    </div>

                    <button type="submit"
                        class="w-full mt-4 bg-[#d4a050] hover:bg-[#e8b86a] text-[#1a1008] font-semibold py-3 rounded transition-colors">
                        Place Order
                    </button>
                </div>
            </div>
        </form>

    </main>

    <x-footer />
</body>
</html>
