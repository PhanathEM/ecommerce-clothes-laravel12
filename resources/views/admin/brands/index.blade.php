@extends('admin.layouts.app')

@section('title', 'Brands')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Brands</h2>
        <div class="text-center mb-2">
            <a href="{{ route('admin.brands.create') }}" class="btn btn-dark">
                + Add Brand
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
                <tr>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btnedit">Edit</a>

                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this brand?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <style>
        .btnedit{
            background-color: #f97316;
            color: white;
        }
    </style>
@endsection