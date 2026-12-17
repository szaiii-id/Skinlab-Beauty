import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

/**
 * Accessibility smoke (issue #9): axe scans public pages for
 * WCAG 2 A/AA violations. Only critical/serious impacts fail the
 * suite; moderate/minor findings are reported in the test name
 * output but do not block CI.
 */

async function seriousViolations(page: import('@playwright/test').Page) {
    const results = await new AxeBuilder({ page })
        .withTags(['wcag2a', 'wcag2aa'])
        .analyze();
    return results.violations.filter(
        (v) => v.impact === 'critical' || v.impact === 'serious',
    );
}

test('home page has no critical/serious axe violations', async ({ page }) => {
    await page.goto('/');
    await page.waitForLoadState('networkidle').catch(() => undefined);

    const violations = await seriousViolations(page);
    expect(
        violations.map((v) => `${v.id}: ${v.description}`),
        'critical/serious accessibility violations on /',
    ).toEqual([]);
});

test('login page has no critical/serious axe violations', async ({ page }) => {
    await page.goto('/login');
    await page.waitForLoadState('networkidle').catch(() => undefined);

    const violations = await seriousViolations(page);
    expect(
        violations.map((v) => `${v.id}: ${v.description}`),
        'critical/serious accessibility violations on /login',
    ).toEqual([]);
});
