@extends('layouts.backendlayout')
@section('title', 'All Products')
@section('backend')
<div class="container-fluid mt-4">

    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="text-dark">Products</h3>
                <a href="{{ route('backend.product.addProduct') }}" class="btn btn-primary">
                    <span class="mdi mdi-plus"></span> Add New Product
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive bg-white shadow-sm p-3 rounded">
                <table class="table table-bordered table-striped table-hover text-center align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" width="100px">Image</th>
                            <th scope="col" class="text-start">Name</th>
                            <th scope="col">Category / Subcategory</th>
                            <th scope="col">Price</th>
                            <th scope="col">Variants</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td width="100px">
                                @php
                                $imagePath = 'storage/'.$product->productImage?->featured_image;
                                @endphp
                                @if($imagePath && file_exists(public_path($imagePath)))
                                <img data-src="{{ asset($imagePath) }}" alt="Product Image" class="img-thumbnail lazy"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td class="text-dark fw-semibold text-start fs-5">{{ $product->name }}</td>

                            <td>
                                <p class="text-muted">
                                    {{ $product->category->name ?? '—' }} /
                                    {{ $product->subcategory->name ?? '—' }}
                                </p>
                            </td>

                            <td>
                                <span class="text-success fw-bold">৳{{ number_format($product->selling_price) }}</span><br>
                                <span class="text-muted"><s>৳{{ number_format($product->price) }}</s></span>
                            </td>

                            <td width="60px">
                                @php
                                $variantCount = $product->productVariants->count();
                                $stockTotal = $product->productVariants->sum('stock');
                                @endphp
                                <span class="badge bg-info text-dark">{{ $variantCount }} Variants</span><br>
                            </td>
                            <td width="70px">
                                <span class="badge bg-warning text-dark">{{ $stockTotal }} In Stock</span>
                            </td>

                            <td width="60px">
                                @if($product->status)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td width="150px">
                                <div class="d-flex gap-1 justify-content-center">
                                    @can('view products')
                                    <a href="{{ route('backend.product.show', $product->id) }}"
                                        class="btn btn-sm btn-primary"><span class="mdi mdi-eye-circle"></span></a>
                                    @endcan
                                    @can('edit products')
                                    <a href="{{ route('backend.product.edit', $product->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <span class="mdi mdi-pencil"></span></a>
                                    @endcan    

                                    @can('delete products')
                                    <form action="{{ route('backend.product.toggleStatus', $product->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn btn-sm {{ $product->status ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                            {{ $product->status ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    @endcan

                                    <a href="{{ route('product.details', $product->slug) }}" target="_blank" class="btn btn-sm btn-dark"><span class="mdi mdi-web"></span></a>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No products found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3 d-flex justify-content-end">
{{ $products->links('pagination::bootstrap-5') }}

                </div>
            </div>
        </div>
    </div>




</div>

@include('layouts.sweet_success')
@endsection