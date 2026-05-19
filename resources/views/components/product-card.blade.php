@props(['product'])

<article class="bg-white rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition-shadow flex flex-col">

    {{-- Image + badges --}}
    <div class="relative aspect-square overflow-hidden bg-gray-100">
        <img
            src="{{ asset($product->image_path ?? 'images/Cover_home.jpg') }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover"
        >

        {{-- Category badge --}}
        @if ($product->category)
            <span class="absolute top-2 left-2 bg-[#1a1008] text-[#f5ede0] text-xs uppercase tracking-wider px-2 py-1 rounded">
                {{ $product->category }}
            </span>
        @endif

        {{-- Discount badge --}}
        @if ($product->hasDiscount())
            <span class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
                -{{ $product->discount_percent }}%
            </span>
        @endif
    </div>

    {{-- Body --}}
    <div class="p-3 flex flex-col flex-1">

        {{-- Name --}}
        <h3 class="font-serif text-base font-semibold text-gray-900 truncate mb-1">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#d4a050] transition-colors">
                {{ $product->name }}
            </a>
        </h3>

        {{-- Rating --}}
        @if ($product->rating)
            <div class="flex items-center gap-1 text-xs text-gray-600 mb-2">
                <span class="text-[#d4a050]">★</span>
                <span class="font-medium">{{ number_format($product->rating, 1) }}</span>
                <span class="text-gray-400">({{ $product->reviews_count }})</span>
            </div>
        @endif

        {{-- Price + Add to cart --}}
        <div class="mt-auto flex items-center justify-between gap-2">
            <div class="flex items-baseline gap-2">
                <span class="font-semibold text-gray-900">
                    ${{ number_format($product->final_price, 2) }}
                </span>
                @if ($product->hasDiscount())
                    <span class="text-xs text-gray-400 line-through">
                        ${{ number_format($product->price, 2) }}
                    </span>
                @endif
            </div>

            {{-- Footer actions --}}
            <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-100">
                {{-- Quick view button --}}
                <button type="button"
                    onclick="window.openQuickView('{{ $product->slug }}')"
                    class="flex items-center gap-1 text-gray-600 hover:text-[#d4a050] transition-colors"
                    title="Quick view">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>

                {{-- Add to cart button --}}
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1 text-gray-600 hover:text-[#d4a050] transition-colors"
                        title="Add to cart">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</article>
