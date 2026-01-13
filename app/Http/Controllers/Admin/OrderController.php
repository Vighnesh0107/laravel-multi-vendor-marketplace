<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items.product', 'vendor', 'user', 'payment']);

        // 🔎 Filters
        if ($request->vendor_id) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        $vendors = Vendor::all();
        $users = User::where('role', 'customer')->get();

        return view('admin.orders.index', compact('orders', 'vendors', 'users'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product.vendor', 'user', 'payment']);
        return view('admin.orders.show', compact('order'));
    }
}
