<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    public function definition(): array
    {
        $word = fake()->unique()->word();

        return [
            'name' => Str::title($word).fake()->unique()->numberBetween(100, 999),
            'slug' => Str::slug($word.'-'.fake()->unique()->numberBetween(1000, 9999)),
        ];
    }
}
