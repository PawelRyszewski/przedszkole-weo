// Only run against a disposable local installation with the starter data.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkStaff() {
  const base = new URL(process.env.BASE_URL || 'http://127.0.0.1:3000');
  assert.ok(['127.0.0.1', 'localhost', '[::1]'].includes(base.hostname) && process.env.CMS_SESSION_ID);
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const admin = await browser.newPage({ hasTouch: true, reducedMotion: 'reduce' });
    const site = await browser.newPage();
    const errors = [];
    for (const page of [admin, site]) page.on('pageerror', error => errors.push(error.message));
    await admin.context().addCookies([{ name: 'PHPSESSID', value: process.env.CMS_SESSION_ID, url: base.href }]);
    const url = new URL('/admin/cms?section=staff', base).href;
    const rows = admin.locator('.pt-staff-member');
    const editor = admin.frameLocator('.tox-edit-area__iframe').locator('body');
    const checkWidths = async page => {
      for (const width of [320, 360, 390, 768, 900, 1024, 1440]) {
        await page.setViewportSize({ width, height: 800 });
        const layout = await page.evaluate(() => {
          const actions = document.querySelectorAll('.pt-staff-member, .pt-form-actions, .pt-media-field-actions');
          return document.documentElement.scrollWidth <= innerWidth && [...actions].every(group => {
            const buttons = [...group.querySelectorAll('button,.pt-button,[data-order-grip]')].filter(el => el.offsetWidth);
            return buttons.every((el, i) => {
              const a = el.getBoundingClientRect();
              return el.scrollWidth <= el.clientWidth + 1 && a.width >= 44 && a.height >= 44 &&
                buttons.slice(i + 1).every(other => {
                  const b = other.getBoundingClientRect();
                  return a.right <= b.left || a.left >= b.right || a.bottom <= b.top || a.top >= b.bottom;
                });
            });
          });
        });
        assert.ok(layout, page.url() + ' at ' + width);
      }
      if (page === admin) {
        await page.setViewportSize({ width: 720, height: 900 });
        assert.ok(await page.evaluate(() => {
          document.documentElement.style.zoom = '2';
          const fits = document.documentElement.scrollWidth <= innerWidth;
          document.documentElement.style.removeProperty('zoom');
          return fits;
        }), page.url() + ' at 200%');
        await page.setViewportSize({ width: 1440, height: 800 });
      }
    };
    const save = async (status = 200) => {
      const [response] = await Promise.all([admin.waitForNavigation(), admin.locator('.pt-form-actions button').click()]);
      assert.equal(response.status(), status, (await admin.locator('[role=alert]').allTextContents()).join(' '));
    };
    const selectPhoto = async () => {
      await admin.locator('[data-media-pick]').click();
      await admin.locator('.pt-picker-item:enabled').first().click();
      await admin.locator('[data-picker-choose]').click();
      return admin.locator('[name=page_image]').inputValue();
    };

    await admin.goto(url);
    assert.equal(await admin.locator('.pt-nav [aria-current] + a').textContent(), 'Podstrony');
    const publicUrl = new URL(await admin.locator('.pt-staff-cover a[target]').getAttribute('href'), base).href;
    await site.goto(publicUrl);
    const cards = site.locator('.page-card');
    const original = await cards.locator('strong').allTextContents();
    assert.ok(original.length > 1);
    assert.deepEqual(await rows.locator('h3').allTextContents(), original);
    await checkWidths(admin);

    const csrf = await admin.locator('meta[name=pt-csrf]').getAttribute('content');
    const post = form => admin.request.post(url, { form, headers: { 'X-Cms-Ajax': '1' } });
    const orderVersion = admin.locator('[name=staff_order_version]');
    const versionBefore = await orderVersion.inputValue();
    const ids = await rows.evaluateAll(items => items.map(item => item.dataset.orderKey));
    const reorder = async move => {
      const request = admin.waitForResponse(response =>
        response.request().method() === 'POST' && response.request().postData()?.includes('reorder_staff')
      );
      await move();
      assert.equal((await request).status(), 200);
      await admin.getByRole('status').filter({ hasText: 'Kolejność pracowników została zapisana.' }).waitFor();
    };
    const grip = await rows.nth(1).locator('[data-order-grip]').boundingBox();
    const target = await rows.first().boundingBox();
    await reorder(async () => {
      const x = grip.x + grip.width / 2;
      await admin.mouse.move(x, grip.y + grip.height / 2);
      await admin.mouse.down();
      await admin.mouse.move(x, target.y + 6, { steps: 20 });
      await admin.mouse.up();
    });
    const swapped = [original[1], original[0], ...original.slice(2)];
    await admin.reload();
    await site.reload();
    assert.deepEqual(await rows.locator('h3').allTextContents(), swapped);
    assert.deepEqual(await cards.locator('strong').allTextContents(), swapped);
    const submission = { action: 'reorder_staff', staff_order: JSON.stringify(ids), csrf };
    assert.equal((await post({ ...submission, staff_order_version: versionBefore })).status(), 422);
    const current = await orderVersion.inputValue();
    for (const invalid of [ids.slice(1), [ids[1], ...ids.slice(1)], ['0', ...ids.slice(1)]]) {
      assert.equal((await post({ ...submission, staff_order_version: current, staff_order: JSON.stringify(invalid) })).status(), 422);
    }
    assert.ok(await rows.first().locator('[data-direction=up]').isDisabled());
    assert.ok(await rows.last().locator('[data-direction=down]').isDisabled());
    await reorder(() => rows.nth(1).locator('[data-direction=up]').press('Enter'));
    assert.ok(await rows.first().locator('[data-direction=down]').evaluate(button => button === document.activeElement));
    assert.deepEqual(await rows.locator('h3').allTextContents(), original);
    await site.reload();
    assert.deepEqual(await cards.locator('strong').allTextContents(), original);

    // The full mobile navigation must scroll away when JavaScript is unavailable.
    const native = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 320, height: 660 } });
    await native.context().addCookies(await admin.context().cookies());
    await native.goto(url);
    for (const expected of [swapped, original]) {
      await Promise.all([native.waitForNavigation(), native.locator('[data-direction=down]').first().click()]);
      assert.deepEqual(await native.locator('.pt-staff-member h3').allTextContents(), expected);
    }
    await native.close();

    const cover = site.locator('.family-hero--staff img');
    const defaultImage = await cover.getAttribute('src');
    const editPage = admin.locator('.pt-staff-cover .pt-button');
    await editPage.click();
    assert.equal(await admin.locator('[name=page_image]').inputValue(), '');
    assert.equal((await editor.innerText()).trim(), '');
    const rootId = await admin.locator('[name=id]').inputValue();
    assert.equal((await post({ action: 'toggle_visibility', id: rootId, csrf })).status(), 404);
    assert.equal((await post({ action: 'staff_delete', id: rootId, csrf })).status(), 404);
    assert.equal((await post({ action: 'staff_save', staff_name: 'Test' })).status(), 403);
    await editor.fill('Wprowadzenie testowe');
    const photo = await selectPhoto();
    assert.ok(photo && photo !== defaultImage);
    await admin.locator('#staff-alt').fill('Zdjęcie testowe');
    await checkWidths(admin);
    await save();
    await site.reload();
    assert.equal(await cover.getAttribute('src'), photo);
    assert.equal(await cover.getAttribute('alt'), 'Zdjęcie testowe');
    assert.equal(await site.locator('.page-copy').innerText(), 'Wprowadzenie testowe');
    await editPage.click();
    await editor.fill('');
    await admin.locator('[data-media-clear]').click();
    assert.ok(await admin.locator('[data-media-preview]').isVisible());
    assert.equal(await admin.locator('[data-media-file]').textContent(), 'Domyślna ilustracja kadry');
    await save();
    await site.reload();
    assert.equal(await cover.getAttribute('src'), defaultImage);
    assert.equal(await site.locator('.page-copy').count(), 0);

    await admin.getByText('Dodaj pracownika', { exact: true }).click();
    const name = 'Test kadry ' + Date.now() + ' ' + 'A'.repeat(60);
    const description = 'Opis testowy pracownika.';
    await admin.locator('#staff-name').fill('   ');
    await editor.fill(description);
    await save(422);
    assert.equal(await editor.innerText(), description);
    await admin.locator('#staff-name').fill(name);
    await admin.locator('[name=is_published]').uncheck();
    await selectPhoto();
    await save();
    const member = rows.filter({ hasText: name });
    assert.equal(await member.locator('.pt-muted').textContent(), description);
    await checkWidths(admin);
    await admin.setViewportSize({ width: 390, height: 800 });
    await reorder(() => member.locator('[data-direction=up]').tap());
    assert.ok(await admin.evaluate(() => {
      const active = document.activeElement;
      const rect = active.getBoundingClientRect();
      return active.dataset.direction === 'up' &&
        document.elementFromPoint(rect.x + rect.width / 2, rect.y + rect.height / 2) === active;
    }));
    await admin.reload();
    assert.equal(await rows.nth(original.length - 1).locator('h3').textContent(), name);
    const card = cards.filter({ hasText: name });
    await site.reload();
    assert.deepEqual(await cards.locator('strong').allTextContents(), original);
    const eye = member.locator('.pt-eye');
    await eye.focus();
    await admin.keyboard.press('Enter');
    await member.locator('[aria-pressed=true]').waitFor();
    await site.reload();
    assert.equal(await cards.nth(original.length - 1).locator('strong').textContent(), name);
    assert.equal(await card.locator('img').getAttribute('src'), photo);
    const profile = new URL(await card.getAttribute('href'), base).href;
    await site.goto(profile);
    assert.equal(await site.locator('.page-copy').innerText(), description);
    await checkWidths(site);
    await member.getByText('Edytuj').click();
    const memberId = await admin.locator('[name=id]').inputValue();
    const version = await admin.locator('[name=version]').inputValue();
    await admin.locator('#staff-short').fill('Stanowisko testowe');
    await editor.fill('Pełny opis po zmianie.');
    await admin.locator('[data-media-clear]').click();
    await checkWidths(admin);
    await save();
    assert.equal((await post({ action: 'staff_delete', id: memberId, version, csrf })).status(), 422);
    await site.reload();
    assert.equal(await site.locator('.page-copy').innerText(), 'Pełny opis po zmianie.');
    await site.goto(publicUrl);
    assert.equal(await card.locator('img').count(), 0);
    assert.match(await card.textContent(), /Stanowisko testowe/);
    await admin.setViewportSize({ width: 390, height: 800 });
    await Promise.all([admin.waitForNavigation(), member.getByText('Usuń').tap()]);
    await Promise.all([admin.waitForNavigation(), admin.getByText('Anuluj', { exact: true }).tap()]);
    assert.equal(await member.count(), 1);
    await Promise.all([admin.waitForNavigation(), member.getByText('Usuń').tap()]);
    await checkWidths(admin);
    await Promise.all([admin.waitForNavigation(), admin.getByText('Usuń na stałe', { exact: true }).click()]);
    assert.deepEqual(await rows.locator('h3').allTextContents(), original);
    assert.equal((await site.goto(profile)).status(), 404);
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}

checkStaff().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
