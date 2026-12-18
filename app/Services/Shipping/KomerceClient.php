<?php

declare(strict_types=1);

namespace App\Services\Shipping;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin transport layer for the RajaOngkir (rates) and Komerce (booking)
 * APIs. Domain services interpret responses; this client only owns the
 * credentials, base URLs, and HTTP verbs previously scattered through
 * ShippingService.
 */
class KomerceClient
{
    private string $apiKey;

    private string $deliveryKey;

    private string $baseUrlCheckRates;

    private string $baseUrlBooking;

    private int $originId;

    public function __construct()
    {
        // Keys may be unset in fresh/test environments; the client must
        // still be constructible and fail at the HTTP layer, not on boot.
        $this->apiKey = (string) (config('rajaongkir.api_key') ?? '');
        $this->deliveryKey = (string) (config('rajaongkir.delivery_key') ?? '');
        $this->baseUrlCheckRates = (string) config('rajaongkir.base_url').'/calculate/domestic-cost';
        // Komerce base URL (booking/tracking/pickup); env-configurable,
        // defaults to the sandbox endpoint.
        $this->baseUrlBooking = (string) config('services.komerce.base_url');
        $this->originId = (int) config('rajaongkir.origin_id');
    }

    public function originId(): int
    {
        return $this->originId;
    }

    /** Form-encoded rates request (RajaOngkir/Komerce calculate API). */
    public function ratesPost(array $payload): Response
    {
        return Http::withHeaders(['key' => $this->apiKey])
            ->asForm()
            ->post($this->baseUrlCheckRates, $payload);
    }

    public function bookingPost(string $path, ?array $payload = null): Response
    {
        return Http::withHeaders([
            'x-api-key' => $this->deliveryKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrlBooking.$path, $payload);
    }

    public function bookingPut(string $path, array $payload): Response
    {
        return Http::withHeaders([
            'x-api-key' => $this->deliveryKey,
            'Content-Type' => 'application/json',
        ])->put($this->baseUrlBooking.$path, $payload);
    }

    public function bookingGet(string $path, array $query): Response
    {
        return Http::withHeaders(['x-api-key' => $this->deliveryKey])
            ->get($this->baseUrlBooking.$path, $query);
    }
}
