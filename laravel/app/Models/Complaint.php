<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'cancellation_request_id',
        'subject',
        'body',
        'status',
        'admin_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function cancellationRequest()
    {
        return $this->belongsTo(CancellationRequest::class);
    }
}
