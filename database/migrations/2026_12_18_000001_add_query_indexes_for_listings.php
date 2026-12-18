<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indexes derived from the actual query patterns:
     * - customer order list: user_id + latest(created_at)
     * - per-user status counters: user_id + order_status
     * - admin listing/reports: order_status + created_at
     * - product slug lookup: products.slug
     * - notification feed: morphs lookup + latest(created_at)
     *
     * order_items.order_id already has an index from its foreign key.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'order_status']);
            $table->index(['order_status', 'created_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('slug');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(
                ['notifiable_type', 'notifiable_id', 'created_at'],
                'notifications_notifiable_created_at_index',
            );
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_notifiable_created_at_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['slug']);
        });

        // The added composite indexes lead with user_id, so MySQL may use
        // one of them to back the foreign key and drop the dedicated FK
        // index. Release the constraint first, drop the indexes, then
        // restore the original foreign key.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['user_id', 'order_status']);
            $table->dropIndex(['order_status', 'created_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
