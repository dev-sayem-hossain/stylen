<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Invoice #{{ $order->invoice_no }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 40px 0;
            color: #1f2937;
            font-size: 16px;
        }

        .invoice-wrapper {
            max-width: 850px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            padding: 50px 60px 60px;
            letter-spacing: 0.03em;
        }

        /* Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 25px;
            margin-bottom: 45px;
        }

        .invoice-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #4f46e5;
            margin: 0;
        }

        .invoice-header .date {
            font-weight: 600;
            font-size: 15px;
            color: #6b7280;
        }

        .invoice-logo img {
            max-height: 80px;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.1));
        }

        /* Customer Details */
        .customer-details {
            display: flex;
            gap: 70px;
            margin-bottom: 50px;
        }

        .customer-info p {
            margin: 6px 0;
            font-weight: 600;
            color: #374151;
        }

        .customer-info p span {
            font-weight: 400;
            color: #111827;
            margin-left: 6px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            font-size: 15px;
        }

        thead tr {
            background-color: #eef2ff;
            border-radius: 12px;
        }

        thead th {
            padding: 18px 20px;
            color: #4f46e5;
            font-weight: 700;
            text-align: left;
            letter-spacing: 0.02em;
            border: none;
        }

        tbody tr {
            background-color: #f9fafb;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgb(0 0 0 / 0.05);
            transition: background-color 0.3s ease;
        }

        tbody tr:hover {
            background-color: #e0e7ff;
            color: #4338ca;
        }

        tbody td {
            padding: 18px 20px;
            font-weight: 600;
            color: #4b5563;
            vertical-align: middle;
        }

        tbody td.text-right {
            text-align: right;
            font-feature-settings: 'tnum';
            font-variant-numeric: tabular-nums;
        }

        /* Summary Section */
        .summary-table {
            margin-top: 30px;
            width: 100%;
            max-width: 380px;
            margin-left: auto;
            border-collapse: separate;
            border-spacing: 0;
        }

        .summary-table td {
            padding: 12px 0;
            font-weight: 600;
            color: #374151;
            border-top: 1px solid #e5e7eb;
        }

        .summary-label {
            color: #6b7280;
        }

        .summary-value {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-weight: 700;
            font-size: 18px;
            color: #111827;
        }

        .summary-total {
            border-top: 2px solid #4f46e5;
            font-size: 20px;
            font-weight: 700;
            color: #4f46e5;
        }

        /* Responsive */
        @media (max-width: 700px) {
            .invoice-wrapper {
                padding: 30px 25px 40px;
            }

            .customer-details {
                flex-direction: column;
                gap: 30px;
            }

            .summary-table {
                max-width: 100%;
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-wrapper">
        <header class="invoice-header">
            <div>
                <h1>Invoice #{{ $order->invoice_no }}</h1>
                <div class="date">Date: {{ $order->created_at->format('d M, Y') }}</div>
            </div>
            <div class="invoice-logo">
                <img src="{{ public_path('frontend/assets/images/logo.png') }}" alt="Company Logo" />
            </div>
        </header>

        <section class="customer-details">
            <div class="customer-info">
                <p>Customer: <span>{{ $order->name }}</span></p>
                <p>Phone: <span>{{ $order->phone }}</span></p>
                <p>Address: <span>{{ $order->address }}</span></p>
            </div>
        </section>

        <table>
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th>Product</th>
                    <th>Variant</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                @php
                $variant = $item->variant;
                 $imagePath = public_path('storage/' . ($item->product->firstImage->featured_image ?? 'no-image.png'));
                @endphp
                    <tr>
                        <td><a href="{{ route('product.details', $item->product->slug) }}" target="_blank">
                                <img src="{{ $imagePath }}" width="60" style="border: 1px solid #ccc;" alt="product">
                                    </a></td>
                        <td>{{ $item->product->name ?? $item->product_name ?? 'N/A' }}</td>
                        <td>
                            {{ $item->color ?? 'No color' }} /
                            {{ $item->size ?? 'No size' }}
                        </td>
                        <td class="text-right">{{ number_format($item->price, 2) }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary-table" aria-label="Order summary">
            <tr>
                <td class="summary-label">Subtotal</td>
                <td class="summary-value">{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="summary-label">Shipping</td>
                <td class="summary-value">{{ number_format($order->shipping_charge, 2) }}</td>
            </tr>
            <tr class="summary-total">
                <td>Total</td>
                <td>{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>
</body>

</html>
