<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderReturn>
 */
class OrderReturnFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'reason' => 'Produk rusak',
            'description' => 'Barang diterima dalam kondisi rusak.',
            'evidence_file' => 'returns/tests/evidence.jpg',
            'solution' => 'refund',
            'status' => 'pending',
        ];
    }
}
