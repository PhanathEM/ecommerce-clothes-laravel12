@extends('admin.layouts.app')

@section('title', 'Add Variant')

@section('content')
<h3 class="mb-4">
    Add Variant – {{ $product->name }}
</h3>

<form method="POST" action="{{ route('admin.products.variants.store', $product) }}">
    @csrf

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Size</label>
            <select name="size_id" class="form-control" required>
                @foreach($sizes as $size)
                <option value="{{ $size->id }}">{{ $size->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Color</label>
            <select name="color_id" class="form-control" required>
                @foreach($colors as $color)
                <option value="{{ $color->id }}">{{ $color->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Sale Price</label>
            <input type="number" step="0.01" name="sale_price" class="form-control">
        </div>
    </div>

    <button class="btn btn-dark">Save Variant</button>
</form>
@endsection
