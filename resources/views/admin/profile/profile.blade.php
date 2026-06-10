@extends('admin.layouts.app')

@section('title', 'Admin Profile')

@section('content')

<div class="card shadow-sm" style="max-width: 500px;">
    <div class="card-body">

        <h5 class="mb-4">Profile Information</h5>

        <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Role:</strong> Admin</p>

        <a href="{{ route('profile.edit') }}"
           class="btn btn-dark mt-3">
            Edit Profile
        </a>

    </div>
</div>

@endsection
