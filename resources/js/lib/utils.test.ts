import { describe, expect, it } from 'vitest';
import { cn, toUrl, urlIsActive } from './utils';

describe('cn', () => {
    it('joins class names and resolves tailwind conflicts', () => {
        expect(cn('px-2', 'py-1')).toBe('px-2 py-1');
        expect(cn('px-2', 'px-4')).toBe('px-4');
    });

    it('drops falsy inputs', () => {
        expect(cn('flex', false && 'hidden', undefined)).toBe('flex');
    });
});

describe('toUrl', () => {
    it('returns string hrefs as-is', () => {
        expect(toUrl('/orders')).toBe('/orders');
    });

    it('unwraps Inertia href objects', () => {
        expect(toUrl({ url: '/orders' } as never)).toBe('/orders');
    });
});

describe('urlIsActive', () => {
    it('compares resolved urls', () => {
        expect(urlIsActive('/orders', '/orders')).toBe(true);
        expect(urlIsActive('/orders', '/cart')).toBe(false);
        expect(urlIsActive({ url: '/orders' } as never, '/orders')).toBe(true);
    });
});
