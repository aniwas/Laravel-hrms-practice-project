<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome to your Dashboard, {{ Auth::user()->name }} 🎉</h2>

    <p>You are successfully logged in.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>   
    </form>
    <a href="/profile">Manage Profile</a>
    <a href="/users">All users</a>
</body>
</html>
