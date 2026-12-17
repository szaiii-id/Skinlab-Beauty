import { expect, test } from '@playwright/test';

/**
 * Guest-reachable smoke journeys. Authenticated shopping flows need seeded
 * users/data and are covered by feature tests instead (see
 * docs/refactor/04-testing-piramida.md).
 */

test('home shows branding and the new releases shelf', async ({ page }) => {
    await page.goto('/');

    await expect(page.getByText('SkinLab').first()).toBeVisible();
    await expect(
        page.getByRole('heading', { name: /Produk Terbaru/i }),
    ).toBeVisible();
    await expect(page.locator('a[href*="/products/"]').first()).toBeVisible();
});

test('guests are redirected from the catalog to login', async ({ page }) => {
    await page.goto('/catalog');

    await expect(page).toHaveURL(/\/login/);
});

test('login screen rejects invalid credentials', async ({ page }) => {
    await page.goto('/login');

    await page.locator('#email').fill('tidak-ada@example.com');
    await page.locator('input[type="password"]').first().fill('salah');
    await page.locator('button[type="submit"], form button').first().click();

    await expect(page).toHaveURL(/\/login/);
});

test('unknown routes render the human error page', async ({ page }) => {
    const response = await page.goto('/halaman-yang-tidak-ada-xyz');

    expect(response?.status()).toBe(404);
    await expect(page.locator('body')).toContainText('404');
});
