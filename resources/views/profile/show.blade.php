@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $profile->name }}'s Profile</h2>
    @if($profile->profile && $profile->profile->profile_picture)
        <img src="{{ asset('storage/' . $profile->profile->profile_picture) }}" width="120">
    @else
        <img src="https://via.placeholder.com/120" width="120">
    @endif
    <p><strong>Email:</strong> {{ $profile->email }}</p>
    <p><strong>Bio:</strong> {{ $profile->profile->bio ?? 'N/A' }}</p>
    <p><strong>Education:</strong> {{ $profile->profile->education ?? 'N/A' }}</p>
    <p><strong>Phone:</strong> {{ $profile->profile->phone ?? 'N/A' }}</p>
</div>
@endsection
