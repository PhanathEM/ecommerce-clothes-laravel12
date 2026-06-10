@extends('admin.layouts.app')

@section('title', 'Edit Brand')

@section('content')
<h2 class="mb-4">Edit Brand</h2>

<form method="POST" action="{{ route('admin.brands.update', $brand) }}">
    @csrf
    @method('PUT')

    {{-- Brand Name --}}
    <div class="mb-3">
        <label class="form-label">Brand Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $brand->name) }}"
               required>
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="1" @selected($brand->status == 1)>Active</option>
            <option value="0" @selected($brand->status == 0)>Inactive</option>
        </select>
    </div>

    {{-- Buttons --}}
    <div class="d-flex gap-2">
        <button class="btn btn-dark">
            Update Brand
        </button>

        <a href="{{ route('admin.brands.index') }}"
           class="btn btn-danger">
            Cancel
        </a>
    </div>
</form>
@endsection
