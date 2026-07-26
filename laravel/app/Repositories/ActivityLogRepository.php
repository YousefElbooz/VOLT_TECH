<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use Carbon\Carbon;

class ActivityLogRepository
{
    public function getFilteredLogs(array $filters, int $perPage = 15)
    {
        $query = ActivityLog::with('user');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['event_type']) && $filters['event_type'] !== 'ALL_EVENTS') {
            $query->where('action', $filters['event_type']);
        }

        if (!empty($filters['days'])) {
            $days = (int) $filters['days'];
            if ($days > 0) {
                $query->where('created_at', '>=', Carbon::now()->subDays($days));
            }
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function getAllLogs()
    {
        return ActivityLog::with('user')->latest()->get();
    }

    public function getTotalRequests24H(): int
    {
        return ActivityLog::where('created_at', '>=', Carbon::now()->subHours(24))->count();
    }

    public function getFailureRate(): string
    {
        $totalLogsCount = ActivityLog::count();
        $failedCount = ActivityLog::whereIn('action', ['LOGIN_FAILED', 'PAYMENT_FAILED', 'UNAUTHORIZED_ACCESS'])->count();
        return $totalLogsCount > 0 ? number_format(($failedCount / $totalLogsCount) * 100, 2) : '0.00';
    }

    public function getDistinctEventTypes()
    {
        return ActivityLog::distinct()->pluck('action')->toArray();
    }
}
