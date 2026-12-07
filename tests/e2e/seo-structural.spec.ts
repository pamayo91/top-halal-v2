import { expect, test } from '@playwright/test';

test('the public front-controller path is a one-hop redirect and never contaminates rendered SEO URLs', async ({ page, request }) => {
  const prefixed = await request.get('/index.php/restos/lille', { maxRedirects: 0 });
  expect(prefixed.status()).toBe(301);
  expect(prefixed.headers().location).toBe(new URL('/restos/lille', test.info().project.use.baseURL).toString());

  const prefixedSitemap = await request.get('/index.php/sitemap.xml', { maxRedirects: 0 });
  expect(prefixedSitemap.status()).toBe(301);
  expect(prefixedSitemap.headers().location).toBe(new URL('/sitemap.xml', test.info().project.use.baseURL).toString());

  const consoleErrors: string[] = [];
  const responseFailures: string[] = [];
  page.on('console', message => {
    if (message.type() === 'error') consoleErrors.push(message.text());
  });
  page.on('response', response => {
    if (response.status() >= 500) responseFailures.push(`${response.status()} ${response.url()}`);
  });

  await page.goto('/index.php/restos/lille', { waitUntil: 'networkidle' });
  expect(new URL(page.url()).pathname).toBe('/restos/lille');
  await expect(page.locator('link[rel="canonical"]')).toHaveAttribute('href', /\/restos\/lille$/);

  const generatedUrls = await page.locator('[href], [src], form[action]').evaluateAll(elements =>
    elements.map(element => element.getAttribute('href') ?? element.getAttribute('src') ?? element.getAttribute('action') ?? ''),
  );
  expect(generatedUrls.filter(url => /\/index\.php(?:\/|$|\?)/.test(url))).toEqual([]);

  const jsonLd = await page.locator('script[type="application/ld+json"]').allTextContents();
  expect(jsonLd.join('\n')).not.toMatch(/https?:\/\/[^"\s]+\/index\.php(?:\/|$|\?)/);
  expect(consoleErrors).toEqual([]);
  expect(responseFailures).toEqual([]);
});
