<?php

declare(strict_types=1);

namespace App\Events\Orders;

use App\Models\Order;

class CancellationRequestedByCustomer
{
    public function __construct(
        public Order $order,
        public string $reason,
    ) {}
}
