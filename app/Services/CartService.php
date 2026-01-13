<?php
namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Exception;

class CartService {
    public function addToCart($user, $productId, $qty)
    {
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $product = Product::findOrFail($productId);

        if ($qty > $product->stock) {
            throw new Exception("Only {$product->stock} items left in stock");
        }

        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $newQty = $item->quantity + $qty;

            if ($newQty > $product->stock) {
                throw new Exception("Cannot add more than available stock");
            }

            $item->update([
                'quantity' => $newQty
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $qty
            ]);
        }
    }

}