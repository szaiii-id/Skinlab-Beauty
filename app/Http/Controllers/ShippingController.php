<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\UserAddress;
use App\Services\Orders\ShippingLabelService;
use App\Services\Shipping\ShipmentBookingService;
use App\Services\Shipping\ShipmentRatesService;
use App\Services\Shipping\ShipmentTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    public function __construct(
        protected ShipmentRatesService $ratesService,
        protected ShipmentBookingService $bookingService,
        protected ShipmentTrackingService $trackingService,
        protected ShippingLabelService $labelService
    ) {}

    /**
     * Check Shipping Rates
     */
    public function checkRates(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:user_addresses,id',
            'items' => 'required|array',
        ]);

        try {
            $address = UserAddress::where('user_id', $request->user()->id)
                ->findOrFail($request->address_id);

            if (empty($address->komerce_destination_id)) {
                return response()->json([
                    'message' => 'Alamat belum terverifikasi. Silakan perbarui alamat Anda.',
                ], 422);
            }

            $rates = $this->ratesService->calculateRates($address, $request->items);

            return response()->json(['rates' => $rates]);
        } catch (\Throwable $e) {
            Log::error('Shipping rate calculation failed', [
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json(['message' => __('errors.shipping')], 500);
        }
    }

    /**
     * Handle Webhook from Courier
     */
    public function handleWebhook(Request $request)
    {
        $expected = (string) config('services.komerce.webhook_token');

        if ($expected === '') {
            Log::warning('Komerce webhook received but KOMERCE_WEBHOOK_TOKEN is not configured.');

            return response()->json(['status' => 'error'], 503);
        }

        if (! hash_equals($expected, (string) $request->header('X-Webhook-Token'))) {
            Log::warning('Komerce webhook rejected: invalid token.', ['ip' => $request->ip()]);

            return response()->json(['status' => 'error'], 403);
        }

        try {
            $this->trackingService->updateStatusFromWebhook($request->all());

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            Log::error('Komerce webhook processing failed', ['exception' => $e]);

            return response()->json(['status' => 'error'], 500);
        }
    }
}
