<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackOrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $trackingQuery = trim($request->input('tracking', ''));
        $showAll = $request->has('show_all') || $request->input('view') === 'all';

        $userOrders = collect();
        if ($user) {
            $userOrders = Order::with(['orderItems.product', 'histories'])
                ->where(function($q) use ($user) {
                    $q->where('customer_id', $user->id)
                      ->orWhere('customer_email', $user->email);
                })
                ->latest()
                ->get();
        }

        $selectedOrder = null;

        if (!empty($trackingQuery)) {
            $selectedOrder = Order::with(['orderItems.product', 'histories'])
                ->where(function($q) use ($trackingQuery) {
                    $q->where('tracking_reference', $trackingQuery)
                      ->orWhere('customer_email', $trackingQuery)
                      ->orWhere('id', $trackingQuery);
                })
                ->first();
        }

        if (!$selectedOrder && $userOrders->isNotEmpty()) {
            $selectedOrder = $userOrders->first();
        }

        if (!$selectedOrder) {
            $selectedOrder = Order::with(['orderItems.product', 'histories'])->latest()->first();
        }

        return view('track-order', compact('selectedOrder', 'userOrders', 'trackingQuery', 'showAll'));
    }
}
