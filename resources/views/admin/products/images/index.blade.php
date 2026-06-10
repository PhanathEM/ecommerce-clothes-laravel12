@extends('admin.layouts.app')

@section('title', 'Product Images')

@section('content')
<h3 class="mb-4">
    Images – {{ $product->name }}
</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Upload Images</label>
        <input type="file" name="images[]" class="form-control" multiple required>
    </div>

    <div class="mb-3">
        <label>Main Image Index (0,1,2...)</label>
        <input type="number" name="main_image" class="form-control" placeholder="0">
    </div>

    <button class="btn btn-dark">Upload</button>
</form>

<hr>

<div class="row mt-4">
    @foreach($product->images as $img)
    <div class="col-md-3 mb-3">
        <div class="card">
            <img src="{{ asset('storage/'.$img->image) }}" class="card-img-top">

            <div class="card-body text-center">
                @if($img->is_main)
                <span class="badge bg-success mb-2">Main</span>
                @endif

                <form method="POST" action="{{ route('admin.products.images.destroy', $img) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
