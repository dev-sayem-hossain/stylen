<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Tracking</title>
</head>
<body>
    <p>Dear {{ $userName }},</p>

    <p>Thank you for your order! You can track your delivery using the link below:</p>

    <p><a href="{{ $trackingUrl }}">{{ $trackingUrl }}</a></p>

    <p>Best regards,<br>TechitNext Team</p>
</body>
</html>
