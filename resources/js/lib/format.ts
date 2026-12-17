/**
 * Shared formatting helpers.
 *
 * One implementation for currency, numbers, and dates so every page renders
 * amounts and timestamps the same way. Empty values render as an em dash
 * instead of "Rp0" or "Invalid Date".
 */

export type DateInput = string | Date | null | undefined;

const currencyFormatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
});

const numberFormatter = new Intl.NumberFormat('id-ID');

const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});

const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
});

const EMPTY = '—';

function toNumber(value: number | string | null | undefined): number | null {
    if (value === null || value === undefined || value === '') {
        return null;
    }

    const number = typeof value === 'number' ? value : Number(value);

    return Number.isFinite(number) ? number : null;
}

/** Format an amount as Indonesian rupiah, e.g. `Rp150.000`. */
export function formatIDR(value: number | string | null | undefined): string {
    const number = toNumber(value);

    // Collapses the non-breaking space some ICU builds insert after "Rp"
    // so the output is identical in browsers and in tests.
    return number === null
        ? EMPTY
        : currencyFormatter.format(number).replace(/\u00A0/g, '');
}

/** Format a plain number with Indonesian grouping, e.g. `1.500`. */
export function formatNumber(
    value: number | string | null | undefined,
): string {
    const number = toNumber(value);

    return number === null ? EMPTY : numberFormatter.format(number);
}

function toDate(value: DateInput): Date | null {
    if (value === null || value === undefined || value === '') {
        return null;
    }

    const date = value instanceof Date ? value : new Date(value);

    return Number.isNaN(date.getTime()) ? null : date;
}

/** Format a date only, e.g. `15 Des 2026`. */
export function formatDate(value: DateInput): string {
    const date = toDate(value);

    return date === null ? EMPTY : dateFormatter.format(date);
}

/** Format a date with time, e.g. `15 Des 2026, 09.30`. */
export function formatDateTime(value: DateInput): string {
    const date = toDate(value);

    return date === null ? EMPTY : dateTimeFormatter.format(date);
}
