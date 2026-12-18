<?php

declare(strict_types=1);

namespace App\Listeners\Reviews;

use App\Events\Reviews\ReviewHiddenByAdmin;
use App\Events\Reviews\ReviewRepliedByAdmin;
use App\Notifications\ReviewHidden;
use App\Notifications\ReviewReplied;

class SendReviewModerationNotifications
{
    public function onReviewHidden(ReviewHiddenByAdmin $event): void
    {
        $event->review->user?->notify(new ReviewHidden($event->review));
    }

    public function onReviewReplied(ReviewRepliedByAdmin $event): void
    {
        $event->review->user?->notify(new ReviewReplied($event->review));
    }
}
