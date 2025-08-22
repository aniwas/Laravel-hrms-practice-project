<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>
    <h2>User Profile</h2>
    <p><strong>User ID:</strong> {{ Auth::user()->user_code }}</p>
    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $profile->phone ?? '' }}"><br>

        <label>Address:</label>
        <input type="text" name="address" value="{{ $profile->address ?? '' }}"><br>

        <label>Date of Birth:</label>
        <input type="date" name="dob" value="{{ $profile->dob ?? '' }}"><br>

        <label>Profile Picture:</label>
        <input type="file" name="profile_picture"><br>
        @if($profile && $profile->profile_picture)
            <img src="{{ asset('storage/'.$profile->profile_picture) }}" width="100"><br>
        @endif

        <h3>Education</h3>
        <label>Highest Qualification:</label>
        <input type="text" name="highest_qualification" value="{{ $profile->highest_qualification ?? '' }}"><br>

        <label>University:</label>
        <input type="text" name="university" value="{{ $profile->university ?? '' }}"><br>

        <label>Passing Year:</label>
        <input type="number" name="passing_year" value="{{ $profile->passing_year ?? '' }}"><br>

        <button type="submit">Save Profile</button>
    </form>
</body>
</html>
