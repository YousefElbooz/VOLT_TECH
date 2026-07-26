<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Models\Notification;

class NotifyOrderStatusChange
{
    public function handle(OrderStatusChanged $event): void
    {
        $order = $event->order;
        $changedBy = $event->changedBy;
        $newStatus = strtoupper($event->newStatus);
        $oldStatus = strtoupper($event->oldStatus);

        $isStaffAction = $changedBy && $changedBy->isStaff();

        if ($isStaffAction && $order->customer_id) {
            // Staff changed status → notify the customer
            Notification::send(
                $order->customer_id,
                'order_status_changed',
                "ORDER #{$order->tracking_reference} STATUS UPDATE",
                "Your order status has been changed from {$oldStatus} to {$newStatus}.",
                [
                    'order_id' => $order->id,
                    'old_status' => $event->oldStatus,
                    'new_status' => $event->newStatus,
                    'changed_by' => $changedBy->name,
                ]
            );
        }

        // Always notify super admins of status changes
        Notification::sendToRole(
            'super_admin',
            'order_status_changed',
            "ORDER #{$order->tracking_reference}: {$oldStatus} → {$newStatus}",
            "Order status changed" . ($changedBy ? " by {$changedBy->name}" : "") . ".",
            [
                'order_id' => $order->id,
                'old_status' => $event->oldStatus,
                'new_status' => $event->newStatus,
            ]
        );
    }
}
