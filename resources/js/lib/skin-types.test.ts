import { describe, expect, it } from 'vitest';
import { skinConcernLabel, skinTypeLabel } from './skin-types';

describe('skinTypeLabel', () => {
    it.each([
        ['Dry Skin', 'Kering'],
        ['dry', 'Kering'],
        ['Normal Skin', 'Normal'],
        ['normal', 'Normal'],
        ['Oily Skin', 'Berminyak'],
        ['oily', 'Berminyak'],
        ['Combination Skin', 'Kombinasi'],
        ['combination', 'Kombinasi'],
        ['Sensitive Skin', 'Sensitif'],
        ['sensitive', 'Sensitif'],
    ])('maps %s to %s', (value, label) => {
        expect(skinTypeLabel(value)).toBe(label);
    });

    it('is case- and whitespace-insensitive', () => {
        expect(skinTypeLabel('  OILY SKIN ')).toBe('Berminyak');
    });

    it('falls back for empty and unknown values', () => {
        expect(skinTypeLabel(null)).toBe('Belum dianalisis');
        expect(skinTypeLabel(undefined)).toBe('Belum dianalisis');
        expect(skinTypeLabel('')).toBe('Belum dianalisis');
        expect(skinTypeLabel('Mystery')).toBe('Mystery');
    });
});

describe('skinConcernLabel', () => {
    it('translates canonical concern tags', () => {
        expect(skinConcernLabel('Acne')).toBe('Jerawat');
        expect(skinConcernLabel('Acne Scars')).toBe('Bekas jerawat');
        expect(skinConcernLabel('Dark Spots')).toBe('Noda hitam');
        expect(skinConcernLabel('Blackheads')).toBe('Komedo');
    });

    it('passes unknown tags through unchanged', () => {
        expect(skinConcernLabel('Texture Baru')).toBe('Texture Baru');
    });
});
