<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('assets/login/style.css') }}">
</head>
<body>
    <div class="session">
        <div class="left">
              
        </div>
        <form method="POST" action="{{ route('login') }}" class="log-in" autocomplete="off">
            @csrf
            <h4><span>Laundry HR System</span></h4>
            <p>Welcome back! Log in to HR System</p>
            
            <div>
                <input placeholder="Email" type="email" name="email" id="email" autocomplete="off" value="{{old('email')}}" required>
                {{-- <label for="email">Email:</label> --}}
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
                <!-- You can add validation error messages here if needed -->
            </div>
            <div >
                <input placeholder="Password" type="password" name="password" id="password" autocomplete="off">
                {{-- <label for="password">Password:</label> --}}
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
                <!-- You can add validation error messages here if needed -->
            </div>
            <button class="login-button" type="submit">Log in</button>
        </form>
    </div>
</body>
</html>
