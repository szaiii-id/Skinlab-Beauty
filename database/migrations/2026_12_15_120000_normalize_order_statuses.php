<?php

use App\Enums\OrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalize legacy order_status spellings onto canonical values:
     * `schedule_pickup`, `PICKUP_SCHEDULED`, and any pickup/scheduled
     * variant become `pickup_scheduled`; `canceled` becomes `cancelled`;
     * surrounding whitespace/casing differences are folded the same way
     * (see OrderStatus::fromLegacy). Unknown values are left untouched.
     *
     * Note: Eloquent queries bypass the enum cast here on purpose —
     * legacy rows must be readable before they are normalized.
     */
    public function up(): void
    {
        // Compare in PHP (strict), not in SQL: MySQL's default collation is
        // case-insensitive, so a WHERE NOT IN would wrongly treat
        // 'PICKUP_SCHEDULED' as already canonical.
        $canonical = array_map(
            fn (OrderStatus $status) => $status->value,
            OrderStatus::cases(),
        );

        $values = DB::table('orders')
            ->distinct()
            ->pluck('order_status')
            ->filter(fn ($value) => $value !== null);

        foreach ($values as $value) {
            if (in_array($value, $canonical, true)) {
                continue;
            }

            $normalized = OrderStatus::fromLegacy((string) $value);

            if ($normalized !== null) {
                DB::table('orders')
                    ->where('order_status', $value)
                    ->update(['order_status' => $normalized->value]);
            }
        }
    }

    /**
     * Irreversible by design: multiple legacy spellings collapsed onto
     * one canonical value and the original spelling is not recoverable.
     */
    public function down(): void
    {
        // No-op: normalization is one-way. See up() docblock.
    }
};
