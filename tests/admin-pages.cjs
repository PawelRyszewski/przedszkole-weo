// Use a local test installation with an authenticated admin session. Never confirm deletion.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkPages() {
  const base = process.env.BASE_URL || 'http://127.0.0.1:3000';
  const session = process.env.CMS_SESSION_ID;
  assert.ok(session, 'Set CMS_SESSION_ID for the local test installation');
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const page = await browser.newPage({ reducedMotion: 'reduce', hasTouch: true });
    await page.context().addCookies([{ name: 'PHPSESSID', value: session, url: base }]);
    const url = base + '/admin/cms?section=pages';
    const rows = page.locator('.kubus-list-row');
    const size = page.locator('#pages-per-page');
    const sort = page.locator('#pages-sort');
    const fields = page.locator('.pt-page-check input');
    const toggle = page.locator('[data-media-select-all]');
    const review = page.locator('.pt-delete-list li');
    const cancel = page.getByRole('link', { name: 'Anuluj' });
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    const checkWidths = async () => {
      for (const width of [320, 360, 390, 640, 768, 1024, 1440]) {
        await page.setViewportSize({ width, height: 800 });
        assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), page.url() + ' ' + width);
        assert.ok(await page.locator('.pt-pages-options select').evaluateAll(fields =>
          fields.every(el => el.offsetHeight >= 44 && el.scrollWidth <= el.clientWidth + 1)
        ), 'Page filters at ' + width);
      }
    };

    // Staff and album editors own their children, but the landing pages remain editable here.
    await page.goto(base + '/admin/cms?section=staff');
    const staff = await page.locator('.pt-staff-member').evaluateAll(items => items.map(item => item.dataset.orderKey));
    assert.ok(staff.length > 0);
    const root = new URL(await page.locator('.pt-staff-cover .pt-button').getAttribute('href'), base).searchParams.get('id');
    await page.goto(base + '/admin/cms?section=galleries');
    const album = new URL(await page.locator('.pt-library-item a[href*="id="]').first().getAttribute('href'), base).searchParams.get('id');
    assert.ok(root && album);
    await page.goto(url + '&q=kadra&per_page=all');
    assert.equal(await page.locator('#row-' + root).count(), 1);
    assert.ok(await rows.filter({ hasText: 'Dni otwarte' }).count());
    assert.equal(Number(await page.locator('.pt-segments [aria-current] .pt-count').textContent()), await rows.count());
    await page.goto(url + '&per_page=all');
    const listed = await rows.evaluateAll(items => items.map(item => item.id.slice(4)));
    assert.equal(listed.length, Number(await page.locator('#own-pages .pt-count').textContent()));
    assert.ok([...staff, album].every(id => !listed.includes(id)));
    const byDate = await rows.evaluateAll(items => items.map(item => ({
      id: item.id, date: item.querySelector('time').dateTime
    })));
    byDate.sort((a, b) => a.date.localeCompare(b.date) || Number(a.id.slice(4)) - Number(b.id.slice(4)));
    const csrf = await page.locator('#pages-bulk [name=csrf]').inputValue();
    const stale = await page.request.post(url, { form: { csrf, action: 'delete_page', single_page: staff[0] } });
    assert.equal(stale.status(), 422);
    assert.match(await stale.text(), /profil pracownika/);
    await page.goto(url + '&new=1');
    const parents = await page.locator('#parent-id option').evaluateAll(items => items.map(item => item.value));
    assert.ok([root, ...staff, album].every(id => !parents.includes(id)));
    for (const [section, id] of [['staff', staff[0]], ['galleries', album]]) {
      await page.goto(url + '&id=' + id);
      assert.equal(page.url(), base + '/admin/cms?section=' + section + '&id=' + id);
    }

    // Sort all results before slicing pages, including ties and rows without an article date.
    const ids = () => rows.evaluateAll(items => items.map(item => item.id));
    const chooseSort = value => Promise.all([page.waitForNavigation(), sort.selectOption(value)]);
    await page.goto(url + '&per_page=25&sort=unknown');
    assert.equal(await sort.inputValue(), 'default');
    assert.deepEqual(await ids(), listed.slice(0, 25).map(id => 'row-' + id));
    await chooseSort('date_asc');
    assert.deepEqual(await ids(), byDate.slice(0, 25).map(row => row.id));
    await page.getByRole('link', { name: /Następna strona/ }).click();
    assert.equal(await sort.inputValue(), 'date_asc');
    assert.deepEqual(await ids(), byDate.slice(25, 50).map(row => row.id));
    await rows.first().locator('h3 a').click();
    await page.getByRole('link', { name: 'Wróć do listy' }).click();
    assert.equal(await sort.inputValue(), 'date_asc');
    assert.equal(new URL(page.url()).searchParams.get('page'), '2');
    await chooseSort('date_desc');
    assert.equal(new URL(page.url()).searchParams.has('page'), false);
    assert.deepEqual(await ids(), byDate.slice(-25).reverse().map(row => row.id));
    await page.locator('.pt-segments a[href*="group=articles"]').click();
    assert.equal(await sort.inputValue(), 'date_desc');
    assert.equal(await rows.first().locator('time').getAttribute('datetime'), '2026-11-16');
    await checkWidths();
    await page.locator('.pt-segments a[href*="group=offer"]').click();
    await chooseSort('name_asc');
    const titles = await rows.locator('h3').allTextContents();
    assert.ok(titles.length > 1);
    assert.deepEqual(titles, [...titles].sort(new Intl.Collator('pl').compare));
    assert.match(await rows.first().locator('time').textContent(), /^Dodano /);
    await chooseSort('name_desc');
    assert.deepEqual(await rows.locator('h3').allTextContents(), [...titles].reverse());
    await page.locator('#pages-q').fill('Zaj');
    await page.getByRole('button', { name: 'Filtruj' }).click();
    assert.equal(await sort.inputValue(), 'name_desc');
    await Promise.all([page.waitForNavigation(), size.selectOption('50')]);
    assert.equal(await sort.inputValue(), 'name_desc');
    assert.equal(await page.locator('#pages-q').inputValue(), 'Zaj');
    assert.equal(new URL(page.url()).searchParams.get('group'), 'offer');
    await checkWidths();

    await page.goto(url + '&group=articles&per_page=25');
    assert.equal(await rows.count(), 25);
    await checkWidths();
    for (const limit of ['50', '100', 'all', '25']) {
      await Promise.all([page.waitForNavigation(), size.selectOption(limit)]);
      assert.equal(new URL(page.url()).searchParams.get('group'), 'articles');
      const total = Number(await page.locator('.pt-segments [aria-current] .pt-count').textContent());
      assert.equal(await rows.count(), limit === 'all' ? total : Math.min(total, Number(limit)));
      await page.goto(url + '&group=articles');
      assert.equal(await size.inputValue(), limit);
    }

    await chooseSort('date_desc');
    await fields.first().focus();
    await page.keyboard.press('Space');
    assert.ok(await toggle.evaluate(el => el.indeterminate));
    const second = rows.nth(1);
    const title = await second.locator('h3').textContent();
    await second.locator('[name=single_page]').click();
    assert.equal(await review.count(), 1);
    assert.equal(await review.locator('strong').textContent(), title);
    await cancel.click();
    assert.equal(await rows.count(), 25);
    assert.equal(await sort.inputValue(), 'date_desc');

    await page.setViewportSize({ width: 390, height: 800 });
    await toggle.tap();
    assert.equal(await page.locator('.pt-page-check input:checked').count(), 25);
    await fields.last().uncheck();
    await Promise.all([page.waitForNavigation(), page.locator('#pages-bulk button').tap()]);
    assert.equal(await review.count(), 24);
    await checkWidths();
    await cancel.click();
    assert.equal(await rows.count(), 25);
    await page.goto(url + '&q=zzzz-no-test-results');
    assert.equal(await rows.count(), 0);
    assert.equal(await page.locator('#pages-bulk').count(), 0);
    await checkWidths();

    // The seeded orchestra cover also belongs to the page gallery.
    const orchestra = '/orkiestra-kubusia-puchatka/';
    await page.goto(url + '&q=orkiestra-kubusia-puchatka');
    await rows.filter({ has: page.locator('a[href="' + orchestra + '"]') }).locator('h3 a').click();
    const cover = await page.locator('[name="page_image"]').inputValue();
    await checkWidths();
    await page.goto(base + orchestra, { waitUntil: 'domcontentloaded' });
    const banner = page.locator('.family-hero--orchestra img');
    assert.equal(await banner.getAttribute('src'), cover || '/utils/images/sekcje/orkiestra-1200.webp');
    if (cover) assert.equal(await banner.getAttribute('srcset'), null);
    await banner.evaluate(image => image.decode());
    await checkWidths();

    await page.goto(base + '/oferta-edukacyjna/');
    const religion = '/oferta-edukacyjna/zajecia-dydaktyczne/97/religia/';
    const icon = page.locator(`.offer-card[href="${religion}"] .offer-card__mark img`);
    assert.match(await icon.getAttribute('src'), /^\/utils\/vendor\/lucide\/[a-z-]+\.svg$/);
    await icon.evaluate(image => image.decode());
    for (const width of [390, 1440]) {
      await page.setViewportSize({ width, height: 800 });
      await page.goto(base + '/galeria');
      const gallery = await page.locator('.family-illustration img').boundingBox();
      await page.goto(base + religion);
      const cover = await page.locator('.family-illustration--cover img').boundingBox();
      assert.ok(Math.abs(gallery.width - cover.width) < 1, `Cover width at ${width}px`);
      assert.ok(Math.abs(gallery.height - cover.height) < 1, `Cover height at ${width}px`);
    }
    await page.goto(url + '&q=O+przedszkolu');
    await rows.filter({ has: page.locator('a[href="/przedszkole"]') }).locator('h3 a').click();
    const procedurePanel = page.locator('#about-procedures');
    await page.getByRole('link', { name: 'Procedury dla rodziców' }).click();
    assert.equal(await procedurePanel.locator('form').count(), 2);
    assert.equal(await procedurePanel.locator('input[type="file"]').count(), 2);
    assert.equal(await page.locator('#editor #about-procedures').count(), 0);
    const aboutPhoto = page.locator('#about-activities-photo');
    const aboutSrc = await aboutPhoto.locator('[name="about_activities_image"]').inputValue();
    assert.ok(await aboutPhoto.getByRole('button', { name: 'Wybierz z biblioteki' }).isVisible());
    if (aboutSrc) {
      assert.equal(await aboutPhoto.locator('[data-media-preview]').getAttribute('src'), aboutSrc);
      assert.ok(await aboutPhoto.getByRole('button', { name: 'Usuń wybór' }).isVisible());
    }
    await checkWidths();
    await page.goto(base + '/przedszkole');
    const aboutImage = page.locator('.about-page-photo--activities img');
    assert.equal(await aboutImage.count(), aboutSrc ? 1 : 0);
    if (aboutSrc) assert.equal(await aboutImage.getAttribute('src'), aboutSrc);
    await page.goto(base + '/admin/cms?section=settings');
    assert.equal(await page.locator('input[value="parent_procedure"]').count(), 0);
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}

checkPages().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
