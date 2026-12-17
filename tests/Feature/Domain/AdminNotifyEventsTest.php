<?php

namespace Tests\Feature\Domain;

use App\Models\Admin;
use App\Models\BanRequest;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\Review;
use App\Models\Reward;
use App\Models\User;
use App\Models\UserReward;
use App\Models\UserSkinProfile;
use App\Notifications\AccountBanned;
use App\Notifications\GiftReceived;
use App\Notifications\GiftReceivedNotification;
use App\Notifications\ReturnRequestApproved;
use App\Notifications\ReviewHidden;
use App\Notifications\SkinCareRecommendation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Admin-action notifications: recipients must match exactly who the
 * action affected (locking current behaviour before the move to events,
 * including the gift duplicate-notification bug).
 */
class AdminNotifyEventsTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'notify-admin@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_gift_notifies_only_actual_recipients_once(): void
    {
        Notification::fake();

        $reward = Reward::factory()->create(['stock' => 10]);
        $recipient = User::factory()->create();
        $alreadyHas = User::factory()->create();
        UserReward::factory()->for($alreadyHas)->for($reward)->create();

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.customers.send-gift'), [
                'user_ids' => [$recipient->id, $alreadyHas->id],
                'reward_id' => $reward->id,
            ])
            ->assertSessionHas('success');

        Notification::assertSentToTimes($recipient, GiftReceivedNotification::class, 1);
        Notification::assertNotSentTo($recipient, GiftReceived::class);
        Notification::assertNotSentTo($alreadyHas, GiftReceivedNotification::class);
        Notification::assertNotSentTo($alreadyHas, GiftReceived::class);
    }

    public function test_approving_ban_request_notifies_banned_user(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $request = BanRequest::create([
            'user_id' => $user->id,
            'requested_by' => $this->admin->id,
            'reason' => 'Pelanggaran berat',
            'description' => 'detail pelanggaran',
            'status' => BanRequest::STATUS_PENDING,
        ]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.ban-requests.approve', $request->id), ['notes' => 'disetujui'])
            ->assertSessionHas('success');

        $this->assertTrue((bool) $user->fresh()->is_banned);
        Notification::assertSentTo($user, AccountBanned::class);
    }

    public function test_approving_return_notifies_requester(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->completed()->create();
        $return = OrderReturn::factory()->for($order)->for($user)->create(['status' => 'pending']);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.returns.update', $return->id), [
                'action' => 'approve',
                'admin_note' => 'disetujui',
            ])
            ->assertSessionHas('success');

        $this->assertSame('approved', $return->fresh()->status);
        Notification::assertSentTo($user, ReturnRequestApproved::class);
    }

    public function test_hiding_review_notifies_author(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->for($user)->completed()->create();
        $review = Review::factory()->for($user)->for($product)->for($order)->create(['is_hidden' => false]);

        $this->actingAs($this->admin, 'admin')
            ->patch(route('admin.reviews.toggle', $review->id))
            ->assertSessionHas('success');

        $this->assertTrue((bool) $review->fresh()->is_hidden);
        Notification::assertSentTo($user, ReviewHidden::class);
    }

    public function test_manual_recommendation_notifies_profile_owner(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $profile = UserSkinProfile::create([
            'user_id' => $user->id,
            'skin_type' => 'Oily',
            'skin_concerns' => [],
            'answers_data' => [],
        ]);
        $product = Product::factory()->create();

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.skin-analysis.recommend', $profile->id), [
                'product_id' => $product->id,
                'message' => 'Produk ini cocok untuk kulit Anda.',
            ])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, SkinCareRecommendation::class);
    }
}
