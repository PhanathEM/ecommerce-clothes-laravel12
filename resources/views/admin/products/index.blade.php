@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Products</h2>
        <div class="text-center mb-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-dark">
                + Add Product
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white shadow-sm">
        <thead>
            <tr>
                <th>#</th>
                <th width="80">Image</th>
                <th>Name</th>
                <th>SKU</th>
                <th>Status</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    {{-- IMAGE --}}
                    <td>
                        @if($product->mainImage)
                            <img src="{{ asset('storage/' . $product->mainImage->image) }}" width="60" height="60"
                                style="object-fit: cover; border-radius: 8px;">
                        @else
                            <div style="
                                    width:60px;
                                    height:60px;
                                    background:#eee;
                                    border-radius:8px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    font-size:12px;
                                    color:#999;">
                                No Image
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>Active</td>
                    <td>
                        <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-sm btn-dark">
                            Variants
                        </a>
                        <a href="{{ route('admin.products.images.index', $product) }}" class="btn btn-sm btn-danger">
                            Images
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

    {{ $products->links() }}
@endsection