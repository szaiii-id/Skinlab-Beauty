<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\SkincareRoutine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkincareRoutine>
 */
class SkincareRoutineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'custom_product_name' => null,
            'step_order' => fake()->numberBetween(1, 5),
            'period' => fake()->randomElement(['am', 'pm']),
            'note' => fake()->sentence(3),
            'reminder_time' => '20:00:00',
            'is_reminder_active' => true,
            'repeat_frequency' => 1,
        ];
    }
}
