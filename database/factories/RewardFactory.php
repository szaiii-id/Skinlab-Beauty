<?php

namespace Database\Factories;

use App\Models\Reward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reward>
 */
class RewardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Voucher Test '.fake()->unique()->numberBetween(1000, 9999),
            'description' => 'Reward untuk pengujian.',
            'points_required' => 1000,
            'type' => 'discount_fixed',
            'value' => 10000,
            'min_spend' => 0,
            'stock' => 10,
            'max_per_user' => 0,
            'validity_days' => 30,
            'is_claim_only' => false,
            'is_active' => true,
        ];
    }
}
