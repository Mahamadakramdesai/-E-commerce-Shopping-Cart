<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use Inertia\Inertia;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        try {
            $this->cartService->addProduct($request->product_id);
        } catch (\DomainException $e) {
            return back()->withErrors([
                'product_id' => $e->getMessage()
            ]);
        }

        return back()->with('success', 'Product added to cart');
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'type' => 'required|in:increase,decrease',
        ]);

        try {
            $this->cartService->updateQuantity(
                $request->item_id,
                $request->type
            );
        } catch (\DomainException $e) {
            return back()->withErrors([
                'cart' => $e->getMessage()
            ]);
        }

        return back();
    }

    public function remove($id)
    {
        $this->cartService->removeItem($id);

        return back()->with('success', 'Item removed');
    }
}
