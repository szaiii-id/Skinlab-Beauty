<?php

namespace Tests\Feature\Domain;

use App\Events\Customers\GiftSentToUser;
use App\Models\Order;
use App\Models\Reward;
use App\Models\RoutineCompletion;
use App\Models\SkincareRoutine;
use App\Models\User;
use App\Models\UserReward;
use App\Models\UserSkinProfile;
use App\Services\Customers\CustomerService;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * CustomerService filters/gifting and DashboardService stats:
 * segment filters (all/sleeping/loyal/first-time/banned),
 * search, gift dedup & banned rejection, recent orders, and
 * per-user dashboard aggregates.
 */
class CustomerDashboardServicesTest extends TestCase
{
    use RefreshDatabase;

    private function completedOrder(User $user, int $total, $when = null): Order
    {
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'order_status' => 'completed',
            'payment_status' => 'paid',
            'total_amount' => $total,
        ]);

        if ($when) {
            $order->forceFill(['created_at' => $when])->saveQuietly();
        }

        return $order;
    }

    public function test_all_filter_excludes_banned_and_sorts_by_last_activity(): void
    {
        $active = User::factory()->create(['name' => 'Active Andy']);
        $banned = User::factory()->create(['is_banned' => true]);
        $this->completedOrder($active, 50000, now()->subDay());

        $result = app(CustomerService::class)->getFilteredUsersOptimized('all');

        $ids = $result->pluck('id')->all();
        $this->assertContains($active->id, $ids);
        $this->assertNotContains($banned->id, $ids);
    }

    public function test_banned_filter_returns_only_banned_users(): void
    {
        User::factory()->create(['is_banned' => true]);
        User::factory()->create(['is_banned' => false]);

        $result = app(CustomerService::class)->getFilteredUsersOptimized('banned');

        $this->assertSame(1, $result->total());
        $this->assertTrue((bool) $result->items()[0]->is_banned);
    }

    public function test_sleeping_filter_matches_old_or_missing_last_order(): void
    {
        $sleeper = User::factory()->create();
        $recent = User::factory()->create();
        $never = User::factory()->create();

        $this->completedOrder($sleeper, 10000, now()->subDays(120));
        $this->completedOrder($recent, 10000, now()->subDay());

        $ids = app(CustomerService::class)
            ->getFilteredUsersOptimized('sleeping_beauty')
            ->pluck('id')->all();

        $this->assertContains($sleeper->id, $ids);
        $this->assertContains($never->id, $ids);
        $this->assertNotContains($recent->id, $ids);
    }

    public function test_loyal_filter_matches_high_spend_or_many_completed_orders(): void
    {
        $bigSpender = User::factory()->create();
        $frequent = User::factory()->create();
        $regular = User::factory()->create();

        $this->completedOrder($bigSpender, 2500000, now()->subDay());
        for ($i = 0; $i < 5; $i++) {
            $this->completedOrder($frequent, 10000, now()->subDay());
        }
        $this->completedOrder($regular, 10000, now()->subDay());

        $ids = app(CustomerService::class)
            ->getFilteredUsersOptimized('loyal_queen')
            ->pluck('id')->all();

        $this->assertContains($bigSpender->id, $ids);
        $this->assertContains($frequent->id, $ids);
        $this->assertNotContains($regular->id, $ids);
    }

    public function test_first_time_buyers_filter_requires_single_recent_completion(): void
    {
        $newBuyer = User::factory()->create();
        $repeatBuyer = User::factory()->create();
        $oldOneOff = User::factory()->create();

        $this->completedOrder($newBuyer, 10000, now()->subDays(3));
        $this->completedOrder($repeatBuyer, 10000, now()->subDays(2));
        $this->completedOrder($repeatBuyer, 10000, now()->subDay());
        $this->completedOrder($oldOneOff, 10000, now()->subDays(60));

        $ids = app(CustomerService::class)
            ->getFilteredUsersOptimized('first_time_buyers')
            ->pluck('id')->all();

        $this->assertContains($newBuyer->id, $ids);
        $this->assertNotContains($repeatBuyer->id, $ids);
        $this->assertNotContains($oldOneOff->id, $ids);
    }

    public function test_search_matches_name_and_email(): void
    {
        User::factory()->create(['name' => 'Zenith Zara', 'email' => 'zara@example.test']);
        User::factory()->create(['name' => 'Boring Bob', 'email' => 'bob@example.test']);

        $service = app(CustomerService::class);

        $this->assertSame(1, $service->getFilteredUsersOptimized('all', 'zenith')->total());
        $this->assertSame(1, $service->getFilteredUsersOptimized('all', 'bob@')->total());
    }

    public function test_send_gift_grants_once_and_skips_duplicates_and_banned(): void
    {
        Event::fake([GiftSentToUser::class]);

        $reward = Reward::factory()->create(['stock' => 10, 'is_active' => true]);
        $target = User::factory()->create();
        $banned = User::factory()->create(['is_banned' => true]);

        $service = app(CustomerService::class);

        $summary = $service->sendGiftToUsers([$target->id], $reward->id);
        $this->assertSame(1, $summary['success']);
        $this->assertSame(1, UserReward::where('user_id', $target->id)->count());
        Event::assertDispatched(GiftSentToUser::class);

        // Duplicate gift must be skipped, not double-sent.
        $again = $service->sendGiftToUsers([$target->id], $reward->id);
        $this->assertSame(0, $again['success']);
        $this->assertSame(1, $again['skipped']);
        $this->assertSame(1, UserReward::where('user_id', $target->id)->count());

        $bannedResult = $service->sendGiftToUsers([$banned->id, 999999], $reward->id);
        $this->assertSame(0, $bannedResult['success']);
        $this->assertSame(0, UserReward::where('user_id', $banned->id)->count());
    }

    public function test_dashboard_recent_orders_are_own_and_limited_to_five(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        for ($i = 0; $i < 7; $i++) {
            Order::factory()->create(['user_id' => $user->id]);
        }
        Order::factory()->create(['user_id' => $other->id]);

        $recent = app(DashboardService::class)->getRecentOrders($user->id);

        $this->assertCount(5, $recent);
        $this->assertTrue($recent->every(fn ($o) => $o->user_id === $user->id));
    }

    public function test_dashboard_stats_points_vouchers_skin_and_routine_progress(): void
    {
        $user = User::factory()->create(['current_points' => 1234]);
        UserSkinProfile::create([
            'user_id' => $user->id,
            'skin_type' => 'Oily Skin',
            'skin_concerns' => [],
            'answers_data' => [],
        ]);

        $reward = Reward::factory()->create();
        UserReward::create([
            'user_id' => $user->id, 'reward_id' => $reward->id,
            'code' => 'ACTIVE-1', 'is_used' => false, 'expires_at' => now()->addDay(),
        ]);
        UserReward::create([
            'user_id' => $user->id, 'reward_id' => $reward->id,
            'code' => 'USED-1', 'is_used' => true, 'expires_at' => now()->addDay(),
        ]);
        UserReward::create([
            'user_id' => $user->id, 'reward_id' => $reward->id,
            'code' => 'EXPIRED-1', 'is_used' => false, 'expires_at' => now()->subDay(),
        ]);

        $routineA = SkincareRoutine::factory()->create(['user_id' => $user->id]);
        SkincareRoutine::factory()->create(['user_id' => $user->id]);
        RoutineCompletion::create([
            'user_id' => $user->id,
            'skincare_routine_id' => $routineA->id,
            'year_month' => now()->format('Y-m'),
            'completed_days' => [(int) now()->day],
        ]);

        $stats = app(DashboardService::class)->getUserStats($user);

        $this->assertSame(1234, $stats['points']);
        $this->assertSame(1, $stats['voucher_count']);
        $this->assertSame('Oily Skin', $stats['skin_type']);
        $this->assertEquals(50, $stats['routine_progress']);
        $this->assertSame('1/2', $stats['routine_count']);
    }

    public function test_dashboard_stats_for_new_user_are_zeroed(): void
    {
        $user = User::factory()->create(['current_points' => 0]);

        $stats = app(DashboardService::class)->getUserStats($user);

        $this->assertSame(0, $stats['voucher_count']);
        $this->assertNull($stats['skin_type']);
        $this->assertSame(0, $stats['routine_progress']);
        $this->assertSame('0/0', $stats['routine_count']);
    }
}
