<?php

declare(strict_types=1);

namespace App\Listeners\Customers;

use App\Events\Customers\GiftSentToUser;
use App\Notifications\GiftReceivedNotification;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendGiftNotifications
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    public function onGiftSent(GiftSentToUser $event): void
    {
        $event->user->notify(new GiftReceivedNotification(
            $event->rewardName,
            $event->voucher->code
        ));

        try {
            $this->fcmService->sendToUser(
                $event->user->id,
                'Hadiah untuk Anda',
                "Anda menerima {$event->rewardName}. Cek kode voucher di halaman Reward.",
                '/rewards'
            );
        } catch (Throwable $e) {
            Log::warning('Gift push notification failed', ['exception' => $e]);
        }
    }
}
