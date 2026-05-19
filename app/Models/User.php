<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// User model represents the users table in database
class User extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the model name)
    protected $table = 'users';

    // Specify which fields can be mass-assigned
    protected $fillable = [
        'first_name',
        'last_name',
        'age',
        'address',
        'phone_number',
        'email',
        'password_hash',
        'password_algo',
        'is_active',
    ];

    // Hide sensitive fields from JSON/array output
    protected $hidden = [
        'password_hash',
    ];

    // Cast boolean fields to proper types
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // The user's shopping cart
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    // The user's orders
    public function orders()
    {
        return $this->hasMany(Order::class)->latest();
    }
}
