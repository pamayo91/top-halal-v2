import { expect, test } from '@playwright/test';

const email = process.env.PREPROD_ADMIN_EMAIL;
const password = process.env.PREPROD_ADMIN_PASSWORD;
const pack = 'D:/TAF/top-halal-v2-docs/favicon_io';

test.describe('Réglages Favicons', () => {
  test.skip(!email || !password, 'PREPROD_ADMIN_EMAIL and PREPROD_ADMIN_PASSWORD are required.');

  test('validates an invalid PNG, replaces one Android icon, then restores the supplied pack', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'desktop-chromium', 'This mutable back-office check runs once on desktop.');
    const consoleErrors: string[] = [];
    const failedRequests: string[] = [];
    page.on('console', message => { if (message.type() === 'error') consoleErrors.push(message.text()); });
    page.on('requestfailed', request => failedRequests.push(request.method() + ' ' + request.url()));

    await page.goto('/admin');
    await page.getByLabel(/Adresse e-mail/).fill(email!);
    await page.getByLabel(/Mot de passe/).fill(password!);
    await page.getByRole('button', { name: 'Connexion' }).click({ noWaitAfter: true });
    await expect(page).toHaveURL(/\/admin$/);
    await page.goto('/admin/settings');

    const save = page.getByRole('button', { name: 'Enregistrer', exact: true });
    const android192 = page.locator('#form\\.favicons\\.android_192\\.upload input[type=file]');
    await android192.setInputFiles(pack + '/favicon-16x16.png');
    await save.click({ noWaitAfter: true });
    await expect(page.getByText('Le PNG doit mesurer exactement 192 × 192 pixels.')).toBeVisible();

    await android192.setInputFiles(pack + '/android-chrome-192x192.png');
    await save.click({ noWaitAfter: true });
    await expect(page.getByText('Réglages enregistrés', { exact: true })).toBeVisible();
    const manifest = await (await page.request.get('/site.webmanifest')).json();
    expect(manifest.icons).toContainEqual(expect.objectContaining({ sizes: '192x192', purpose: 'any' }));

    await page.getByLabel('Rétablir le visuel du pack officiel pour cette icône').nth(4).check();
    await save.click({ noWaitAfter: true });
    await expect(page.getByText('Réglages enregistrés', { exact: true })).toBeVisible();
    expect(consoleErrors).toEqual([]);
    expect(failedRequests).toEqual([]);
  });
});
