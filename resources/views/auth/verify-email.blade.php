<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
    <h2>Please Verify Your Email Address</h2>

    @if (session('message'))
        <p style="color:green">{{ session('message') }}</p>
    @endif

    <p>We have sent a verification link to your email.  
       If you didn’t receive it, click below to resend:</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Resend Verification Email</button>
    </form>
</body>
</html>
