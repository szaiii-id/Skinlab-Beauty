import { describe, expect, it } from 'vitest';
import {
    canCancelOrderStatus,
    isFinalOrderStatus,
    isOpenOrderStatus,
    normalizeOrderStatus,
    orderStatusClass,
    orderStatusLabel,
    paymentStatusClass,
    paymentStatusLabel,
} from './order-status';

describe('normalizeOrderStatus', () => {
    it('lowercases and trims', () => {
        expect(normalizeOrderStatus('  SHIPPED ')).toBe('shipped');
    });

    it('collapses pickup spellings', () => {
        expect(normalizeOrderStatus('schedule_pickup')).toBe(
            'pickup_scheduled',
        );
        expect(normalizeOrderStatus('PICKUP_SCHEDULED')).toBe(
            'pickup_scheduled',
        );
        expect(normalizeOrderStatus('pickup_scheduled')).toBe(
            'pickup_scheduled',
        );
    });

    it('unifies canceled/cancelled', () => {
        expect(normalizeOrderStatus('canceled')).toBe('cancelled');
        expect(normalizeOrderStatus('Cancelled')).toBe('cancelled');
    });

    it('returns an empty string for empty input', () => {
        expect(normalizeOrderStatus(null)).toBe('');
        expect(normalizeOrderStatus(undefined)).toBe('');
        expect(normalizeOrderStatus('')).toBe('');
    });
});

describe('orderStatusLabel', () => {
    it('speaks Indonesian for known statuses', () => {
        expect(orderStatusLabel('pending')).toBe('Menunggu');
        expect(orderStatusLabel('processing')).toBe('Diproses');
        expect(orderStatusLabel('completed')).toBe('Selesai');
    });

    it('labels every pickup spelling the same', () => {
        expect(orderStatusLabel('schedule_pickup')).toBe('Pickup terjadwal');
        expect(orderStatusLabel('PICKUP_SCHEDULED')).toBe('Pickup terjadwal');
    });

    it('title-cases unknown statuses', () => {
        expect(orderStatusLabel('awaiting_driver')).toBe('Awaiting Driver');
    });
});

describe('orderStatusClass', () => {
    it('returns a badge class for known statuses', () => {
        expect(orderStatusClass('pending')).toContain('bg-amber-100');
        expect(orderStatusClass('schedule_pickup')).toContain('bg-brand-100');
    });

    it('falls back to gray for unknown statuses', () => {
        expect(orderStatusClass('unknown_status')).toBe(
            'bg-gray-100 text-gray-800 border-gray-200',
        );
    });
});

describe('status predicates', () => {
    it('classifies final statuses', () => {
        expect(isFinalOrderStatus('completed')).toBe(true);
        expect(isFinalOrderStatus('canceled')).toBe(true);
        expect(isFinalOrderStatus('shipped')).toBe(false);
    });

    it('classifies open statuses', () => {
        expect(isOpenOrderStatus('schedule_pickup')).toBe(true);
        expect(isOpenOrderStatus('completed')).toBe(false);
    });

    it('only allows cancelling early statuses', () => {
        expect(canCancelOrderStatus('pending')).toBe(true);
        expect(canCancelOrderStatus('paid')).toBe(true);
        expect(canCancelOrderStatus('processing')).toBe(true);
        expect(canCancelOrderStatus('shipped')).toBe(false);
        expect(canCancelOrderStatus('completed')).toBe(false);
    });
});

describe('payment status helpers', () => {
    it('labels known payment statuses in Indonesian', () => {
        expect(paymentStatusLabel('paid')).toBe('Lunas');
        expect(paymentStatusLabel('unpaid')).toBe('Belum dibayar');
        expect(paymentStatusLabel('pending')).toBe('Menunggu pembayaran');
        expect(paymentStatusLabel('expired')).toBe('Kedaluwarsa');
        expect(paymentStatusLabel('failed')).toBe('Gagal');
        expect(paymentStatusLabel('refunded')).toBe('Dana dikembalikan');
        expect(paymentStatusLabel('cancelled')).toBe('Dibatalkan');
    });

    it('normalizes case and surrounding whitespace', () => {
        expect(paymentStatusLabel(' PAID ')).toBe('Lunas');
        expect(paymentStatusClass('Paid')).toContain('emerald');
    });

    it('falls back for empty input', () => {
        expect(paymentStatusLabel('')).toBe('Belum dibayar');
        expect(paymentStatusLabel(null)).toBe('Belum dibayar');
        expect(paymentStatusLabel(undefined)).toBe('Belum dibayar');
    });

    it('title-cases unknown statuses for display', () => {
        expect(paymentStatusLabel('partially_refunded')).toBe(
            'Partially Refunded',
        );
    });

    it('assigns semantic badge classes and a neutral fallback', () => {
        expect(paymentStatusClass('paid')).toContain('emerald');
        expect(paymentStatusClass('unpaid')).toContain('amber');
        expect(paymentStatusClass('expired')).toContain('red');
        expect(paymentStatusClass('refunded')).toContain('gray');
        expect(paymentStatusClass('dibecker')).toContain('gray');
        expect(paymentStatusClass(null)).toContain('gray');
    });
});
