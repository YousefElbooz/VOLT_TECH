<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->isAdmin();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->customer_id || $user->email === $order->customer_email || $user->hasRole('admin') || $user->isAdmin();
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->hasRole('admin') || $user->isAdmin();
    }
}
