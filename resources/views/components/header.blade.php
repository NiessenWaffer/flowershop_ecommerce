<header class="bg-white shadow-md">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-1.5 no-underline group">
            <span class="font-serif italic text-2xl font-bold text-[#d4a050] tracking-wide group-hover:text-[#e8b86a] transition-colors">
                Blossom
            </span>
            <span class="w-1.5 h-1.5 rounded-full bg-[#d4a050] mb-3"></span>
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                    Home
                </a>
                <a href="{{ route('new-arrivals.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                    New Arrivals
                </a>
                <a href="{{ route('best-sellers.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                    Bestsellers
                </a>
                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                    All Flowers
                </a>
                <a href="{{ route('products.index', ['category' => 'Sale']) }}" class="text-red-600 hover:text-red-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                    Sale
                </a>
            </div>

            @php
                $cartCount = 0;
                if (session('user_id')) {
                    $cart = \App\Models\Cart::where('user_id', session('user_id'))->first();
                    if ($cart) {
                        $cartCount = (int) $cart->items()->sum('quantity');
                    }
                }
            @endphp

            <!-- Right side: search + cart + mobile menu -->
            <div class="flex items-center gap-4">
                {{-- Search --}}
                <form action="{{ route('search.index') }}" method="GET" class="hidden md:flex items-center">
                    <input type="text" name="q" placeholder="Search..." class="border border-gray-300 rounded-l px-3 py-1.5 text-sm w-40 focus:outline-none focus:border-[#d4a050]">
                    <button type="submit" class="bg-gray-100 border border-l-0 border-gray-300 rounded-r px-2 py-1.5 hover:bg-gray-200">
                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>

                {{-- Cart icon --}}
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-[#d4a050] transition-colors p-1" aria-label="Cart">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -top-0 -right-0 bg-[#d4a050] text-[#1a1008] text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- Mobile menu button (hidden on desktop) -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-gray-900 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>
