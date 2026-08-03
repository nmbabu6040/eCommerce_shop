<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .text-end {
            text-align: right;
        }

        .header-info {
            margin-bottom: 10px;
            color: #555;
        }

        .total-row {
            font-weight: bold;
            background: #f9f9f9;
        }
    </style>
</head>

<body>
    <h2>Orders Report</h2>
    <p class="header-info">
        Period: {{ $startDate ?? 'All time' }} to {{ $endDate ?? 'Present' }}<br>
        Generated: {{ now()->format('d M, Y h:i A') }}<br>
        Total Orders: {{ $orders->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Payment</th>
                <th>Status</th>
                <th class="text-end">Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td>{{ $order->items->count() }}</td>
                    <td>{{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td class="text-end">{{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-end">Total Revenue:</td>
                <td class="text-end">{{ number_format($totalAmount, 2) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>

</html>
