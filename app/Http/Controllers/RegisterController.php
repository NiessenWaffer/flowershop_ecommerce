<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Handle user registration
class RegisterController
{
    // Show the registration form
    public function create()
    {
        return view('register');
    }

    // Process the registration form submission
    public function store(RegisterFormRequest $request)
    {
        // Create new user with validated data
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'age' => $request->age,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            // Hash password using bcrypt (default Laravel hashing)
            'password_hash' => Hash::make($request->password),
            'password_algo' => 'bcrypt', // Store which algorithm was used
            'is_active' => true, // New users are active by default
        ]);

        // Redirect back with success message
        return redirect()->route('register.create')
            ->with('success', 'Registration successful! You can now log in.');
    }
}
