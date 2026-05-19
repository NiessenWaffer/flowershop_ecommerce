<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Search: {{ $query }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-2">Search Results</h1>
        <p class="text-gray-600 mb-6">Showing results for "{{ $query }}"</p>

        @if ($products->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            {{ $products->links() }}
        @else
            <div class="bg-white border border-gray-200 rounded-lg p-10 text-center text-gray-500">
                No products found for "{{ $query }}".
                <a href="{{ route('products.index') }}" class="text-[#d4a050] hover:underline ml-1">Browse all products</a>
            </div>
        @endif

    </main>

    <x-footer />
</body>
</html>
