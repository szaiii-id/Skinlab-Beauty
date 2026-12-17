<?php

namespace Tests\Feature\Domain;

use App\Exceptions\DomainException;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Real parallel-checkout test (issue #9).
 *
 * Two forked PHP processes run OrderService::createOrder() at the
 * same barrier against the same variant row. The service relies
 * on SELECT ... FOR UPDATE inside a transaction to serialize
 * stock deduction; this test proves the last unit of stock can
 * be sold only once and stock never goes negative.
 *
 * DatabaseMigrations (instead of RefreshDatabase transactions)
 * is required so the forked children — on their own database
 * connections — can see the committed fixtures.
 */
class CheckoutConcurrencyTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        if (! function_exists('pcntl_fork')) {
            $this->markTestSkipped('pcntl extension is required for the parallel checkout test.');
        }
    }

    protected function tearDown(): void
    {
        // DatabaseMigrations commits fixtures, so clean every
        // table explicitly to avoid leaking rows into other tests.
        $tables = collect(DB::select(
            "SELECT table_name AS name FROM information_schema.tables
             WHERE table_schema = ? AND table_type = 'BASE TABLE'",
            [DB::getDatabaseName()]
        ))->pluck('name');

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        parent::tearDown();
    }

    private function buyer(): array
    {
        $user = User::factory()->create(['current_points' => 0]);
        $address = UserAddress::factory()->for($user)->create();

        return [$user, $address];
    }

    private function variant(int $stock): ProductVariant
    {
        $product = Product::factory()->create();

        return ProductVariant::factory()->for($product)->create([
            'price' => 50000,
            'stock' => $stock,
            'sku' => 'SKU-RACE-'.$stock.'-'.fake()->unique()->numberBetween(1000, 999999),
        ]);
    }

    /**
     * Run one checkout attempt in a forked child process.
     * Returns the pid; the child writes its outcome as JSON to $resultFile.
     */
    private function forkCheckout(int $userId, int $addressId, int $variantId, string $barrierFile, string $resultFile): int
    {
        $pid = pcntl_fork();
        $this->assertGreaterThanOrEqual(0, $pid, 'pcntl_fork failed');

        if ($pid === 0) {
            // Child process: inherited PDO/Redis sockets must not be
            // shared with the parent, so force fresh connections.
            try {
                DB::purge('mysql');
                app('redis')->disconnect();
            } catch (\Throwable) {
                // Best effort; a stale socket surfaces as a query error below.
            }

            // Barrier: wait until the parent releases both children together.
            $deadline = microtime(true) + 15;
            while (! file_exists($barrierFile) && microtime(true) < $deadline) {
                usleep(2000);
            }

            try {
                $user = User::findOrFail($userId);
                app(OrderService::class)->createOrder($user, [
                    'shipping_address_id' => $addressId,
                    'shipping_cost' => 10000,
                    'shipping_courier' => 'jne',
                    'payment_method' => 'cod',
                    'notes' => null,
                    'items' => [['variant_id' => $variantId, 'quantity' => 1]],
                ]);
                $outcome = ['status' => 'ok'];
            } catch (\Throwable $e) {
                $outcome = [
                    'status' => 'error',
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                ];
            }

            file_put_contents($resultFile, json_encode($outcome));
            exit(0);
        }

        return $pid;
    }

    /**
     * @return array{0: list<array>, 1: list<int>}
     */
    private function raceTwoCheckouts(ProductVariant $variant): array
    {
        [$userA, $addressA] = $this->buyer();
        [$userB, $addressB] = $this->buyer();

        $barrier = tempnam(sys_get_temp_dir(), 'co-barrier-');
        unlink($barrier);
        $results = [
            tempnam(sys_get_temp_dir(), 'co-result-a-'),
            tempnam(sys_get_temp_dir(), 'co-result-b-'),
        ];

        $pids = [
            $this->forkCheckout($userA->id, $addressA->id, $variant->id, $barrier, $results[0]),
            $this->forkCheckout($userB->id, $addressB->id, $variant->id, $barrier, $results[1]),
        ];

        touch($barrier);

        $exitCodes = [];
        foreach ($pids as $pid) {
            $status = 0;
            pcntl_waitpid($pid, $status);
            $exitCodes[] = pcntl_wexitstatus($status);
        }

        @unlink($barrier);
        $outcomes = array_map(
            fn (string $file) => json_decode((string) @file_get_contents($file), true) ?? ['status' => 'missing'],
            $results
        );
        foreach ($results as $file) {
            @unlink($file);
        }

        return [$outcomes, $exitCodes];
    }

    public function test_last_stock_unit_is_sold_exactly_once_under_parallel_checkout(): void
    {
        $variant = $this->variant(stock: 1);

        [$outcomes, $exitCodes] = $this->raceTwoCheckouts($variant);

        $this->assertSame([0, 0], $exitCodes, 'Both children must exit cleanly: '.json_encode($outcomes));

        $successes = array_filter($outcomes, fn ($o) => ($o['status'] ?? null) === 'ok');
        $failures = array_filter($outcomes, fn ($o) => ($o['status'] ?? null) === 'error');

        $this->assertCount(1, $successes, 'Exactly one parallel checkout may succeed: '.json_encode($outcomes));
        $this->assertCount(1, $failures);
        $this->assertSame(
            DomainException::class,
            array_values($failures)[0]['exception'] ?? null,
            'The losing checkout must fail with the insufficient-stock domain exception: '.json_encode($outcomes)
        );

        // Stock is never negative and exactly one order owns the unit.
        $this->assertSame(0, $variant->fresh()->stock);
        $this->assertSame(1, Order::query()
            ->whereHas('items', fn ($q) => $q->where('product_variant_id', $variant->id))
            ->count());
    }

    public function test_both_parallel_checkouts_succeed_when_stock_covers_both(): void
    {
        $variant = $this->variant(stock: 2);

        [$outcomes, $exitCodes] = $this->raceTwoCheckouts($variant);

        $this->assertSame([0, 0], $exitCodes, 'Both children must exit cleanly: '.json_encode($outcomes));

        $successes = array_filter($outcomes, fn ($o) => ($o['status'] ?? null) === 'ok');
        $this->assertCount(2, $successes, 'Both checkouts should succeed when stock = 2: '.json_encode($outcomes));
        $this->assertSame(0, $variant->fresh()->stock);
        $this->assertSame(2, Order::query()
            ->whereHas('items', fn ($q) => $q->where('product_variant_id', $variant->id))
            ->count());
    }
}
