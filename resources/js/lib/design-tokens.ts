/**
 * Runtime access to CSS design tokens.
 *
 * Tailwind classes cover markup, but canvas/graphics libraries (Chart.js,
 * Leaflet) need concrete color strings. Reading the tokens here keeps the
 * palette in one place (`resources/css/app.css`) instead of scattering
 * hardcoded hex values through components.
 */

export function cssToken(name: string, fallback: string): string {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
        return fallback;
    }

    const value = getComputedStyle(document.documentElement)
        .getPropertyValue(name)
        .trim();

    return value || fallback;
}

export function withAlpha(color: string, alpha: number): string {
    const value = color.trim();
    const short = /^#([0-9a-f])([0-9a-f])([0-9a-f])$/i.exec(value);

    if (short) {
        const [, r, g, b] = short;
        return `rgba(${parseInt(r + r, 16)}, ${parseInt(g + g, 16)}, ${parseInt(b + b, 16)}, ${alpha})`;
    }

    const long = /^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(value);

    if (long) {
        const [, r, g, b] = long;
        return `rgba(${parseInt(r, 16)}, ${parseInt(g, 16)}, ${parseInt(b, 16)}, ${alpha})`;
    }

    return value;
}

export function chartPalette() {
    return {
        brand: cssToken('--color-brand-600', '#e11d48'),
        ink: cssToken('--color-ink', '#1c2420'),
        inkSoft: cssToken('--color-ink-soft', '#5b6660'),
        line: cssToken('--color-line', '#e3e8e3'),
        surface: cssToken('--color-surface', '#ffffff'),
    };
}
