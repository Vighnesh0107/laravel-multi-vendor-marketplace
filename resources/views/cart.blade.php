<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
</head>
<body>

<h1>My Cart</h1>

@if(!$cart || $cart->items->isEmpty())
    <p>Your cart is empty.</p>
    <a href="/">Go to products</a>
@else

    @foreach($cart->items->groupBy(fn($item) => $item->product->vendor->name) as $vendorName => $items)

        <h2>Vendor: {{ $vendorName }}</h2>

        <table border="1" cellpadding="10">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>

            @php $vendorTotal = 0; @endphp

            @foreach($items as $item)
                @php
                    $rowTotal = $item->product->price * $item->quantity;
                    $vendorTotal += $rowTotal;
                @endphp

                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $rowTotal }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="3"><strong>Vendor Total</strong></td>
                <td><strong>{{ $vendorTotal }}</strong></td>
            </tr>

        </table>

    @endforeach

    <br>

    <a href="/checkout">
        <button>Proceed to Checkout</button>
    </a>

@endif

</body>
</html>
