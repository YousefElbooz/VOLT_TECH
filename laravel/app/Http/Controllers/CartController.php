<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\UpdateCartRequest;
use App\Services\CartService;
use App\Models\Product;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('cart', compact('cart'));
    }

    public function add($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO ADD ITEMS TO YOUR CART.');
        }

        $product = Product::find($id);
        if ($product) {
            $cart = $this->cartService->getCart();
            $currentQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
            $newQty = $currentQty + 1;

            if ($newQty > $product->stock) {
                return redirect()->back()->with('error', "CANNOT ADD ITEM: Requested quantity ({$newQty}) exceeds available stock ({$product->stock} remaining).");
            }
        }

        $this->cartService->addToCart($id);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function update(UpdateCartRequest $request, $id)
    {
        $product = Product::find($id);
        $requestedQty = (int) $request->quantity;

        if ($product && $requestedQty > $product->stock) {
            return redirect()->back()->with('error', "STOCK LIMIT EXCEEDED: Requested quantity ({$requestedQty}) exceeds available stock ({$product->stock} remaining).");
        }

        $this->cartService->updateQuantity($id, $requestedQty);

        return redirect()->back()->with('success', 'Cart updated successfully');
    }

    public function remove($id)
    {
        $this->cartService->removeFromCart($id);

        return redirect()->back()->with('success', 'Product removed successfully');
    }
}
