<?php

namespace App\Events;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class OrderStatusChanged
{
    use Dispatchable;

    public Order $order;
    public string $oldStatus;
    public string $newStatus;
    public ?User $changedBy;

    public function __construct(Order $order, string $oldStatus, string $newStatus, ?User $changedBy = null)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->changedBy = $changedBy;
    }
}
