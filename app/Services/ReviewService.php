<?php

declare(strict_types=1);

namespace App\Services;

use App\Events\Reviews\ReviewSubmitted;
use App\Exceptions\DomainException;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Services\Rewards\PointService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    public function __construct(
        protected PointService $pointService
    ) {}

    /**
     * Submit a new review and grant rewards
     */
    public function submitReview(User $user, array $data): void
    {
        $orderId = (int) $data['order_id'];
        $productId = (int) $data['product_id'];

        // 1. Business Logic Validation
        $this->validateReviewEligibility($user, $orderId, $productId);

        // 2. Execute Transaction
        $createdReview = null;

        DB::transaction(function () use ($user, $data, $orderId, $productId, &$createdReview) {

            $imagePath = null;
            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $imagePath = $data['image']->store('reviews', 'public');
            }
            // A. Create Review Record
            $review = Review::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'order_id' => $orderId,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'image' => $imagePath,
            ]);

            // B. Grant Reward (10 Points)
            // We fetch product name for clearer point description
            $productName = $review->product->name ?? 'Product';

            $this->pointService->addPoints(
                $user,
                10,
                'review_reward',
                "Review Bonus: {$productName}"
            );

            $createdReview = $review;
        });

        event(new ReviewSubmitted($createdReview));
    }

    /**
     * Check if user is allowed to review this product
     */
    private function validateReviewEligibility(User $user, int $orderId, int $productId): void
    {
        // Check 1: Is Order Completed?
        $order = Order::where('id', $orderId)
            ->where('user_id', $user->id)
            ->where('order_status', 'completed')
            ->first();

        if (! $order) {
            throw new DomainException('Ulasan hanya dapat dikirim untuk pesanan yang sudah selesai.');
        }

        // Check 2: Is Duplicate?
        $exists = Review::where('user_id', $user->id)
            ->where('order_id', $orderId)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            throw new DomainException('Anda sudah mengulas produk ini untuk pesanan tersebut.');
        }
    }
}
