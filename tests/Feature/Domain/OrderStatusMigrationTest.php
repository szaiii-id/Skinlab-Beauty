<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderStatusMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function insertLegacy(string $status, string $number): int
    {
        $user = User::factory()->create();

        return DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'order_number' => $number,
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total_amount' => 100000,
            'payment_status' => 'unpaid',
            'payment_method' => 'cod',
            'order_status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function runMigration(): void
    {
        $migration = require database_path('migrations/2026_12_15_120000_normalize_order_statuses.php');
        $migration->up();
    }

    public function test_normalizes_legacy_spellings_to_canonical_values(): void
    {
        $schedulePickup = $this->insertLegacy('schedule_pickup', 'LEGACY-1');
        $upperPickup = $this->insertLegacy('PICKUP_SCHEDULED', 'LEGACY-2');
        $canceled = $this->insertLegacy('canceled', 'LEGACY-3');
        $padded = $this->insertLegacy(' pending ', 'LEGACY-4');
        $canonical = $this->insertLegacy('shipped', 'LEGACY-5');
        $unknown = $this->insertLegacy('some_future_status', 'LEGACY-6');

        $this->runMigration();

        $statusOf = fn (int $id) => DB::table('orders')->where('id', $id)->value('order_status');

        $this->assertSame(OrderStatus::PickupScheduled->value, $statusOf($schedulePickup));
        $this->assertSame(OrderStatus::PickupScheduled->value, $statusOf($upperPickup));
        $this->assertSame(OrderStatus::Cancelled->value, $statusOf($canceled));
        $this->assertSame(OrderStatus::Pending->value, $statusOf($padded));
        $this->assertSame('shipped', $statusOf($canonical));
        // Unknown future values are left untouched rather than guessed.
        $this->assertSame('some_future_status', $statusOf($unknown));
    }

    public function test_running_migration_twice_is_idempotent(): void
    {
        $id = $this->insertLegacy('canceled', 'LEGACY-IDEMPOTENT');

        $this->runMigration();
        $this->runMigration();

        $this->assertSame(
            OrderStatus::Cancelled->value,
            DB::table('orders')->where('id', $id)->value('order_status'),
        );
    }
}
