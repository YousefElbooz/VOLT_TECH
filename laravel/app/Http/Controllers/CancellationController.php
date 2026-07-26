<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CancellationRequest;
use App\Models\Complaint;
use App\Models\ActivityLog;
use App\Events\CancellationRequested;

class CancellationController extends Controller
{
    // ─── Customer Actions ───

    public function requestCancellation(Request $request, $orderId)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $order = Order::where('customer_id', auth()->id())->findOrFail($orderId);

        // Can only cancel if not already delivered or cancelled
        if (in_array($order->status, ['DELIVERED', 'CANCELLED'])) {
            return redirect()->back()->withErrors(['error' => 'THIS ORDER CANNOT BE CANCELLED.']);
        }

        // Check if there's already a pending cancellation
        if ($order->activeCancellation) {
            return redirect()->back()->withErrors(['error' => 'A CANCELLATION REQUEST IS ALREADY PENDING.']);
        }

        $cr = CancellationRequest::create([
            'order_id' => $order->id,
            'requested_by' => auth()->id(),
            'requester_role' => 'customer',
            'reason' => $request->reason,
            'proposed_refund' => $order->total_amount,
            'status' => 'pending',
        ]);

        // Update order status to reflect pending cancellation
        $order->update(['status' => 'CANCELLATION_PENDING']);

        event(new CancellationRequested($cr));

        ActivityLog::log('CANCELLATION_REQUESTED', "Customer requested cancellation for order #{$order->tracking_reference}.");

        return redirect()->back()->with('success', "CANCELLATION REQUEST SUBMITTED FOR ORDER #{$order->tracking_reference}. AWAITING ADMIN REVIEW.");
    }

    public function viewNegotiation($cancellationId)
    {
        $cr = CancellationRequest::with(['order.orderItems.product', 'requester'])
            ->where(function ($q) {
                $q->where('requested_by', auth()->id())
                  ->orWhereHas('order', function ($oq) {
                      $oq->where('customer_id', auth()->id());
                  });
            })
            ->findOrFail($cancellationId);

        $complaints = Complaint::where('cancellation_request_id', $cr->id)->latest()->get();

        return view('customer.negotiation', compact('cr', 'complaints'));
    }

    public function acceptRefund($cancellationId)
    {
        $cr = CancellationRequest::with('order')
            ->whereHas('order', function ($q) {
                $q->where('customer_id', auth()->id());
            })
            ->findOrFail($cancellationId);

        $cr->update(['status' => 'approved']);

        $cr->order->update([
            'status' => 'CANCELLED',
            'refunded_amount' => $cr->proposed_refund,
        ]);

        ActivityLog::log('CANCELLATION_ACCEPTED', "Customer accepted refund of \${$cr->proposed_refund} for order #{$cr->order->tracking_reference}.");

        return redirect()->route('profile')->with('success', "REFUND OF \${$cr->proposed_refund} ACCEPTED. ORDER CANCELLED.");
    }

    // ─── Admin Actions ───

    public function adminIndex()
    {
        $cancellations = CancellationRequest::with(['order', 'requester'])
            ->latest()
            ->paginate(15);

        return view('admin.cancellations', compact('cancellations'));
    }

    public function adminApprove(Request $request, $id)
    {
        $cr = CancellationRequest::with('order')->findOrFail($id);

        $refundAmount = $request->input('refund_amount', $cr->order->total_amount);

        $cr->update([
            'status' => 'approved',
            'admin_response' => $request->input('admin_response', 'Cancellation approved.'),
            'proposed_refund' => $refundAmount,
        ]);

        $cr->order->update([
            'status' => 'CANCELLED',
            'refunded_amount' => $refundAmount,
        ]);

        ActivityLog::log('CANCELLATION_APPROVED', "Admin approved cancellation for order #{$cr->order->tracking_reference}. Refunded: \${$refundAmount}.");

        // Notify customer
        \App\Models\Notification::send(
            $cr->order->customer_id,
            'cancellation_approved',
            "CANCELLATION APPROVED: ORDER #{$cr->order->tracking_reference}",
            "Your cancellation has been approved. Refund: \${$refundAmount}.",
            ['order_id' => $cr->order_id, 'refund' => $refundAmount]
        );

        return redirect()->back()->with('success', "CANCELLATION APPROVED. REFUND: \${$refundAmount}.");
    }

    public function adminReject(Request $request, $id)
    {
        $cr = CancellationRequest::with('order')->findOrFail($id);

        $cr->update([
            'status' => 'rejected',
            'admin_response' => $request->input('admin_response', 'Cancellation rejected.'),
        ]);

        // Restore original order status
        $cr->order->update(['status' => 'PROCESSING']);

        ActivityLog::log('CANCELLATION_REJECTED', "Admin rejected cancellation for order #{$cr->order->tracking_reference}.");

        \App\Models\Notification::send(
            $cr->order->customer_id,
            'cancellation_rejected',
            "CANCELLATION REJECTED: ORDER #{$cr->order->tracking_reference}",
            "Your cancellation request was rejected. Reason: {$cr->admin_response}",
            ['order_id' => $cr->order_id]
        );

        return redirect()->back()->with('success', "CANCELLATION REJECTED FOR ORDER #{$cr->order->tracking_reference}.");
    }

    public function adminInitiateCancel(Request $request, $orderId)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
            'proposed_refund' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($orderId);

        $cr = CancellationRequest::create([
            'order_id' => $order->id,
            'requested_by' => auth()->id(),
            'requester_role' => 'admin',
            'reason' => $request->reason,
            'proposed_refund' => $request->proposed_refund,
            'status' => 'negotiating',
        ]);

        $order->update(['status' => 'ADMIN_CANCEL_NEGOTIATION']);

        event(new CancellationRequested($cr));

        ActivityLog::log('ADMIN_CANCEL_INITIATED', "Admin initiated cancellation for order #{$order->tracking_reference}. Proposed refund: \${$request->proposed_refund}.");

        return redirect()->back()->with('success', "CANCELLATION INITIATED FOR ORDER #{$order->tracking_reference}. CUSTOMER NOTIFIED.");
    }
}
