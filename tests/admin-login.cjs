// Only run against a disposable local installation. The test adds and removes its own accounts.
// CMS_LOGIN and CMS_PASSWORD: an existing account. CMS_SESSION_DIR: session files of the tested server.
const assert = require('node:assert/strict');
const { readFile } = require('node:fs/promises');
const { join } = require('node:path');
const { randomBytes } = require('node:crypto');
const { request } = require('playwright');

const base = new URL(process.env.BASE_URL || 'http://127.0.0.1:3000');
const { CMS_LOGIN: owner, CMS_PASSWORD: ownerPassword, CMS_SESSION_DIR: sessions } = process.env;
assert.ok(['127.0.0.1', 'localhost', '[::1]'].includes(base.hostname) && owner && ownerPassword && sessions);

const run = randomBytes(4).toString('hex');
const text = html => html.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ');
const field = (html, name) => html.match(new RegExp(`name="${name}" value="([^"]+)"`))?.[1];
let lastAddress = 0;
// Documentation addresses; a local server reads them like entries added by a hosting proxy.
const address = () => `2001:db8:${run.slice(0, 4)}:${(++lastAddress).toString(16)}::1`;

async function checkLogin() {
  const contexts = [];
  const open = async ip => {
    const context = await request.newContext({ baseURL: base.origin, extraHTTPHeaders: { 'X-Forwarded-For': ip } });
    contexts.push(context);
    return context;
  };
  const signIn = async (context, login, password) => {
    const form = await (await context.get('/admin/')).text();
    await context.get('/admin/utils/captcha/captcha.php');
    const id = (await context.storageState()).cookies.find(cookie => cookie.name === 'PHPSESSID').value;
    const captcha = (await readFile(join(sessions, 'sess_' + id), 'utf8')).match(/captcha\|s:4:"(\w{4})"/)[1];
    const response = await context.post('/admin/', {
      form: { login_csrf: field(form, 'login_csrf'), login, password, captcha, sign_in: '' }, maxRedirects: 0,
    });
    return { status: response.status(), wait: Number(response.headers()['retry-after'] || 0), text: text(await response.text()) };
  };
  const signedIn = async (login, password) => {
    const context = await open(address());
    assert.equal((await signIn(context, login, password)).status, 302, 'Sign-in: ' + login);
    return context;
  };
  const inside = async context => (await (await context.get('/admin/cms')).text()).includes('name="pt-csrf"');
  const accounts = '/admin/cms?section=users';
  const save = async (context, values) => {
    const csrf = (await (await context.get(accounts)).text()).match(/name="pt-csrf" content="([^"]+)"/)[1];
    const response = await context.post(accounts, { form: { csrf, ...values }, headers: { 'X-Cms-Ajax': '1' } });
    assert.equal(response.status(), 200, await response.text());
    return (await response.json()).message;
  };
  const accountId = async (context, login) => {
    const html = await (await context.get(accounts)).text();
    return html.split('<article').find(part => part.includes(`<h3>${login}</h3>`))?.match(/name="id" value="(\d+)"/)[1];
  };
  const results = [];
  const check = async (name, test) => {
    try { await test(); results.push([name, null]); } catch (error) { results.push([name, error]); }
  };

  const admin = await signedIn(owner, ownerPassword);
  const second = `test-${run}@example.test`;
  const password = randomBytes(12).toString('hex');
  const changed = randomBytes(12).toString('hex');
  try {
    await save(admin, { action: 'user_add', login: second, password, password_confirmation: password });
    const id = await accountId(admin, second);

    for (const [name, login] of [['an existing account', second], ['an unknown account', `brak-${run}@example.test`]]) {
      await check('repeated wrong passwords have to wait: ' + name, async () => {
        const ip = address();
        for (let attempt = 1; attempt <= 5; attempt++) {
          // A new session each time: the limit must not depend on the cookie.
          const result = await signIn(await open(ip), attempt % 2 ? login : ' ' + login.toUpperCase(), 'zle-haslo-' + attempt);
          assert.equal(result.status, 200, 'Attempt ' + attempt);
          assert.match(result.text, /Nieprawidłowy login lub hasło/);
        }
        const blocked = await signIn(await open(ip), login, password);
        assert.equal(blocked.status, 429);
        assert.ok(blocked.wait > 0 && blocked.wait <= 30, 'Retry-After: ' + blocked.wait);
        assert.match(blocked.text, /Za dużo prób logowania/);
      });
    }
    await check('the wait does not lock the account out elsewhere', async () => {
      assert.ok(await inside(await signedIn(second, password)));
    });
    await check('many accounts tried from one address have to wait', async () => {
      const ip = address();
      const statuses = [];
      for (let attempt = 1; attempt <= 21; attempt++) {
        statuses.push((await signIn(await open(ip), `konto-${attempt}-${run}@example.test`, 'zle-haslo')).status);
      }
      assert.deepEqual(statuses, [...Array(20).fill(200), 429]);
    });
    await check('simultaneous attempts share the limit', async () => {
      const ip = address();
      const results = await Promise.all(Array.from({ length: 12 }, async () => signIn(await open(ip), `naraz-${run}@example.test`, 'zle-haslo')));
      assert.equal(results.filter(result => result.status === 200).length, 5);
    });
    await check('a correct password clears earlier mistakes', async () => {
      const ip = address();
      for (const round of [1, 2]) {
        for (let attempt = 1; attempt <= 4; attempt++) {
          assert.equal((await signIn(await open(ip), second, 'zle-haslo')).status, 200, `Round ${round}, attempt ${attempt}`);
        }
        assert.equal((await signIn(await open(ip), second, password)).status, 302);
      }
    });
    await check('a changed password ends the sessions of that account', async () => {
      const [phone, laptop] = [await signedIn(second, password), await signedIn(second, password)];
      assert.ok(await inside(phone) && await inside(laptop));
      await save(admin, { action: 'user_password', id, password: changed, password_confirmation: changed });
      assert.deepEqual([await inside(phone), await inside(laptop), await inside(admin)], [false, false, true]);
      const post = await phone.post(accounts, { form: { action: 'user_delete', id: '1' }, headers: { 'X-Cms-Ajax': '1' } });
      assert.equal(post.status(), 403);
    });
    await check('changing your own password keeps only the current session', async () => {
      const current = changed;
      const [here, elsewhere] = [await signedIn(second, current), await signedIn(second, current)];
      await save(here, { action: 'user_password', id, password, password_confirmation: password });
      assert.deepEqual([await inside(here), await inside(elsewhere)], [true, false]);
    });
    await check('a removed account loses access at once', async () => {
      await save(admin, { action: 'user_password', id, password, password_confirmation: password });
      const removed = await signedIn(second, password);
      await save(admin, { action: 'user_delete', id });
      assert.deepEqual([await inside(removed), await inside(admin)], [false, true]);
    });
  } finally {
    const id = await accountId(admin, second);
    if (id) await save(admin, { action: 'user_delete', id });
    await Promise.all(contexts.map(context => context.dispose()));
  }
  for (const [name, error] of results) console.log((error ? 'FAIL ' : 'ok   ') + name + (error ? '\n     ' + error.message.split('\n')[0] : ''));
  assert.ok(results.every(([, error]) => !error), 'Login checks failed');
}

checkLogin().catch(error => { console.error(error.message); process.exitCode = 1; });
