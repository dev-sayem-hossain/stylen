@extends('layouts.commonlayout')

@section('title', 'Order Success')

@section('content')
@if (session('fb_initiate_checkout'))
    <script>
        dataLayer.push({
            event: 'purchase',
            ecommerce: {
                value: {{ session('fb_checkout_data.value') }},
                currency: "{{ session('fb_checkout_data.currency') }}",
                items: [
                    @foreach ($order->items as $item)
                        {
                            item_id: "{{ $item->product_id }}",
                            item_name: "{{ $item->product_name }}",
                            price: {{ $item->price }},
                            quantity: {{ $item->quantity }}
                        },
                    @endforeach
                ]
            }
        });
    </script>
@endif
<script>
  fbq('track', 'Purchase', {
    value: {{ session('fb_checkout_data.value') }},
    currency: "{{ session('fb_checkout_data.currency') }}"
  });
</script>


<div class="confirmation-container" style="margin-top: 80px;">
    <h4>Your order has been received</h4>
    <p>Thank you for your purchase!</p>
    <div class="check-circle">
        <span class="iconify-icon" style="color: #fff; font-size: 26px;">
            <iconify-icon icon="mdi:check-bold"></iconify-icon>
        </span>
    </div>

    <div class="details-box">
        <div class="bx-shadow d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="tab-title text-lg-start">ORDER DETAILS</div>
            <a href="{{ route('invoice.download', $order->id) }}" class="btn btn-primary" target="_blank" rel="noopener">
                Download Invoice
            </a>
        </div>

        <div class="row mt-4 gy-4">
            <div class="col-md-3 row-divider">
                <div class="details-label">Invoice No:</div>
                <div class="details-value">{{ $order->invoice_no }}</div>

                <div class="details-label mt-3">Name:</div>
                <div class="details-value">{{ $order->name }}</div>

                <div class="details-label mt-3">Shipping Address:</div>
                <div class="details-value">{{ $order->address }}</div>

                <div class="details-label mt-3">Contact No:</div>
                <div class="details-value">{{ $order->phone }}</div>
            </div>

            <div class="col-md-3 row-divider">
                <div class="details-label">Date:</div>
                <div class="details-value">{{ $order->created_at->format('F j, Y') }}</div>
            </div>

            <div class="col-md-3 row-divider">
                <div class="details-label">Payment Method:</div>
                <div class="details-value">
                    @if($order->payment_method === 'cod')
                        Cash On Delivery
                    @elseif($order->payment_method === 'ssl')
                        SSLCommerz
                    @else
                        {{ ucfirst($order->payment_method) }}
                    @endif
                </div>
            </div>

            <div class="col-md-3">
                <div class="details-label">Shipping Charge:</div>
                <div class="details-value">৳{{ number_format($order->shipping_charge, 2) }}</div>

                <div class="mt-3">
                    @foreach($order->items as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="details-value">
                                {{ $item->product_name }}
                                @if($item->color || $item->size)
                                    <small class="text-muted">
                                        (
                                        @if($item->color) Color: {{ $item->color }} @endif
                                        @if($item->color && $item->size), @endif
                                        @if($item->size) Size: {{ $item->size }} @endif
                                        )
                                    </small>
                                @endif
                                × {{ $item->quantity }}
                            </div>
                            <div class="details-value text-end">
                                ৳{{ number_format($item->price * $item->quantity, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="order-summary mt-3">
                    <div class="d-flex justify-content-between">
                        <p>Subtotal:</p>
                        <p>৳{{ number_format($order->subtotal, 2) }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>Shipping Charge:</p>
                        <p>৳{{ number_format($order->shipping_charge, 2) }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <p>Paid Amount:</p>
                        <p>৳{{ number_format($order->paid_amount ?? 0, 2) }}</p>
                    </div>
                    <div class="d-flex justify-content-between fw-bold">
                        <p>Due Amount:</p>
                        <p>৳{{ number_format(($order->total - ($order->paid_amount ?? 0)), 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="btns mt-4 d-flex justify-content-center align-items-center gap-3 flex-wrap">
        <a href="{{ route('orders.show', $order->id) }}" class="btn-view-order">
            VIEW ORDER
        </a>
        <a href="{{ route('shop') }}" class="btn-custom btn-shop btn btn-secondary">
            CONTINUE SHOPPING
        </a>
    </div>
</div>
@endsection

@section('css')
<style>
    .btn-view-order{
        border: 1px solid #a7805e;
        padding: 9px;
        border-radius: 5px;
        color: #a7805e;
        transition: 0.3s ease-in;
    }
    .btn-view-order:hover{
        background: #a7805e;
        color: #fff;
    }
</style>
@endsection
