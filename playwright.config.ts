import { defineConfig } from '@playwright/test';

/**
 * Browser smoke tests against a running application.
 *
 * Locally: start the stack first (`vendor/bin/sail up -d`, `npm run build`),
 * then run `npm run test:e2e`. Override the target with PLAYWRIGHT_BASE_URL.
 * In CI the `e2e` workflow starts the server itself.
 */
export default defineConfig({
    testDir: './e2e',
    fullyParallel: false,
    workers: 1,
    retries: 0,
    reporter: [['list']],
    use: {
        baseURL: process.env.PLAYWRIGHT_BASE_URL ?? 'http://localhost:8000',
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
    },
    projects: [
        {
            name: 'chromium',
            use: { browserName: 'chromium' },
        },
    ],
});
