import vue from '@vitejs/plugin-vue';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vitest/config';

export default defineConfig({
    plugins: [vue()],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
        },
    },
    test: {
        include: ['resources/js/**/*.test.ts'],
        coverage: {
            provider: 'v8',
            // Only logic-bearing code is gated; presentational Vue
            // components are exercised via component tests + E2E.
            include: [
                'resources/js/lib/**/*.ts',
                'resources/js/composables/**/*.ts',
            ],
            exclude: ['**/*.test.ts'],
            reporter: ['text', 'json-summary'],
            // Ratchet thresholds (only ever raised). Baselines measured
            // 2026-12-16: lib lines 93.88 / branches 90.24; composables
            // lines 14.74 / branches 11.44 (most composables not yet
            // unit-tested — floors rise as coverage work lands, per
            // docs/superpowers/plans/2026-12-16-professional-test-coverage.md).
            thresholds: {
                lines: 15,
                branches: 13,
                functions: 17,
                'resources/js/lib/**': {
                    lines: 91,
                    branches: 88,
                    functions: 80,
                },
                'resources/js/composables/**': {
                    lines: 13,
                    branches: 10,
                    functions: 15,
                },
            },
        },
    },
});
