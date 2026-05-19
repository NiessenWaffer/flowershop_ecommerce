<footer class="bg-[#1a1008] text-[#f5ede0] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">

            {{-- Brand --}}
            <div class="col-span-2 md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-1.5 no-underline group mb-4">
                    <span class="font-serif italic text-2xl font-bold text-[#d4a050] tracking-wide group-hover:text-[#e8b86a] transition-colors">
                        Blossom
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#d4a050]"></span>
                </a>
                <p class="text-sm text-[rgba(245,237,224,0.6)] mb-4">
                    Curated flowers and electronics for those who know exactly what they want.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="text-[#d4a050] hover:text-[#e8b86a] transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-[#d4a050] hover:text-[#e8b86a] transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="font-serif font-semibold text-[#d4a050] mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Home</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Products</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Cart</a></li>
                    <li><a href="{{ route('contact.index') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">About Us</a></li>
                </ul>
            </div>

            {{-- Categories --}}
            <div>
                <h3 class="font-serif font-semibold text-[#d4a050] mb-4">Categories</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('new-arrivals.index') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">New Arrivals</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'Bestseller']) }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Bestsellers</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'Sale']) }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Sale</a></li>
                    <li><a href="#" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Women</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="font-serif font-semibold text-[#d4a050] mb-4">Contact</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('contact.index') }}" class="text-[rgba(245,237,224,0.6)] hover:text-[#f5ede0] transition-colors">Contact Us</a></li>
                    <li class="text-[rgba(245,237,224,0.6)]">
                        <span class="text-[#d4a050]">Email:</span> hello@blossom.com
                    </li>
                    <li class="text-[rgba(245,237,224,0.6)]">
                        <span class="text-[#d4a050]">Phone:</span> +1 (555) 123-4567
                    </li>
                    <li class="text-[rgba(245,237,224,0.6)]">
                        <span class="text-[#d4a050]">Address:</span> 123 Flower St, Garden City
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-[rgba(245,237,224,0.1)] pt-8 text-center text-sm text-[rgba(245,237,224,0.4)]">
            <p>&copy; {{ date('Y') }} Blossom. All rights reserved.</p>
            <p class="mt-2">Developed by <span class="text-[#d4a050]">Ronie Pactol</span></p>
        </div>
    </div>
</footer>
