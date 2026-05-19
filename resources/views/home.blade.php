<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />
    <x-toast />

    <main>
        {{-- Hero Section --}}
        <section class="relative w-full min-h-[480px] overflow-hidden bg-[#1a1008] flex items-center rounded-lg">

            {{-- Background Image --}}
            <img
                src="{{ asset('images/Cover_home.jpg') }}"
                alt="Cover"
                class="absolute inset-0 w-full h-full object-cover opacity-40"
            >

            {{-- Decorative Elements --}}
            {{-- Radial glow - top right --}}
            <div
                class="absolute -top-24 -right-24 w-[520px] h-[520px] rounded-full"
                style="background: radial-gradient(circle, rgba(212,164,80,0.12) 0%, transparent 70%)"
            ></div>

            {{-- Radial glow - bottom left --}}
            <div
                class="absolute -bottom-20 left-[10%] w-[300px] h-[300px] rounded-full"
                style="background: radial-gradient(circle, rgba(180,120,60,0.08) 0%, transparent 70%)"
            ></div>

            {{-- Decorative vertical line --}}
            <div
                class="absolute top-0 right-[220px] w-px h-full z-10"
                style="background: linear-gradient(to bottom, transparent, rgba(212,164,80,0.15) 30%, rgba(212,164,80,0.15) 70%, transparent)"
            ></div>

            {{-- Main Content --}}
            <div class="relative z-20 px-12 py-16 max-w-xl">

                {{-- Live Badge --}}
                <div class="inline-flex items-center gap-2 border border-[rgba(212,164,80,0.4)] text-[rgba(212,164,80,0.8)] text-xs tracking-widest uppercase px-3 py-1 mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#d4a050] animate-pulse"></span>
                    New collection 2026
                </div>

                {{-- Eyebrow Text --}}
                <div class="flex items-center gap-3 text-[#d4a050] text-large tracking-[0.2em] uppercase font-medium mb-4">
                    <span class="w-6 h-px bg-[#d4a050]"></span>
                    Fashion & Electronics
                </div>

                {{-- Headline --}}
                <h1 class="font-serif text-5xl font-bold leading-tight text-[#f5ede0] mb-4">
                    Where style<br>
                    meets <em class="italic text-[#d4a050]">Blossom</em>
                </h1>

                {{-- Description --}}
                <p class="text-[rgba(245,237,224,0.6)] text-base font-light leading-relaxed mb-8 max-w-sm">
                    Curated pieces for those who know exactly what they want. Fashion and electronics, refined.
                </p>

                {{-- Call to Action Buttons --}}
                <div class="flex items-center gap-6 flex-wrap">
                    {{-- Primary CTA --}}
                    <a
                        href="{{ route('products.index') }}"
                        class="bg-[#d4a050] text-[#1a1008] text-sm font-medium tracking-wide px-7 py-3 hover:bg-[#e8b86a] transition-colors"
                    >
                        Shop now
                    </a>

                    {{-- Secondary CTA --}}
                    <a
                        href="{{ route('new-arrivals.index') }}"
                        class="flex items-center gap-2 text-sm text-[rgba(245,237,224,0.6)] border-b border-[rgba(245,237,224,0.2)] pb-0.5 hover:text-[#f5ede0] transition-colors"
                    >
                        Explore collection
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Stats Section --}}
            <div class="absolute right-12 bottom-10 z-20 flex gap-8">
                {{-- Rating Stat --}}
                <div class="text-right">
                    <div class="font-serif text-3xl text-[#f5ede0]">4.9★</div>
                    <div class="text-xs tracking-widest uppercase text-[rgba(245,237,224,0.4)] mt-1">Rating</div>
                </div>

                {{-- Customers Stat --}}
                <div class="text-right">
                    <div class="font-serif text-3xl text-[#f5ede0]">12k+</div>
                    <div class="text-xs tracking-widest uppercase text-[rgba(245,237,224,0.4)] mt-1">Customers</div>
                </div>
            </div>

        </section>

        {{-- Featured Products Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Section Header --}}
            <div class="flex items-end justify-between mb-6">
                <div>
                    <div class="flex items-center gap-2 text-[#d4a050] text-xs tracking-[0.2em] uppercase font-medium mb-2">
                        <span class="w-6 h-px bg-[#d4a050]"></span>
                        Featured
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-gray-900">Our Bouquets</h2>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-50 text-green-700 border border-green-200 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-50 text-red-700 border border-red-200 rounded text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Products Grid --}}
            @if (isset($featuredProducts) && $featuredProducts->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                    No products available yet.
                </div>
            @endif
        </section>

        {{-- New Arrivals Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Section Header --}}
            <div class="flex items-end justify-between mb-6">
                <div>
                    <div class="flex items-center gap-2 text-[#d4a050] text-xs tracking-[0.2em] uppercase font-medium mb-2">
                        <span class="w-6 h-px bg-[#d4a050]"></span>
                        ✨ Just In
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-gray-900">New Arrivals</h2>
                </div>
                <a href="{{ route('new-arrivals.index') }}" class="text-sm text-gray-600 hover:text-[#d4a050] transition-colors">
                    View all →
                </a>
            </div>

            {{-- New Arrivals Grid --}}
            @if (isset($newArrivals) && $newArrivals->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($newArrivals as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Best Sellers Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Section Header --}}
            <div class="flex items-end justify-between mb-6">
                <div>
                    <div class="flex items-center gap-2 text-[#d4a050] text-xs tracking-[0.2em] uppercase font-medium mb-2">
                        <span class="w-6 h-px bg-[#d4a050]"></span>
                        ⭐ Top Rated
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-gray-900">Best Sellers</h2>
                </div>
                <a href="{{ route('best-sellers.index') }}" class="text-sm text-gray-600 hover:text-[#d4a050] transition-colors">
                    View all →
                </a>
            </div>

            {{-- Best Sellers Grid --}}
            @if (isset($bestSellers) && $bestSellers->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($bestSellers as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <x-quick-view-modal />
    <x-footer />
</body>
</html>
