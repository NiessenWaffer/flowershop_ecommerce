<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 10px; background-color: #f5f5f5; font-size: 14px;">
    
    <!-- Main container for the login form -->
    <div style="max-width: 350px; margin: 20px auto; background: white; padding: 15px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        
        <!-- Page title -->
        <h1 style="text-align: center; color: #333; margin-bottom: 15px; font-size: 18px;">Login</h1>
        
        <!-- Error message (if login failed) -->
        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 6px; border-radius: 4px; margin-bottom: 10px; font-size: 12px;">
                {{ session('error') }}
            </div>
        @endif
        
        <!-- Success message (if logout was successful) -->
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 6px; border-radius: 4px; margin-bottom: 10px; font-size: 12px;">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Login form -->
        <form method="POST" action="{{ route('login.store') }}">
            
            <!-- CSRF token for security -->
            @csrf
            
            <!-- Email field -->
            <div style="margin-bottom: 10px;">
                <label for="email" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('email')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Password field -->
            <div style="margin-bottom: 15px;">
                <label for="password" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('password')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Submit button -->
            <button
                type="submit"
                style="width: 100%; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;"
            >
                Login
            </button>
        </form>
        
        <!-- Link to registration page -->
        <div style="text-align: center; margin-top: 15px; font-size: 12px;">
            <a href="{{ route('register.create') }}" style="color: #007bff; text-decoration: none;">Don't have an account? Register</a>
        </div>
    </div>
    
</body>
</html>
