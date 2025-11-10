@extends('layouts.commonlayout')
@section('title', 'Products')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="categoriesTitle text-center mb-4">
            <h4>{{ $section->title }}</h4>
            <div class="borders"></div>
        </div>

        @if (isset($products))
        @foreach ($products as $product)
        @php
        $galleryImages = json_decode($product->productImage->gallery_image, true); // true দিলে এটা associative array হয়
        $firstGalleryImage = isset($galleryImages[0]) ? $galleryImages[0] : null;
        @endphp

        <div class="col-lg-3 col-6">
            <div class="product mb-4">
                <div class="product_image">
                    <a href="{{ route('product.details', $product->slug) }}" class="primary_product_image">
                        <img loading="lazy"
                            src="{{ $product->productImage ? asset('storage/' . $product->productImage->featured_image) : asset('images/default-product.png') }}"
                            alt="{{ $product->name }}" class="img-fluid">
                    </a>

                    {{-- second image from gallery --}}
                    <a href="{{ route('product.details', $product->slug) }}" class="second_product_image">
                        <img loading="lazy"
                            src="{{ $firstGalleryImage ? asset('storage/' .$firstGalleryImage) : asset('images/default-product.png') }}"
                            alt="{{ $product->name }}" class="img-fluid">
                    </a>
                </div>
                <div class="product_details">
                    <h4>{{ $product->name }}</h4>
                    <p>TK. {{ $product->selling_price }} <span>TK. {{ $product->price }}</span></p>
                    <div class="button d-lg-flex justify-content-center">
                        <a href="{{ route('product.details', $product->slug) }}" style="color: #fff; background: #BB9B82;">View Details</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        
        {{ $products->links('pagination::bootstrap-5') }}

        @else
        <p>No products found.</p>
        @endif
    </div>
</div>
@endsection