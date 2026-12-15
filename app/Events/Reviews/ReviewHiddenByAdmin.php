<?php

namespace App\Events\Reviews;

use App\Models\Review;

class ReviewHiddenByAdmin
{
    public function __construct(
        public Review $review,
    ) {}
}
