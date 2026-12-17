import { expect, test } from '@playwright/test';

/**
 * Remaining critical journeys from docs/refactor/04-testing-piramida.md
 * (Tingkat 4): register → email verification (Mailpit) → login,
 * catalog search → wishlist → cart, sold-out negative path in
 * the UI, and admin stock edit visible on the storefront plus
 * warehouse role being denied the marketing area.
 *
 * Fixtures come from E2ETestSeeder; the CI workflow provides
 * Mailpit on 127.0.0.1:8025 (local Sail maps it the same way).
 */

function mailpitBase(): string {
    const base = process.env.PLAYWRIGHT_BASE_URL ?? 'http://localhost:8000';
    const url = new URL(base);
    url.port = '8025';
    return url.origin;
}

async function login(
    page: import('@playwright/test').Page,
    path: string,
    email: string,
) {
    await page.goto(path);
    await page.locator('#email').fill(email);
    await page.locator('input[type="password"]').first().fill('password');
    await page.locator('button[type="submit"]').first().click();
    await page.waitForURL((url) => !url.pathname.endsWith(path), {
        timeout: 15000,
    });
}

async function registerAndReachVerify(
    page: import('@playwright/test').Page,
    email: string,
    name: string,
) {
    await page.goto('/register');
    await page.locator('#name').fill(name);
    await page.locator('#email').fill(email);
    await page.locator('#password').fill('password123');
    await page.locator('#password_confirmation').fill('password123');
    await page.locator('label[for="terms"]').click();
    await page.getByRole('button', { name: /Buat Akun/ }).click();
    await page.waitForURL(/\/email\/verify/, { timeout: 15000 });
}

/**
 * Poll Mailpit for the OTP mail sent to a freshly registered address
 * and extract its 6-digit code. Registration sends both the default
 * verify-link mail and the OTP mail; the OTP subject identifies ours.
 */
async function fetchOtpCode(
    request: import('@playwright/test').APIRequestContext,
    email: string,
): Promise<string> {
    const base = mailpitBase();
    let otpCode: string | null = null;
    await expect
        .poll(
            async () => {
                const list = await request.get(`${base}/api/v1/messages`);
                const messages = (await list.json()).messages ?? [];
                const mine = messages.find(
                    (m: { To?: { Address: string }[]; Subject?: string }) =>
                        m.Subject?.includes('Kode verifikasi') &&
                        m.To?.some((t) => t.Address === email),
                );
                if (!mine) return null;
                const detail = await request.get(
                    `${base}/api/v1/message/${mine.ID}`,
                );
                const json = await detail.json();
                const body = `${json.Text ?? ''} ${json.HTML ?? ''}`;
                const match = body.match(/\b\d{6}\b/)?.[0] ?? null;
                if (match) otpCode = match;
                return match;
            },
            { timeout: 30000, intervals: [500, 1000, 2000] },
        )
        .toBeTruthy();
    return otpCode as unknown as string;
}

async function fillOtpCode(
    page: import('@playwright/test').Page,
    code: string,
) {
    for (let i = 0; i < 6; i++) {
        await page.locator(`#code-${i}`).fill(code[i]);
    }
}

/**
 * The page auto-submits once the sixth digit lands; only click
 * Verify Email if it is still waiting for input. NOTE: the verify
 * page lives at /email/verify, so wait for the authenticated
 * landing page specifically.
 */
async function expectOtpLanded(page: import('@playwright/test').Page) {
    const landed = page.waitForURL(
        (url) => url.pathname === '/' || url.pathname === '/dashboard',
        { timeout: 15000 },
    );
    const verifyButton = page.getByRole('button', {
        name: /Verifikasi Email/i,
    });
    if (await verifyButton.isVisible().catch(() => false)) {
        await verifyButton.click().catch(() => undefined);
    }
    await landed;
}

test('register → verify email via Mailpit → login → dashboard', async ({
    page,
    request,
}) => {
    test.setTimeout(120_000);
    const email = `e2e-journey-${Date.now()}@example.test`;

    await registerAndReachVerify(page, email, 'Journey User');
    const code = await fetchOtpCode(request, email);
    await fillOtpCode(page, code);
    await expectOtpLanded(page);

    // Successful OTP verification signs the user in directly.
    await page.goto('/dashboard');
    await expect(page.locator('body')).toContainText('Journey User', {
        timeout: 15000,
    });
});

test('wrong OTP code is rejected and the correct code still works afterwards', async ({
    page,
    request,
}) => {
    test.setTimeout(120_000);
    const email = `e2e-wrong-otp-${Date.now()}@example.test`;

    await registerAndReachVerify(page, email, 'Wrong Code User');
    const code = await fetchOtpCode(request, email);
    const wrongCode = `${(Number(code[0]) + 1) % 10}${code.slice(1)}`;

    await fillOtpCode(page, wrongCode);

    // Human error shown, still on the verify page, still unverified:
    // the dashboard must bounce away instead of rendering.
    await expect(page.locator('body')).toContainText(/Kode salah/i);
    await expect(page).toHaveURL(/\/email\/verify/);
    await page.goto('/dashboard');
    await page.waitForURL((url) => url.pathname !== '/dashboard', {
        timeout: 15000,
    });

    // A single failed attempt must not lock the user out: the correct
    // code is still accepted and signs them in.
    await page.goto('/email/verify');
    await fillOtpCode(page, code);
    await expectOtpLanded(page);
    await page.goto('/dashboard');
    await expect(page.locator('body')).toContainText('Wrong Code User', {
        timeout: 15000,
    });
});

test('catalog search → wishlist → move-to-cart', async ({ page }) => {
    test.setTimeout(90_000);
    await login(page, '/login', 'e2e-customer@example.test');
    await page
        .waitForURL(/\/dashboard|\/$/, { timeout: 15000 })
        .catch(() => undefined);

    await page.goto('/catalog');
    await page
        .locator('input[placeholder^="Cari produk"]')
        .fill('E2E Test');
    // Instant-search dropdown shows the seeded product.
    await expect(page.locator('body')).toContainText('E2E Test Product');
    await page
        .locator('a[href*="/products/"]', { hasText: 'E2E Test Product' })
        .first()
        .click();
    await expect(
        page.getByRole('button', { name: /BUY NOW|Beli Sekarang/i }).first(),
    ).toBeVisible();
    await page.locator('button[title="Wishlist"]').first().click();
    await expect(page.locator('body')).toContainText('Ditambahkan ke wishlist');
    await page.goto('/wishlist');
    await expect(page.locator('body')).toContainText('E2E Test Product');

    await page
        .getByRole('button', { name: /Pindah ke Keranjang/i })
        .first()
        .click();
    await expect(page.locator('body')).toContainText(
        'Dipindahkan ke keranjang',
    );
    await page.goto('/cart');
    await expect(page.locator('body')).toContainText('E2E Test Product');
});

test('sold-out product shows human sold-out state and disabled purchase actions', async ({
    page,
}) => {
    test.setTimeout(90_000);
    await login(page, '/login', 'e2e-customer@example.test');
    await page
        .waitForURL(/\/dashboard|\/$/, { timeout: 15000 })
        .catch(() => undefined);

    await page.goto('/');
    await page
        .locator('a[href*="/products/"]', { hasText: 'E2E Soldout Product' })
        .first()
        .click();

    await expect(page.locator('body')).toContainText(/HABIS/i);
    const buyNow = page
        .getByRole('button', { name: /SOLD OUT|Habis/i })
        .last();
    await expect(buyNow).toBeDisabled();
});

test('admin stock edit becomes visible on the storefront; warehouse is denied marketing area', async ({
    page,
}) => {
    test.setTimeout(120_000);
    await login(page, '/skinlab-center/login', 'e2e-admin@example.test');
    await page.waitForURL(/\/skinlab-center(\/dashboard)?\/?$/, {
        timeout: 15000,
    });

    await page.goto('/skinlab-center/products');
    await expect(page.locator('body')).toContainText('E2E Test Product');
    await page
        .locator('tr', { hasText: 'E2E Test Product' })
        .locator('a[href*="/edit"]')
        .first()
        .click();

    const stockInput = page.locator('tbody input[type="number"]').nth(1);
    await stockInput.fill('42');
    await page.getByRole('button', { name: /Simpan Produk/ }).click();
    // Anchor to the products index pathname exactly: a substring
    // regex like /\/skinlab-center\/products/ also matches the edit
    // URL we are currently on, which would let the test navigate
    // away (customer login below) while the save POST is still in
    // flight — aborting it before the stock change is persisted.
    await page.waitForURL(
        (url) => url.pathname === '/skinlab-center/products',
        { timeout: 15000 },
    );

    await page.context().clearCookies();
    await login(page, '/login', 'e2e-customer@example.test');
    await page
        .waitForURL(/\/dashboard|\/$/, { timeout: 15000 })
        .catch(() => undefined);
    await page.goto('/');
    await page
        .locator('a[href*="/products/"]', { hasText: 'E2E Test Product' })
        .first()
        .click();
    // Assert the stock indicator specifically, not any '42'
    // substring elsewhere on the page.
    await expect(page.locator('body')).toContainText(/STOK TERSEDIA\s*42/);
});

test('warehouse admin is denied the marketing (banners) area', async ({
    page,
}) => {
    await login(page, '/skinlab-center/login', 'e2e-warehouse@example.test');
    await page.waitForURL(/\/skinlab-center(\/dashboard)?\/?$/, {
        timeout: 15000,
    });

    const response = await page.goto('/skinlab-center/banners');
    expect(response?.status()).toBe(403);
});
