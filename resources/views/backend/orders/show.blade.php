@extends('layouts.backendlayout')
@section('title', 'Order Details')
@section('backend')
<div class="container py-4">
    <h3 class="mb-4">Order Details ({{ $order->invoice_no }})</h3>
    <h4>Fraud Check Result</h4>

    @if($pathao && $steadfast)
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                📦 Courier Fraud History
            </div>
            <div class="card-body">
                <h5>Pathao:</h5>
                <ul>
                    <li>Success: {{ $pathao['success'] }}</li>
                    <li>Cancel: {{ $pathao['cancel'] }}</li>
                    <li>Total: {{ $pathao['total'] }}</li>
                </ul>
                <h5>Steadfast:</h5>
                <ul>
                    <li>Success: {{ $steadfast['success'] }}</li>
                    <li>Cancel: {{ $steadfast['cancel'] }}</li>
                    <li>Total: {{ $steadfast['total'] }}</li>
                </ul>
            </div>
        </div>
@else
    <div class="alert alert-danger mt-3">
        Invalid or Missing Phone Number for Fraud Check
    </div>
@endif


    {{-- Order Summary --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5><strong>Customer Info</strong></h5>
            <p><strong>Name:</strong> {{ $order->name ?? '' }}</p>
            <p><strong>Phone:</strong> {{ $order->phone ?? '' }}</p>
            <p><strong>Email:</strong> {{ $order->email ?? '' }}</p>
            <p><strong>Address:</strong> {{ $order->address ?? '' }}</p>
            <p><strong>Order note:</strong>{{$order->order_note ?? ''}}</p>
            <hr>
            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
            <p><strong>Payment Status:</strong>
                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'danger' }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </p>
            <p><strong>Delivery Status:</strong> {{ ucfirst($order->delivery_status) }}</p>
            <p><strong>Courier:</strong> {{ ucfirst($order->courier ?? 'Not Sent') }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    {{-- Ordered Items --}}
    <div class="card">
        <div class="card-body">
            <h5><strong>Ordered Items</strong></h5>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($order->items as $item)
                        @php
                            $variant = $item->variant;
                            $price = $variant ? $variant->selling_price : $item->product->selling_price;
                            $subtotal = $price * $item->quantity;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                @if ($item->product)
                                    <a href="{{ route('product.details', $item->product->slug) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $item->product->firstImage->featured_image ?? 'no-image.jpg') }}"
                                             alt="product" width="60" class="img-thumbnail me-2">
                                        {{ $item->product->name }}
                                    </a>
                                @else
                                    <em>Product deleted</em>
                                @endif
                            </td>
                            <td>
                                Color: {{ $item->color ?? '-' }}<br>
                                Size: {{ $item->size ?? '-' }}
                            </td>
                            <td>৳{{ number_format($price) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>৳{{ number_format($subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Totals --}}
            <div class="text-end mt-3">
                <p><strong>Subtotal:</strong> ৳{{ number_format($total) }}</p>
                <p><strong>Shipping:</strong> ৳{{ number_format($order->shipping_charge) }}</p>
                <p><strong>Total:</strong> ৳{{ number_format($total + $order->shipping_charge) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
