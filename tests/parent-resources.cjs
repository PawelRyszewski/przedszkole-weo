const assert = require('node:assert/strict');
const { chromium } = require('playwright');

const baseUrl = process.env.BASE_URL || 'http://127.0.0.1:3000';
const executablePath = process.env.CHROMIUM_PATH;
const widths = [320, 360, 390, 768, 1024, 1440, 1920, 2560];
const schedules = [
  ['/oferta-edukacyjna/plan-zajec/', 4, 'plan-zajec-2026-2027.pdf'],
  ['/ramowy-rozklad-dnia', 15, 'ramowy-rozklad-dnia.pdf'],
];

async function checkWidths(page) {
  for (const width of widths) {
    await page.setViewportSize({ width, height: width <= 360 ? 570 : 900 });
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > innerWidth);
    assert.equal(overflow, false, `${page.url()} at ${width}px`);
    const dialog = page.locator('.schedule-dialog[open]');
    if (await dialog.count()) {
      const bounds = await dialog.boundingBox();
      const close = await dialog.locator('.dialog-close').boundingBox();
      assert.ok(bounds.x >= 0 && bounds.x + bounds.width <= width);
      assert.ok(close && close.y >= 0 && close.y + close.height <= page.viewportSize().height);
    }
  }
}

async function testPublicResources() {
  const browser = await chromium.launch({ executablePath });
  try {
    const page = await browser.newPage({ reducedMotion: 'reduce', acceptDownloads: true });
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    assert.equal((await page.goto(baseUrl)).status(), 200);
    assert.equal(await page.locator('.quick-links + .resource-links a').count(), 2);
    assert.equal(await page.locator('.resource-link[href="/ramowy-rozklad-dnia"] span').textContent(), 'Rozkład dnia 5 i 6-latków');
    assert.equal(await page.locator('.resource-link[href="/oferta-edukacyjna/plan-zajec/"] span').textContent(), 'Plan zajęć 2026/2027');
    assert.equal(await page.locator('.resource-link[target]').count(), 0);
    assert.equal(await page.locator('a[href^="/materialy-dla-rodzicow/procedura-"]').count(), 0);
    const noticeTitles = await page.locator('.parents-grid .pcard h3').allTextContents();
    const openDaysIndex = noticeTitles.indexOf('Dni Otwarte');
    assert.ok(openDaysIndex >= 0);
    assert.equal(noticeTitles[openDaysIndex + 1], 'Fotograf w przedszkolu');
    const openDays = page.locator('.parents-grid .pcard').filter({ has: page.getByRole('heading', { name: 'Dni Otwarte', exact: true }) });
    assert.equal(await openDays.getByRole('link', { name: 'skontaktuj się z przedszkolem' }).getAttribute('href'), '/kontakt');
    await checkWidths(page);

    for (const [width, count] of [[390, 1], [768, 2], [1440, 2], [2560, 2]]) {
      await page.setViewportSize({ width, height: 900 });
      const columns = await page.locator('.resource-links').evaluate(element =>
        getComputedStyle(element).gridTemplateColumns.split(' ').filter(track => parseFloat(track) > 0).length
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

    for (const [path, rows, filename] of schedules) {
      const link = page.locator(`.resource-link[href="${path}"]`);
      await link.focus();
      await page.keyboard.press('Enter');
      const dialog = page.locator('.schedule-dialog[open]');
      await dialog.waitFor();
      assert.equal(page.url(), new URL('/', baseUrl).href);
      assert.equal(await dialog.locator('.schedule-table tbody tr').count(), rows);
      assert.equal(await dialog.locator('.schedule-page-link').getAttribute('href'), path);
      await checkWidths(page);
      assert.ok(await dialog.locator('.dialog-close').isVisible());
      const pendingDownload = page.waitForEvent('download');
      await dialog.getByRole('button', { name: 'Pobierz PDF' }).click();
      const download = await pendingDownload;
      assert.equal(download.suggestedFilename(), filename);
      assert.equal(await download.failure(), null);
      await page.emulateMedia({ media: 'print' });
      assert.ok(await dialog.locator('.schedule-table').isVisible());
      assert.equal(await page.locator('.home-sections').isVisible(), false);
      await page.emulateMedia({ media: 'screen' });
      await page.keyboard.press('Escape');
      await dialog.waitFor({ state: 'hidden' });
      assert.ok(await link.evaluate(element => element === document.activeElement));
    }

    await page.goto(new URL('/przedszkole', baseUrl).href);
    const proceduresNav = page.getByRole('navigation', { name: 'Procedury dla rodziców' });
    const proceduresJump = page.getByRole('navigation', { name: 'Na tej stronie' }).getByRole('link', { name: 'Procedury dla rodziców' });
    const procedures = proceduresNav.locator('a[target="_blank"][rel~="noopener"]');
    assert.equal(await proceduresJump.getAttribute('href'), '#procedury-dla-rodzicow');
    assert.equal(await proceduresNav.evaluate(element => element.previousElementSibling.id), 'rodo');
    assert.equal(await procedures.count(), 2);
    await checkWidths(page);
    for (const width of [320, 390, 1440]) {
      await page.setViewportSize({ width, height: 900 });
      await proceduresJump.focus();
      await page.keyboard.press('Enter');
      assert.equal(new URL(page.url()).hash, '#procedury-dla-rodzicow');
      await page.waitForFunction(() => {
        const target = document.querySelector('#procedury-dla-rodzicow').getBoundingClientRect();
        return target.top >= document.querySelector('.sec--site-header').getBoundingClientRect().bottom
          && target.bottom <= innerHeight;
      });
      await page.keyboard.press('Tab');
      assert.ok(await procedures.first().evaluate(element => element === document.activeElement));
      const [first, second] = [await procedures.first().boundingBox(), await procedures.last().boundingBox()];
      assert.equal(first.y, second.y);
      assert.ok(Math.abs(first.width - second.width) < 1);
      assert.ok(first.x + first.width <= second.x);
    }

    const pdf = await page.request.get(new URL('/materialy-dla-rodzicow/procedura-powypadkowa', baseUrl).href);
    assert.equal(pdf.status(), 200);
    assert.equal(pdf.headers()['content-type'], 'application/pdf');
    assert.equal((await pdf.body()).subarray(0, 5).toString(), '%PDF-');
    const privatePdf = await page.request.get(new URL('/templates/kubus/resources/procedura-powypadkowa.pdf', baseUrl).href);
    assert.equal(privatePdf.status(), 403);
    await page.goto(new URL('/dokumenty', baseUrl).href);
    assert.ok(await page.locator('.page-copy a[href$=".pdf"][target="_blank"][rel~="noopener"]').count());

    for (const [path, rows, filename] of schedules) {
      assert.equal((await page.goto(new URL(path, baseUrl).href)).status(), 200);
      assert.equal(await page.locator('.schedule-table tbody tr').count(), rows);
      await checkWidths(page);
      const pendingDownload = page.waitForEvent('download');
      await page.getByRole('button', { name: 'Pobierz PDF' }).click();
      const download = await pendingDownload;
      assert.equal(download.suggestedFilename(), filename);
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
