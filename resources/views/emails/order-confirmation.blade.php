<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden;">
        <div style="background: #0d6efd; color: #fff; padding: 20px; text-align: center;">
            <h2>Order Confirmed!</h2>
        </div>

        <div style="padding: 20px;">
            <p>Hi {{ $order->user->name }},</p>
            <p>Thank you for your order! Here are your order details:</p>

            <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y') }}</p>

            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #f0f0f0;">
                        <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Product</th>
                        <th style="padding: 8px; text-align: center; border-bottom: 1px solid #ddd;">Qty</th>
                        <th style="padding: 8px; text-align: right; border-bottom: 1px solid #ddd;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #eee;">{{ $item->product_name }}</td>
                            <td style="padding: 8px; text-align: center; border-bottom: 1px solid #eee;">
                                {{ $item->quantity }}</td>
                            <td style="padding: 8px; text-align: right; border-bottom: 1px solid #eee;">
                                ৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="text-align: right; margin-top: 15px;">
                <p>Subtotal: ৳{{ number_format($order->subtotal, 2) }}</p>
                @if ($order->discount > 0)
                    <p>Discount: -৳{{ number_format($order->discount, 2) }}</p>
                @endif
                <p>Shipping: ৳{{ number_format($order->shipping_cost, 2) }}</p>
                <h3>Total: ৳{{ number_format($order->total, 2) }}</h3>
            </div>

            @if ($order->address)
                <div style="margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px;">
                    <strong>Shipping Address:</strong><br>
                    {{ $order->address->recipient_name }}<br>
                    {{ $order->address->phone }}<br>
                    {{ $order->address->address_line }}, {{ $order->address->city }}
                </div>
            @endif

            <p style="margin-top: 20px;">Payment Method: {{ ucfirst($order->payment_method) }}</p>

            <p style="margin-top: 30px; color: #666;">Thank you for shopping with us!</p>
        </div>
    </div>
</body>

</html>
