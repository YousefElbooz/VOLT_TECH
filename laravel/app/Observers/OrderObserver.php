<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Events\OrderStatusChanged;

class OrderObserver
{
    public function created(Order $order): void
    {
        ActivityLog::log('ORDER_CREATED', "Order #{$order->tracking_reference} placed for \${$order->total_amount}.", $order->customer_id);

        Notification::sendToRole('super_admin', 'order_created', 'NEW ORDER PLACED', "Order #{$order->tracking_reference} for \${$order->total_amount} has been placed.", [
            'order_id' => $order->id,
            'tracking' => $order->tracking_reference,
        ]);
    }

    public function updated(Order $order): void
    {
        // Detect status changes and fire event
        if ($order->isDirty('status')) {
            $oldStatus = $order->getOriginal('status');
            $newStatus = $order->status;

            ActivityLog::log('ORDER_STATUS_CHANGED', "Order #{$order->tracking_reference} status: {$oldStatus} → {$newStatus}.");

            event(new OrderStatusChanged($order, $oldStatus, $newStatus, auth()->user()));
        }
    }
}
