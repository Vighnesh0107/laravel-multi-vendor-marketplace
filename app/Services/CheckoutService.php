<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Events\OrderPlaced;
use Illuminate\Support\Facades\DB;

class CheckoutService {

    public function checkout($user) {

        return DB::transaction(function () use ($user) {

            $cart = $user->cart()->with('items.product.vendor')->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw new \Exception("Cart empty");
            }

            $grouped = $cart->items->groupBy(fn($item) => $item->product->vendor_id);

            $orders = [];

            foreach ($grouped as $vendorId => $items) {

                $total = 0;

                foreach ($items as $item) {
                    if ($item->quantity > $item->product->stock) {
                        throw new \Exception("Stock changed for " . $item->product->name);
                    }
                    $total += $item->product->price * $item->quantity;
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'vendor_id' => $vendorId,
                    'total' => $total,
                    'status' => 'paid'
                ]);

                event(new OrderPlaced($order));

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product->id,
                        'product_name' => $item->product->name,
                        'price' => $item->product->price,
                        'quantity' => $item->quantity,
                    ]);

                    $item->product->decrement('stock', $item->quantity);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'status' => 'paid'
                ]);

                $orders[] = $order;
            }

            $cart->items()->delete();

            return $orders;
        });
    }
}
