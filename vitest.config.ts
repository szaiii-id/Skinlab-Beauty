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
            // useCustomerOrders tests landed the same day. Floors sit
            // ~2pts below the latest baseline and rise as more
            // composables get unit tests (see docs/refactor/08-*.md).
            thresholds: {
                lines: 25,
                branches: 24,
                functions: 25,
                'resources/js/lib/**': {
                    lines: 91,
                    branches: 88,
                    functions: 80,
                },
                'resources/js/composables/**': {
                    lines: 23,
                    branches: 21,
                    functions: 23,
                },
            },
        },
    },
});
