<?php

declare(strict_types=1);

namespace App\Services\Shipping;

use App\Models\ProductVariant;
use App\Models\UserAddress;
use Exception;

/**
 * Shipping-rate calculation against the RajaOngkir/Komerce rates API.
 */
class ShipmentRatesService
{
    public function __construct(
        protected KomerceClient $client
    ) {}

    /**
     * Calculate Shipping Rates (Cek Ongkir)
     */
    public function calculateRates(UserAddress $address, array $items): array
    {
        // 1. Calculate Total Weight
        $totalWeight = 0;
        foreach ($items as $item) {
            $variant = ProductVariant::find($item['variant_id']);
            $weight = $variant ? ($variant->weight ?? 100) : 100;
            $totalWeight += ($weight * $item['quantity']);
        }
        if ($totalWeight < 1) {
            $totalWeight = 1000;
        }

        // 2. Request to API
        $payload = [
            'origin' => $this->client->originId(),
            'originType' => 'subdistrict',
            'destination' => (int) $address->komerce_destination_id,
            'destinationType' => 'subdistrict',
            'weight' => (int) $totalWeight,
            'courier' => 'jne:pos:tiki:sicepat:jnt',
        ];

        $response = $this->client->ratesPost($payload);

        if ($response->failed()) {
            throw new Exception('API Error: '.($response->json()['meta']['message'] ?? $response->body()));
        }

        // 3. Format Response
        $formattedRates = [];
        $results = $response->json()['data'] ?? [];

        foreach ($results as $rate) {
            if (isset($rate['code'], $rate['service'], $rate['cost'])) {
                $formattedRates[] = [
                    'id' => $rate['code'].'-'.$rate['service'],
                    'courier_name' => strtoupper($rate['code']),
                    'service_type' => $rate['service'],
                    'duration' => ! empty($rate['etd']) ? $rate['etd'].' ' : '-',
                    'price' => $rate['cost'],
                    'description' => $rate['description'] ?? '',
                ];
            }
        }

        if (empty($formattedRates)) {
            throw new Exception('No shipping services found.');
        }

        return $formattedRates;
    }
}
