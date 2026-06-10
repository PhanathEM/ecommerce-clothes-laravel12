@extends('admin.layouts.app')

@section('title', 'Create Brand')

@section('content')
<h2 class="mb-4">Create Brand</h2>

<form method="POST" action="{{ route('admin.brands.store') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <button class="btn btn-dark">Save</button>
</form>
@endsection
