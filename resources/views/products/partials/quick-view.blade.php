<div class="grid md:grid-cols-2 gap-6">
    {{-- Image --}}
    <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
        <img
            src="{{ $product->image_path ?? asset('images/Cover_home.jpg') }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover"
        >
    </div>

    {{-- Details --}}
    <div>
        @if ($product->category)
            <span class="inline-block bg-[#1a1008] text-[#f5ede0] text-xs uppercase tracking-wider px-2 py-1 rounded mb-3">
                {{ $product->category }}
            </span>
        @endif

        <h2 class="font-serif text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>

        {{-- Rating --}}
        @if ($product->rating)
            <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                <span class="text-[#d4a050]">★</span>
                <span class="font-medium">{{ number_format($product->rating, 1) }}</span>
                <span class="text-gray-400">({{ $product->reviews_count }} reviews)</span>
            </div>
        @endif

        {{-- Price --}}
        <div class="flex items-baseline gap-3 mb-4">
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
        <p class="text-gray-600 mb-6 text-sm">{{ $product->description }}</p>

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
