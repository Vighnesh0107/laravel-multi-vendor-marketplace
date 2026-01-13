<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
</head>
<body>

<h1>Order #{{ $order->id }}</h1>

<p><b>Customer:</b> {{ $order->user->name }}</p>
<p><b>Vendor:</b> {{ $order->vendor->name }}</p>
<p><b>Status:</b> {{ $order->status }}</p>
<p><b>Payment:</b> {{ $order->payment->status }}</p>

<h2>Items</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

    @php $grand = 0; @endphp

    @foreach($order->items as $item)
        @php
            $row = $item->price * $item->quantity;
            $grand += $row;
        @endphp

        <tr>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $row }}</td>
        </tr>
    @endforeach

    <tr>
        <td colspan="3"><b>Grand Total</b></td>
        <td><b>{{ $grand }}</b></td>
    </tr>
</table>

<br>
<a href="/admin/orders">Back to orders</a>

</body>
</html>
