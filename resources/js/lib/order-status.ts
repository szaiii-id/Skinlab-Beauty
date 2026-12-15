/**
 * Order status vocabulary.
 *
 * Order statuses are plain strings in the database and several spellings of
 * the same state exist in historical data (`schedule_pickup`,
 * `PICKUP_SCHEDULED`, and `pickup_scheduled`; `canceled` next to
 * `cancelled`). Always compare through {@link normalizeOrderStatus} and
 * display through {@link orderStatusLabel} / {@link orderStatusClass}
 * instead of re-implementing the mapping in each page.
 */

export type OrderStatus =
    | 'pending'
    | 'paid'
    | 'processing'
    | 'pickup_scheduled'
    | 'shipped'
    | 'completed'
    | 'cancelled'
    | 'cancellation_requested'
    | 'return_requested'
    | 'returned';

const LABELS: Record<OrderStatus, string> = {
    pending: 'Menunggu',
    paid: 'Dibayar',
    processing: 'Diproses',
    pickup_scheduled: 'Pickup terjadwal',
    shipped: 'Dikirim',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',
    cancellation_requested: 'Pembatalan diminta',
    return_requested: 'Pengembalian diminta',
    returned: 'Dikembalikan',
};

/**
 * Badge classes per status. Kept intentionally plain (no decorative
 * gradients); the design pass owns the final palette.
 */
const CLASSES: Record<OrderStatus, string> = {
    pending: 'bg-amber-100 text-amber-800 border-amber-200',
    paid: 'bg-blue-100 text-blue-800 border-blue-200',
    processing: 'bg-blue-100 text-blue-800 border-blue-200',
    pickup_scheduled: 'bg-pink-100 text-pink-800 border-pink-200',
    shipped: 'bg-purple-100 text-purple-800 border-purple-200',
    completed: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    cancelled: 'bg-red-100 text-red-800 border-red-200',
    cancellation_requested: 'bg-orange-100 text-orange-800 border-orange-200',
    return_requested: 'bg-rose-100 text-rose-800 border-rose-200',
    returned: 'bg-orange-100 text-orange-800 border-orange-200',
};

const FALLBACK_CLASS = 'bg-gray-100 text-gray-800 border-gray-200';

/** Collapse historical spellings onto one canonical status string. */
export function normalizeOrderStatus(
    status: string | null | undefined,
): string {
    if (!status) {
        return '';
    }

    const normalized = status.trim().toLowerCase();

    if (normalized === 'canceled') {
        return 'cancelled';
    }

    if (
        normalized === 'schedule_pickup' ||
        (normalized.includes('pickup') && normalized.includes('scheduled'))
    ) {
        return 'pickup_scheduled';
    }

    return normalized;
}

function isKnown(status: string): status is OrderStatus {
    return Object.prototype.hasOwnProperty.call(LABELS, status);
}

/** Human-readable Indonesian label; unknown statuses are title-cased raw. */
export function orderStatusLabel(status: string | null | undefined): string {
    const normalized = normalizeOrderStatus(status);

    if (isKnown(normalized)) {
        return LABELS[normalized];
    }

    return normalized
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (letter) => letter.toUpperCase());
}

/** Tailwind badge classes for a status (see {@link CLASSES}). */
export function orderStatusClass(status: string | null | undefined): string {
    const normalized = normalizeOrderStatus(status);

    return isKnown(normalized) ? CLASSES[normalized] : FALLBACK_CLASS;
}

/** Statuses after which an order no longer moves on its own. */
const FINAL_STATUSES: readonly string[] = [
    'completed',
    'cancelled',
    'returned',
];

/** Statuses that still need action from the store or the courier. */
const OPEN_STATUSES: readonly string[] = [
    'pending',
    'paid',
    'processing',
    'pickup_scheduled',
    'shipped',
    'cancellation_requested',
];

/** Matches the cancellable states enforced by OrderService. */
const CANCELLABLE_STATUSES: readonly string[] = [
    'pending',
    'paid',
    'processing',
];

export function isFinalOrderStatus(status: string | null | undefined): boolean {
    return FINAL_STATUSES.includes(normalizeOrderStatus(status));
}

export function isOpenOrderStatus(status: string | null | undefined): boolean {
    return OPEN_STATUSES.includes(normalizeOrderStatus(status));
}

export function canCancelOrderStatus(
    status: string | null | undefined,
): boolean {
    return CANCELLABLE_STATUSES.includes(normalizeOrderStatus(status));
}
