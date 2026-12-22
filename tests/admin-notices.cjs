// Run on a local installation with a disposable database and the seeded announcements.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function testNoticeDates(admin, home, settings) {
  const title = 'Test terminu widoczności';
  const today = new Date().toLocaleDateString('sv-SE', { timeZone: 'Europe/Warsaw' });
  const dateOffset = days => new Date(Date.parse(today + 'T00:00:00Z') + days * 86400000).toISOString().slice(0, 10);
  const card = admin.getByRole('article', { name: title, exact: true });
  const publicCard = home.getByRole('heading', { name: title, exact: true });
  const submit = async button => {
    const [response] = await Promise.all([admin.waitForNavigation(), button.click()]);
    return response.status();
  };
  const checkVisibility = async (label, visible) => {
    assert.equal(await card.locator('.pt-badge').textContent(), label);
    await home.reload();
    assert.equal(await publicCard.isVisible(), visible);
  };
  const edit = async () => {
    await card.getByText('Edytuj kartę', { exact: true }).click();
  };
  const from = card.getByLabel('Widoczna od', { exact: true });
  const to = card.getByLabel('Widoczna do', { exact: true });
  const save = card.getByRole('button', { name: 'Zapisz kartę', exact: true });

  await admin.goto(settings.href);
  try {
    const add = admin.locator('.kubus-note-add');
    await add.getByText('Dodaj kartę', { exact: true }).click();
    await add.getByLabel('Tytuł', { exact: true }).fill(title);
    await add.getByLabel('Widoczna od', { exact: true }).fill(dateOffset(1));
    assert.equal(await submit(add.getByRole('button', { name: 'Zapisz nową kartę' })), 200);
    await checkVisibility('Zaplanowana', false);

    await edit();
    assert.equal(await from.inputValue(), dateOffset(1));
    assert.equal(await to.inputValue(), '');
    await from.fill(today);
    await to.fill(today);
    assert.equal(await submit(save), 200);
    await checkVisibility('Widoczna', true);
    assert.equal(await card.locator('time[datetime="' + today + '"]').count(), 2);

    await submit(card.getByRole('button', { name: 'Ukryj kartę', exact: true }));
    await checkVisibility('Ukryta', false);
    await submit(card.getByRole('button', { name: 'Pokaż kartę', exact: true }));
    await checkVisibility('Widoczna', true);

    await edit();
    await from.fill('');
    await to.fill(dateOffset(-1));
    assert.equal(await submit(save), 200);
    await checkVisibility('Po terminie', false);

    await edit();
    await from.fill(dateOffset(1));
    assert.equal(await submit(save), 422);
    await admin.getByText(/Data „Widoczna do” musi być taka sama lub późniejsza/).waitFor();
    await checkVisibility('Po terminie', false);
    assert.equal(await from.inputValue(), dateOffset(1));
    await from.fill('');
    await to.fill('');
    assert.equal(await submit(save), 200);
    await checkVisibility('Widoczna', true);
    await edit();
    assert.equal(await from.inputValue(), '');
    assert.equal(await to.inputValue(), '');
  } finally {
    await admin.goto(settings.href);
    if (await card.count()) {
      await card.getByText('Usuń kartę', { exact: true }).click();
      assert.equal(await submit(card.getByRole('button', { name: 'Potwierdź usunięcie' })), 200);
    }
  }
}

async function testNotices() {
  const base = new URL(process.env.BASE_URL || 'http://127.0.0.1:3000');
  assert.ok(['127.0.0.1', 'localhost'].includes(base.hostname), 'Use a local test installation');
  assert.ok(process.env.CMS_SESSION_ID, 'Set CMS_SESSION_ID for the test admin');
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 1440, height: 900 } });
    await context.addCookies([{ name: 'PHPSESSID', value: process.env.CMS_SESSION_ID, url: base.href }]);
    const admin = await context.newPage();
    const home = await context.newPage();
    const settings = new URL('/admin/cms?section=settings#notices-heading', base);
    const cards = admin.locator('#notice-order-list [data-order-key]');
    const adminTitles = () => cards.locator('h3').allTextContents();
    const homeTitles = () => home.locator('.parents-grid > * h3').allTextContents();
    const cardIds = () => cards.evaluateAll(items => items.map(item => item.dataset.orderKey));
    const orderSaved = () => admin.getByRole('status').filter({ hasText: 'Kolejność kart została zapisana.' }).waitFor();
    const orderResponse = () => admin.waitForResponse(response =>
      response.request().method() === 'POST' && response.request().postData()?.includes('reorder_notices')
    );
    const errors = [];
    for (const page of [admin, home]) page.on('pageerror', error => errors.push(error.message));

    await admin.goto(settings.href);
    await home.goto(base.href);
    const original = await adminTitles();
    const originalIds = await cardIds();
    assert.ok(original.length > 2);
    assert.deepEqual(await homeTitles(), original);

    try {
      const banner = cards.last();
      const grip = banner.locator('[data-order-grip]');
      await grip.scrollIntoViewIfNeeded();
      const from = await grip.boundingBox();
      const target = await cards.nth(original.length - 2).boundingBox();
      const dragged = orderResponse();
      await admin.mouse.move(from.x + from.width / 2, from.y + from.height / 2);
      await admin.mouse.down();
      await admin.mouse.move(from.x + from.width / 2, target.y + 8, { steps: 20 });
      await admin.mouse.up();
      assert.equal((await dragged).status(), 200);
      await orderSaved();
      const afterDrag = [...original.slice(0, -2), original.at(-1), original.at(-2)];
      assert.deepEqual(await adminTitles(), afterDrag);
      await home.reload();
      assert.deepEqual(await homeTitles(), afterDrag);
      const publicBanner = home.locator('.parents-grid > .parents-strip');
      assert.equal(await publicBanner.locator('h3').textContent(), original.at(-1));
      const grid = await home.locator('.parents-grid').boundingBox();
      assert.ok(Math.abs((await publicBanner.boundingBox()).width - grid.width) < 1);
      await admin.reload();
      assert.deepEqual(await adminTitles(), afterDrag);

      const openDays = cards.filter({ has: admin.getByRole('heading', { name: original[0], exact: true }) });
      await openDays.getByText('Edytuj kartę', { exact: true }).click();
      const editor = openDays.frameLocator('iframe.tox-edit-area__iframe').locator('body');
      await editor.fill('Robocza treść wpisana przed przesunięciem karty.');
      const moved = orderResponse();
      await openDays.locator('[data-direction="down"]').focus();
      await admin.keyboard.press('Enter');
      assert.equal((await moved).status(), 200);
      await orderSaved();
      assert.equal(await editor.textContent(), 'Robocza treść wpisana przed przesunięciem karty.');
      const afterArrow = [afterDrag[1], afterDrag[0], ...afterDrag.slice(2)];
      await home.reload();
      assert.deepEqual(await homeTitles(), afterArrow);
      assert.equal(await home.getByText('Robocza treść wpisana przed przesunięciem karty.').count(), 0);

      for (const width of [320, 360, 390, 768, 1024, 1440, 2560]) {
        await admin.setViewportSize({ width, height: 900 });
        await home.setViewportSize({ width, height: 900 });
        assert.ok(await admin.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `Panel at ${width}px`);
        assert.ok(await home.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `Home at ${width}px`);
      }
      assert.deepEqual(errors, []);
    } finally {
      await admin.goto(settings.href);
      const response = await admin.request.post(settings.href.split('#')[0], {
        headers: { 'X-Cms-Ajax': '1' },
        multipart: {
          action: 'reorder_notices',
          csrf: await admin.locator('meta[name="pt-csrf"]').getAttribute('content'),
          notice_order_version: await admin.locator('[name="notice_order_version"]').inputValue(),
          notice_order: JSON.stringify(originalIds),
        },
      });
      assert.equal(response.status(), 200, 'Restore the initial announcement order');
    }
    await testNoticeDates(admin, home, settings);
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}

testNotices().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
