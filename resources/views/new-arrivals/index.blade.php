<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>New Arrivals</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <x-header />
    <x-toast />

    <main>
        {{-- Hero Banner with Countdown --}}
        <section class="bg-[#1a1008] text-[#f5ede0] py-16 md:py-24 relative overflow-hidden">
            {{-- Decorative glow --}}
            <div class="absolute top-0 right-0 w-96 h-96 bg-[#d4a050] opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-2xl">
                    <span class="inline-block bg-[#d4a050] text-[#1a1008] text-xs font-bold uppercase tracking-wider px-3 py-1 rounded mb-4">
                        ✨ Just In
                    </span>
                    <h1 class="font-serif text-4xl md:text-6xl font-bold mb-4">New Arrivals</h1>
                    <p class="text-lg md:text-xl text-[rgba(245,237,224,0.8)] mb-6">
                        Discover our freshest blooms, hand-picked for the season ahead.
                    </p>

                    {{-- Countdown Timer --}}
                    <div class="flex items-center gap-4 mb-6">
                        <span class="text-sm text-[rgba(245,237,224,0.6)]">Ends in:</span>
                        <div id="countdown" class="flex gap-3 text-2xl md:text-3xl font-bold" data-target="{{ $targetDate->format('Y-m-d H:i:s') }}">
                            <span class="bg-[rgba(212,160,80,0.2)] px-3 py-1 rounded">
                                <span id="days">00</span>d
                            </span>
                            <span class="bg-[rgba(212,160,80,0.2)] px-3 py-1 rounded">
                                <span id="hours">00</span>h
                            </span>
                            <span class="bg-[rgba(212,160,80,0.2)] px-3 py-1 rounded">
                                <span id="minutes">00</span>m
                            </span>
                            <span class="bg-[rgba(212,160,80,0.2)] px-3 py-1 rounded">
                                <span id="seconds">00</span>s
                            </span>
                        </div>
                    </div>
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
                    No new arrivals at the moment. Check back soon!
                </div>
            @endif
        </section>
    </main>

    <x-quick-view-modal />
    <x-footer />

    <script>
        // Countdown Timer
        const countdown = document.getElementById('countdown');
        if (countdown) {
            const targetDate = new Date(countdown.dataset.target).getTime();

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = targetDate - now;

                if (distance < 0) {
                    document.getElementById('days').textContent = '00';
                    document.getElementById('hours').textContent = '00';
                    document.getElementById('minutes').textContent = '00';
                    document.getElementById('seconds').textContent = '00';
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById('days').textContent = String(days).padStart(2, '0');
                document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
    </script>
</body>
</html>
