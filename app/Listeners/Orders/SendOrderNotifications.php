<?php

declare(strict_types=1);

namespace App\Listeners\Orders;

use App\Events\Orders\AdminOrderCancelled;
use App\Events\Orders\AdminOrderStatusChanged;
use App\Events\Orders\CancellationRejectedByAdmin;
use App\Events\Orders\CancellationRequestedByCustomer;
use App\Events\Orders\OrderCancelledByCustomer;
use App\Events\Orders\OrderPaid;
use App\Events\Orders\OrderPaymentFailed;
use App\Notifications\CancellationRejected;
use App\Notifications\OrderCancelled;
use App\Notifications\OrderStatusUpdated;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Customer-facing notifications for order lifecycle events.
 *
 * Domain services dispatch events after their transaction commits;
 * this listener owns every push/database notification for orders so
 * failures here can never roll back a completed domain action.
 */
class SendOrderNotifications
{
    public function __construct(
        protected FcmService $fcmService
    ) {}

    public function onOrderPaid(OrderPaid $event): void
    {
        $order = $event->order;

        $this->sendPush(
            $order->user_id,
            'Payment Confirmed!',
            "Order #{$order->order_number} is now being processed.",
            '/orders'
        );
    }

    public function onOrderPaymentFailed(OrderPaymentFailed $event): void
    {
        $order = $event->order;

        $this->sendPush(
            $order->user_id,
            'Payment Failed',
            "Order #{$order->order_number} was canceled due to payment failure.",
            '/orders'
        );
    }

    public function onOrderCancelledByCustomer(OrderCancelledByCustomer $event): void
    {
        $order = $event->order;

        $this->sendPush(
            $order->user_id,
            'Order Canceled',
            "Order #{$order->order_number} has been successfully canceled.",
            '/orders'
        );
    }

    public function onCancellationRequested(CancellationRequestedByCustomer $event): void
    {
        $order = $event->order;

        $this->sendPush(
            $order->user_id,
            'Cancellation Requested',
            'Request submitted. Waiting for admin approval.',
            '/orders'
        );
    }

    public function onAdminOrderStatusChanged(AdminOrderStatusChanged $event): void
    {
        $event->order->user?->notify(new OrderStatusUpdated($event->order));
    }

    public function onAdminOrderCancelled(AdminOrderCancelled $event): void
    {
        $event->order->user?->notify(new OrderCancelled($event->order));
    }

    public function onCancellationRejected(CancellationRejectedByAdmin $event): void
    {
        $event->order->user?->notify(new CancellationRejected($event->order));
    }

    private function sendPush(int|string $userId, string $title, string $body, string $link): void
    {
        try {
            $this->fcmService->sendToUser($userId, $title, $body, $link);
        } catch (Throwable $e) {
            Log::warning('Order push notification failed', [
                'user_id' => $userId,
                'title' => $title,
                'exception' => $e,
            ]);
        }
    }
}
