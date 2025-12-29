<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Low Stock Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .alert {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
        }
        .product-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .product-info p {
            margin: 5px 0;
        }
        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Low Stock Alert</h1>

        <div class="alert">
            <strong>Warning:</strong> The following product is running low on stock and needs to be replenished soon.
        </div>

        <div class="product-info">
            <p><span class="label">Product Name:</span> {{ $product->name }}</p>
            <p><span class="label">Current Stock:</span> {{ $product->stock_quantity }} units</p>
            <p><span class="label">Price:</span> ${{ $product->price }}</p>
        </div>

        <p>Please reorder this product as soon as possible to avoid running out of stock.</p>

        <p>Best regards,<br>E-commerce System</p>
    </div>
</body>
</html>
