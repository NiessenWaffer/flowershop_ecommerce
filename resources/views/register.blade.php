<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 10px; background-color: #f5f5f5; font-size: 14px;">

    <!-- Main container for the registration form -->
    <div style="max-width: 350px; margin: 20px auto; background: white; padding: 15px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

        <!-- Page title -->
        <h1 style="text-align: center; color: #333; margin-bottom: 15px; font-size: 18px;">Register</h1>

        <!-- Success message (if registration was successful) -->
        @if(session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 6px; border-radius: 4px; margin-bottom: 10px; font-size: 12px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Registration form -->
        <form method="POST" action="{{ route('register.store') }}">

            <!-- CSRF token for security -->
            @csrf

            <!-- First name field -->
            <div style="margin-bottom: 10px;">
                <label for="first_name" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">First Name</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name') }}"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('first_name')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Last name field -->
            <div style="margin-bottom: 10px;">
                <label for="last_name" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Last Name</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('last_name')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Age field -->
            <div style="margin-bottom: 10px;">
                <label for="age" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Age (optional)</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    value="{{ old('age') }}"
                    min="0"
                    max="150"
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('age')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Address field -->
            <div style="margin-bottom: 10px;">
                <label for="address" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Address (optional)</label>
                <textarea
                    id="address"
                    name="address"
                    rows="2"
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-family: Arial, sans-serif; font-size: 13px;"
                >{{ old('address') }}</textarea>
                @error('address')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone number field -->
            <div style="margin-bottom: 10px;">
                <label for="phone_number" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Phone Number (optional)</label>
                <input
                    type="tel"
                    id="phone_number"
                    name="phone_number"
                    value="{{ old('phone_number') }}"
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                @error('phone_number')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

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
                <!-- Show email validation error if exists -->
                @error('email')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password field -->
            <div style="margin-bottom: 10px;">
                <label for="password" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
                <!-- Show password validation error if exists -->
                @error('password')
                    <div style="color: #dc3545; font-size: 12px; margin-top: 2px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password confirmation field -->
            <div style="margin-bottom: 15px;">
                <label for="password_confirmation" style="display: block; margin-bottom: 3px; color: #333; font-size: 13px;">Confirm Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    style="width: 100%; padding: 6px; border: none; border-bottom: 1px solid #ddd; border-radius: 0; box-sizing: border-box; font-size: 13px;"
                >
            </div>

            <!-- Submit button -->
            <button
                type="submit"
                style="width: 100%; padding: 8px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;"
            >
                Register
            </button>
        </form>
    </div>

</body>
</html>
