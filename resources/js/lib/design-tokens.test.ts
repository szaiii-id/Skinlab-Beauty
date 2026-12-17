// @vitest-environment happy-dom
import { afterEach, describe, expect, it } from 'vitest';
import { chartPalette, cssToken, withAlpha } from './design-tokens';

describe('withAlpha', () => {
    it('expands shorthand hex into rgba()', () => {
        expect(withAlpha('#abc', 0.5)).toBe('rgba(170, 187, 204, 0.5)');
    });

    it('converts long hex into rgba()', () => {
        expect(withAlpha('#e11d48', 0.08)).toBe('rgba(225, 29, 72, 0.08)');
    });

    it('is case-insensitive for hex digits', () => {
        expect(withAlpha('#E11D48', 1)).toBe('rgba(225, 29, 72, 1)');
    });

    it('passes through non-hex values unchanged (trimmed)', () => {
        expect(withAlpha('var(--color-brand-600)', 0.5)).toBe(
            'var(--color-brand-600)',
        );
        expect(withAlpha('  #xyz  ', 0.5)).toBe('#xyz');
        expect(withAlpha('rgb(1, 2, 3)', 0.5)).toBe('rgb(1, 2, 3)');
    });
});

describe('cssToken', () => {
    afterEach(() => {
        document.documentElement.removeAttribute('style');
    });

    it('returns the fallback when the token is not defined', () => {
        expect(cssToken('--color-brand-600', '#e11d48')).toBe('#e11d48');
    });

    it('reads a value set on the root element', () => {
        document.documentElement.style.setProperty(
            '--color-brand-600',
            '#be123c',
        );

        expect(cssToken('--color-brand-600', '#e11d48')).toBe('#be123c');
    });
});

describe('chartPalette', () => {
    it('falls back to the brand hex values without stylesheets', () => {
        const palette = chartPalette();

        expect(palette.brand).toBe('#e11d48');
        expect(palette.ink).toBe('#1c2420');
        expect(palette.line).toBe('#e3e8e3');
        expect(palette.surface).toBe('#ffffff');
    });
});
