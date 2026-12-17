<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_from_legacy_resolves_canonical_values(): void
    {
        $this->assertSame(OrderStatus::Pending, OrderStatus::fromLegacy('pending'));
        $this->assertSame(OrderStatus::Completed, OrderStatus::fromLegacy('completed'));
        $this->assertSame(OrderStatus::ReturnApproved, OrderStatus::fromLegacy('return_approved'));
    }

    public function test_from_legacy_resolves_historical_spellings(): void
    {
        $this->assertSame(OrderStatus::PickupScheduled, OrderStatus::fromLegacy('schedule_pickup'));
        $this->assertSame(OrderStatus::PickupScheduled, OrderStatus::fromLegacy('PICKUP_SCHEDULED'));
        $this->assertSame(OrderStatus::PickupScheduled, OrderStatus::fromLegacy(' pickup_scheduled '));
        $this->assertSame(OrderStatus::Cancelled, OrderStatus::fromLegacy('canceled'));
        $this->assertSame(OrderStatus::Cancelled, OrderStatus::fromLegacy('CANCELLED'));
    }

    public function test_from_legacy_returns_null_for_unknown_values(): void
    {
        $this->assertNull(OrderStatus::fromLegacy('something_else'));
        $this->assertNull(OrderStatus::fromLegacy(''));
    }

    public function test_predicates_match_the_frontend_vocabulary(): void
    {
        $this->assertTrue(OrderStatus::Completed->isFinal());
        $this->assertTrue(OrderStatus::Cancelled->isFinal());
        $this->assertTrue(OrderStatus::Returned->isFinal());
        $this->assertFalse(OrderStatus::Shipped->isFinal());

        $this->assertTrue(OrderStatus::Pending->isOpen());
        $this->assertTrue(OrderStatus::PickupScheduled->isOpen());
        $this->assertFalse(OrderStatus::Completed->isOpen());

        $this->assertTrue(OrderStatus::Pending->canBeCancelledByCustomer());
        $this->assertTrue(OrderStatus::Processing->canBeCancelledByCustomer());
        $this->assertTrue(OrderStatus::Paid->canBeCancelledByCustomer());
        $this->assertFalse(OrderStatus::Shipped->canBeCancelledByCustomer());
    }

    public function test_every_case_has_a_label_and_unique_value(): void
    {
        $values = [];

        foreach (OrderStatus::cases() as $status) {
            $this->assertNotSame('', $status->label());
            $values[] = $status->value;
        }

        $this->assertSame(count($values), count(array_unique($values)));
    }
}
