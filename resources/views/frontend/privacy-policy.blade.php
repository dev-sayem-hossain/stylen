@extends('layouts.commonlayout')
@section('title', 'Privacy Policy')

@section('css')
<style>
    .privacy-policy-container {
        padding: 40px 0;
    }

    .privacy-policy-container h1 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .privacy-policy-container h2 {
        font-size: 24px;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #333;
    }

    .privacy-policy-container h3 {
        font-size: 18px;
        margin-bottom: 10px;
        color: #444;
    }

    .privacy-policy-container p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    .privacy-policy-container ul {
        list-style-type: disc;
        margin-left: 20px;
        color: #555;
    }

    .privacy-policy-container li {
        margin-bottom: 8px;
    }

    .privacy-policy-container .contact-info {
        margin-top: 30px;
    }
</style>
@endsection

@section('content')
<div class="container privacy-policy-container">
    <h1>Privacy Policy</h1>
    <p>Welcome to <strong>STYLEN</strong>! Your privacy is important to us. This Privacy Policy explains how we collect, use, share, and protect your personal information when you visit our website <strong>[ www.stylen.com.bd ]</strong>, purchase our products, or interact with us.</p>

    <h2>1. Information We Collect</h2>
    <h3>a. Personal Information</h3>
    <p>When you make a purchase or register an account, we may collect:</p>
    <ul>
        <li>Full name</li>
        <li>Email address</li>
        <li>Phone number</li>
        <li>Shipping and billing address</li>
        <li>Payment information (processed securely via third-party providers)</li>
    </ul>

    <h3>b. Automatically Collected Information</h3>
    <p>When you visit our website, we may automatically collect:</p>
    <ul>
        <li>IP address</li>
        <li>Browser type and version</li>
        <li>Device information</li>
        <li>Pages viewed and browsing behavior</li>
        <li>Cookies and similar tracking technologies</li>
    </ul>

    <h2>2. How We Use Your Information</h2>
    <p>We use your information to:</p>
    <ul>
        <li>Process and fulfill orders</li>
        <li>Provide customer support</li>
        <li>Communicate updates and promotions (with your consent)</li>
        <li>Improve website functionality and user experience</li>
        <li>Prevent fraud and maintain site security</li>
        <li>Comply with legal obligations</li>
    </ul>

    <h2>3. Sharing Your Information</h2>
    <p>We do not sell your personal information. We may share your information with:</p>
    <ul>
        <li>Payment processors and shipping partners</li>
        <li>Marketing and analytics services (e.g., Google Analytics)</li>
        <li>Legal authorities if required by law</li>
        <li>Service providers who assist in website operation and security</li>
    </ul>

    <h2>4. Cookies and Tracking Technologies</h2>
    <p>We use cookies to:</p>
    <ul>
        <li>Recognize your device and store your preferences</li>
        <li>Understand how you use our site to improve services</li>
        <li>Offer a personalized shopping experience</li>
    </ul>
    <p>You can manage cookie preferences through your browser settings.</p>

    <h2>5. Data Security</h2>
    <p>We implement appropriate security measures to protect your personal information. However, no method of transmission over the Internet is 100% secure. We encourage you to use strong passwords and protect your login credentials.</p>

    <h2>6. Your Rights and Choices</h2>
    <p>Depending on your location, you may have the right to:</p>
    <ul>
        <li>Access or update your personal data</li>
        <li>Request deletion of your data</li>
        <li>Opt out of marketing communications</li>
        <li>Withdraw consent for data processing</li>
    </ul>
    <p>To make such requests, contact us at: <strong>support@stylen.com.bd</strong></p>

    <h2>7. Third-Party Links</h2>
    <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of those sites. We encourage you to review their privacy policies before providing any personal data.</p>

    <h2>8. Children’s Privacy</h2>
    <p>Our website is not intended for children under the age of 13. We do not knowingly collect personal information from children.</p>

    <h2>9. Changes to This Policy</h2>
    <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated “Effective Date.”</p>

    <h2>10. Contact Us</h2>
    <div class="contact-info">
        <p><strong>STYLEN</strong></p>
        <p>Email: <a href="mailto:support@stylen.com.bd">support@stylen.com.bd</a></p>
        <p>Phone: 01601929113</p>
    </div>
</div>
@endsection