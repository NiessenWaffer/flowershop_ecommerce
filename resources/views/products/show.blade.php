<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>{{ $product->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />
    <x-toast />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#d4a050]">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-[#d4a050]">Products</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </nav>

        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
            <div class="grid md:grid-cols-2 gap-8">
                {{-- Product Image --}}
                <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
                    <img
                        src="{{ $product->image_path ?? asset('images/Cover_home.jpg') }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-cover"
                    >
                </div>

                {{-- Product Details --}}
                <div>
                    @if ($product->category)
                        <span class="inline-block bg-[#1a1008] text-[#f5ede0] text-xs uppercase tracking-wider px-2 py-1 rounded mb-3">
                            {{ $product->category }}
                        </span>
                    @endif

                    <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>

                    {{-- Rating --}}
                    @if ($product->rating)
                        <div class="flex items-center gap-2 text-sm text-gray-600 mb-4">
                            <span class="text-[#d4a050]">★</span>
                            <span class="font-medium">{{ number_format($product->rating, 1) }}</span>
                            <span class="text-gray-400">({{ $product->reviews_count }} reviews)</span>
                        </div>
                    @endif

                    {{-- Price --}}
                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="text-2xl font-bold text-gray-900">
                            ${{ number_format($product->final_price, 2) }}
                        </span>
                        @if ($product->hasDiscount())
                            <span class="text-lg text-gray-400 line-through">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">
                                -{{ $product->discount_percent }}%
                            </span>
                        @endif
                    </div>

                    {{-- Description --}}
                    <p class="text-gray-600 mb-6">{{ $product->description }}</p>

                    {{-- Add to Cart --}}
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button type="submit"
                            class="w-full bg-[#d4a050] hover:bg-[#e8b86a] text-[#1a1008] font-semibold py-3 rounded transition-colors">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($related->count())
            <h2 class="font-serif text-2xl font-bold text-gray-900 mb-4">Related Products</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($related as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif

    </main>

    <x-footer />
</body>
</html>
