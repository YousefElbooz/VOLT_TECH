<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellationRequest extends Model
{
    protected $fillable = [
        'order_id',
        'requested_by',
        'requester_role',
        'reason',
        'proposed_refund',
        'status',
        'admin_response',
    ];

    protected $casts = [
        'proposed_refund' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isNegotiating(): bool
    {
        return $this->status === 'negotiating';
    }
}
