<?php

namespace Database\Factories;

use App\Models\Reward;
use App\Models\User;
use App\Models\UserReward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserReward>
 */
class UserRewardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'reward_id' => Reward::factory(),
            'code' => 'TEST-'.strtoupper(fake()->unique()->bothify('????####')),
            'source' => 'redeem',
            'type' => 'discount_fixed',
            'value' => 10000,
            'min_spend' => 0,
            'is_used' => false,
            'expires_at' => now()->addDays(30),
        ];
    }
}
