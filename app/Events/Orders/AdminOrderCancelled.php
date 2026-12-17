<?php

namespace App\Events\Orders;

use App\Models\Order;

class AdminOrderCancelled
{
    public function __construct(
        public Order $order,
    ) {}
}
