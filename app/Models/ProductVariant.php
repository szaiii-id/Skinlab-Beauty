<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\NormalizesStoredImageUrl;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;
    use NormalizesStoredImageUrl;

    protected $fillable = [
        'product_id',
        'volume',
        'color_shade',
        'price',
        'stock',
        'sku',
        'image_url',
    ];

    protected $appends = [
        'final_price',
        'discount_info',
        'image',
    ];

    /**
     * Get the product that owns the ProductVariant
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get all of the orderItens for the ProductVariant
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsToMany<PromoBanner, $this>
     */
    public function promoBanners(): BelongsToMany
    {
        return $this->belongsToMany(PromoBanner::class, 'product_promo_banner', 'product_variant_id', 'promo_banner_id')
            ->withPivot(['discount_type', 'discount_value'])
            ->withTimestamps();
    }

    // --- 1. ACCESSOR GAMBAR ASLI (image_url) ---
    public function getImageUrlAttribute($value)
    {
        return $this->normalizeStoredImageUrl($value);
    }

    // --- 2. ACCESSOR ALIAS (image) - PERBAIKAN ERROR ---
    // Ini wajib ada karena 'image' terdaftar di $appends
    public function getImageAttribute()
    {
        return $this->image_url; // Ambil value dari accessor di atas
    }

    /**
     * Resolve promos once per variant (uses the eager-loaded relation when present).
     *
     * @return Collection<int, PromoBanner>
     */
    private function resolvedPromoBanners(): Collection
    {
        if (! $this->relationLoaded('promoBanners')) {
            $this->load('promoBanners');
        }

        return $this->promoBanners;
    }

    // --- 3. LOGIC HARGA CORET ---
    public function getFinalPriceAttribute()
    {
        // Cek apakah ada promo aktif untuk varian ini
        $activePromo = $this->resolvedPromoBanners()->first(fn ($banner) => $banner->is_live);

        if ($activePromo) {
            $discountType = $activePromo->pivot->getAttribute('discount_type');
            $discountValue = (float) $activePromo->pivot->getAttribute('discount_value');

            if ($discountType === 'percent') {
                return $this->price - ($this->price * ($discountValue / 100));
            }

            return $this->price - $discountValue;
        }

        // Jika tidak ada promo, kembalikan null atau harga asli
        // Karena di controller Anda pakai '?? $variant->price', return null disini aman.
        return null;
    }

    public function getDiscountInfoAttribute()
    {
        $activePromo = $this->resolvedPromoBanners()->first(fn ($banner) => $banner->is_live);
        if (! $activePromo) {
            return null;
        }

        return [
            'type' => $activePromo->pivot->getAttribute('discount_type'),
            'value' => $activePromo->pivot->getAttribute('discount_value'),
        ];
    }
}
