<?php

declare(strict_types=1);

namespace App\Events\Customers;

use App\Models\User;

class UserBanned
{
    public function __construct(
        public User $user,
        public string $reason,
        public ?string $description,
    ) {}
}
