<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123'); // Default password for all

        $roles = [
            'super_admin' => [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'superadmin@volttech.com',
            ],
            'moderator' => [
                'first_name' => 'John',
                'last_name' => 'Moderator',
                'email' => 'moderator@volttech.com',
            ],
            'head_moderator' => [
                'first_name' => 'Sarah',
                'last_name' => 'HeadMod',
                'email' => 'headmoderator@volttech.com',
            ],
            'stock_manager' => [
                'first_name' => 'Mike',
                'last_name' => 'Stock',
                'email' => 'stock@volttech.com',
            ],
            'boxing' => [
                'first_name' => 'Dave',
                'last_name' => 'Boxer',
                'email' => 'boxing@volttech.com',
            ],
            'delivery' => [
                'first_name' => 'Alex',
                'last_name' => 'Driver',
                'email' => 'delivery@volttech.com',
            ],
            'head_delivery' => [
                'first_name' => 'Chris',
                'last_name' => 'HeadDriver',
                'email' => 'headdelivery@volttech.com',
            ],
            'customer' => [
                'first_name' => 'Test',
                'last_name' => 'Customer',
                'email' => 'customer@volttech.com',
            ],
        ];

        foreach ($roles as $roleName => $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name'],
                    'password' => $password,
                    'phone' => '1234567890',
                    'role' => $roleName === 'super_admin' ? 1 : 0, // Fallback for legacy
                ]
            );

            // Assign the Spatie role
            if (!$user->hasRole($roleName)) {
                $user->syncRoles([$roleName]);
            }
        }
    }
}
