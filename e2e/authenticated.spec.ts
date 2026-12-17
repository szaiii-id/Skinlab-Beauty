import { expect, test } from '@playwright/test';

/**
 * Authenticated journeys (issue #9): customer login → catalog →
 * add to cart → checkout (COD) → order success, and admin login →
 * dashboard. Fixtures come from E2ETestSeeder (verified customer
 * with a default address + super_admin), seeded in CI and locally
 * via `php artisan db:seed --class=E2ETestSeeder`.
 *
 * The shipping-rates API talks to the external Komerce service,
 * so it is stubbed at the network layer; everything else is the
 * real application stack.
 */

const CUSTOMER = { email: 'e2e-customer@example.test', password: 'password' };
const ADMIN = { email: 'e2e-admin@example.test', password: 'password' };

async function loginCustomer(page: import('@playwright/test').Page) {
    await page.goto('/login');
    await page.locator('#email').fill(CUSTOMER.email);
    await page
        .locator('input[type="password"]')
        .first()
        .fill(CUSTOMER.password);
    await page.locator('button[type="submit"]').first().click();
    // Fortify redirects authenticated users to '/' (or /dashboard).
    await page.waitForURL(
        (url) => url.pathname === '/' || url.pathname === '/dashboard',
        {
            timeout: 15000,
        },
    );
}

test('customer can log in, add to cart and check out with COD', async ({
    page,
}) => {
    // Stub ONLY the external shipping-rates call.
    await page.route('**/api/shipping/check-rates', async (route) => {
        await route.fulfill({
            status: 200,
            contentType: 'application/json',
            body: JSON.stringify({
                rates: [
                    {
                        courier_name: 'JNE',
                        service_type: 'REG',
                        duration: '1-2 days',
                        price: 10000,
                    },
                ],
            }),
        });
    });

    await loginCustomer(page);

    // Home → product detail.
    await page.goto('/');
    await page
        .locator('a[href*="/products/"]', { hasText: 'E2E Test Product' })
        .first()
        .click();
    await expect(page).toHaveURL(/\/products\//);

    // Add to cart (icon button with title tooltip); the
    // confirmation popup is the web-first sync point.
    await page.locator('button[title="Tambah ke Keranjang"]').first().click();
    await expect(page.locator('body')).toContainText(
        'Ditambahkan ke keranjang',
    );

    // Cart page shows the seeded product, then checkout.
    await page.goto('/cart');
    await expect(page.locator('body')).toContainText('E2E Test Product');
    await page
        .getByRole('button', { name: /Checkout/ })
        .first()
        .click();
    await page.waitForURL(/\/checkout/, { timeout: 15000 });
    await expect(page.locator('body')).toContainText('E2E Test Product');

    // COD avoids the Midtrans Snap popup; shipping auto-selects
    // the stubbed JNE rate, which enables Pay Now.
    await page.getByRole('button', { name: /Bayar di Tempat \(COD\)/ }).click();
    const payNow = page.getByRole('button', { name: /Bayar Sekarang/ });
    await expect(payNow).toBeEnabled({ timeout: 15000 });
    await payNow.click();

    await page.waitForURL(/\/checkout\/success/, { timeout: 20000 });
    await expect(page.locator('body')).toContainText(/pesanan/i);

    // The order now exists for the customer.
    await page.goto('/orders');
    await expect(page.locator('body')).toContainText('E2E Test Product');
});

test('admin can log in and reach the dashboard', async ({ page }) => {
    await page.goto('/skinlab-center/login');
    await page.locator('#email').fill(ADMIN.email);
    await page.locator('#password').fill(ADMIN.password);
    await page.locator('button[type="submit"]').first().click();

    await page.waitForURL(/\/skinlab-center(\/dashboard)?\/?$/, {
        timeout: 15000,
    });
    await expect(page.locator('body')).toContainText(
        /dashboard|revenue|order/i,
    );
});
