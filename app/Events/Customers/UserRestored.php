<?php

namespace App\Events\Customers;

use App\Models\User;

class UserRestored
{
    public function __construct(
        public User $user,
    ) {}
}
