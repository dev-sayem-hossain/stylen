@extends('layouts.commonlayout')
@section('title', 'Terms and Conditions')

@section('css')
<style>
    .terms-container {
        padding: 40px 0;
    }

    .terms-container h1 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .terms-container h2 {
        font-size: 24px;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #333;
    }

    .terms-container p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    .terms-container ul {
        list-style-type: disc;
        margin-left: 20px;
    }

    .terms-container li {
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<div class="container terms-container">
    <h1>Terms and Conditions</h1>

    <h2>1. Acceptance of Terms</h2>
    <p>By accessing or using our website, purchasing products, or engaging with our services, you agree to be bound by these Terms and Conditions and our Privacy Policy. If you do not agree, please do not use our website.</p>

    <h2>2. Use of the Website</h2>
    <p>You agree to use our website only for lawful purposes and in a manner that does not infringe the rights of or restrict the use of the site by others. Unauthorized use, including but not limited to scraping, copying content, or hacking, is prohibited.</p>

    <h2>3. Account Registration</h2>
    <p>To make a purchase, you may be required to register for an account. You agree to:</p>
    <ul>
        <li>Provide accurate and current information</li>
        <li>Keep your login credentials confidential</li>
        <li>Be responsible for all activities under your account</li>
    </ul>
    <p>We reserve the right to suspend or terminate your account for violations of these terms.</p>

    <h2>4. Product Information and Pricing</h2>
    <p>We strive to display accurate product descriptions, prices, and availability, but errors may occur. We reserve the right to:</p>
    <ul>
        <li>Correct any errors</li>
        <li>Change product prices at any time without prior notice</li>
        <li>Refuse or cancel orders placed for incorrectly priced items</li>
    </ul>

    <h2>5. Orders and Payment</h2>
    <p>All orders are subject to acceptance and availability. Once you place an order:</p>
    <ul>
        <li>You agree to pay the full amount displayed (including taxes and shipping where applicable)</li>
        <li>Payments are processed securely through third-party providers</li>
        <li>We reserve the right to refuse or cancel any order</li>
    </ul>

    <h2>6. Shipping and Delivery</h2>
    <p>We offer shipping to selected locations. Estimated delivery times are provided for convenience but are not guaranteed. You are responsible for providing accurate shipping information. We are not liable for delivery delays or lost items caused by courier services.</p>

    <h2>7. Returns and Exchanges</h2>
    <p>Our return policy is available <a href="#">here</a>.<br>
        Returns must meet the conditions outlined in the policy, including timelines, condition of items, and original packaging. Certain items (e.g., final sale or undergarments) may not be returnable.</p>

    <h2>8. Intellectual Property</h2>
    <p>All content on this site—including logos, images, text, product designs, and graphics—is owned by or licensed to <strong>STYLEN</strong> and is protected by intellectual property laws. You may not reproduce or use any content without our prior written permission.</p>

    <h2>9. Limitation of Liability</h2>
    <p>To the fullest extent permitted by law, <strong>STYLEN</strong> shall not be liable for any indirect, incidental, special, or consequential damages resulting from:</p>
    <ul>
        <li>Use or inability to use our website</li>
        <li>Errors or inaccuracies in product descriptions</li>
        <li>Delays in shipping or delivery</li>
        <li>Any unauthorized access to or use of your account</li>
    </ul>

    <h2>10. Indemnification</h2>
    <p>You agree to indemnify and hold harmless STYLEN and its affiliates from any claims, liabilities, damages, losses, or expenses resulting from your use of the site or your violation of these Terms.</p>

    <h2>11. Governing Law</h2>
    <p>These Terms and Conditions are governed by and construed in accordance with the laws of Bangladesh.</p>

    <h2>12. Changes to Terms</h2>
    <p>We may update these Terms and Conditions at any time. Updates will be posted on this page, and continued use of the site constitutes your acceptance of the changes.</p>
</div>
@endsection