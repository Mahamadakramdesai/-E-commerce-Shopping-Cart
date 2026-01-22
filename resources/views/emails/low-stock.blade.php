<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Low Stock Alert</h2>

    <p>The following product is running low on stock:</p>

    <ul>
        <li><strong>Name:</strong> {{ $product->name }}</li>
        <li><strong>Remaining Stock:</strong> {{ $product->stock_quantity }}</li>
    </ul>

    <p>Please restock soon.</p>
</body>
</html>
