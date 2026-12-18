<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Canonical order statuses.
 *
 * Historical rows contain several spellings of the same state
 * (`schedule_pickup`, `PICKUP_SCHEDULED`, `canceled`); the data migration
 * normalizes them onto the values below, and {@see self::fromLegacy()}
 * accepts those spellings at boundaries that still receive them
 * (validation input, legacy payloads).
 */
enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Processing = 'processing';
    case PickupScheduled = 'pickup_scheduled';
    case Shipped = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case CancellationRequested = 'cancellation_requested';
    case ReturnRequested = 'return_requested';
    case ReturnApproved = 'return_approved';
    case Returned = 'returned';
    case ReturnRejected = 'return_rejected';

    /**
     * Resolves a canonical or known legacy spelling to a case.
     */
    public static function fromLegacy(string $status): ?self
    {
        $normalized = strtolower(trim($status));

        if ($normalized === 'canceled') {
            return self::Cancelled;
        }

        if (
            $normalized === 'schedule_pickup' ||
            (str_contains($normalized, 'pickup') && str_contains($normalized, 'scheduled'))
        ) {
            return self::PickupScheduled;
        }

        return self::tryFrom($normalized);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled, self::Returned], true);
    }

    public function isOpen(): bool
    {
        return in_array($this, [
            self::Pending,
            self::Paid,
            self::Processing,
            self::PickupScheduled,
            self::Shipped,
            self::CancellationRequested,
        ], true);
    }

    /**
     * States from which the customer may cancel directly
     * (enforced by OrderService::cancelOrder).
     */
    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this, [self::Pending, self::Processing, self::Paid], true);
    }

    /**
     * Human label (mirrors resources/js/lib/order-status.ts).
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Paid => 'Dibayar',
            self::Processing => 'Diproses',
            self::PickupScheduled => 'Pickup terjadwal',
            self::Shipped => 'Dikirim',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
            self::CancellationRequested => 'Pembatalan diminta',
            self::ReturnRequested => 'Pengembalian diminta',
            self::ReturnApproved => 'Pengembalian disetujui',
            self::Returned => 'Dikembalikan',
            self::ReturnRejected => 'Pengembalian ditolak',
        };
    }
}
