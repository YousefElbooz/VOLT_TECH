<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Order;

class UserRepository
{
    public function create(array $data)
    {
        return User::create($data);
    }

    public function findById(int $id)
    {
        return User::findOrFail($id);
    }

    public function update(User $user, array $data)
    {
        $user->update($data);
        return $user;
    }

    public function getCustomersList()
    {
        return User::where('role', 0)
            ->get()
            ->map(function ($user) {
                $lastOrder = Order::where('customer_id', $user->id)
                    ->orWhere('customer_email', $user->email)
                    ->latest()
                    ->first();

                $totalSpent = Order::where('customer_id', $user->id)
                    ->orWhere('customer_email', $user->email)
                    ->get()
                    ->sum(function ($ord) {
                        return max(0, $ord->total_amount - $ord->refunded_amount);
                    });

                $orderCount = Order::where('customer_id', $user->id)
                    ->orWhere('customer_email', $user->email)
                    ->count();

                $user->last_order_date = $lastOrder ? $lastOrder->created_at : null;
                $user->total_spent = $totalSpent;
                $user->order_count = $orderCount;
                return $user;
            })
            ->sortBy(function ($user) {
                return $user->last_order_date ? $user->last_order_date->timestamp : 0;
            })
            ->values();
    }
}
