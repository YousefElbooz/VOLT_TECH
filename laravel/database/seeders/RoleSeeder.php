<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create all Permissions
        $permissions = [
            'manage products',
            'manage reviews',
            'manage inventory',
            'manage orders',
            'package orders',
            'deliver orders',
            'oversee moderators',
            'oversee deliveries',
            'manage cancellations',
            'manage complaints',
            'view customers',
            'view activity log',
            'view asset vault',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // 2. Create Roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions($permissions); // All permissions

        $moderator = Role::firstOrCreate(['name' => 'moderator']);
        $moderator->syncPermissions(['manage products', 'manage reviews', 'view asset vault']);

        $headModerator = Role::firstOrCreate(['name' => 'head_moderator']);
        $headModerator->syncPermissions(['manage products', 'manage reviews', 'view asset vault', 'oversee moderators', 'view customers']);

        $stockManager = Role::firstOrCreate(['name' => 'stock_manager']);
        $stockManager->syncPermissions(['manage inventory']);

        $boxing = Role::firstOrCreate(['name' => 'boxing']);
        $boxing->syncPermissions(['manage orders', 'package orders']);

        $delivery = Role::firstOrCreate(['name' => 'delivery']);
        $delivery->syncPermissions(['manage orders', 'deliver orders']);

        $headDelivery = Role::firstOrCreate(['name' => 'head_delivery']);
        $headDelivery->syncPermissions(['manage orders', 'deliver orders', 'oversee deliveries']);

        $customer = Role::firstOrCreate(['name' => 'customer']);

        // Keep legacy 'admin' role for backward compatibility
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        // 3. Assign roles to existing users
        $users = User::all();
        foreach ($users as $user) {
            if ((int) $user->role === 1 || $user->email === 'elon.musk@x.com') {
                if (!$user->hasAnyRole(['super_admin', 'admin'])) {
                    $user->syncRoles(['super_admin']);
                }
            } else {
                if (!$user->hasAnyRole(['customer', 'moderator', 'head_moderator', 'stock_manager', 'boxing', 'delivery', 'head_delivery'])) {
                    $user->syncRoles(['customer']);
                }
            }
        }
    }
}
