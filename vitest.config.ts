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
            // lines 14.74 / branches 11.44 initially, then 25.74 / 23.36
            // after useRegions/useProductForm/useAddressForm/
            // useCustomerOrders tests landed the same day.
            // 2026-12-18 (PR 6, 171 tests): global lines 29.13 / branches
            // 29.71 / functions 29.26; lib 98.73 / 95.52 / 100;
            // composables 26.08 / 24.56 / 25.66. Floors sit ~2pts below
            // the latest baseline and rise as more tests land (see
            // docs/refactor/08-*.md).
            thresholds: {
                lines: 27,
                branches: 27,
                functions: 27,
                'resources/js/lib/**': {
                    lines: 96,
                    branches: 93,
                    functions: 95,
                },
                'resources/js/composables/**': {
                    lines: 24,
                    branches: 22,
                    functions: 24,
                },
            },
        },
    },
});
