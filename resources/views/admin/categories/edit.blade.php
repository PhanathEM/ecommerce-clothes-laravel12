@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
<h2 class="mb-4">Edit Category</h2>

<form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $category->name) }}"
               required>
    </div>

    {{-- Parent Category --}}
    <div class="mb-3">
        <label class="form-label">Parent Category</label>
        <select name="parent_id" class="form-control">
            <option value="">— None —</option>
            @foreach($parents as $parent)
                <option value="{{ $parent->id }}"
                    @selected($category->parent_id == $parent->id)>
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="1" @selected($category->status == 1)>Active</option>
            <option value="0" @selected($category->status == 0)>Inactive</option>
        </select>
    </div>

    {{-- Buttons --}}
    <div class="d-flex gap-2">
        <button class="btn btn-dark">
            Update Category
        </button>

        <a href="{{ route('admin.categories.index') }}"
           class="btn btn-danger">
            Cancel
        </a>
    </div>
</form>
@endsection
