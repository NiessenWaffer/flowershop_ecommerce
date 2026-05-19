<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Velvet Rose Bouquet',
                'category' => 'Bestseller',
                'price' => 49.99,
                'discount_percent' => 20,
                'rating' => 4.8,
                'reviews_count' => 124,
            ],
            [
                'name' => 'Sunflower Sunshine',
                'category' => 'New',
                'price' => 29.50,
                'discount_percent' => null,
                'rating' => 4.6,
                'reviews_count' => 58,
            ],
            [
                'name' => 'White Lily Elegance',
                'category' => 'Bestseller',
                'price' => 65.00,
                'discount_percent' => 15,
                'rating' => 4.9,
                'reviews_count' => 212,
            ],
            [
                'name' => 'Tulip Garden Mix',
                'category' => 'New',
                'price' => 34.00,
                'discount_percent' => null,
                'rating' => 4.5,
                'reviews_count' => 41,
            ],
            [
                'name' => 'Orchid Royale',
                'category' => null,
                'price' => 89.00,
                'discount_percent' => 10,
                'rating' => 4.7,
                'reviews_count' => 87,
            ],
            [
                'name' => 'Peony Whisper',
                'category' => 'Bestseller',
                'price' => 55.00,
                'discount_percent' => 20,
                'rating' => 4.7,
                'reviews_count' => 198,
            ],
            [
                'name' => 'Daisy Meadow',
                'category' => 'Bestseller',
                'price' => 32.00,
                'discount_percent' => null,
                'rating' => 4.6,
                'reviews_count' => 145,
            ],
            [
                'name' => 'Lavender Dream',
                'category' => 'New',
                'price' => 39.99,
                'discount_percent' => 25,
                'rating' => 4.6,
                'reviews_count' => 72,
            ],
            [
                'name' => 'Cherry Blossom',
                'category' => 'New',
                'price' => 45.00,
                'discount_percent' => null,
                'rating' => 4.7,
                'reviews_count' => 89,
            ],
            [
                'name' => 'Hydrangea Dreams',
                'category' => 'New',
                'price' => 52.00,
                'discount_percent' => 10,
                'rating' => 4.8,
                'reviews_count' => 156,
            ],
            [
                'name' => 'Gardenia Bliss',
                'category' => 'New',
                'price' => 38.50,
                'discount_percent' => null,
                'rating' => 4.5,
                'reviews_count' => 67,
            ],
        ];

        $imageUrls = [
            'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=800&q=80', // Velvet Rose Bouquet
            'https://images.unsplash.com/photo-1597848212624-a19eb35e2651?w=800&q=80', // Sunflower Sunshine
            'https://images.unsplash.com/photo-1596436889106-be35e843f974?w=800&q=80', // White Lily Elegance
            'https://images.unsplash.com/photo-1520763185298-1b434c919102?w=800&q=80', // Tulip Garden Mix
            'https://images.unsplash.com/photo-1566873535350-a3f5d4a804b7?w=800&q=80', // Orchid Royale
            'https://images.unsplash.com/photo-1599733589049-9f5b0b0b0b0b?w=800&q=80', // Peony Whisper
            'https://images.unsplash.com/photo-1490750967868-88aa4486c946?w=800&q=80', // Daisy Meadow
            'https://images.unsplash.com/photo-1563241527-300d99a2c8b6?w=800&q=80', // Lavender Dream
            'https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=800&q=80', // Cherry Blossom
            'https://images.unsplash.com/photo-1468327768560-75b778cbb551?w=800&q=80', // Hydrangea Dreams
            'https://images.unsplash.com/photo-1455659817273-f96807779a8a?w=800&q=80', // Gardenia Bliss
        ];

        foreach ($products as $index => $data) {
            Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'description' => 'A beautifully curated selection, hand-picked for any occasion.',
                    'image_path' => $imageUrls[$index] ?? 'images/Cover_home.jpg',
                    'category' => $data['category'],
                    'price' => $data['price'],
                    'discount_percent' => $data['discount_percent'],
                    'rating' => $data['rating'],
                    'reviews_count' => $data['reviews_count'],
                    'is_featured' => true,
                ]
            );
        }
    }
}
