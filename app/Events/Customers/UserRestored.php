<?php

declare(strict_types=1);

namespace App\Events\Customers;

use App\Models\User;

class UserRestored
{
    public function __construct(
        public User $user,
    ) {}
}
