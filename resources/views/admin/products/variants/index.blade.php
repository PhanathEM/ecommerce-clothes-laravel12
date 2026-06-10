@extends('admin.layouts.app')

@section('title', 'Product Variants')

@section('content')
<h3 class="mb-3">
    Variants – {{ $product->name }}
</h3>

<a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-dark mb-3">
    + Add Variant
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Size</th>
            <th>Color</th>
            <th>Price</th>
            <th>Sale</th>
            <th>Stock</th>
            <th>SKU</th>
        </tr>
    </thead>
    <tbody>
        @foreach($variants as $variant)
        <tr>
            <td>{{ $variant->size->name }}</td>
            <td>
                {{ $variant->color->name }}
                <span class="badge" style="background: {{ $variant->color->hex }}">
                </span>
            </td>
            <td>${{ $variant->price }}</td>
            <td>${{ $variant->sale_price ?? '-' }}</td>
            <td>{{ $variant->stock }}</td>
            <td>{{ $variant->sku }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
