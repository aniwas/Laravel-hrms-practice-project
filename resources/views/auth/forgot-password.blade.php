<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>
    <h2>Forgot Password</h2>

    @if (session('status'))
        <p style="color:green">{{ session('status') }}</p>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        @error('email') <p style="color:red">{{ $message }}</p> @enderror
        <br>
        <button type="submit">Send Reset Link</button>
    </form>
</body>
</html>
