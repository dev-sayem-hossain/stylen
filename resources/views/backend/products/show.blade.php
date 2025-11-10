@extends('layouts.backendlayout')
@section('title', 'Product Details')

@section('backend')
<div class="container mt-4">
    <h2 class="mb-4">Product Details - {{ $product->name }}</h2>

    <div class="row">
        <div class="col-md-4">
            @if($product->productImage && $product->productImage->featured_image)
            <img src="{{ asset('storage/'. $product->productImage->featured_image) }}" alt="{{ $product->name }}" class="img-fluid rounded shadow-sm" style="object-fit: cover;">

            <div class="mt-2">
                @php
                $galleryImages = is_array($product->productImage->gallery_image)
                ? $product->productImage->gallery_image
                : json_decode($product->productImage->gallery_image ?? '[]', true);
                @endphp

                @foreach($galleryImages as $image)
                @php
                $filename = basename($image);
                @endphp
                <img src="{{ asset('storage/products/gallery/' . $filename) }}"
                    alt="Gallery Image"
                    class="img-thumbnail"
                    width="80" height="80"
                    style="object-fit: cover;">
                @endforeach

            </div>

            @else
            <div class="border rounded p-5 text-center text-muted">
                No Image Available
            </div>
            @endif
        </div>

        <div class="col-md-8">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th>Name</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Category</th>
                        <td>{{ $product->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Subcategory</th>
                        <td>{{ $product->subcategory->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td>৳{{ number_format($product->price) }}</td>
                    </tr>
                    <tr>
                        <th>Selling Price</th>
                        <td>৳{{ number_format($product->selling_price) }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($product->status)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{!! $product->description !!}</td>
                    </tr>
                </tbody>
            </table>

            <h5 class="mt-4">Variants</h5>
            @if($product->productVariants->count() > 0)
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Color</th>
                        <th>Color Image</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Selling Price</th>
                        <th>Stock</th>
                        <th>SKU</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->productVariants as $variant)
                    <tr>
                        <td>{{ $variant->color->name ?? '-' }}</td>
                        <td>
                            @if($variant->color_image)
                            <img src="{{ asset('storage/'. $variant->color_image) }}" alt="Color Image" width="40" height="40" style="object-fit: cover;">
                            @else
                            -
                            @endif
                        </td>
                        <td>{{ $variant->size->name ?? '-' }}</td>
                        <td>৳{{ number_format($variant->price) }}</td>
                        <td>৳{{ number_format($variant->selling_price) }}</td>
                        <td>{{ $variant->stock }}</td>
                        <td>{{ $variant->sku }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p>No variants found for this product.</p>
            @endif

            <a href="{{ route('backend.product.index') }}" class="btn btn-secondary mt-3">Back to All Products</a>
            <a href="{{ route('backend.product.edit', $product->id) }}" class="btn btn-primary mt-3">Edit Product</a>
        </div>
    </div>
</div>
@include('layouts.sweet_success')
@endsection