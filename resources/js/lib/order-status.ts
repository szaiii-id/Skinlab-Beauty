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
    paid: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    processing: 'bg-brand-100 text-brand-800 border-brand-200',
    pickup_scheduled: 'bg-brand-100 text-brand-800 border-brand-200',
    shipped: 'bg-brand-50 text-brand-700 border-brand-200',
    completed: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    cancelled: 'bg-red-100 text-red-800 border-red-200',
    cancellation_requested: 'bg-amber-50 text-amber-800 border-amber-200',
    return_requested: 'bg-amber-50 text-amber-800 border-amber-200',
    returned: 'bg-red-50 text-red-700 border-red-200',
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

const PAYMENT_LABELS: Record<string, string> = {
    paid: 'Lunas',
    unpaid: 'Belum dibayar',
    pending: 'Menunggu pembayaran',
    expired: 'Kedaluwarsa',
    failed: 'Gagal',
    refunded: 'Dana dikembalikan',
    cancelled: 'Dibatalkan',
};

const PAYMENT_CLASSES: Record<string, string> = {
    paid: 'bg-emerald-100 text-emerald-800 border-emerald-200',
    unpaid: 'bg-amber-100 text-amber-800 border-amber-200',
    pending: 'bg-amber-50 text-amber-800 border-amber-200',
    expired: 'bg-red-100 text-red-800 border-red-200',
    failed: 'bg-red-100 text-red-800 border-red-200',
    refunded: 'bg-gray-100 text-gray-700 border-gray-200',
    cancelled: 'bg-gray-100 text-gray-700 border-gray-200',
};

/** Human-readable Indonesian payment status label. */
export function paymentStatusLabel(status: string | null | undefined): string {
    const normalized = (status || '').trim().toLowerCase();

    if (Object.prototype.hasOwnProperty.call(PAYMENT_LABELS, normalized)) {
        return PAYMENT_LABELS[normalized];
    }

    return normalized
        ? normalized
              .replace(/_/g, ' ')
              .replace(/\b\w/g, (letter) => letter.toUpperCase())
        : 'Belum dibayar';
}

/** Tailwind badge classes for a payment status. */
export function paymentStatusClass(status: string | null | undefined): string {
    const normalized = (status || '').trim().toLowerCase();

    return (
        PAYMENT_CLASSES[normalized] ??
        'bg-gray-100 text-gray-700 border-gray-200'
    );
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
