@extends('layouts.commonlayout')

@section('title', 'Order Details')

@section('content')
<div class="container my-5" style="font-family: var(--third);">
    <h2 class="mb-4">Order Details</h2>

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-3">
                <strong>Invoice No:</strong><br>
                {{ $order->invoice_no }}
            </div>
            <div class="col-md-3">
                <strong>Name:</strong><br>
                {{ $order->name }}
            </div>
            <div class="col-md-3">
                <strong>Phone:</strong><br>
                {{ $order->phone }}
            </div>
            <div class="col-md-3">
                <strong>Date:</strong><br>
                {{ $order->created_at->format('F j, Y') }}
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Shipping Address:</strong><br>
                {{ $order->address }}
            </div>
            <div class="col-md-3">
                <strong>Payment Method:</strong><br>
                {{ strtoupper($order->payment_method) }}
            </div>
            <div class="col-md-3">
                <strong>Shipping Charge:</strong><br>
                ৳ {{ number_format($order->shipping_charge, 2) }}
            </div>
        </div>

        <h4>Order Items</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Variant</th>
                    <th>Price (৳)</th>
                    <th>Quantity</th>
                    <th>Subtotal (৳)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>
                {{ $item->variant->color->name ?? '-' }} /
                {{ $item->variant->size->name ?? '-' }}
            </td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end mt-3">
            <div style="width: 300px;">
                <div class="d-flex justify-content-between">
                    <span><strong>Subtotal:</strong></span>
                    <span>৳ {{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span><strong>Shipping Charge:</strong></span>
                    <span>৳ {{ number_format($order->shipping_charge, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total:</span>
                    <span>৳ {{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="" class="btn btn-secondary">Back to Orders</a>
            <a href="{{ route('invoice.download', $order->id) }}" class="btn btn-primary">Download Invoice</a>
        </div>
    </div>
</div>
@endsection
