<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserAddress>
 */
class UserAddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'receiver_name' => fake()->name(),
            'phone_number' => '081234567890',
            'province_code' => '31',
            'city_code' => '3171',
            'district_code' => '3171010',
            'full_address' => fake()->address(),
            'postal_code' => '12110',
            'type' => 'home',
            'is_default' => false,
            'is_active' => true,
        ];
    }
}
