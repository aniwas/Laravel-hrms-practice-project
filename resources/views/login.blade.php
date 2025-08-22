<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<body>
    <h2>Login</h2>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br>
        @error('email') <p style="color:red">{{ $message }}</p> @enderror

        <label>Password:</label><br>
        <input type="password" name="password"><br>
        @error('password') <p style="color:red">{{ $message }}</p> @enderror

        <br>
        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="{{ route('register.form') }}">Register here</a></p>
    <p><a href="{{ route('password.request') }}">Forgot Password?</a></p>
</body>
</html>
