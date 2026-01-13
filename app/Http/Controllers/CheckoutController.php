<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout(CheckoutService $service) {
        $orders = $service->checkout(auth()->user());
        return response()->json(['success' => true, 'orders' => $orders]);
    }

    public function show()
{
    $user = $request->user();
    if(!$user) return redirect()->route('login');
    // $cart = auth()->user()->cart()->with('items.product.vendor')->first();
    $cart = $user->cart()->with('items.product.vendor')->first();
    return view('checkout', compact('cart'));
}
}
//  ---

// <?php

// use App\Http\Controllers\Controller;
// use App\Services\CheckoutService;

// class CheckoutController extends Controller
// {
//     public function checkout(CheckoutService $service)
//     {
//         $orders = $service->checkout(auth()->user());

//         return response()->json([
//             'success' => true,
//             'orders' => $orders
//         ]);
//     }

//     public function show()
// {
//     $user = $request->user();
//     if(!$user) return redirect()->route('login');
//     // $cart = auth()->user()->cart()->with('items.product.vendor')->first();
//     $cart = $user->cart()->with('items.product.vendor')->first();
//     return view('checkout', compact('cart'));
// }
// }
