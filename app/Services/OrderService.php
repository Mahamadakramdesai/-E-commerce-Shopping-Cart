<?php

namespace App\Services;

use App\Models\{Cart, Order, Product};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Jobs\LowStockJob;

class OrderService
{
    public function placeOrder($user)
    {
        $cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty',
            ]);
        }

        return DB::transaction(function () use ($cart, $user) {

            // 🔒 Lock all related products in ONE query
            $productIds = $cart->items->pluck('product_id');

            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // ✅ Stock validation (NO extra queries)
            foreach ($cart->items as $item) {
                $product = $products[$item->product_id];

                if ($item->quantity > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'product' => "{$product->name} is out of stock",
                    ]);
                }
            }

            // 🧾 Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cart->items->sum(
                    fn ($i) => $i->quantity * $i->product->price
                ),
            ]);

            foreach ($cart->items as $item) {
                $product = $products[$item->product_id];

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                ]);

                $product->decrement('stock_quantity', $item->quantity);

                if ($product->stock_quantity < 5) {
                    LowStockJob::dispatch($product);
                }
            }

            $cart->items()->delete();

            return $order;
        });
    }
}
