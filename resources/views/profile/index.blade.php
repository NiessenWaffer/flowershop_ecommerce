<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>My Profile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <h1 class="font-serif text-3xl font-bold text-gray-900 mb-6">My Profile</h1>

        {{-- User Info --}}
        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
            <h2 class="font-semibold text-gray-900 mb-4">Account Information</h2>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Name:</span>
                    <span class="text-gray-900 ml-2">{{ $user->first_name }} {{ $user->last_name }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Email:</span>
                    <span class="text-gray-900 ml-2">{{ $user->email }}</span>
                </div>
            </div>
        </div>

        {{-- Order History --}}
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="font-semibold text-gray-900 mb-4">Order History</h2>

            @if ($user->orders->count())
                <div class="divide-y">
                    @foreach ($user->orders as $order)
                        <div class="py-4 flex items-center justify-between">
                            <div>
                                <div class="font-medium text-gray-900">Order #{{ $order->id }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y') }} •
                                    <span class="{{ $order->status_badge }} px-2 py-0.5 rounded text-xs uppercase">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-900 mt-1">
                                    Total: ${{ number_format($order->total, 2) }}
                                </div>
                            </div>
                            <a href="{{ route('profile.orders.show', $order) }}"
                                class="text-sm text-[#d4a050] hover:underline">
                                View Details
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">No orders yet.</p>
            @endif
        </div>

    </main>

    <x-footer />
</body>
</html>
