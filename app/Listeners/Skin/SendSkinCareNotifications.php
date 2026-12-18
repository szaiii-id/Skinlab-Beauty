<?php

declare(strict_types=1);

namespace App\Listeners\Skin;

use App\Events\Skin\SkinCareRecommendedToUser;
use App\Notifications\SkinCareRecommendation;

class SendSkinCareNotifications
{
    public function onSkinCareRecommended(SkinCareRecommendedToUser $event): void
    {
        $event->user->notify(new SkinCareRecommendation($event->product, $event->message));
    }
}
