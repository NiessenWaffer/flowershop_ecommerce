<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
    <title>Contact Us - Blossom</title>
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
                        Get in Touch
                    </span>
                    <h1 class="font-serif text-4xl md:text-6xl font-bold mb-4">Contact Us</h1>
                    <p class="text-lg md:text-xl text-[rgba(245,237,224,0.8)] mb-6">
                        Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
                    </p>
                </div>
            </div>
        </section>

        {{-- Contact Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-2 gap-12">
                {{-- Contact Form --}}
                <div class="bg-white border border-gray-200 rounded-lg p-8">
                    <h2 class="font-serif text-2xl font-bold text-gray-900 mb-6">Send us a message</h2>
                    
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#d4a050] focus:ring-1 focus:ring-[#d4a050]"
                                placeholder="Your name"
                                required
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#d4a050] focus:ring-1 focus:ring-[#d4a050]"
                                placeholder="your@email.com"
                                required
                            >
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                rows="5"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#d4a050] focus:ring-1 focus:ring-[#d4a050] resize-none"
                                placeholder="How can we help you?"
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button 
                            type="submit" 
                            class="w-full bg-[#d4a050] text-[#1a1008] font-medium py-3 rounded-lg hover:bg-[#e8b86a] transition-colors"
                        >
                            Send Message
                        </button>
                    </form>
                </div>

                {{-- Contact Info --}}
                <div>
                    <h2 class="font-serif text-2xl font-bold text-gray-900 mb-6">Contact Information</h2>
                    
                    <div class="space-y-6">
                        {{-- Email --}}
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#d4a050] bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#d4a050]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                                <p class="text-gray-600">hello@blossom.com</p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#d4a050] bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#d4a050]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Phone</h3>
                                <p class="text-gray-600">+1 (555) 123-4567</p>
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#d4a050] bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#d4a050]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Address</h3>
                                <p class="text-gray-600">123 Flower Street<br>Garden City, GC 12345</p>
                            </div>
                        </div>

                        {{-- Business Hours --}}
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-[#d4a050] bg-opacity-10 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#d4a050]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Business Hours</h3>
                                <p class="text-gray-600">Mon - Fri: 9:00 AM - 6:00 PM<br>Sat - Sun: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-footer />
</body>
</html>
