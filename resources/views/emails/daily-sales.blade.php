<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Daily Sales Report</title>
</head>

<body>
    <h2>Daily Sales Report</h2>

    @if($orders->isEmpty())
    <p>No products sold today.</p>
    @else
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity Sold</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
            </tr>
            @endforeach
            @endforeach
        </tbody>
    </table>
    @endif

    <p style="margin-top:20px;">
        — Laravel E-Commerce System
    </p>
</body>

</html>