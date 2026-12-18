<?php

declare(strict_types=1);

namespace App\Events\Reviews;

use App\Models\Review;

class ReviewRepliedByAdmin
{
    public function __construct(
        public Review $review,
    ) {}
}
