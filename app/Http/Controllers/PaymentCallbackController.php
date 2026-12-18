<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Orders\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    protected OrderService $orderService;

    /**
     * Inject OrderService.
     * The controller delegates all business logic (Points, Stock, etc.) to this service.
     */
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Handle Incoming Webhook from Midtrans.
     *
     * Authenticity is verified with the documented signature:
     * sha512(order_id . status_code . gross_amount . server_key)
     * compared in constant time against the payload's signature_key.
     * The installed SDK's Notification class does not verify the
     * signature (it only re-fetches status over the API), so the
     * check is done explicitly here and fails closed.
     */
    public function handle(Request $request)
    {
        $serverKey = (string) config('midtrans.server_key');

        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        $expectedSignature = $serverKey !== ''
            ? hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey)
            : '';

        if ($orderId === '' || $statusCode === '' || $grossAmount === ''
            || $signatureKey === '' || $expectedSignature === ''
            || ! hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans callback rejected: invalid signature', [
                'order_id' => $orderId,
            ]);

            return response(['message' => 'Invalid notification signature'], 400);
        }

        $status = (string) $request->input('transaction_status', '');
        $type = (string) $request->input('payment_type', '');
        $fraud = (string) $request->input('fraud_status', '');

        // Eager loading mirrors what the service needs: items for
        // stock restoration on failure, user for point grants.
        $order = Order::with(['items.productVariant', 'user'])
            ->where('order_number', $orderId)
            ->first();

        if (! $order) {
            Log::warning("Callback received for unknown Order ID: {$orderId}");

            return response(['message' => 'Order not found'], 404);
        }

        Log::info("Midtrans Callback: Order #{$orderId} Status: [{$status}]");

        try {
            if ($status === 'capture') {
                if ($type === 'credit_card') {
                    if ($fraud === 'challenge') {
                        $order->update(['payment_status' => 'pending']);
                    } else {
                        $this->orderService->processPaymentSuccess($order);
                    }
                }
            } elseif ($status === 'settlement') {
                $this->orderService->processPaymentSuccess($order);
            } elseif ($status === 'pending') {
                $order->update(['payment_status' => 'pending']);
            } elseif (in_array($status, ['deny', 'expire', 'cancel'], true)) {
                $this->orderService->processPaymentFailure($order);
            }

            return response(['message' => 'OK']);

        } catch (\Exception $e) {
            Log::error("Error processing callback for Order #{$orderId}: ".$e->getMessage());

            return response(['message' => 'Internal Server Error'], 500);
        }
    }
}
