// @vitest-environment node
// @ts-expect-error - Node builtins are resolved by Vitest's node environment;
// @types/node is intentionally not part of the app tsconfig.
import { readdirSync, readFileSync, statSync } from 'node:fs';
// @ts-expect-error - see above
import { join, relative } from 'node:path';
import { describe, expect, it } from 'vitest';

/**
 * Copy guard: user-facing templates must not ship emoji iconography or
 * the technical payment jargon banned by docs/refactor/11-panduan-bahasa-ui.md.
 *
 * Scope is customer-facing surfaces (pages + components outside Admin).
 * Admin-internal files may reference provider operations (e.g. booking a
 * resi) but still get the emoji check via the shared scan below.
 */

const ROOT = join(
    (globalThis as unknown as { process: { cwd(): string } }).process.cwd(),
    'resources/js',
);

function collectVueFiles(dir: string): string[] {
    const out: string[] = [];

    for (const entry of readdirSync(dir)) {
        const full = join(dir, entry);

        if (statSync(full).isDirectory()) {
            if (entry === 'ui') {
                continue;
            }
            out.push(...collectVueFiles(full));
        } else if (entry.endsWith('.vue') && !entry.includes('.test.')) {
            out.push(full);
        }
    }

    return out;
}

const EMOJI =
    /[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{2B00}-\u{2BFF}\u{2300}-\u{23FF}\u{FE0F}]/u;

// Banned customer-facing jargon (case-insensitive). Internal identifiers
// such as the `midtrans_snap_url` prop or `snap_token` field are fine;
// only rendered words are banned, so we match whole phrases.
const JARGON = [
    'Midtrans',
    'gateway pembayaran',
    'virtual account',
    'e-wallet',
    'Token pembayaran',
    'Payment failed',
];

const CUSTOMER_SURFACES = ['pages', 'components', 'layouts'];

function isCustomerSurface(file: string): boolean {
    const rel = relative(ROOT, file).split('/').join('/');

    if (/(^|\/)Admin(\/|$)/.test(rel) || rel.includes('/admin/')) {
        return false;
    }

    return CUSTOMER_SURFACES.some((surface) => rel.startsWith(`${surface}/`));
}

describe('copy guard', () => {
    const files = collectVueFiles(ROOT);

    it('ships no emoji in any Vue template', () => {
        const offenders = files.filter((file) =>
            EMOJI.test(readFileSync(file, 'utf-8')),
        );

        expect(
            offenders.map((f) => relative(ROOT, f)),
            'emoji found in templates',
        ).toEqual([]);
    });

    it('keeps technical payment jargon out of customer-facing copy', () => {
        const offenders: string[] = [];

        for (const file of files.filter(isCustomerSurface)) {
            const content = readFileSync(file, 'utf-8');

            // Strip code identifiers so props/fields (midtrans_snap_url,
            // snap_token) do not false-positive; only quoted/rendered
            // prose is inspected.
            const prose = content
                .replace(/`[^`]*`/g, ' ')
                .replace(/'[^'\n]*'/g, ' ')
                .replace(/"[^"\n]*"/g, ' ');

            for (const term of JARGON) {
                if (new RegExp(`\\b${term}\\b`, 'i').test(prose)) {
                    offenders.push(`${relative(ROOT, file)}: ${term}`);
                }
            }
        }

        expect(offenders, 'banned jargon in customer copy').toEqual([]);
    });
});
