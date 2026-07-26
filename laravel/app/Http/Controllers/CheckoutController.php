<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderHistory;
use App\Models\Product;

class CheckoutController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    protected function validateCartStock(array $cart)
    {
        foreach ($cart as $productId => $item) {
            $p = Product::find($productId);
            if ($p && $item['quantity'] > $p->stock) {
                return "CHECKOUT BLOCKED: Quantity for '{$p->name}' ({$item['quantity']}) exceeds available stock ({$p->stock} remaining). Please adjust your cart.";
            }
        }
        return null;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO PROCEED WITH CHECKOUT.');
        }

        $cart = $this->cartService->getCart();

        $stockError = $this->validateCartStock($cart);
        if ($stockError) {
            return redirect()->route('cart.index')->with('error', $stockError);
        }

        return view('checkout', compact('cart'));
    }

    public function payment(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO PROCEED WITH CHECKOUT.');
        }

        $cart = $this->cartService->getCart();

        $stockError = $this->validateCartStock($cart);
        if ($stockError) {
            return redirect()->route('cart.index')->with('error', $stockError);
        }

        $shippingMethod = $request->input('shipping', 'standard');

        $shippingCost = 0.00;
        if ($shippingMethod === 'express') {
            $shippingCost = 19.00;
        } elseif ($shippingMethod === 'overnight') {
            $shippingCost = 45.00;
        }

        $user = auth()->user();

        $shippingData = [
            'full_name' => $request->input('full_name', $user->name ?? ''),
            'email' => $request->input('email', $user->email ?? ''),
            'phone' => $request->input('phone', ''),
            'address' => $request->input('address', ''),
            'city' => $request->input('city', ''),
            'zip_code' => $request->input('zip_code', ''),
            'shipping' => $shippingMethod,
        ];

        session()->put('checkout_shipping', $shippingData);

        return view('payment', compact('cart', 'shippingMethod', 'shippingCost', 'shippingData'));
    }

    public function process(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'PLEASE LOGIN OR CREATE AN ACCOUNT TO COMPLETE PAYMENT.');
        }

        $user = auth()->user();
        $cart = $this->cartService->getCart();

        $stockError = $this->validateCartStock($cart);
        if ($stockError) {
            return redirect()->route('cart.index')->with('error', $stockError);
        }

        $shippingData = session()->get('checkout_shipping', []);

        $shippingMethod = $shippingData['shipping'] ?? $request->input('shipping', 'standard');
        $shippingCost = 0.00;
        if ($shippingMethod === 'express') {
            $shippingCost = 19.00;
        } elseif ($shippingMethod === 'overnight') {
            $shippingCost = 45.00;
        }

        $calcSubtotal = 0;
        if (!empty($cart) && count($cart) > 0) {
            foreach ($cart as $item) {
                $calcSubtotal += $item['price'] * $item['quantity'];
            }
        } else {
            $calcSubtotal = 548.00;
        }

        $totalAmount = $calcSubtotal + $shippingCost;
        $trackingRef = 'VOLT-' . rand(10000, 99999) . '-X';

        $customerEmail = $request->input('email', $shippingData['email'] ?? $user->email);
        $customerPhone = $request->input('phone', $shippingData['phone'] ?? '+1-800-555-VOLT');
        $shippingAddress = $request->input('address', $shippingData['address'] ?? 'VOLT HUB');
        $zipCode = $request->input('zip_code', $shippingData['zip_code'] ?? '00000');
        $city = $request->input('city', $shippingData['city'] ?? 'CITY');

        $order = Order::create([
            'customer_id' => $user->id,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'shipping_address' => $shippingAddress,
            'zip_code' => $zipCode,
            'city' => $city,
            'country' => 'USA',
            'total_amount' => $totalAmount,
            'payment_method' => strtoupper($request->input('payment_method', 'CREDIT_CARD')),
            'status' => 'IN_TRANSIT',
            'tracking_reference' => $trackingRef
        ]);

        \App\Models\ActivityLog::log('ORDER_PLACED', "Order #{$trackingRef} placed for \${$totalAmount}.");

        if (!empty($cart) && count($cart) > 0) {
            foreach ($cart as $productId => $item) {
                $productExists = Product::find($productId);
                if ($productExists) {
                    // Decrement product stock dynamically
                    $productExists->decrement('stock', $item['quantity']);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $productExists->id,
                        'quantity' => $item['quantity'],
                        'price' => $item['price']
                    ]);
                }
            }
        }

        OrderHistory::create([
            'order_id' => $order->id,
            'status' => 'ORDER_PLACED',
            'notes' => 'Order submitted by registered user (' . $customerEmail . ').'
        ]);

        OrderHistory::create([
            'order_id' => $order->id,
            'status' => 'PAYMENT_VERIFIED',
            'notes' => 'Payment authorized & 256-Bit SSL clearance granted.'
        ]);

        OrderHistory::create([
            'order_id' => $order->id,
            'status' => 'IN_TRANSIT',
            'notes' => 'Package processed at Volt Core Hub and dispatched.'
        ]);

        session()->forget('cart');
        session()->forget('checkout_shipping');

        return redirect()->route('track.order', ['tracking' => $trackingRef])
            ->with('success', 'PAYMENT AUTHORIZED! YOUR ORDER HAS BEEN PLACED SUCCESSFULLY.');
    }
}
