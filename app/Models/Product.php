<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'category',
        'price',
        'discount_percent',
        'rating',
        'reviews_count',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:1',
        'discount_percent' => 'integer',
        'reviews_count' => 'integer',
        'is_featured' => 'boolean',
    ];

    // Final price after discount
    public function getFinalPriceAttribute(): float
    {
        if ($this->discount_percent) {
            return round($this->price * (1 - $this->discount_percent / 100), 2);
        }
        return (float) $this->price;
    }

    public function hasDiscount(): bool
    {
        return !empty($this->discount_percent) && $this->discount_percent > 0;
    }
}
