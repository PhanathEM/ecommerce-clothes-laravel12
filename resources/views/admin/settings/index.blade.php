@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<h2 class="mb-4">Store Settings</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <div class="mb-3">
        <label>Store Name</label>
        <input type="text" name="store_name"
               class="form-control"
               value="{{ $store_name }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="store_email"
               class="form-control"
               value="{{ $store_email }}">
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="store_phone"
               class="form-control"
               value="{{ $store_phone }}">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <textarea name="store_address"
                  class="form-control">{{ $store_address }}</textarea>
    </div>

    <button class="btn btn-dark">
        Save Settings
    </button>
</form>
@endsection
