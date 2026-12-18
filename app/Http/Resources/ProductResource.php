<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// <-- Pastikan Import Resource Brand, bukan Model

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'thumbnail' => $this->thumbnail,
            'price' => $this->variants->min('price') ?? 0,
            'suitability_tags' => $this->suitability_tags ?? [],
            'tags' => $this->suitability_tags ?? [],
            'category' => new CategoryResource($this->whenLoaded('category')),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'variants' => ProductVariantResource::collection($this->whenLoaded('variants')),

            'reviews' => $this->whenLoaded('reviews', function () {
                return $this->reviews->map(function ($review) {
                    return [
                        'id' => $review->id,
                        'rating' => $review->rating,
                        'comment' => $review->comment,
                        'image' => $review->image, // <--- PENTING: Agar gambar muncul
                        'admin_reply' => $review->admin_reply, // Agar balasan admin muncul
                        'reply_at' => $review->reply_at,
                        'created_at' => $review->created_at,
                        'user' => $review->user ? [
                            'id' => $review->user->id,
                            'name' => $review->user->name,
                        ] : ['name' => 'Deleted Customer'],
                    ];
                });
            }),

            // List queries supply reviews_count/reviews_avg_rating via
            // withCount/withAvg; the detail query loads the reviews relation.
            'rating' => (float) ($this->reviews_avg_rating
                ?? ($this->relationLoaded('reviews') ? $this->reviews->avg('rating') : 0) ?? 0),
            'review_count' => (int) ($this->reviews_count
                ?? ($this->relationLoaded('reviews') ? $this->reviews->count() : 0)),
        ];
    }
}
