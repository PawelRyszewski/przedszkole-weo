// Only run against a disposable local installation. The test only reads public pages.
// It checks that the public site and the admin panel send the shared hardening headers,
// and that the public site adds a content security policy with a per-request script nonce.
const assert = require('node:assert/strict');
const { request } = require('playwright');

const base = new URL(process.env.BASE_URL || 'http://127.0.0.1:3000');
assert.ok(['127.0.0.1', 'localhost', '[::1]'].includes(base.hostname));

const shared = {
  'x-content-type-options': 'nosniff',
  'x-frame-options': 'SAMEORIGIN',
  'referrer-policy': 'strict-origin-when-cross-origin',
  'cross-origin-opener-policy': 'same-origin',
};

async function run() {
  const context = await request.newContext({ baseURL: base.origin });

  const home = await context.get('/');
  const h = home.headers();
  for (const [name, value] of Object.entries(shared)) {
    assert.equal(h[name], value, 'public ' + name);
  }
  assert.match(h['permissions-policy'] || '', /camera=\(\)/, 'public permissions-policy');

  const csp = h['content-security-policy'] || '';
  assert.match(csp, /default-src 'self'/, 'public CSP default-src');
  assert.match(csp, /object-src 'none'/, 'public CSP object-src');
  assert.match(csp, /frame-ancestors 'self'/, 'public CSP frame-ancestors');
  assert.match(csp, /frame-src [^;]*youtube-nocookie\.com/, 'public CSP allows the YouTube embed');
  assert.doesNotMatch(csp, /script-src[^;]*'unsafe-inline'/, 'public CSP keeps scripts off unsafe-inline');

  const nonce = csp.match(/script-src[^;]*'nonce-([^']+)'/);
  assert.ok(nonce, 'public CSP carries a script nonce');
  const html = await home.text();
  assert.ok(html.includes('nonce="' + nonce[1] + '"'), 'the inline script uses that nonce');

  // A second request gets a fresh nonce, so the value is not reused across responses.
  const second = (await (await context.get('/')).headers())['content-security-policy']
    .match(/'nonce-([^']+)'/)[1];
  assert.notEqual(second, nonce[1], 'the nonce changes per request');

  const panel = (await context.get('/admin/')).headers();
  for (const [name, value] of Object.entries(shared)) {
    assert.equal(panel[name], value, 'panel ' + name);
  }
  // The rich text editor needs no CSP, so the panel does not send one.
  assert.equal(panel['content-security-policy'], undefined, 'panel sends no CSP');

  await context.dispose();
  console.log('ok  security headers on the public site and the panel');
}

run().catch(error => { console.error(error); process.exit(1); });
