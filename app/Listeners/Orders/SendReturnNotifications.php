<?php

declare(strict_types=1);

namespace App\Listeners\Orders;

use App\Events\Orders\ReturnRequestApprovedByAdmin;
use App\Events\Orders\ReturnRequestRejectedByAdmin;
use App\Notifications\ReturnRequestApproved;
use App\Notifications\ReturnRequestRejected;

class SendReturnNotifications
{
    public function onReturnApproved(ReturnRequestApprovedByAdmin $event): void
    {
        $event->returnRequest->order?->user?->notify(new ReturnRequestApproved($event->returnRequest));
    }

    public function onReturnRejected(ReturnRequestRejectedByAdmin $event): void
    {
        $event->returnRequest->order?->user?->notify(new ReturnRequestRejected($event->returnRequest));
    }
}
