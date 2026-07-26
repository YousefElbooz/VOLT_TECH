<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderHistory;
use Carbon\Carbon;

class OrderRepository
{
    public function getPaginatedOrders(int $perPage = 15)
    {
        return Order::with(['orderItems.product', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id)
    {
        return Order::findOrFail($id);
    }

    public function updateStatus(Order $order, string $status, float $refundedAmount)
    {
        $order->update([
            'status' => $status,
            'refunded_amount' => $refundedAmount,
        ]);

        OrderHistory::create([
            'order_id' => $order->id,
            'status' => $status,
            'notes' => "Status updated to {$status}. Refunded: \${$refundedAmount}"
        ]);

        return $order;
    }

    public function getTotalRevenue(): float
    {
        $grossRevenue = Order::sum('total_amount');
        $totalRefunds = Order::sum('refunded_amount');
        return (float) max(0, $grossRevenue - $totalRefunds);
    }

    public function getActiveOrdersCount(): int
    {
        return Order::whereIn('status', ['pending', 'IN_TRANSIT', 'ORDER_PLACED', 'PROCESSING'])->count();
    }

    public function getSalesLast7Days()
    {
        $sales = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayName = strtoupper($date->format('D'));
            $isToday = ($i === 0);

            $dayGross = Order::whereDate('created_at', $date->toDateString())->sum('total_amount');
            $dayRefund = Order::whereDate('created_at', $date->toDateString())->sum('refunded_amount');
            $dayTotal = max(0, $dayGross - $dayRefund);

            $sales->push([
                'day' => $dayName,
                'date' => $date->format('M d'),
                'total' => (float) $dayTotal,
                'is_today' => $isToday,
            ]);
        }
        return $sales;
    }

    public function getRecentOrders(int $limit = 10)
    {
        return Order::with(['orderItems.product', 'user'])
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getUserOrders(int $userId, string $userEmail)
    {
        return Order::with(['orderItems.product'])
            ->where('customer_id', $userId)
            ->orWhere('customer_email', $userEmail)
            ->latest()
            ->get();
    }
}
