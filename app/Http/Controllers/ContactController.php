<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController
{
    public function index()
    {
        return view('contact.index');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // In a real application, you would send an email or save to database here
        // For now, just return with success message
        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
