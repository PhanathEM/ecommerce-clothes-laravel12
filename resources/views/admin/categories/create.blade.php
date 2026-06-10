@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
<h2 class="mb-4">Create Category</h2>

<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Parent Category</label>
        <select name="parent_id" class="form-control">
            <option value="">None</option>
            @foreach($parents as $parent)
            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
            @endforeach
        </select>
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
