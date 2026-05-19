<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

// Handle user login and logout
class LoginController
{
    // Show the login form
    public function create()
    {
        return view('login');
    }

    // Process the login form submission
    public function store(LoginFormRequest $request)
    {
        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return redirect()->route('login.create')
                ->with('error', 'Invalid email or password');
        }

        // Check if user is active
        if (!$user->is_active) {
            return redirect()->route('login.create')
                ->with('error', 'Account is inactive');
        }

        // Store user in session
        Session::put('user_id', $user->id);
        Session::put('user_email', $user->email);
        Session::put('user_name', $user->first_name . ' ' . $user->last_name);

        // Redirect to home with success message
        return redirect()->route('home')
            ->with('success', 'Welcome back, ' . $user->first_name . '!');
    }

    // Handle logout
    public function destroy()
    {
        // Clear user from session
        Session::forget(['user_id', 'user_email', 'user_name']);
        Session::flush();

        // Redirect to login with success message
        return redirect()->route('login.create')
            ->with('success', 'You have been logged out');
    }
}
