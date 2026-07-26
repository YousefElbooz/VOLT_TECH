<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 1)->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $sampleLogs = [
            [
                'user_id' => $adminId,
                'action' => 'LOGIN',
                'details' => 'Admin authenticated into system control panel.',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subMinutes(5),
            ],
            [
                'user_id' => null,
                'action' => 'ORDER_PLACED',
                'details' => 'Order #VOLT-88210-X placed for $349.00.',
                'ip_address' => '192.168.1.45',
                'created_at' => Carbon::now()->subMinutes(12),
            ],
            [
                'user_id' => null,
                'action' => 'PAYMENT_FAILED',
                'details' => 'Card authorization failed for order checkout.',
                'ip_address' => '192.168.1.88',
                'created_at' => Carbon::now()->subMinutes(25),
            ],
            [
                'user_id' => $adminId,
                'action' => 'STOCK_UPDATE',
                'details' => 'Stock updated for Precision_Strike Mouse to 120 units.',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subHours(1),
            ],
            [
                'user_id' => $adminId,
                'action' => 'PRODUCT_CREATED',
                'details' => 'Created new product Volt_Mech Pro Keyboard.',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subHours(2),
            ],
            [
                'user_id' => null,
                'action' => 'UNAUTHORIZED_ACCESS',
                'details' => 'Blocked access attempt to restricted endpoint /admin/vault.',
                'ip_address' => '45.142.120.9',
                'created_at' => Carbon::now()->subHours(3),
            ],
        ];

        foreach ($sampleLogs as $log) {
            ActivityLog::create($log);
        }
    }
}
