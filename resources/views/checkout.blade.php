<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 80%; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        h2 { background: #f5f5f5; padding: 10px; }
        .total { font-weight: bold; }
        .btn {
            padding: 12px 20px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>

<h1>Checkout</h1>

@if(!$cart || $cart->items->isEmpty())
    <p>Your cart is empty.</p>
    <a href="/">Go to products</a>
@else

    @php $grandTotal = 0; @endphp

    @foreach($cart->items->groupBy(fn($item) => $item->product->vendor->name) as $vendorName => $items)

        <h2>Vendor: {{ $vendorName }}</h2>

        <table>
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
                <td colspan="3" class="total">Vendor Total</td>
                <td class="total">{{ $vendorTotal }}</td>
            </tr>
        </table>

        @php $grandTotal += $vendorTotal; @endphp

    @endforeach

    <h2>Grand Total: {{ $grandTotal }}</h2>

    <form method="POST" action="/checkout">
        @csrf
        <button class="btn" type="submit">Confirm & Place Order</button>
    </form>

@endif

</body>
</html>