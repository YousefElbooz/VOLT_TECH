<?php

namespace App\Listeners;

use App\Events\CancellationRequested;
use App\Models\Notification;

class NotifyCancellationRequest
{
    public function handle(CancellationRequested $event): void
    {
        $cr = $event->cancellationRequest;
        $cr->load(['order', 'requester']);

        $tracking = $cr->order ? $cr->order->tracking_reference : 'N/A';

        if ($cr->requester_role === 'customer') {
            // Customer requested cancellation → notify super admins
            Notification::sendToRole(
                'super_admin',
                'cancellation_request',
                "CANCELLATION REQUEST: ORDER #{$tracking}",
                "Customer '{$cr->requester->name}' requested cancellation. Reason: \"{$cr->reason}\"",
                [
                    'cancellation_request_id' => $cr->id,
                    'order_id' => $cr->order_id,
                    'requester_role' => 'customer',
                ]
            );
        } else {
            // Admin initiated cancellation → notify the customer
            $customerId = $cr->order ? $cr->order->customer_id : null;
            if ($customerId) {
                Notification::send(
                    $customerId,
                    'cancellation_request',
                    "CANCELLATION NOTICE: ORDER #{$tracking}",
                    "An admin has initiated a cancellation for your order. Proposed refund: \${$cr->proposed_refund}. Please review.",
                    [
                        'cancellation_request_id' => $cr->id,
                        'order_id' => $cr->order_id,
                        'proposed_refund' => $cr->proposed_refund,
                        'requester_role' => 'admin',
                    ]
                );
            }
        }
    }
}
