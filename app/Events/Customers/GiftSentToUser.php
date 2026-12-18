<?php

declare(strict_types=1);

namespace App\Events\Customers;

use App\Models\User;
use App\Models\UserReward;

class GiftSentToUser
{
    public function __construct(
        public User $user,
        public UserReward $voucher,
        public string $rewardName,
    ) {}
}
