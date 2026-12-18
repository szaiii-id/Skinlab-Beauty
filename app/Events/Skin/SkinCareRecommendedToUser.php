<?php

declare(strict_types=1);

namespace App\Events\Skin;

use App\Models\Product;
use App\Models\User;

class SkinCareRecommendedToUser
{
    public function __construct(
        public User $user,
        public Product $product,
        public ?string $message,
    ) {}
}
