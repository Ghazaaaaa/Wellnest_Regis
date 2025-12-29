<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Received</title>
</head>
<body>
    <h2>Payment Confirmed</h2>
    <p>Hi {{ $order->user->name }},</p>
    <p>We've received your payment for order <strong>#{{ $order->id }}</strong>.</p>
    <p>Your registration is now confirmed. We look forward to seeing you at the event!</p>
</body>
</html>