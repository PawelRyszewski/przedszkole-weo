// Run with a logged-in test session on a local installation with a disposable database.
const assert = require('node:assert/strict');
const path = require('node:path');
const { chromium } = require('playwright');

async function testRoutines() {
  const base = new URL(process.env.BASE_URL || 'http://127.0.0.1:3000');
  assert.ok(['127.0.0.1', 'localhost'].includes(base.hostname), 'Use a local test installation');
  assert.ok(process.env.CMS_SESSION_ID, 'Set CMS_SESSION_ID for the test admin');
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const context = await browser.newContext({ reducedMotion: 'reduce', acceptDownloads: true });
    await context.addCookies([{ name: 'PHPSESSID', value: process.env.CMS_SESSION_ID, url: base.href }]);
    const admin = await context.newPage();
    const publicPage = await context.newPage();
    const listUrl = new URL('/admin/cms?section=daily-routine', base).href;
    const actions = admin.locator('.pt-form-actions');
    const routineLinks = publicPage.locator('.resource-link[href^="/ramowy-rozklad-dnia"]');
    const created = new Set();
    const errors = [];
    for (const page of [admin, publicPage]) page.on('pageerror', error => errors.push(error.message));

    async function save() {
      await actions.getByRole('button').click();
      await admin.locator('.pt-alert-success').waitFor();
    }

    async function remove(url) {
      await admin.goto(url);
      admin.once('dialog', dialog => dialog.accept());
      await admin.getByRole('button', { name: 'Usuń rozkład' }).click();
      await admin.locator('.pt-alert-success').waitFor();
      created.delete(url);
    }

    try {
      await publicPage.goto(base.href);
      assert.equal(await publicPage.locator('.resource-link').count(), 2);
      assert.equal(await routineLinks.count(), 1);
      await admin.goto(listUrl);
      assert.equal(await admin.locator('.pt-routine-list a').count(), 1);
      const create = async () => {
        await admin.getByRole('link', { name: 'Dodaj rozkład' }).click();
      };

      await create();
      await admin.locator('#routine-title').fill('Rozkład dnia 3 i 4-latków');
      await admin.locator('#schedule-subtitle').fill('Grupy Misie i Tygryski');
      await admin.locator('[name="rows[0][0]"]').fill('7:00–8:00');
      await admin.locator('[name="rows[0][1]"]').fill('Poranne zabawy');
      await save();
      const tableEditUrl = admin.url();
      created.add(tableEditUrl);
      assert.match(tableEditUrl, /routine=daily-routine-[a-f0-9]{20}$/);

      await publicPage.reload();
      const tableLink = routineLinks.last();
      const tablePath = await tableLink.getAttribute('href');
      assert.match(tablePath, /^\/ramowy-rozklad-dnia\/[a-f0-9]{20}$/);
      const routinePaths = () => routineLinks.evaluateAll(links => links.map(link => link.getAttribute('href')));
      const defaultPath = '/ramowy-rozklad-dnia';
      assert.deepEqual(await routinePaths(), [defaultPath, tablePath]);
      const orderRows = admin.locator('.pt-routine-list [data-routine-key]');
      const grip = orderRows.last().locator('[data-routine-grip]');
      await grip.scrollIntoViewIfNeeded();
      const from = await grip.boundingBox();
      const to = await orderRows.first().boundingBox();
      const reordered = () => admin.waitForResponse(response =>
        response.request().method() === 'POST' && response.request().postData()?.includes('reorder_routines')
      );
      const dragResponse = reordered();
      await admin.mouse.move(from.x + from.width / 2, from.y + from.height / 2);
      await admin.mouse.down();
      await admin.mouse.move(from.x + from.width / 2, to.y + 8, { steps: 20 });
      await admin.mouse.up();
      assert.equal((await dragResponse).status(), 200);
      await admin.reload();
      assert.match(await orderRows.first().innerText(), /3 i 4-latków/);
      await publicPage.reload();
      assert.deepEqual(await routinePaths(), [tablePath, defaultPath]);

      const down = orderRows.first().locator('[data-direction="down"]');
      const arrowResponse = reordered();
      await down.focus();
      await admin.keyboard.press('Enter');
      assert.equal((await arrowResponse).status(), 200);
      await admin.getByRole('status').filter({ hasText: 'Kolejność rozkładów została zapisana.' }).waitFor();
      assert.ok(await orderRows.last().locator('[data-direction="up"]').evaluate(el => el === document.activeElement));
      await publicPage.reload();
      assert.deepEqual(await routinePaths(), [defaultPath, tablePath]);

      for (const width of [320, 360, 390, 768, 1024, 1440, 2560]) {
        await publicPage.setViewportSize({ width, height: 800 });
        assert.ok(await publicPage.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
        if (width === 1440) {
          const columns = await publicPage.locator('.resource-links').evaluate(nav =>
            getComputedStyle(nav).gridTemplateColumns.split(' ').filter(track => parseFloat(track) > 0).length
          );
            assert.equal(columns, 3);
        }
      }

      await tableLink.click();
      const modal = publicPage.locator('.schedule-dialog[open]');
      await modal.getByText('Poranne zabawy').waitFor();
      assert.equal(await modal.locator('h2').textContent(), 'Rozkład dnia 3 i 4-latków');
      const download = publicPage.waitForEvent('download');
      await modal.getByRole('button', { name: 'Pobierz PDF' }).click();
      assert.equal(await (await download).failure(), null);
      await publicPage.keyboard.press('Escape');
      assert.equal((await publicPage.goto(new URL(tablePath, base).href)).status(), 200);
      assert.equal(await publicPage.locator('.schedule-table tbody tr').count(), 1);

      await create();
      await admin.locator('#routine-title').fill('Rozkład grupy Zajączki');
      await admin.getByLabel('Pokaż na stronie').uncheck();
      await admin.getByLabel('Dokument', { exact: true }).check();
      await admin.locator('#schedule-file').setInputFiles(path.join(__dirname, '../templates/kubus/resources/procedura-powypadkowa.pdf'));
      await save();
      const fileEditUrl = admin.url();
      created.add(fileEditUrl);
      const preview = await admin.getByRole('link', { name: 'Otwórz zapisany PDF do wydruku' }).getAttribute('href');
      const privateFile = await admin.request.get(new URL(preview, fileEditUrl).href);
      assert.equal(privateFile.headers()['content-type'], 'application/pdf');
      const slug = new URL(preview, fileEditUrl).searchParams.get('document');
      const publicFile = new URL('/materialy-dla-rodzicow/' + slug, base).href;
      assert.equal((await publicPage.request.get(publicFile)).status(), 404);
      await admin.getByLabel('Pokaż na stronie').check();
      await save();
      assert.equal((await publicPage.request.get(publicFile)).headers()['content-type'], 'application/pdf');
      await publicPage.goto(base.href);
      assert.equal(await publicPage.locator('.resource-link').count(), 4);
      await routineLinks.last().click();
      assert.equal(await modal.getByRole('link', { name: 'Otwórz PDF do wydruku' }).getAttribute('target'), '_blank');
      const filePagePath = await modal.getByRole('link', { name: 'Otwórz pełną stronę' }).getAttribute('href');

      await remove(fileEditUrl);
      assert.equal((await publicPage.request.get(publicFile)).status(), 404);
      assert.equal((await publicPage.goto(new URL(filePagePath, base).href)).status(), 404);
      await remove(tableEditUrl);
      await publicPage.goto(base.href);
      assert.equal(await publicPage.locator('.resource-link').count(), 2);
      assert.equal(await routineLinks.first().getAttribute('href'), '/ramowy-rozklad-dnia');
      assert.deepEqual(errors, []);
    } finally {
      for (const url of created) await remove(url);
    }
  } finally {
    await browser.close();
  }
}

testRoutines().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
