<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'zip_code',
        'city',
        'country',
        'total_amount',
        'refunded_amount',
        'payment_method',
        'status',
        'tracking_reference',
        'assigned_boxer_id',
        'assigned_delivery_id',
        'estimated_delivery_at',
        'packaged_at',
        'delivered_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'estimated_delivery_at' => 'datetime',
        'packaged_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class);
    }

    public function boxer()
    {
        return $this->belongsTo(User::class, 'assigned_boxer_id');
    }

    public function deliveryPerson()
    {
        return $this->belongsTo(User::class, 'assigned_delivery_id');
    }

    public function cancellationRequests()
    {
        return $this->hasMany(CancellationRequest::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function activeCancellation()
    {
        return $this->hasOne(CancellationRequest::class)->whereIn('status', ['pending', 'negotiating']);
    }
}
