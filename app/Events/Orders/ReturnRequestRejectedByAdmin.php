<?php

declare(strict_types=1);

namespace App\Events\Orders;

use App\Models\OrderReturn;

class ReturnRequestRejectedByAdmin
{
    public function __construct(
        public OrderReturn $returnRequest,
    ) {}
}
