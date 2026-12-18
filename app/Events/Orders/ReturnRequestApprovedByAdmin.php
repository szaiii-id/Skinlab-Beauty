<?php

declare(strict_types=1);

namespace App\Events\Orders;

use App\Models\OrderReturn;

class ReturnRequestApprovedByAdmin
{
    public function __construct(
        public OrderReturn $returnRequest,
    ) {}
}
