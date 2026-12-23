// Writes test settings. Run only on an isolated local database with the starter content.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkContact() {
  const base = process.env.BASE_URL || 'http://127.0.0.1:3000';
  assert.ok(['localhost', '127.0.0.1'].includes(new URL(base).hostname));
  assert.ok(process.env.CMS_SESSION_ID);
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const admin = await browser.newPage({ reducedMotion: 'reduce', hasTouch: true });
    const site = await browser.newPage({ reducedMotion: 'reduce', hasTouch: true });
    await site.route('**/*', route => route.request().url().startsWith(base) ? route.continue() : route.abort());
    await admin.context().addCookies([{ name: 'PHPSESSID', value: process.env.CMS_SESSION_ID, url: base }]);
    const errors = [];
    for (const page of [admin, site]) page.on('pageerror', error => errors.push(error.message));
    const url = base + '/admin/cms?section=contact';
    const form = admin.locator('#contact-settings');
    const read = () => form.evaluate(el => Object.fromEntries(new FormData(el)));
    const widths = async () => {
      for (const width of [320, 360, 390, 768, 1024, 1440]) {
        await admin.setViewportSize({ width, height: 800 });
        assert.ok(await admin.evaluate(() => document.documentElement.scrollWidth <= innerWidth), 'Overflow at ' + width);
        assert.ok(await form.locator('.pt-form-actions .pt-button').evaluateAll(items =>
          items.every(el => el.offsetHeight >= 44 && el.scrollWidth <= el.clientWidth + 1)));
      }
    };
    const save = async values => {
      const response = await admin.request.post(url, { form: values });
      assert.equal(response.status(), 200);
      await admin.goto(url);
    };
    await admin.goto(base + '/admin/cms?section=settings');
    assert.equal(await admin.locator('#home-texts [name="phone"], #home-texts [name="email"]').count(), 0);
    await admin.locator('.pt-nav a[href$="section=contact"]').click();
    assert.equal(await admin.locator('.pt-nav [aria-current] + a').textContent(), 'Konta');
    await widths();
    const original = await read();
    const hours = form.getByLabel('Godziny otwarcia');
    assert.match(original.opening_hours, /7:00 - 18:00\nNieczynne w sierpniu/);
    await site.goto(base + '/kontakt');
    const displayedHours = () => site.locator('.opening-hours__value').allInnerTexts();
    assert.deepEqual(await displayedHours(), [original.opening_hours, original.opening_hours]);
    const desktop = site.viewportSize();
    await site.setViewportSize({ width: 320, height: 800 });
    assert.ok(await site.locator('main .opening-hours__range').evaluate(el =>
      el.offsetHeight <= parseFloat(getComputedStyle(el).lineHeight) + 1));
    await site.setViewportSize(desktop);
    assert.equal(original.bank_account.replace(/\D/g, '').length, 26);
    assert.equal(original.protect_email, '1');
    assert.equal(original.protect_phone, undefined);
    const sample = { ...original, brand_name: 'Placówka testowa', address: 'ul. Przykładowa 1\n00-001 Miasto',
      email: 'test+biuro@example.org', phone: '(22) 000 00 01', mobile_phone: '+48 500-000-002',
      bank_account: '00111122223333444455556666', map_url: '' };
    try {
      assert.equal((await admin.request.post(url, { form: { ...sample, csrf: '' } })).status(), 403);
      for (const invalid of [{ email: 'abc' }, { phone: '-------' }, { map_url: 'http://example.org' }, { opening_hours: 'x'.repeat(501) }]) {
        assert.equal((await admin.request.post(url, { form: { ...sample, ...invalid } })).status(), 422);
      }
      const schedule = 'Poniedziałek i wtorek 7:15 - 17:00\nŚroda do piątku 8:00 - 16:00';
      await hours.fill(schedule);
      await form.locator('#bank_account').fill('1234');
      await form.locator('button').click();
      assert.ok(await admin.getByRole('alert').isVisible());
      assert.equal(await hours.inputValue(), schedule);
      await widths();
      await admin.goto(url);
      assert.equal((await read()).bank_account, original.bank_account);
      assert.equal(await hours.inputValue(), original.opening_hours);
      await hours.fill(schedule);
      await form.getByRole('button', { name: 'Zapisz ustawienia' }).click();
      await admin.reload();
      assert.equal(await hours.inputValue(), schedule);
      await site.goto(base + '/kontakt');
      assert.deepEqual(await displayedHours(), [schedule, schedule]);
      await site.goto(base + '/');
      assert.deepEqual(await displayedHours(), [schedule]);
      await hours.fill('');
      await form.getByRole('button', { name: 'Zapisz ustawienia' }).click();
      await site.goto(base + '/kontakt');
      assert.equal(await site.locator('.opening-hours').count(), 0);
      assert.equal(await site.locator('#kontakt').count(), 1);
      await save(sample);
      const saved = await read();
      assert.equal(saved.bank_account, '00 1111 2222 3333 4444 5555 6666');
      await site.goto(base + '/kontakt');
      assert.equal(await site.locator('.contact-panel__account').innerText(), saved.bank_account);
      assert.match(await site.locator('#contact-route-destination').inputValue(), /Przykładowa 1/);
      assert.equal(await site.locator('footer a[href="tel:+48500000002"]').count(), 1);
      assert.ok((await site.locator('footer').innerText()).includes('Miasto'));
      await site.goto(base + '/przedszkole');
      assert.ok((await site.locator('#oplaty').textContent()).includes(saved.bank_account));
      assert.ok((await site.locator('#rodo').textContent()).includes(sample.mobile_phone));
      assert.ok((await site.locator('#rodo').textContent()).includes('Przykładowa 1'));
      await site.locator('#rodo summary').click();
      await site.locator('#rodo [data-email]').hover();
      assert.equal(await site.locator('#rodo a[href^="mailto:"]').getAttribute('href'), 'mailto:' + sample.email);
      await site.goto(base + '/aktualnosci/734/maile/');
      assert.equal(await site.locator('main .email-value').textContent(), [...sample.email].reverse().join(''));
      for (const [email, phone] of [[false, true], [true, true], [false, false], [true, false]]) {
        await form.locator('[name=protect_email]').setChecked(email);
        await form.locator('[name=protect_phone]').setChecked(phone);
        await form.getByRole('button', { name: 'Zapisz ustawienia' }).click();
        const flags = await read();
        assert.equal(!!flags.protect_email, email);
        assert.equal(!!flags.protect_phone, phone);
        const response = await site.goto(base + '/kontakt');
        const html = await response.text();
        assert.equal(html.includes('mailto:'), !email);
        assert.equal(html.includes(sample.email), !email);
        assert.equal(html.includes('tel:'), !phone);
        assert.equal(html.includes(sample.phone), !phone);
        assert.equal(html.includes(sample.mobile_phone), !phone);
        assert.equal(await site.locator('[data-phone]').count(), phone ? 4 : 0);
        assert.equal(await site.locator('[data-email]').count(), email ? 2 : 0);
        assert.equal(await site.locator('.contact-panel__account').innerText(), saved.bank_account);
        if (phone) {
          const first = site.locator('.contact-method--phone').first();
          const second = site.locator('.contact-method--phone').last();
          assert.match(await first.locator('.phone-value').evaluate(el => getComputedStyle(el).filter), /^blur\(/);
          await first.hover();
          assert.equal(await first.getAttribute('href'), 'tel:+48220000001');
          await first.focus();
          await site.keyboard.press('Tab');
          assert.equal(await second.getAttribute('href'), 'tel:+48500000002');
          await site.mouse.move(0, 0);
          const foot = site.locator('#kontakt a').first();
          await foot.tap();
          assert.equal(await foot.getAttribute('href'), 'tel:+48220000001');
          assert.equal(await foot.textContent(), sample.phone);
        }
        await site.goto(base + '/przedszkole');
        assert.equal(await site.locator('#rodo [data-phone]').count(), Number(phone));
        assert.equal(await site.locator('#rodo [data-email]').count(), Number(email));
        assert.ok((await site.locator('#oplaty').textContent()).includes(saved.bank_account));
      }
      await save({ ...sample, map_url: 'https://www.google.com/maps/dir/?api=1&destination=Test' });
      await site.goto(base + '/kontakt');
      assert.equal(await site.locator('#contact-route-destination').inputValue(), 'Test');
      const empty = { ...sample, address: '', email: '', phone: '', mobile_phone: '', bank_account: '' };
      await save({ ...empty, opening_hours: 'Piątek <b>krócej</b>' });
      await site.goto(base + '/kontakt');
      assert.deepEqual(await displayedHours(), ['Piątek <b>krócej</b>', 'Piątek <b>krócej</b>']);
      assert.equal(await site.locator('#kontakt .opening-hours').count(), 1);
      await save({ ...empty, opening_hours: '' });
      await site.goto(base + '/kontakt');
      assert.equal(await site.locator('.contact-methods, .contact-route, .contact-panels, #kontakt, .opening-hours').count(), 0);
      assert.deepEqual(errors, []);
    } finally {
      await save(original);
    }
  } finally {
    await browser.close();
  }
}

checkContact().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
