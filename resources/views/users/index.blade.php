@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Registered Users</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Profile Picture</th>
                <th>Education</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->user_code }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" width="50" height="50">
                    @else
                        No Picture
                    @endif
                </td>
                <td>{{ $user->education ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
