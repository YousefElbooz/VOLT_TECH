<?php

namespace App\Policies;

use App\Models\User;

class CartPolicy
{
    public function view(?User $user): bool
    {
        return true;
    }

    public function modify(?User $user): bool
    {
        return true;
    }
}
