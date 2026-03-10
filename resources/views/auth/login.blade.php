<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <a href="/" style="text-decoration: none; font-size: 24px;">← Back</a>
    <h2>Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<span>{{ $message }}</span>@enderror
        </div>
        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
            @error('password')<span>{{ $message }}</span>@enderror
        </div>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</body>
</html>
