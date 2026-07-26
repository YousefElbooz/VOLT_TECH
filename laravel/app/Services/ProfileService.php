<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;

class ProfileService
{
    protected $userRepository;
    protected $orderRepository;

    public function __construct(UserRepository $userRepository, OrderRepository $orderRepository)
    {
        $this->userRepository = $userRepository;
        $this->orderRepository = $orderRepository;
    }

    public function getProfileData($user): array
    {
        $orders = $this->orderRepository->getUserOrders($user->id, $user->email);
        return compact('user', 'orders');
    }

    public function updateProfileInfo($user, array $data)
    {
        $updatedUser = $this->userRepository->update($user, [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ]);

        ActivityLog::log('PROFILE_UPDATED', "User updated profile information.");

        return $updatedUser;
    }

    public function updatePassword($user, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $this->userRepository->update($user, [
            'password' => Hash::make($newPassword),
        ]);

        ActivityLog::log('PASSWORD_CHANGED', "User changed account password.");

        return true;
    }
}
