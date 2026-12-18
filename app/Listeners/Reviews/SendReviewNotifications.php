<?php

declare(strict_types=1);

namespace App\Listeners\Reviews;

use App\Events\Reviews\ReviewSubmitted;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendReviewNotifications
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    public function onReviewSubmitted(ReviewSubmitted $event): void
    {
        $review = $event->review;

        try {
            $this->fcmService->sendToUser(
                $review->user_id,
                'Points Received!',
                'Thanks for your review! You earned +10 Points.',
                '/products/'.($review->product->slug ?? '')
            );
        } catch (Throwable $e) {
            Log::warning('Failed sending review notification', ['exception' => $e]);
        }
    }
}
