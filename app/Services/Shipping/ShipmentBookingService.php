<?php

declare(strict_types=1);

namespace App\Services\Shipping;

use App\Enums\OrderStatus;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Courier booking lifecycle: book (get AWB), schedule pickup, and
 * cancel a booking with Komerce.
 */
class ShipmentBookingService
{
    public function __construct(
        protected KomerceClient $client
    ) {}

    /**
     * Request Pickup / Booking Courier (Get Resi)
     */
    public function bookShipment(Order $order): array
    {
        if ($order->shipping_tracking_number) {
            throw new Exception("Order is already booked with tracking number: {$order->shipping_tracking_number}");
        }

        $payload = $this->prepareBookingPayload($order);

        $response = $this->client->bookingPost('/orders/store', $payload);

        $result = $response->json();

        // Log::info('KOMERCE API RESPONSE:', $result); // Dapat diaktifkan untuk debugging di production

        // Memastikan API sukses dan AWB ada di dalam respon
        if ($response->successful() && ($result['meta']['code'] ?? 0) == 201) {

            $data = $result['data'];

            // Mengambil Resi (AWB) dengan Fallback key: order_no, awb, atau resi
            $noResi = $data['order_no'] ?? $data['awb'] ?? $data['resi'] ?? null;

            if (empty($noResi)) {
                // Terjadi jika API sukses tapi tidak mengembalikan data resi
                throw new Exception('Komerce sukses, tapi Nomor Resi (AWB) tidak ditemukan di respon.');
            }

            // Menyimpan AWB ke kolom yang benar
            $order->update([
                'shipping_tracking_number' => $noResi,
                'komerce_order_id' => $data['order_id'],
                // 'order_status'             => 'shipped' // Ubah status setelah booking berhasil
            ]);

            return $data;
        }

        // Melempar error jika ada masalah di API (misal 404/400/API Key salah)
        throw new Exception('Booking Failed: '.($result['meta']['message'] ?? 'Unknown API Error'));
    }

    /**
     * Cancel Shipment Booking
     */
    public function cancelBooking(Order $order): void
    {
        if (! $order->shipping_tracking_number) {
            throw new Exception('No shipment to cancel.');
        }

        $payload = [
            'order_no' => $order->shipping_tracking_number,
            'reason' => 'Canceled by Admin',
        ];

        $response = $this->client->bookingPut('/orders/cancel', $payload);

        if ($response->successful()) {
            $order->update([
                'shipping_tracking_number' => null,
                'shipping_label_url' => null,
                'komerce_order_id' => null,
                'order_status' => Order::STATUS_CANCELLED,
            ]);

            return;
        }

        throw new Exception('Cancellation Failed: '.($response->json()['meta']['message'] ?? 'Unknown'));
    }

    /**
     * Get Order Detail from Komerce
     */
    public function getOrderDetail(Order $order): array
    {
        if (! $order->shipping_tracking_number) {
            throw new Exception("Order hasn't been booked yet (No Tracking Number).");
        }

        $response = Http::withHeaders(['x-api-key' => $this->deliveryKey])
            ->get("{$this->baseUrlBooking}/orders/detail", [
                'order_no' => $order->shipping_tracking_number,
            ]);

        if ($response->successful()) {
            return $response->json()['data'] ?? [];
        }

        throw new Exception('Failed to fetch details: '.$response->body());
    }

    public function schedulePickup(array $orderIds, string $date, string $time, string $vehicle): array
    {
        // 1. Filter Orders that have Tracking Number
        $orders = Order::whereIn('id', $orderIds)->get();
        $komerceOrderNumbers = [];

        foreach ($orders as $order) {
            if ($order->shipping_tracking_number) {
                $komerceOrderNumbers[] = ['order_no' => $order->shipping_tracking_number];
            }
        }

        if (empty($komerceOrderNumbers)) {
            throw new Exception('No valid orders found for pickup (Must be booked first).');
        }

        // 2. Payload
        $payload = [
            'pickup_date' => $date,
            'pickup_time' => $time,
            'pickup_vehicle' => $vehicle,
            'orders' => $komerceOrderNumbers,
        ];

        Log::info('KOMERCE SCHEDULE PICKUP REQUEST:', $payload);

        // 3. Request
        $response = $this->client->bookingPost('/pickup/request', $payload);

        // 4. Handle Response
        $result = $response->json();

        Log::info('KOMERCE SCHEDULE PICKUP RESPONSE:', $result);

        if ($response->successful() && ($result['meta']['code'] ?? 0) == 201) {
            $data = $result['data'];

            // 5. Update local status
            Order::whereIn('id', $orderIds)->update(['order_status' => OrderStatus::PickupScheduled]);

            Log::info('Updated order status to pickup_scheduled for IDs:', $orderIds);

            // 6. AMBIL AWB DARI RESPONSE DAN SIMPAN DI resi_number
            if (isset($data) && is_array($data)) {
                foreach ($data as $pickupResult) {
                    // AWB sebenarnya ada di 'awb' atau 'resi'
                    $awb = $pickupResult['awb'] ?? $pickupResult['resi'] ?? null;
                    $orderNo = $pickupResult['order_no'] ?? null; // order_no KOMERCE
                    $status = $pickupResult['status'] ?? 'failed';

                    Log::info('Processing pickup result:', [
                        'order_no' => $orderNo,
                        'awb' => $awb,
                        'status' => $status,
                    ]);

                    if ($status === 'success' && $awb && $orderNo) {
                        // SIMPAN AWB di resi_number
                        $updated = Order::where('shipping_tracking_number', $orderNo)
                            ->update(['resi_number' => $awb]);

                        Log::info("Saved AWB to resi_number for order {$orderNo}: {$awb} (updated: {$updated})");
                    } else {
                        Log::warning("Failed to save AWB for order {$orderNo}", $pickupResult);
                    }
                }
            } else {
                Log::warning('No data.orders found in response:', $data);
            }

            return $data;
        }

        throw new Exception('Pickup Schedule Failed: '.($result['meta']['message'] ?? 'Unknown Error'));
    }

    /**
     * Helper: Prepare Payload for Booking (Private)
     */
    public function prepareBookingPayload(Order $order): array
    {
        $courierParts = explode(' - ', $order->shipping_courier ?? 'JNE - REG');
        $shippingCode = strtoupper(trim($courierParts[0] ?? 'JNE'));
        $shippingType = strtoupper(trim($courierParts[1] ?? 'REG'));

        $itemsPayload = [];
        $goodsValue = 0;
        $totalWeight = 0;

        // 1. Prepare Items
        foreach ($order->items as $item) {
            $weight = $item->productVariant->weight ?? 100;
            $totalWeight += ($weight * $item->quantity);

            $subtotalItem = (int) ($item->price * $item->quantity);
            $goodsValue += $subtotalItem;

            $itemsPayload[] = [
                'product_name' => $item->product_name,
                'product_variant_name' => $item->productVariant->name ?? '-',
                'product_price' => (int) $item->price,
                'product_weight' => (int) $weight,
                'product_width' => 10, 'product_height' => 10, 'product_length' => 10,
                'qty' => $item->quantity,
                'subtotal' => $subtotalItem,
            ];
        }

        // 2. Calculate Costs
        $shippingCost = (int) $order->shipping_cost;
        $codValue = $goodsValue + $shippingCost;

        // Service Fee calculation (Standard Komerce logic)
        $serviceFee = floor($codValue * 0.028);
        if ($serviceFee < 500) {
            $serviceFee = 500;
        }

        // 3. LOAD RELASI ALAMAT (Penting agar tidak error saat ambil nama kota/provinsi)
        if (! $order->relationLoaded('shippingAddress')) {
            $order->load(['shippingAddress.province', 'shippingAddress.city', 'shippingAddress.district']);
        }

        $addr = $order->shippingAddress;

        if (! $addr) {
            throw new Exception("Shipping address data missing for Order #{$order->order_number}");
        }

        // 4. FORMAT ALAMAT LENGKAP (Tanpa kolom baru)
        // Menggabungkan: Jalan, Kecamatan, Kota, Provinsi, Kode Pos
        $formattedAddress = sprintf(
            '%s, %s, %s, %s %s',
            $addr->full_address,          // Dari kolom UserAddress
            $addr->district->name ?? '',  // Dari Relasi Laravolt
            $addr->city->name ?? '',      // Dari Relasi Laravolt
            $addr->province->name ?? '',  // Dari Relasi Laravolt
            $addr->postal_code            // Dari kolom UserAddress
        );

        return [
            'order_date' => $order->created_at->format('Y-m-d'),
            'brand_name' => 'Skin Lab Beauty',
            'shipper_name' => 'Admin Skin Lab',
            'shipper_phone' => '08123456789',
            'shipper_destination_id' => $this->client->originId(),
            'shipper_address' => 'Jl. Gudang Skin Lab No 1',
            'shipper_email' => 'admin@skinlab.com',

            // DATA PENERIMA SESUAI MODEL USERADDRESS
            'receiver_name' => $addr->receiver_name, // Sesuai model UserAddress
            'receiver_phone' => $addr->phone_number,  // Sesuai model UserAddress
            'receiver_destination_id' => (int) ($addr->komerce_destination_id ?? 0),
            'receiver_address' => $formattedAddress,    // Hasil gabungan di atas
            'receiver_email' => $order->user->email ?? 'customer@email.com',

            'shipping' => $shippingCode,
            'shipping_type' => $shippingType,
            'payment_method' => 'COD', // Sesuaikan logika jika ada Non-COD
            'shipping_cost' => $shippingCost,
            'service_fee' => (int) $serviceFee,
            'grand_total' => (int) $codValue,
            'cod_value' => (int) $codValue,
            'order_details' => $itemsPayload,
        ];
    }
}
