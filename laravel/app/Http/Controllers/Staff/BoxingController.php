<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\ActivityLog;

class BoxingController extends Controller
{
    public function dashboard()
    {
        // Orders ready for packaging (status PROCESSING or ORDER_PLACED)
        $pendingPackaging = Order::with(['orderItems.product', 'user'])
            ->whereIn('status', ['PROCESSING', 'ORDER_PLACED', 'pending'])
            ->whereNull('packaged_at')
            ->latest()
            ->paginate(15);

        // Recently packaged orders
        $packaged = Order::with(['orderItems.product', 'user', 'deliveryPerson'])
            ->where('status', 'PACKAGED')
            ->latest()
            ->take(10)
            ->get();

        // Delivery personnel available
        $deliveryStaff = User::role('delivery')->get();

        return view('staff.boxing.dashboard', compact('pendingPackaging', 'packaged', 'deliveryStaff'));
    }

    public function packageOrder(Request $request, $id)
    {
        $request->validate([
            'delivery_person_id' => 'required|exists:users,id',
            'estimated_days' => 'nullable|integer|min:1|max:30',
        ]);

        $order = Order::findOrFail($id);

        $estimatedDays = (int) ($request->estimated_days ?? 5);

        $order->update([
            'status' => 'PACKAGED',
            'assigned_boxer_id' => auth()->id(),
            'packaged_at' => now(),
            'assigned_delivery_id' => $request->delivery_person_id,
            'estimated_delivery_at' => now()->addDays($estimatedDays),
        ]);

        ActivityLog::log('ORDER_PACKAGED', "Order #{$order->tracking_reference} packaged by " . auth()->user()->name . ". Assigned to delivery ID #{$request->delivery_person_id}.");

        return redirect()->back()->with('success', "ORDER #{$order->tracking_reference} PACKAGED AND ASSIGNED TO DELIVERY.");
    }

    public function transitOrder($id)
    {
        $order = Order::findOrFail($id);

        $order->update(['status' => 'IN_TRANSIT']);

        ActivityLog::log('ORDER_IN_TRANSIT', "Order #{$order->tracking_reference} set to IN_TRANSIT by " . auth()->user()->name . ".");

        return redirect()->back()->with('success', "ORDER #{$order->tracking_reference} IS NOW IN TRANSIT.");
    }
}
