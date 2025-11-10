@component('mail::message')
<style>
    /* General resets and fonts */
    body, .wrapper {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
            Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        color: #1a202c;
        line-height: 1.5;
    }
    .header {
        font-weight: 700;
        font-size: 1.75rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .subheader {
        font-weight: 600;
        font-size: 1rem;
        color: #718096;
        margin-bottom: 1.5rem;
    }
    .greeting {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #2d3748;
    }
    .order-msg {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 1.5rem;
    }
    .button-link {
        background-color: #3182ce;
        color: white !important;
        padding: 12px 28px;
        font-weight: 700;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 2rem;
        transition: background-color 0.3s ease;
    }
    .button-link:hover {
        background-color: #2b6cb0;
    }
    .section-title {
        font-weight: 700;
        font-size: 1.25rem;
        margin-bottom: 0.75rem;
        color: #2d3748;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0.25rem;
        margin-top: 2rem;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.5rem;
    }
    .info-table td {
        padding: 6px 8px;
        vertical-align: top;
        font-size: 1rem;
        color: #4a5568;
    }
    .info-label {
        font-weight: 600;
        color: #718096;
        width: 140px;
    }
    .order-item {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 1rem;
        background: #f7fafc;
    }
    .item-title, .item-price {
        color: #2d3748;
    }
    .item-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }
    .item-price {
        font-size: 0.95rem;
        color: #4a5568;
    }
    .item-details {
        font-size: 0.9rem;
        color: #718096;
        margin-bottom: 0.5rem;
    }
    .footer-notes {
        font-size: 0.875rem;
        color: #718096;
        border-top: 1px solid #e2e8f0;
        padding-top: 1rem;
        margin-top: 2rem;
        line-height: 1.4;
    }
    .footer-links {
        margin-top: 1rem;
        font-size: 0.85rem;
        color: #a0aec0;
    }
    .footer-links a {
        color: #3182ce;
        text-decoration: none;
        margin-right: 1rem;
    }
    .footer-links a:hover {
        text-decoration: underline;
    }
</style>

<div class="greeting">
    Hi {{ strtoupper($order->name) }},
</div>

<div class="order-msg">
    Your order # <strong>{{ $order->order_number ?? $order->invoice_no }}</strong> has been placed successfully and we will let you know once your package is on its way. Check the status of your order using the tracking link below and enable push notifications on your app to receive real-time updates.
</div>

@component('mail::button', ['url' => $order->tracking_url ?? url('/')])
TRACK MY ORDER
@endcomponent

<div class="section-title">Delivery Details</div>
<table class="info-table">
    <tr><td class="info-label">Name:</td><td>{{ $order->name }}</td></tr>
    <tr><td class="info-label">Address:</td><td>{{ $order->address }}</td></tr>
    <tr><td class="info-label">Phone:</td><td>{{ $order->phone }}</td></tr>
</table>

<div class="section-title">Order Details</div>

@foreach($order->items as $item)
<div class="order-item" style="display: flex; gap: 15px; align-items: center;">
<div style="flex-shrink: 0;">
    <img src="{{ 'https://stylen.com.bd/' . 'storage/' . $item->product->productImage->first()->featured_image }}" 
         alt="{{ $item->product_name }}" 
         style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; margin-right:10px;">
</div>
    <div style="flex-grow: 1;">
        <div class="item-title">{{ $item->product_name }}</div>
        <div class="item-details">
            @if(!empty($item->size))
                <span><strong>Size:</strong> {{ $item->size }}</span>
            @endif
            @if(!empty($item->color))
                <span style="margin-left: 15px;">
                    <strong>Color:</strong> 
                    <span style="display:inline-block; width: 15px; height: 15px; background-color: {{ $item->color_code ?? '#000' }}; border-radius: 3px; vertical-align: middle; margin-left: 5px; border: 1px solid #ccc;"></span>
                    {{ $item->color }}
                </span>
            @endif
        </div>
        <div class="item-price">
            Tk. {{ number_format($item->price) }} x {{ $item->quantity }}
        </div>
    </div>
</div>
@endforeach

<table class="info-table">
    <tr><td class="info-label">Order Total:</td><td>Tk {{ number_format($order->subtotal) }}</td></tr>
    <tr><td class="info-label">Delivery Fee:</td><td>Tk {{ number_format($order->shipping_charge) }}</td></tr>
    <tr><td class="info-label">Total Discount:</td><td>Tk {{ number_format($order->discount) }}</td></tr>
    <tr>
        <td class="info-label">Total Payment (VAT Incl):</td>
        <td>
            <strong>
            @if(strtolower($order->payment_method) == 'cash on delivery' || strtolower($order->payment_method) == 'cod')
                Tk {{ number_format($order->total) }} (Due on delivery)
            @else
                Tk {{ number_format($order->total) }}
            @endif
            </strong>
        </td>
    </tr>
    <tr><td class="info-label">Paid By:</td><td>{{ strtoupper($order->payment_method) }}</td></tr>
</table>

<div class="section-title">Note</div>
<p style="font-size: 0.9rem; color: #4a5568; line-height: 1.5;">
    @if(strtolower($order->payment_method) == 'cash on delivery' || strtolower($order->payment_method) == 'cod')
    If you have selected Cash on Delivery as your payment method at checkout, a cash payment fee has been applied to your total payment amount. <a href="{{ url('/help') }}">Learn more</a>.
    @else
    Thank you for your payment. If you have questions, please <a href="{{ url('/contact') }}">contact us</a>.
    @endif
</p>

<div class="section-title">Need Help?</div>
<ul style="font-size: 0.9rem; color: #4a5568; line-height: 1.5; margin-left: 1rem; padding-left: 0;">
    <li>When will I receive my order? Go to Account &gt; My Orders &gt; Select the order &gt; Track Package.</li>
    <li>How can I cancel my order? You may cancel before shipment by going to Account &gt; View All &gt; Select Order &gt; Cancel.</li>
    <li>If your order is shipped, chat with us for further assistance.</li>
    <li>You may be contacted by our courier partner to confirm your address.</li>
    <li>Still have questions? <a href="{{ url('/contact') }}">Contact us</a></li>
</ul>

<div class="section-title">Notes</div>
<p style="font-size: 0.85rem; color: #718096; line-height: 1.4;">
    For more information, visit our <a href="{{ url('/help') }}">Help Center</a> or check our <a href="{{ url('/return-policy') }}">Return Policy</a>.<br>
    Please note that any transactions made off Stylen violate our Terms of Service.
</p>

<div class="footer-links">
    <a href="{{ url('/help') }}">Help Center</a> | 
    <a href="{{ url('/contact') }}">Contact Us</a><br>
    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> | 
    <a href="{{ url('/terms') }}">Terms & Conditions</a>
</div>

<p style="font-size: 0.75rem; color: #a0aec0; margin-top: 2rem;">
    This is an automatically generated e-mail from our subscription list. Please do not reply to this e-mail.
</p>
@endcomponent
