<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\NormalizesStoredImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    use NormalizesStoredImageUrl;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'description',
        'thumbnail',
        'slug',
        'suitability_tags',
    ];

    protected $casts = [
        'suitability_tags' => 'array',
    ];

    /**
     * Get the category that owns the Product
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all of the variants for the Product
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Get the brand that owns the Product
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_hidden', false)->latest();
    }

    public function getRatingAttribute()
    {
        if (isset($this->attributes['reviews_avg_rating'])) {
            return round((float) $this->attributes['reviews_avg_rating'], 1);
        }

        $average = $this->relationLoaded('reviews')
            ? $this->reviews->avg('rating')
            : $this->reviews()->avg('rating');

        return round((float) ($average ?? 0), 1);
    }

    public function getReviewCountAttribute()
    {
        if (isset($this->attributes['reviews_count'])) {
            return (int) $this->attributes['reviews_count'];
        }

        return $this->relationLoaded('reviews')
            ? $this->reviews->count()
            : $this->reviews()->count();
    }

    public function getThumbnailAttribute($value)
    {
        return $this->normalizeStoredImageUrl($value);
    }
}
