<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .summary p {
            margin: 5px 0;
        }
        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Daily Sales Report</h1>
            <p>{{ now()->format('F d, Y') }}</p>
        </div>

        @php
            $totalRevenue = $orders->sum('total_amount');
            $totalOrders = $orders->count();
            $productsSold = $orders->flatMap->orderItems->sum('quantity');
        @endphp

        <div class="summary">
            <h2>Summary</h2>
            <p><span class="label">Total Orders:</span> {{ $totalOrders }}</p>
            <p><span class="label">Total Products Sold:</span> {{ $productsSold }} units</p>
            <p><span class="label">Total Revenue:</span> ${{ number_format($totalRevenue, 2) }}</p>
        </div>

        <h2>Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Products</th>
                    <th>Total Amount</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @foreach($order->orderItems as $item)
                            {{ $item->product->name }} (x{{ $item->quantity }})<br>
                        @endforeach
                    </td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at->format('H:i:s') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>Best regards,<br>E-commerce System</p>
    </div>
</body>
</html>
