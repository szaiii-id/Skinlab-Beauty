<?php

namespace Tests\Feature\Domain;

use App\Models\PointTransaction;
use App\Models\User;
use App\Models\UserMembership;
use App\Services\Rewards\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['current_points' => 0]);
    }

    private function membership(string $tier, float $spend): UserMembership
    {
        return UserMembership::create([
            'user_id' => $this->user->id,
            'tier' => $tier,
            'total_spend' => $spend,
        ]);
    }

    private function upgrade(float $amount): void
    {
        app(MembershipService::class)->checkAndUpgradeLevel($this->user->fresh(), $amount);
    }

    public function test_creates_membership_and_stays_bronze_below_first_threshold(): void
    {
        $this->upgrade(1000000);

        $membership = UserMembership::where('user_id', $this->user->id)->first();
        $this->assertNotNull($membership);
        $this->assertSame('Bronze', $membership->tier);
        $this->assertEquals(1000000, (float) $membership->total_spend);
        $this->assertSame(0, (int) $this->user->fresh()->current_points);
        $this->assertDatabaseMissing('point_transactions', ['user_id' => $this->user->id]);
    }

    public function test_spend_just_below_silver_threshold_stays_bronze(): void
    {
        $this->membership('Bronze', 1499999);

        $this->upgrade(0);

        $this->assertSame('Bronze', UserMembership::where('user_id', $this->user->id)->value('tier'));
        $this->assertSame(0, (int) $this->user->fresh()->current_points);
    }

    public function test_crossing_silver_threshold_grants_bonus_once(): void
    {
        $this->membership('Bronze', 1400000);

        $this->upgrade(100000);

        $membership = UserMembership::where('user_id', $this->user->id)->first();
        $this->assertSame('Silver', $membership->tier);
        $this->assertEquals(1500000, (float) $membership->total_spend);
        $this->assertNotNull($membership->last_upgraded_at);
        $this->assertSame(150, (int) $this->user->fresh()->current_points);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $this->user->id,
            'source_type' => 'level_up_bonus',
            'amount' => 150,
        ]);
    }

    public function test_more_spend_inside_silver_band_grants_no_second_bonus(): void
    {
        $this->membership('Silver', 2000000);

        $this->upgrade(1000000);

        $this->assertSame('Silver', UserMembership::where('user_id', $this->user->id)->value('tier'));
        $this->assertSame(0, (int) $this->user->fresh()->current_points);
        $this->assertSame(0, PointTransaction::where('user_id', $this->user->id)->count());
    }

    public function test_crossing_gold_threshold_from_silver_grants_gold_bonus(): void
    {
        $this->membership('Silver', 4900000);

        $this->upgrade(100000);

        $membership = UserMembership::where('user_id', $this->user->id)->first();
        $this->assertSame('Gold', $membership->tier);
        $this->assertSame(750, (int) $this->user->fresh()->current_points);
        $this->assertDatabaseHas('point_transactions', [
            'user_id' => $this->user->id,
            'source_type' => 'level_up_bonus',
            'amount' => 750,
        ]);
    }

    public function test_direct_jump_from_bronze_to_gold_grants_gold_bonus_once(): void
    {
        $this->membership('Bronze', 0);

        $this->upgrade(6000000);

        $this->assertSame('Gold', UserMembership::where('user_id', $this->user->id)->value('tier'));
        $this->assertSame(750, (int) $this->user->fresh()->current_points);
        $this->assertSame(1, PointTransaction::where('user_id', $this->user->id)->count());
    }

    public function test_first_spend_without_membership_row_does_not_touch_other_members(): void
    {
        // Regression: User::membership() uses withDefault(), so the
        // relation is never null. Incrementing that unsaved default
        // model updates EVERY membership row. A first-time buyer's
        // spend must create only their own row and leave others alone.
        $other = User::factory()->create();
        UserMembership::create([
            'user_id' => $other->id,
            'tier' => 'Gold',
            'total_spend' => 9000000,
        ]);

        $this->upgrade(2000000);

        $mine = UserMembership::where('user_id', $this->user->id)->first();
        $this->assertNotNull($mine);
        $this->assertEquals(2000000, (float) $mine->total_spend);
        $this->assertSame('Silver', $mine->tier);

        $theirs = UserMembership::where('user_id', $other->id)->first();
        $this->assertEquals(9000000, (float) $theirs->total_spend);
        $this->assertSame('Gold', $theirs->tier);
    }

    public function test_existing_gold_member_gets_no_further_bonus(): void
    {
        $this->membership('Gold', 9000000);

        $this->upgrade(1000000);

        $this->assertSame('Gold', UserMembership::where('user_id', $this->user->id)->value('tier'));
        $this->assertSame(0, (int) $this->user->fresh()->current_points);
        $this->assertSame(0, PointTransaction::where('user_id', $this->user->id)->count());
    }
}
