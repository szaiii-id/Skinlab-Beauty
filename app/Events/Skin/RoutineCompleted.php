<?php

namespace App\Events\Skin;

use App\Models\User;

class RoutineCompleted
{
    public function __construct(
        public User $user,
    ) {}
}
