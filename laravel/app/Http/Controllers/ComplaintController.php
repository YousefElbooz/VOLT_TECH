<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\ActivityLog;

class ComplaintController extends Controller
{
    // ─── Customer Actions ───

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'cancellation_request_id' => 'nullable|exists:cancellation_requests,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:2000',
        ]);

        $complaint = Complaint::create([
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'cancellation_request_id' => $request->cancellation_request_id,
            'subject' => $request->subject,
            'body' => $request->body,
            'status' => 'open',
        ]);

        ActivityLog::log('COMPLAINT_FILED', "Customer filed complaint: \"{$request->subject}\".");

        \App\Models\Notification::sendToRole('super_admin', 'complaint', 'NEW COMPLAINT FILED', "Customer '" . auth()->user()->name . "' filed: \"{$request->subject}\"", [
            'complaint_id' => $complaint->id,
        ]);

        return redirect()->back()->with('success', 'YOUR COMPLAINT HAS BEEN SUBMITTED. WE WILL REVIEW IT SHORTLY.');
    }

    public function customerIndex()
    {
        $complaints = Complaint::where('user_id', auth()->id())->latest()->paginate(10);
        return view('customer.complaints', compact('complaints'));
    }

    // ─── Admin Actions ───

    public function adminIndex()
    {
        $complaints = Complaint::with(['user', 'order', 'cancellationRequest'])->latest()->paginate(15);
        return view('admin.complaints', compact('complaints'));
    }

    public function resolve(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:2000',
            'status' => 'required|in:under_review,resolved,closed',
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        \App\Models\Notification::send(
            $complaint->user_id,
            'complaint_update',
            'COMPLAINT UPDATE: ' . strtoupper($request->status),
            "Your complaint \"{$complaint->subject}\" has been updated to: " . strtoupper($request->status) . ".",
            ['complaint_id' => $complaint->id]
        );

        ActivityLog::log('COMPLAINT_RESOLVED', "Complaint #{$id} set to {$request->status}.");

        return redirect()->back()->with('success', "COMPLAINT #{$id} STATUS UPDATED TO " . strtoupper($request->status) . ".");
    }
}
