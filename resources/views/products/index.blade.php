<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>All Flowers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />
    <x-toast />

    <main>
        {{-- Hero Banner --}}
        <section class="bg-[#1a1008] text-[#f5ede0] py-16 md:py-20 relative overflow-hidden">
            {{-- Decorative glow --}}
            <div class="absolute top-0 right-0 w-96 h-96 bg-[#d4a050] opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-2xl">
                    <span class="inline-block bg-[#d4a050] text-[#1a1008] text-xs font-bold uppercase tracking-wider px-3 py-1 rounded mb-4">
                        🌸 Collection
                    </span>
                    <h1 class="font-serif text-4xl md:text-6xl font-bold mb-4">All Flowers</h1>
                    <p class="text-lg md:text-xl text-[rgba(245,237,224,0.8)] mb-6">
                        Explore our complete collection of beautiful bouquets and arrangements.
                    </p>
                </div>
            </div>
        </section>

        {{-- Products with Filters --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex gap-8">
                {{-- Sidebar Filters --}}
                <aside class="w-64 flex-shrink-0">
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <h2 class="font-semibold text-gray-900 mb-4">Filters</h2>

                        {{-- Category Filter --}}
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Category</h3>
                            @foreach ($categories as $cat)
                                <label class="flex items-center gap-2 mb-1">
                                    <input type="checkbox" name="category" value="{{ $cat }}"
                                        {{ request('category') == $cat ? 'checked' : '' }}
                                        onchange="window.location.href='?category={{ $cat }}'"
                                        class="rounded text-[#d4a050]">
                                    <span class="text-sm text-gray-600">{{ $cat }}</span>
                                </label>
                            @endforeach
                            @if (request('category'))
                                <a href="{{ request()->url() }}" class="text-sm text-[#d4a050] hover:underline">Clear</a>
                            @endif
                        </div>

                        {{-- Price Range --}}
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">Price Range</h3>
                            <form action="{{ request()->url() }}" method="GET" class="space-y-2">
                                @if (request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                <div class="flex gap-2">
                                    <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                    <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                </div>
                                <button type="submit" class="w-full bg-gray-900 text-white text-sm py-1 rounded hover:bg-gray-800">
                                    Apply
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                {{-- Products Grid --}}
                <div class="flex-1">
                    @if ($products->count())
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>
                        {{ $products->links() }}
                    @else
                        <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                            No products found.
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <x-quick-view-modal />
    <x-footer />
</body>
</html>
