<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ActivityLog;

class DeliveryController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $isHead = $user->hasRole('head_delivery');

        // Delivery person sees only their assigned orders
        // Head delivery sees all delivery orders
        $query = Order::with(['orderItems.product', 'user', 'boxer'])
            ->whereIn('status', ['PACKAGED', 'IN_TRANSIT']);

        if (!$isHead && !$user->hasRole('super_admin')) {
            $query->where('assigned_delivery_id', $user->id);
        }

        $activeDeliveries = $query->latest()->paginate(15);

        // Recently delivered
        $deliveredQuery = Order::with(['orderItems.product', 'user'])
            ->where('status', 'DELIVERED');

        if (!$isHead && !$user->hasRole('super_admin')) {
            $deliveredQuery->where('assigned_delivery_id', $user->id);
        }

        $recentDelivered = $deliveredQuery->latest()->take(10)->get();

        // Head delivery: check overdue deliveries
        $overdueCount = 0;
        if ($isHead || $user->hasRole('super_admin')) {
            $overdueCount = Order::whereIn('status', ['PACKAGED', 'IN_TRANSIT'])
                ->whereNotNull('estimated_delivery_at')
                ->where('estimated_delivery_at', '<', now())
                ->count();
        }

        return view('staff.delivery.dashboard', compact('activeDeliveries', 'recentDelivered', 'overdueCount', 'isHead'));
    }

    public function markDelivered($id)
    {
        $order = Order::findOrFail($id);

        // Only assigned delivery person or head_delivery/super_admin can mark delivered
        $user = auth()->user();
        if ($order->assigned_delivery_id !== $user->id && !$user->hasAnyRole(['head_delivery', 'super_admin'])) {
            return redirect()->back()->withErrors(['error' => 'YOU ARE NOT ASSIGNED TO THIS DELIVERY.']);
        }

        $order->update([
            'status' => 'DELIVERED',
            'delivered_at' => now(),
        ]);

        ActivityLog::log('ORDER_DELIVERED', "Order #{$order->tracking_reference} delivered by {$user->name}.");

        return redirect()->back()->with('success', "ORDER #{$order->tracking_reference} MARKED AS DELIVERED.");
    }
}
