const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const baseUrl = process.env.BASE_URL || 'http://127.0.0.1:3000';
const executablePath = process.env.CHROMIUM_PATH;
const widths = [320, 360, 390, 768, 1024, 1440, 1920, 2560];
const schedules = [
  ['/oferta-edukacyjna/plan-zajec/', 4],
  ['/ramowy-rozklad-dnia', 15],
];

async function checkWidths(page) {
  for (const width of widths) {
    await page.setViewportSize({ width, height: width <= 360 ? 570 : 900 });
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > innerWidth);
    assert.equal(overflow, false, `${page.url()} at ${width}px`);
  }
}

async function testPublicResources() {
  const browser = await chromium.launch({ executablePath });
  try {
    const page = await browser.newPage({ reducedMotion: 'reduce', acceptDownloads: true });
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    assert.equal((await page.goto(baseUrl)).status(), 200);
    assert.equal(await page.locator('.quick-links + .resource-links a').count(), 4);
    assert.equal(await page.locator('.resource-link[href="/ramowy-rozklad-dnia"] span').textContent(), 'Rozkład dnia 5 i 6-latków');
    assert.equal(await page.locator('.resource-link[href="/oferta-edukacyjna/plan-zajec/"] span').textContent(), 'Plan zajęć 2026/2027');
    assert.equal(await page.locator('.resource-link[target="_blank"][rel~="noopener"] small').count(), 2);
    assert.equal(await page.locator('.resource-link:not(:has(small))[target]').count(), 0);
    await checkWidths(page);

    for (const [width, count] of [[390, 1], [768, 2], [1440, 4], [2560, 4]]) {
      await page.setViewportSize({ width, height: 900 });
      const columns = await page.locator('.resource-links').evaluate(element =>
        getComputedStyle(element).gridTemplateColumns.split(' ').length
      );
      assert.equal(columns, count, `Resource columns at ${width}px`);
      const gaps = await page.locator('.home-shortcuts').evaluate(group => {
        const quick = group.querySelector('.quick-links');
        const resources = group.querySelector('.resource-links');
        return [
          resources.getBoundingClientRect().top - quick.getBoundingClientRect().bottom,
          parseFloat(getComputedStyle(quick).gap),
          parseFloat(getComputedStyle(resources).gap),
        ];
      });
      assert.ok(gaps.every(gap => gap > 0 && Math.abs(gap - gaps[0]) < 1), `Shortcut spacing at ${width}px`);
    }

    const pdf = await page.request.get(new URL('/materialy-dla-rodzicow/procedura-powypadkowa', baseUrl).href);
    assert.equal(pdf.status(), 200);
    assert.equal(pdf.headers()['content-type'], 'application/pdf');
    assert.equal((await pdf.body()).subarray(0, 5).toString(), '%PDF-');
    const privatePdf = await page.request.get(new URL('/templates/kubus/resources/procedura-powypadkowa.pdf', baseUrl).href);
    assert.equal(privatePdf.status(), 403);
    await page.goto(new URL('/dokumenty', baseUrl).href);
    assert.ok(await page.locator('.page-copy a[href$=".pdf"][target="_blank"][rel~="noopener"]').count());

    for (const [path, rows] of schedules) {
      assert.equal((await page.goto(new URL(path, baseUrl).href)).status(), 200);
      assert.equal(await page.locator('.schedule-table tbody tr').count(), rows);
      await checkWidths(page);
      const pendingDownload = page.waitForEvent('download');
      await page.getByRole('button', { name: 'Pobierz PDF' }).click();
      const download = await pendingDownload;
      assert.equal(download.suggestedFilename(), path.includes('plan-zajec') ? 'plan-zajec-2026-2027.pdf' : 'ramowy-rozklad-dnia.pdf');
      assert.equal(await download.failure(), null);
      await page.emulateMedia({ media: 'print' });
      assert.ok(await page.locator('.schedule-table').isVisible());
      assert.equal(await page.locator('header.sec--site-header').isVisible(), false);
      await page.emulateMedia({ media: 'screen' });
    }
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}

testPublicResources().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
