<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validate registration form data
class RegisterFormRequest extends FormRequest
{
    // Determine if user is authorized to make this request
    public function authorize(): bool
    {
        return true; // Anyone can register
    }

    // Define validation rules for registration
    public function rules(): array
    {
        return [
            // Personal information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'address' => 'nullable|string|max:500',
            'phone_number' => 'nullable|string|max:20',

            // Email must be valid, unique in users table, and required
            'email' => 'required|email|max:320|unique:users,email',

            // Password must be at least 8 characters and match confirmation
            'password' => 'required|min:8|confirmed',
        ];
    }

    // Custom error messages for validation
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required',
            'last_name.required' => 'Last name is required',
            'age.integer' => 'Age must be a number',
            'age.min' => 'Age cannot be negative',
            'age.max' => 'Age cannot exceed 150',
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email is already registered',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Passwords do not match',
        ];
    }
}
