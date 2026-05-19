<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validate login form data
class LoginFormRequest extends FormRequest
{
    // Determine if user is authorized to make this request
    public function authorize(): bool
    {
        return true; // Anyone can attempt to log in
    }

    // Define validation rules for login
    public function rules(): array
    {
        return [
            // Email must be valid and required
            'email' => 'required|email',
            
            // Password is required
            'password' => 'required',
        ];
    }

    // Custom error messages for validation
    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Password is required',
        ];
    }
}
