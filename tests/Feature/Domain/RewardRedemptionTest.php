<?php

namespace Tests\Feature\Domain;

use App\Exceptions\DomainException;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\User;
use App\Models\UserReward;
use App\Services\Rewards\RewardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RewardRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_redeem_deducts_points_stock_and_issues_voucher(): void
    {
        $user = User::factory()->create(['current_points' => 5000]);
        $reward = Reward::factory()->create([
            'points_required' => 1000,
            'stock' => 3,
            'validity_days' => 30,
        ]);

        $voucher = app(RewardService::class)->redeemReward($user, $reward->id);

        $this->assertSame(4000, (int) $user->fresh()->current_points);
        $this->assertSame(2, $reward->fresh()->stock);
        $this->assertStringStartsWith('RWD-', $voucher->code);
        $this->assertFalse($voucher->is_used);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $user->id,
            'amount' => -1000,
            'source_type' => 'redeem',
        ]);
    }

    public function test_redeem_rejects_insufficient_points(): void
    {
        $user = User::factory()->create(['current_points' => 100]);
        $reward = Reward::factory()->create(['points_required' => 1000]);

        try {
            app(RewardService::class)->redeemReward($user, $reward->id);
            $this->fail('Expected DomainException for insufficient points.');
        } catch (DomainException $e) {
            $this->assertStringContainsString('Poin Anda belum cukup', $e->getMessage());
        }

        $this->assertSame(100, (int) $user->fresh()->current_points);
        $this->assertSame(0, UserReward::where('user_id', $user->id)->count());
        $this->assertSame(0, PointTransaction::count());
    }

    public function test_redeem_rejects_out_of_stock_and_inactive_rewards(): void
    {
        $user = User::factory()->create(['current_points' => 99999]);

        $outOfStock = Reward::factory()->create(['stock' => 0]);
        $inactive = Reward::factory()->create(['is_active' => false]);

        foreach ([$outOfStock, $inactive] as $reward) {
            try {
                app(RewardService::class)->redeemReward($user, $reward->id);
                $this->fail('Expected DomainException.');
            } catch (DomainException) {
                $this->assertTrue(true);
            }
        }

        $this->assertSame(99999, (int) $user->fresh()->current_points);
        $this->assertSame(0, UserReward::where('user_id', $user->id)->count());
    }

    public function test_redeem_rejects_claim_only_reward(): void
    {
        $user = User::factory()->create(['current_points' => 99999]);
        $reward = Reward::factory()->create(['is_claim_only' => true]);

        $this->expectException(DomainException::class);

        app(RewardService::class)->redeemReward($user, $reward->id);
    }

    public function test_redeem_enforces_per_user_limit(): void
    {
        $user = User::factory()->create(['current_points' => 99999]);
        $reward = Reward::factory()->create(['max_per_user' => 1]);

        UserReward::factory()->for($user)->for($reward)->create();

        try {
            app(RewardService::class)->redeemReward($user, $reward->id);
            $this->fail('Expected DomainException for per-user limit.');
        } catch (DomainException $e) {
            $this->assertStringContainsString('batas penukaran', $e->getMessage());
        }

        $this->assertSame(99999, (int) $user->fresh()->current_points);
    }

    public function test_redeem_unknown_reward_throws_not_found(): void
    {
        $user = User::factory()->create(['current_points' => 99999]);

        try {
            app(RewardService::class)->redeemReward($user, 999999);
            $this->fail('Expected DomainException.');
        } catch (DomainException $e) {
            $this->assertSame(__('errors.not_found'), $e->getMessage());
        }
    }
}
