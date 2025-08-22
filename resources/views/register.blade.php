<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>
    <h2>Register</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br>
        @error('name') <p style="color:red">{{ $message }}</p> @enderror

        <label>Phone:</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}"><br>
        @error('phone') <p style="color:red">{{ $message }}</p> @enderror

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br>
        @error('email') <p style="color:red">{{ $message }}</p> @enderror

        <label>Password:</label><br>
        <input type="password" name="password"><br>
        @error('password') <p style="color:red">{{ $message }}</p> @enderror

        <label>Confirm Password:</label><br>
        <input type="password" name="password_confirmation"><br><br>

        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="{{ route('login.form') }}">Login here</a></p>
</body>
</html>
