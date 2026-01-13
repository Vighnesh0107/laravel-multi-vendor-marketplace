<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Products</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@foreach($products as $product)
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <h3>{{ $product->name }}</h3>
        <p>Vendor: {{ $product->vendor->name }}</p>
        <p>Price: {{ $product->price }}</p>
        <p>Stock: {{ $product->stock }}</p>

        <form method="POST" action="/cart/add">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
@endforeach

<a href="/cart">Go to Cart</a>

</body>
</html>
