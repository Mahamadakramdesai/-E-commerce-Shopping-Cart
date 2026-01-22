<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Jobs\LowStockJob;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function addProduct(int $productId): void
    {
        $product = Product::findOrFail($productId);

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $currentQty = $item?->quantity ?? 0;
        $newQty = $currentQty + 1;

        if ($newQty > $product->stock_quantity) {
            throw new \DomainException('Product stock limit reached');
        }

        if ($item) {
            $item->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }
    }

    public function updateQuantity(int $itemId, string $type): void
    {
        $item = Auth::user()
            ->cart
            ->items()
            ->findOrFail($itemId);

        if ($type === 'increase') {
            if ($item->quantity + 1 > $item->product->stock_quantity) {
                throw new \DomainException('Insufficient stock');
            }
            $item->increment('quantity');
        }

        if ($type === 'decrease') {
            $item->quantity > 1
                ? $item->decrement('quantity')
                : $item->delete();
        }
    }

    public function removeItem(int $itemId): void
    {
        Auth::user()
            ->cart
            ->items()
            ->findOrFail($itemId)
            ->delete();
    }
}
