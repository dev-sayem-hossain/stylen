@extends('layouts.backendlayout')
@section('title', 'Edit Order')
@section('backend')
<div class="container mt-3">
    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">Edit Orders</div>
                    <div class="card-body">
                        <div class="row mt-2">
                            <div class="form-group col-lg-6">
                                <label>Customer Name</label>
                                <input type="text" class="form-control" value="{{ $order->name }}" readonly>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Customer Email</label>
                                <input type="text" class="form-control" value="{{ $order->email }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="form-group col-lg-6">
                                <label>Customer Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ $order->phone }}">
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Customer Address</label>
                                <input type="text" class="form-control" name="address" value="{{ $order->address }}">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="form-group col-lg-6">
                                <label>Shipping Charge</label>
                                <input type="number" class="form-control" name="delivery_charge" value="{{ $order->shipping_charge }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="form-group col-lg-6">
                                <label>Payment Status</label>
                                <select class="form-select" name="payment_status">
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Delivery Status</label>
                                <select class="form-select" name="delivery_status">
                                    <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->delivery_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="hold" {{ $order->delivery_status == 'hold' ? 'selected' : '' }}>Hold</option>
                                    <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->delivery_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="form-group col-lg-12">
                                <label>Order Notes</label>
                                <textarea class="form-control" name="notes" rows="3">{{ $order->notes }}</textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-12">
                                <div class="row">
                                    <div class="col-lg-6"><label>Order Items</label></div>
                                    <div class="col-lg-6 text-end mb-3 mt-2">
                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Products</a>
                                    </div>
                                </div>
                                <table class="table table-responsive table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product Image</th>
                                            <th>Product Name</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Color</th>
                                            <th>Size</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="order-items-body">
                                        @foreach($order->items as $item)
                                        @php
                                        $product = $item->product;
                                        @endphp
                                        @if ($product)
                                        <tr class="order-item-row">
                                            <td><img src="{{ asset('storage/' . $product->firstImage->featured_image) }}" width="50"></td>
                                            <td>{{ $item->product_name }}<input type="hidden" name="items[{{ $item->id }}][keep]" value="1"></td>
                                            <td><input type="number" class="form-control" name="items[{{ $item->id }}][quantity]" value="{{ $item->quantity }}"></td>
                                            <td><input type="number" class="form-control" name="items[{{ $item->id }}][price]" value="{{ $item->selling_price ?? $item->price }}"></td>
                                            <td>
                                                <select name="items[{{ $item->id }}][color]" class="form-control">
                                                    <option value="">Select Color</option>
                                                    @foreach($colors as $color)
                                                    <option value="{{ $color->name }}" {{ $color->name == $item->color ? 'selected' : '' }}>{{ $color->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="items[{{ $item->id }}][size]" class="form-control">
                                                    <option value="">Select Size</option>
                                                    @foreach($sizes as $size)
                                                    <option value="{{ $size->name }}" {{ $size->name == $item->size ? 'selected' : '' }}>{{ $size->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td><button type="button" class="btn btn-sm btn-danger remove-order-item" data-type="existing">Remove</button></td>
                                        </tr>
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-danger">Product not found for this item.</td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12 text-end">
                                <button type="submit" class="btn btn-success">Update Order</button>
                                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Add</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td><img src="{{ asset('storage/' . $product->firstImage->featured_image) }}" width="50"></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->selling_price ?? $product->price }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary add-this-product"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->selling_price ?? $product->price }}"
                                    data-image="{{ asset('storage/' . $product->firstImage->featured_image) }}">
                                    Add
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let newProductIndex = 1000;

    // ডাটাবেজ থেকে আসা কালার অপশনগুলো JS স্ট্রিং হিসেবে তৈরি করছি
    const colorsOptions = `
        <option value="">Select Color</option>
        @foreach($colors as $color)
            <option value="{{ $color->name }}">{{ $color->name }}</option>
        @endforeach
    `;

    // ডাটাবেজ থেকে আসা সাইজ অপশনগুলো JS স্ট্রিং হিসেবে তৈরি করছি
    const sizesOptions = `
        <option value="">Select Size</option>
        @foreach($sizes as $size)
            <option value="{{ $size->name }}">{{ $size->name }}</option>
        @endforeach
    `;

    $(document).on('click', '.add-this-product', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');
        const image = $(this).data('image');

        const row = `
        <tr class="order-item-row">
            <td><img src="${image}" width="50"></td>
            <td>${name}<input type="hidden" name="new_items[${newProductIndex}][product_id]" value="${id}"></td>
            <td><input type="number" name="new_items[${newProductIndex}][quantity]" class="form-control" value="1"></td>
            <td><input type="number" name="new_items[${newProductIndex}][price]" class="form-control" value="${price}"></td>
            <td>
                <select name="new_items[${newProductIndex}][color]" class="form-control">
                    ${colorsOptions}
                </select>
            </td>
            <td>
                <select name="new_items[${newProductIndex}][size]" class="form-control">
                    ${sizesOptions}
                </select>
            </td>
            <td><button type="button" class="btn btn-sm btn-danger remove-order-item" data-type="new">Remove</button></td>
        </tr>`;

        $('#order-items-body').append(row);
        newProductIndex++;
        $('#addProductModal').modal('hide');
    });

    $(document).on('click', '.remove-order-item', function() {
        const row = $(this).closest('tr');
        const isExisting = $(this).data('type') === 'existing';
        if (isExisting) {
            row.find('input[name$="[keep]"]').val('0');
            row.hide();
        } else {
            row.remove();
        }
    });
</script>
@endpush