<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Exceptions\DomainException;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\Orders\OrderReturnService;
use App\Services\ReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReviewAndReturnTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_requires_completed_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();
        $product = Product::factory()->create();

        $this->expectException(DomainException::class);

        app(ReviewService::class)->submitReview($user, [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Bagus',
        ]);
    }

    public function test_review_grants_ten_points_and_rejects_duplicate(): void
    {
        $user = User::factory()->create(['current_points' => 0]);
        $order = Order::factory()->for($user)->completed()->create();
        $product = Product::factory()->create();
        $service = app(ReviewService::class);

        $service->submitReview($user, [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Sangat bagus',
        ]);

        $this->assertSame(10, (int) $user->fresh()->current_points);
        $this->assertSame(1, Review::where('order_id', $order->id)->count());

        $this->expectException(DomainException::class);

        $service->submitReview($user, [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'rating' => 4,
            'comment' => 'Ulasan kedua',
        ]);
    }

    public function test_return_requires_completed_order(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();

        $this->expectException(DomainException::class);

        app(OrderReturnService::class)->createReturnRequest(
            $user,
            $order->id,
            ['reason' => 'rusak', 'description' => 'rusak', 'solution' => 'refund'],
            UploadedFile::fake()->image('bukti.jpg'),
        );
    }

    public function test_return_creates_pending_request_and_marks_order(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->completed()->create();

        app(OrderReturnService::class)->createReturnRequest(
            $user,
            $order->id,
            ['reason' => 'rusak', 'description' => 'barang rusak', 'solution' => 'refund'],
            UploadedFile::fake()->image('bukti.jpg'),
        );

        $this->assertDatabaseHas('order_returns', [
            'order_id' => $order->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'solution' => 'refund',
        ]);
        $this->assertSame(OrderStatus::ReturnRequested, $order->fresh()->order_status);
    }

    public function test_duplicate_return_is_rejected(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->completed()->create();

        OrderReturn::factory()->for($order)->for($user)->create();

        $this->expectException(DomainException::class);

        app(OrderReturnService::class)->createReturnRequest(
            $user,
            $order->id,
            ['reason' => 'rusak lagi', 'description' => 'duplikat', 'solution' => 'refund'],
            UploadedFile::fake()->image('bukti2.jpg'),
        );
    }

    public function test_return_for_other_users_order_is_not_found(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->for($owner)->completed()->create();

        try {
            app(OrderReturnService::class)->createReturnRequest(
                $other,
                $order->id,
                ['reason' => 'rusak', 'description' => 'milik orang', 'solution' => 'refund'],
                UploadedFile::fake()->image('bukti.jpg'),
            );
            $this->fail('Expected DomainException.');
        } catch (DomainException $e) {
            $this->assertSame(__('errors.not_found'), $e->getMessage());
        }

        $this->assertSame(0, OrderReturn::count());
    }
}
