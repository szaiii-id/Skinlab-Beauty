<?php

declare(strict_types=1);

namespace App\Events\Membership;

use App\Models\User;

class MembershipUpgraded
{
    public function __construct(
        public User $user,
        public string $newTier,
    ) {}
}
