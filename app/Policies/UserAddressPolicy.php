<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\UserAddress;

class UserAddressPolicy
{
    public function view(User $user, UserAddress $address): bool
    {
        return (int) $user->id === (int) $address->user_id;
    }

    public function update(User $user, UserAddress $address): bool
    {
        return (int) $user->id === (int) $address->user_id;
    }

    public function delete(User $user, UserAddress $address): bool
    {
        return (int) $user->id === (int) $address->user_id;
    }
}
