/* wow.js — V8: żywa scena hero (bez zależności).
   • Pszczoła wlatuje po wejściu Kubusia, potem krąży „ósemką” przy jego głowie.
   • Myszką: pszczoła leci za kursorem. Dotykiem: leci w miejsce stuknięcia.
   • Za pszczołą rysuje się kreskowany ślad jak w oryginalnej ilustracji (canvas).
   • Kliknięcie/stuknięcie w scenie: pętla + obłoczek pyłku.
   • Paralaksa warstw za kursorem i delikatne „zanurzanie” Kubusia w trawie przy przewijaniu.
   • Odsłanianie sekcji poniżej pierwszego ekranu.
   Przy prefers-reduced-motion nic się nie uruchamia. Pętla pauzuje poza ekranem i w tle. */
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  /* ---------- odsłanianie treści ---------- */
  const revealTargets = [
    ...document.querySelectorAll('.quick-card, .about, .news, .meal-card, .parents-head, .pcard, .parents-strip, .footer-grid > *')
  ];
  if ('IntersectionObserver' in window) {
    const vh = innerHeight;
    const groups = new Map();
    revealTargets.forEach(el => {
      if (el.getBoundingClientRect().top < vh * 0.92) return; // to, co widać od razu, zostaje widoczne
      const parent = el.parentElement;
      const i = groups.get(parent) || 0; groups.set(parent, i + 1);
      el.style.setProperty('--rv-d', (i * 0.08).toFixed(2) + 's');
      el.classList.add('rv');
    });
    const io = new IntersectionObserver(entries => entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -6% 0px', threshold: 0.1 });
    document.querySelectorAll('.rv').forEach(el => io.observe(el));
    addEventListener('beforeprint', () => document.querySelectorAll('.rv').forEach(el => el.classList.add('is-in')));
  }

  /* ---------- scena hero ---------- */
  const hero = document.querySelector('.sec--hero');
  const stage = hero && hero.querySelector('.stage--back');
  const bee = document.getElementById('ly-hero-bee');
  const bear = document.getElementById('ly-hero-bear');
  if (!hero || !stage || !bee || !bear) return;

  const fine = matchMedia('(pointer: fine)');
  const wide = matchMedia('(min-width: 52.0625rem)');
  const BEAR_RATIO = 408.81 / 393.59;

  const canvas = document.createElement('canvas');
  canvas.className = 'wow-trail';
  canvas.setAttribute('aria-hidden', 'true');
  stage.appendChild(canvas);
  const ctx = canvas.getContext('2d');

  let W = 0, H = 0, dpr = 1, beeW = 50, beeH = 50;
  let home = { x: 0, y: 0 }, base = { x: 0, y: 0 }, amp = { x: 60, y: 30 };

  const measure = () => {
    const s = stage.getBoundingClientRect();
    W = s.width; H = s.height;
    dpr = Math.min(devicePixelRatio || 1, 2);
    canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const prev = bee.style.transform; bee.style.transform = 'none';
    const b = bee.getBoundingClientRect();
    bee.style.transform = prev;
    beeW = b.width; beeH = b.height;
    base = { x: b.left - s.left + beeW / 2, y: b.top - s.top + beeH / 2 }; // środek pszczoły bez przesunięcia

    // obszar faktycznie narysowanego Kubusia (object-fit: contain, wyrównanie do prawego dołu)
    // pozycja z układu (offset*), nie z getBoundingClientRect — ten uwzględniałby animację wejścia i oddech
    const wr = bear.offsetParent ? bear.offsetParent.getBoundingClientRect() : s;
    const bx = wr.left - s.left + bear.offsetLeft, by = wr.top - s.top + bear.offsetTop;
    const bw = bear.offsetWidth, bh = bear.offsetHeight;
    const dw = Math.min(bw, bh * BEAR_RATIO), dh = dw / BEAR_RATIO;
    const left = bx + bw - dw, top = by + bh - dh;
    home = { x: left + dw * 0.06, y: top + dh * 0.16 };
    amp = { x: dw * 0.2, y: Math.max(dh * 0.09, beeH * 0.5) };
  };

  /* stan lotu */
  const p = { x: -80, y: 0 }, v = { x: 0, y: 0 };
  let facing = 1, flip = 1, tilt = 0;
  let pointer = null, pointerUntil = 0;
  let loopStart = -1, entered = false, startAt = 0;
  const trail = [];  // {x, y, d (dystans od startu), t}
  let dist = 0;
  const puffs = [];  // pyłek
  const TRAIL_LIFE = 1500;

  const clamp = (n, a, b) => Math.max(a, Math.min(b, n));

  const target = (now, t) => {
    if (pointer && now < pointerUntil) {
      return { x: clamp(pointer.x, beeW * 0.5, W - beeW * 0.5), y: clamp(pointer.y, beeH * 0.5, H - beeH * 0.6) };
    }
    // spokojna „ósemka” wokół głowy Kubusia + drobne myszkowanie
    return {
      x: home.x + Math.sin(t * 0.55) * amp.x + Math.sin(t * 1.7) * amp.x * 0.12,
      y: home.y + Math.sin(t * 1.1) * amp.y + Math.cos(t * 2.3) * amp.y * 0.15
    };
  };

  const drawTrail = now => {
    ctx.clearRect(0, 0, W, H);
    while (trail.length && now - trail[0].t > TRAIL_LIFE) trail.shift();
    ctx.lineCap = 'round';
    ctx.lineWidth = clamp(beeW / 28, 1.4, 2.2);
    ctx.strokeStyle = '#40392e';
    const dash = clamp(beeW / 7, 5, 8);
    ctx.setLineDash([dash, dash * 0.85]);
    for (let i = 1; i < trail.length; i++) {
      const a = trail[i - 1], b = trail[i];
      const life = 1 - (now - b.t) / TRAIL_LIFE;
      if (life <= 0) continue;
      ctx.globalAlpha = Math.pow(life, 1.4) * 0.8;
      ctx.lineDashOffset = -a.d;           // kreski „przyklejone” do drogi, nie pełzają
      ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
    }
    ctx.setLineDash([]);
    for (let i = puffs.length - 1; i >= 0; i--) {
      const q = puffs[i], k = (now - q.t) / 700;
      if (k >= 1) { puffs.splice(i, 1); continue; }
      const e = 1 - Math.pow(1 - k, 3);
      ctx.globalAlpha = 1 - k;
      ctx.fillStyle = q.c;
      ctx.beginPath();
      ctx.arc(q.x + Math.cos(q.a) * q.r * e, q.y + Math.sin(q.a) * q.r * e - 10 * k, q.s * (1 - k * 0.5), 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.globalAlpha = 1;
  };

  /* paralaksa */
  let px = 0, py = 0, tpx = 0, tpy = 0, sink = 0;

  let last = performance.now(), raf = 0, running = false;
  const frame = now => {
    raf = 0;
    const dt = Math.min((now - last) / 16.667, 3); last = now;
    const t = now / 1000;

    if (!entered && now >= startAt) entered = true;
    if (entered) {
      const g = target(now, t);
      const chasing = pointer && now < pointerUntil;
      const k = chasing ? 0.010 : 0.0045, damp = chasing ? 0.13 : 0.075;
      v.x += ((g.x - p.x) * k - v.x * damp) * dt;
      v.y += ((g.y - p.y) * k - v.y * damp) * dt;
      const sp = Math.hypot(v.x, v.y), max = chasing ? 14 : 7;
      if (sp > max) { v.x *= max / sp; v.y *= max / sp; }
      p.x += v.x * dt; p.y += v.y * dt;
    }

    // pętla po kliknięciu
    let lx = 0, ly = 0, spin = 0;
    if (loopStart >= 0) {
      const k = (now - loopStart) / 750;
      if (k >= 1) loopStart = -1;
      else {
        const ang = k * Math.PI * 2, r = beeW * 0.7;
        lx = Math.sin(ang) * r * facing; ly = (Math.cos(ang) - 1) * r;
        spin = -360 * k * facing;
      }
    }

    // bzyczenie: drobne drgania prostopadle do lotu
    const buzz = Math.sin(t * 13) * 1.6, bz = Math.cos(t * 9) * 1.2;
    const rx = p.x + lx + bz, ry = p.y + ly + buzz;

    if (Math.abs(v.x) > 0.35) facing = v.x > 0 ? 1 : -1;
    flip += (facing - flip) * 0.18 * dt;
    tilt += (clamp(Math.atan2(v.y, Math.abs(v.x) + 2) * 40, -28, 28) - tilt) * 0.12 * dt;

    bee.style.transform =
      `translate(${(rx - base.x).toFixed(1)}px, ${(ry - base.y).toFixed(1)}px) rotate(${(tilt * Math.sign(flip || 1) + spin).toFixed(1)}deg) scaleX(${flip.toFixed(3)})`;

    // ślad wychodzi z odwłoka
    const tail = { x: rx - facing * beeW * 0.36, y: ry + beeH * 0.22 };
    const prev = trail[trail.length - 1];
    if (entered && (!prev || Math.hypot(tail.x - prev.x, tail.y - prev.y) > 2.5)) {
      if (prev) dist += Math.hypot(tail.x - prev.x, tail.y - prev.y);
      trail.push({ x: tail.x, y: tail.y, d: dist, t: now });
    }
    drawTrail(now);

    // paralaksa
    if (wide.matches) {
      px += (tpx - px) * 0.06 * dt; py += (tpy - py) * 0.06 * dt;
      const r = hero.getBoundingClientRect();
      sink = clamp(-r.top, 0, r.height) * 0.12;
    } else { px = py = sink = 0; }
    hero.style.setProperty('--px', px.toFixed(3));
    hero.style.setProperty('--py', py.toFixed(3));
    hero.style.setProperty('--sink', sink.toFixed(1) + 'px');

    if (running) raf = requestAnimationFrame(frame);
  };

  const start = () => { if (running) return; running = true; last = performance.now(); raf = requestAnimationFrame(frame); };
  const stop = () => { running = false; if (raf) cancelAnimationFrame(raf); raf = 0; };

  /* wejścia */
  const local = e => { const s = stage.getBoundingClientRect(); return { x: e.clientX - s.left, y: e.clientY - s.top, inside: e.clientX >= s.left && e.clientX <= s.right && e.clientY >= s.top && e.clientY <= s.bottom }; };

  hero.addEventListener('pointermove', e => {
    if (e.pointerType === 'mouse' || e.pointerType === 'pen') {
      const q = local(e);
      if (q.inside) { pointer = q; pointerUntil = performance.now() + 2200; }
      const r = hero.getBoundingClientRect();
      tpx = clamp(((e.clientX - r.left) / r.width - 0.5) * 2, -1, 1);
      tpy = clamp(((e.clientY - r.top) / r.height - 0.5) * 2, -1, 1);
    }
  }, { passive: true });
  hero.addEventListener('pointerleave', () => { pointerUntil = 0; tpx = tpy = 0; });
  hero.addEventListener('pointerdown', e => {
    if (e.target.closest('a, button')) return;
    const q = local(e);
    if (!q.inside || !entered) return;
    pointer = q; pointerUntil = performance.now() + (e.pointerType === 'touch' ? 2600 : 2200);
    loopStart = performance.now();
    const colors = ['#ffca20', '#ffdf73', '#ff8980', '#80c8e9', '#a4d465'];
    for (let i = 0; i < 10; i++) {
      puffs.push({ x: q.x, y: q.y, a: Math.random() * Math.PI * 2, r: 18 + Math.random() * 34, s: 2.5 + Math.random() * 3.5, c: colors[i % colors.length], t: performance.now() });
    }
  });

  /* start: pszczoła czeka poza sceną i wlatuje, gdy Kubuś się wychyli */
  measure();
  // wlot z nieba nad Kubusiem (nie przez nagłówek)
  p.x = home.x + amp.x * 1.4; p.y = -beeH * 1.5;
  v.x = -2.5; v.y = 3;
  startAt = performance.now() + 900;
  bee.style.transform = `translate(${(p.x - base.x).toFixed(1)}px, ${(p.y - base.y).toFixed(1)}px)`;
  hero.classList.add('wow-live');

  let resizeTimer = 0;
  addEventListener('resize', () => { clearTimeout(resizeTimer); resizeTimer = setTimeout(measure, 120); }, { passive: true });
  if ('ResizeObserver' in window) new ResizeObserver(() => measure()).observe(stage);

  let inView = true;
  const sync = () => (inView && !document.hidden ? start() : stop());
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(es => { inView = es[0].isIntersecting; sync(); }).observe(hero);
  }
  document.addEventListener('visibilitychange', sync);
  sync();
})();
