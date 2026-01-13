<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected $cartService;
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    // public function add(Request $request, CartService $cartService) {
    //     $user = $request->user();
    //     $cartService->addToCart($user, $request->product_id, $request->qty);
    //     return back()->with('success','Added to cart');
    // }

    // public function view() {
    //     $cart = auth()->user()->cart()->with('items.product.vendor')->first();
    //     return view('cart', compact('cart'));
    // }

    //     public function view(Request $request)
    // {
    //     $user = $request->user();
    //     if(!$user) return redirect()->route('login');

    //     $cart = $user->cart()->with('items.product.vendor')->first();
    //     return view('cart', compact('cart'));
    // }


    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        try {
            $this->cartService->addToCart(Auth::user(), $request->product_id, $request->qty);
            return redirect()->back()->with('success', 'Added to cart');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function view(Request $request)
    {
        $user = $request->user();

        $cart = $user->cart()->with('items.product.vendor')->first();

        return view('cart', compact('cart'));
    }
}
