<?php

namespace App\Http\Controllers;

use App\Models\Order;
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
     * Request Pickup (Booking)
     */
    public function requestPickup($orderId)
    {
        try {
            $order = Order::with(['shippingAddress', 'items.productVariant'])
                ->where('id', $orderId)
                ->orWhere('order_number', $orderId)
                ->firstOrFail();

            $data = $this->bookingService->bookShipment($order);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking Successful! Tracking Number: '.$data['order_no'],
                'data' => $data,
            ]);

        } catch (\Throwable $e) {
            Log::error('Shipping booking failed', ['order_id' => $orderId, 'exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.admin_booking')], 500);
        }
    }

    /**
     * Print Shipping Label
     */
    public function getLabel($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $url = $this->labelService->generate($order);

            return response()->json([
                'status' => 'success',
                'message' => 'Label generated',
                'url' => $url,
            ]);
        } catch (\Throwable $e) {
            Log::error('Shipping label generation failed', ['order_id' => $orderId, 'exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.admin_label')], 500);
        }
    }

    /**
     * Track Shipment
     */
    public function trackShipment($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $data = $this->trackingService->trackShipment($order);

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('Shipment tracking failed', ['order_id' => $orderId, 'exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.shipping')], 500);
        }
    }

    /**
     * Cancel Shipment
     */
    public function cancelShipment($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $this->bookingService->cancelBooking($order);

            return response()->json([
                'status' => 'success',
                'message' => 'Shipment canceled successfully.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Shipment cancellation failed', ['order_id' => $orderId, 'exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.admin_cancel')], 500);
        }
    }

    /**
     * Get Order Detail (From Komerce)
     */
    public function getOrderDetail($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $data = $this->trackingService->getOrderDetail($order);

            return response()->json([
                'status' => 'success',
                'local_status' => $order->order_status?->value,
                'komerce_data' => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('Shipping order detail failed', ['order_id' => $orderId, 'exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.shipping')], 500);
        }
    }

    /**
     * Admin: Schedule Pickup
     */
    public function schedulePickup(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'pickup_date' => 'required|date_format:Y-m-d',
            'pickup_time' => 'required',
            'pickup_vehicle' => 'required|in:Motor,Mobil,Truk',
        ]);

        try {
            $data = $this->bookingService->schedulePickup(
                $request->order_ids,
                $request->pickup_date,
                $request->pickup_time,
                $request->pickup_vehicle
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Pickup Scheduled Successfully!',
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            Log::error('Pickup scheduling failed', ['exception' => $e]);

            return response()->json(['status' => 'error', 'message' => __('errors.admin_schedule')], 500);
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
