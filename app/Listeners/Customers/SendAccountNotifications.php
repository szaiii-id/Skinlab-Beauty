<?php

declare(strict_types=1);

namespace App\Listeners\Customers;

use App\Events\Customers\UserBanned;
use App\Events\Customers\UserRestored;
use App\Notifications\AccountBanned;
use App\Notifications\AccountRestored;

class SendAccountNotifications
{
    public function onUserBanned(UserBanned $event): void
    {
        $event->user->notify(new AccountBanned($event->reason, $event->description));
    }

    public function onUserRestored(UserRestored $event): void
    {
        $event->user->notify(new AccountRestored);
    }
}
