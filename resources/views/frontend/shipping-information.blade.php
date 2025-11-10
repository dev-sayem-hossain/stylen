@extends('layouts.commonlayout')
@section('title', 'Shipping Information')

@section('css')
<style>
    .shipping-container {
        padding: 40px 0;
    }

    .shipping-container h1 {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .shipping-container h2 {
        font-size: 24px;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #333;
    }

    .shipping-container p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    .shipping-container ul {
        list-style-type: disc;
        margin-left: 20px;
        color: #555;
    }

    .shipping-container li {
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<div class="container shipping-container">
    <h1>Shipping Information</h1>

    <p>Thank you for shopping with <strong>STYLEN</strong>. We strive to deliver your order as quickly and safely as possible. Please read our shipping policies below.</p>

    <h2>1. Delivery Coverage</h2>
    <p>We currently offer shipping across Bangladesh. Delivery to remote areas may take longer depending on the courier service coverage.</p>

    <h2>2. Estimated Delivery Time</h2>
    <ul>
        <li>Inside Dhaka: 2–3 working days</li>
        <li>Outside Dhaka: 3–5 working days</li>
    </ul>

    <h2>3. Shipping Charges</h2>
    <ul>
        <li>Inside Dhaka: ৳60</li>
        <li>Outside Dhaka: ৳100</li>
        <li>Free shipping for orders above ৳2000</li>
    </ul>

    <h2>4. Order Processing Time</h2>
    <p>Orders are processed within 24 hours of confirmation. Orders placed after 5 PM will be processed on the next working day.</p>

    <h2>5. Tracking Your Order</h2>
    <p>Once your order is shipped, we will send you a tracking number via SMS or email. You can use this number to check the delivery status on the courier's website.</p>

    <h2>6. Delays and Issues</h2>
    <p>We are not responsible for delays caused by natural disasters, political unrest, courier issues, or incorrect shipping information. Please double-check your address before confirming your order.</p>

    <h2>7. Contact Us</h2>
    <p>If you face any issue with your shipping or order delivery, feel free to contact our support team:</p>
    <ul>
        <li>Email: support@stylen.com.bd</li>
        <li>Phone: 01601929113</li>
    </ul>
</div>
@endsection