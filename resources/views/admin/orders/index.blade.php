<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>
</head>
<body>

<h1>All Orders</h1>

<form method="GET">
    <select name="vendor_id">
        <option value="">-- Filter by Vendor --</option>
        @foreach($vendors as $vendor)
            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
        @endforeach
    </select>

    <select name="user_id">
        <option value="">-- Filter by Customer --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <select name="status">
        <option value="">-- Filter by Status --</option>
        <option value="pending">Pending</option>
        <option value="paid">Paid</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <button type="submit">Filter</button>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Vendor</th>
        <th>Total</th>
        <th>Status</th>
        <th>Payment</th>
        <th>Action</th>
    </tr>

    @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->vendor->name }}</td>
            <td>{{ $order->total }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->payment->status ?? 'N/A' }}</td>
            <td>
                <a href="/admin/orders/{{ $order->id }}">View</a>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>
