<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Best Sellers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />
    <x-toast />

    <main>
        {{-- Hero Banner --}}
        <section class="bg-[#1a1008] text-[#f5ede0] py-16 md:py-24 relative overflow-hidden">
            {{-- Decorative glow --}}
            <div class="absolute top-0 right-0 w-96 h-96 bg-[#d4a050] opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-2xl">
                    <span class="inline-block bg-[#d4a050] text-[#1a1008] text-xs font-bold uppercase tracking-wider px-3 py-1 rounded mb-4">
                        ⭐ Top Rated
                    </span>
                    <h1 class="font-serif text-4xl md:text-6xl font-bold mb-4">Best Sellers</h1>
                    <p class="text-lg md:text-xl text-[rgba(245,237,224,0.8)] mb-6">
                        Our most loved bouquets, hand-picked by customers like you.
                    </p>
                </div>
            </div>
        </section>

        {{-- Products Grid --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            @if ($products->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                {{ $products->links() }}
            @else
                <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                    No best sellers available at the moment.
                </div>
            @endif
        </section>
    </main>

    <x-quick-view-modal />
    <x-footer />
</body>
</html>
