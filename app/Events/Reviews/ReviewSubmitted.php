<?php

namespace App\Events\Reviews;

use App\Models\Review;

class ReviewSubmitted
{
    public function __construct(
        public Review $review,
    ) {}
}
