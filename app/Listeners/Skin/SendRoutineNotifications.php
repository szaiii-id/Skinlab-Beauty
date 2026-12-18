<?php

declare(strict_types=1);

namespace App\Listeners\Skin;

use App\Events\Skin\RoutineCompleted;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendRoutineNotifications
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    public function onRoutineCompleted(RoutineCompleted $event): void
    {
        try {
            $this->fcmService->sendToUser(
                $event->user->id,
                'Routine Complete!',
                'Great job! You earned +5 Points today.',
                '/rewards'
            );
        } catch (Throwable $e) {
            Log::error('FCM Error: '.$e->getMessage());
        }
    }
}
