<?php

declare(strict_types=1);

namespace App\Events\Orders;

use App\Models\Order;

class OrderPaymentFailed
{
    public function __construct(
        public Order $order,
    ) {}
}
