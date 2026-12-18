<?php

declare(strict_types=1);

namespace App\Listeners\Membership;

use App\Events\Membership\MembershipUpgraded;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendMembershipNotifications
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    public function onMembershipUpgraded(MembershipUpgraded $event): void
    {
        try {
            $this->fcmService->sendToUser(
                $event->user->id,
                "Level Up! Kamu sekarang {$event->newTier} Member",
                "Selamat! Nikmati keuntungan eksklusif dan bonus poin sebagai member {$event->newTier}.",
                '/rewards'
            );
        } catch (Throwable $e) {
            Log::warning('Membership push notification failed', ['exception' => $e]);
        }
    }
}
