import { expect, test } from '@playwright/test';

/**
 * Admin panel on a phone viewport (390px): the sidebar must collapse into
 * a drawer, the orders table must switch to labelled cards, and nothing
 * may overflow horizontally. Fixtures come from E2ETestSeeder.
 */

const ADMIN = { email: 'e2e-admin@example.test', password: 'password' };

async function loginAdmin(page: import('@playwright/test').Page) {
    await page.goto('/skinlab-center/login');
    await page.locator('#email').fill(ADMIN.email);
    await page.locator('#password').fill(ADMIN.password);
    await page.locator('button[type="submit"]').first().click();
    await page.waitForURL(/\/skinlab-center(\/dashboard)?\/?$/, {
        timeout: 15000,
    });
}

test.use({ viewport: { width: 390, height: 844 } });

test('admin can navigate by drawer and work the orders list on mobile', async ({
    page,
}) => {
    await loginAdmin(page);

    // The fixed sidebar is hidden below lg; the header trigger is the
    // only way into navigation.
    const trigger = page.getByRole('button', {
        name: 'Buka menu navigasi',
    });
    await expect(trigger).toBeVisible();
    await trigger.click();

    // Drawer shows the grouped Indonesian navigation.
    await expect(
        page.getByRole('link', { name: 'Pesanan' }).first(),
    ).toBeVisible();
    await page.getByRole('link', { name: 'Pesanan' }).first().click();
    await page.waitForURL(/\/skinlab-center\/orders/, { timeout: 15000 });

    // Orders render as labelled cards instead of a clipped table, and the
    // page does not scroll sideways. (An empty store shows the empty
    // state instead of rows — both prove the responsive table mounted.)
    await expect(page.locator('table.responsive-table')).toBeVisible();
    const labelledCell = page.locator('td[data-label="Pesanan"]').first();

    if ((await labelledCell.count()) > 0) {
        await expect(labelledCell).toBeVisible();
    } else {
        await expect(page.locator('body')).toContainText(
            'Tidak ada pesanan',
        );
    }
    const overflow = await page.evaluate(
        () =>
            document.documentElement.scrollWidth -
            document.documentElement.clientWidth,
    );
    expect(overflow).toBeLessThanOrEqual(0);

    // Status filter stays usable: a horizontally scrollable tablist with
    // named tabs, not a stack of wrapped rows.
    const tablist = page.getByRole('tablist', {
        name: 'Filter status pesanan',
    });
    await expect(tablist).toBeVisible();
    await expect(
        tablist.getByRole('tab', { name: /Semua/ }),
    ).toBeVisible();
});

test('admin dashboard fits a phone viewport without the grey void', async ({
    page,
}) => {
    await loginAdmin(page);
    await page.goto('/skinlab-center/dashboard');

    await expect(page.locator('#admin-main')).toBeVisible();

    const overflow = await page.evaluate(
        () =>
            document.documentElement.scrollWidth -
            document.documentElement.clientWidth,
    );
    expect(overflow).toBeLessThanOrEqual(0);
});
