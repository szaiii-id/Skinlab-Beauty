import { describe, expect, it } from 'vitest';
import { formatDate, formatDateTime, formatIDR, formatNumber } from './format';

describe('formatIDR', () => {
    it('formats whole rupiah amounts', () => {
        expect(formatIDR(150000)).toBe('Rp150.000');
        expect(formatIDR(0)).toBe('Rp0');
    });

    it('accepts numeric strings from API payloads', () => {
        expect(formatIDR('25000')).toBe('Rp25.000');
    });

    it('renders empty values as an em dash', () => {
        expect(formatIDR(null)).toBe('—');
        expect(formatIDR(undefined)).toBe('—');
        expect(formatIDR('')).toBe('—');
        expect(formatIDR(Number.NaN)).toBe('—');
    });
});

describe('formatNumber', () => {
    it('uses Indonesian grouping', () => {
        expect(formatNumber(1500)).toBe('1.500');
        expect(formatNumber(0)).toBe('0');
    });

    it('renders empty values as an em dash', () => {
        expect(formatNumber(null)).toBe('—');
    });
});

describe('formatDate', () => {
    it('formats a date in Indonesian', () => {
        expect(formatDate('2026-12-15T09:30:00')).toContain('2026');
        expect(formatDate('2026-12-15T09:30:00')).toContain('Des');
    });

    it('returns an em dash for missing or invalid dates', () => {
        expect(formatDate(null)).toBe('—');
        expect(formatDate('bukan-tanggal')).toBe('—');
    });
});

describe('formatDateTime', () => {
    it('includes the time of day', () => {
        const result = formatDateTime('2026-12-15T09:30:00');

        expect(result).toContain('2026');
        expect(result).toContain('09');
    });
});
