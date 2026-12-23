// Run against a local installation with the starter content. No mail client is opened.
const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkPublicEmail() {
  const base = process.env.BASE_URL || 'http://127.0.0.1:3000';
  const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_PATH });
  try {
    const errors = [];
    const open = async options => {
      const page = await browser.newPage({ reducedMotion: 'reduce', ...options });
      page.on('pageerror', error => errors.push(error.message));
      await page.route('**/*', route => route.request().url().startsWith(base) ? route.continue() : route.abort());
      return page;
    };
    const page = await open();
    const load = async (path, count) => {
      const response = await page.goto(base + path);
      assert.equal(response.status(), 200);
      const html = await response.text();
      assert.doesNotMatch(html, /mailto:/i);
      const values = await page.locator('.email-value').allTextContents();
      assert.equal(values.length, count);
      const addresses = values.map(value => [...value].reverse().join(''));
      for (const address of addresses) {
        assert.match(address, /^[^@\s]+@[^@\s]+\.[a-z]+$/i);
        assert.ok(!html.includes(address), 'Clear address in the source of ' + path);
      }
      return addresses;
    };
    const masked = async link => {
      assert.equal(await link.getAttribute('href'), null);
      const css = await link.locator('.email-value').evaluate(el => {
        const style = getComputedStyle(el);
        return [style.direction, style.unicodeBidi, style.filter];
      });
      assert.deepEqual(css.slice(0, 2), ['rtl', 'bidi-override']);
      assert.match(css[2], /^blur\(/);
    };
    const revealed = async (link, address) => {
      assert.equal(await link.getAttribute('href'), 'mailto:' + address);
      assert.equal(await link.getAttribute('role'), null);
      assert.equal(await link.locator('.email-mask').count(), 0);
      assert.equal((await link.textContent()).trim().endsWith(address), true);
    };
    const fits = async page => {
      assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
    };
    const [address] = await load('/', 1);
    const footer = page.locator('#kontakt a').last();
    await masked(footer);
    await footer.hover();
    await page.mouse.move(0, 0);
    await revealed(footer, address);

    for (const width of [320, 360, 390, 768, 1024, 1440]) {
      await page.setViewportSize({ width, height: 850 });
      assert.deepEqual(await load('/kontakt', 2), [address, address]);
      await page.evaluate(() => document.fonts.ready);
      const card = page.locator('.contact-method--mail');
      await masked(card);
      await fits(page);
      const before = await card.boundingBox();
      await card.hover();
      await revealed(card, address);
      assert.equal(await card.locator('strong').textContent(), address);
      assert.equal((await card.boundingBox()).height, before.height);
      await masked(footer);
      await footer.hover();
      await revealed(footer, address);
      await fits(page);
      await page.mouse.move(0, 0);
    }

    await page.reload();
    await page.locator('.contact-method[href^="tel:"]').last().focus();
    await page.keyboard.press('Tab');
    const card = page.locator('.contact-method--mail');
    assert.ok(await card.evaluate(el => el.matches(':focus-visible')));
    await revealed(card, address);

    for (const [path, count] of [['/przedszkole', 2], ['/aktualnosci/734/maile/', 2],
      ['/aktualnosci/740/rekrutacja-do-przedszkola-na-rok-szkolny-2020/21/', 2],
      ['/aktualnosci/752/opieka-w-kubusiu-puchatku-od-6-maja./', 2],
      ['/aktualnosci/825/zajecia-z-domu./', 5]]) {
      const addresses = await load(path, count);
      if (path === '/przedszkole') await page.locator('#rodo summary').click();
      const links = page.locator('main a[data-email], main a[href^="mailto:"]');
      for (let i = 0; i < count - 1; i++) {
        await links.nth(i).hover();
        await revealed(links.nth(i), addresses[i]);
      }
    }
    const touch = await open({ hasTouch: true, isMobile: true, viewport: { width: 360, height: 740 } });
    await touch.goto(base + '/kontakt');
    const target = touch.locator('.contact-method--mail');
    await masked(target);
    await target.evaluate(link => {
      link.addEventListener('click', event => {
        link.dataset.tap = event.defaultPrevented ? 'reveal' : 'open';
        event.preventDefault();
      });
    });
    await target.tap();
    assert.equal(await target.getAttribute('data-tap'), 'reveal');
    await revealed(target, address);
    await target.tap();
    assert.equal(await target.getAttribute('data-tap'), 'open');
    await fits(touch);
    const native = await open({ javaScriptEnabled: false });
    await native.goto(base + '/kontakt');
    const fallback = native.locator('.contact-method--mail');
    await masked(fallback);
    await fallback.focus();
    assert.equal(await fallback.locator('.email-value').evaluate(el => getComputedStyle(el).filter), 'none');
    assert.deepEqual(errors, []);
  } finally {
    await browser.close();
  }
}

checkPublicEmail().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
