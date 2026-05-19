<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Your Cart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">Your Cart</h1>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 border border-green-200 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                Your cart is empty.
                <a href="{{ route('home') }}" class="text-[#d4a050] hover:underline ml-1">Browse products</a>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-lg divide-y">
                @php $total = 0; @endphp
                @foreach ($items as $item)
                    @php $line = $item->product->final_price * $item->quantity; $total += $line; @endphp
                    <div class="flex items-center gap-4 p-4">
                        <img
                            src="{{ asset($item->product->image_path ?? 'images/Cover_home.jpg') }}"
                            alt="{{ $item->product->name }}"
                            class="w-16 h-16 object-cover rounded"
                        >
                        <div class="flex-1 min-w-0">
                            <div class="font-serif font-semibold text-gray-900 truncate">{{ $item->product->name }}</div>
                            <div class="text-sm text-gray-500">
                                ${{ number_format($item->product->final_price, 2) }} × {{ $item->quantity }}
                            </div>
                        </div>
                        <div class="font-semibold text-gray-900 w-20 text-right">
                            ${{ number_format($line, 2) }}
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-600 p-1" aria-label="Remove">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach

                <div class="flex justify-between items-center p-4 bg-gray-50">
                    <span class="font-medium text-gray-700">Total</span>
                    <span class="font-serif text-xl font-bold text-gray-900">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        @endif
    </main>

    <x-footer />
</body>
</html>
