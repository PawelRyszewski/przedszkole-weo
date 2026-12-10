/* layers.js — lekki silnik efektów warstw (bez zależności, ~2 KB po minifikacji)
   Atrybuty (opis: 06_EFEKTY.md):
     data-reveal="fade-up|fade-down|fade|left|right|zoom"  data-delay="0.2"
     data-stagger="fade-up" (na rodzicu: dzieci pojawiają się po kolei, krok data-step="0.08")
     data-depth="0.15"   paralaksa przy przewijaniu (ułamek przesunięcia; ujemna = w przeciwną stronę)
     data-mouse="20"     paralaksa za kursorem (maks. przesunięcie w jednostkach projektu)
   Szanuje prefers-reduced-motion. Opcjonalnie włącza Lenis, jeśli jest wczytany. */
(() => {
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(pointer: fine)').matches;
  const desktop = () => innerWidth >= 768;
  const probe = document.createElement('div');
  probe.style.cssText = 'position:absolute;visibility:hidden;height:0;width:var(--wrap-w)';
  document.body.appendChild(probe);
  const unit = () => probe.getBoundingClientRect().width / 1920;

  /* ---------- reveal ---------- */
  document.querySelectorAll('[data-stagger]').forEach(box => {
    const step = parseFloat(box.dataset.step || '0.08');
    [...box.children].forEach((el, i) => {
      if (!el.hasAttribute('data-reveal')) el.setAttribute('data-reveal', box.dataset.stagger || 'fade-up');
      if (!el.dataset.delay) el.dataset.delay = (i * step).toFixed(2);
    });
  });
  const revealEls = document.querySelectorAll('[data-reveal]');
  revealEls.forEach(el => {
    const d = parseFloat(el.dataset.delay || '0');
    if (d) el.style.setProperty('--delay', (d > 20 ? d / 1000 : d) + 's');
  });
  if (reduce || !('IntersectionObserver' in window)) {
    revealEls.forEach(el => el.classList.add('is-in'));
  } else {
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
    revealEls.forEach(el => io.observe(el));
  }

  if (reduce) return;

  /* ---------- Lenis (opcjonalnie, gdy biblioteka wczytana) ---------- */
  if (window.Lenis && root.dataset.smooth !== 'off') {
    window.lenis = new window.Lenis({ autoRaf: true, anchors: true });
  }

  /* ---------- paralaksa (scroll + kursor) ---------- */
  const depthEls = [...document.querySelectorAll('[data-depth]')].map(el => ({
    el, depth: parseFloat(el.dataset.depth) || 0, sec: el.closest('.sec') || el.parentElement
  }));
  const mouseEls = [...document.querySelectorAll('[data-mouse]')].map(el => ({
    el, amp: parseFloat(el.dataset.mouse) || 0
  }));
  if (!depthEls.length && !mouseEls.length) return;

  const visible = new Set();
  if ('IntersectionObserver' in window) {
    const vio = new IntersectionObserver(es => es.forEach(e => {
      e.isIntersecting ? visible.add(e.target) : visible.delete(e.target);
    }), { rootMargin: '20% 0px' });
    new Set(depthEls.map(d => d.sec)).forEach(s => vio.observe(s));
  }

  let mx = 0, my = 0, cx = 0, cy = 0, u = unit(), ticking = false;
  const frame = () => {
    ticking = false;
    const vh = innerHeight, on = desktop();
    for (const d of depthEls) {
      if (!on) { d.el.style.removeProperty('--py'); continue; }
      if (visible.size && !visible.has(d.sec)) continue;
      // pozycja spoczynkowa = jak w makiecie: sekcja na środku ekranu (albo góra strony dla pierwszej)
      const r = d.sec.getBoundingClientRect();
      const rest = Math.max(0, r.top + scrollY + r.height / 2 - vh / 2);
      d.el.style.setProperty('--py', (-(scrollY - rest) * d.depth).toFixed(1) + 'px');
    }
    cx += (mx - cx) * 0.08; cy += (my - cy) * 0.08;
    for (const m of mouseEls) {
      if (!on || !fine) { m.el.style.removeProperty('--mx'); m.el.style.removeProperty('--my'); continue; }
      m.el.style.setProperty('--mx', (cx * m.amp * u).toFixed(1) + 'px');
      m.el.style.setProperty('--my', (cy * m.amp * u).toFixed(1) + 'px');
    }
    if (mouseEls.length && (Math.abs(mx - cx) > 0.001 || Math.abs(my - cy) > 0.001)) request();
  };
  const request = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };

  addEventListener('scroll', request, { passive: true });
  addEventListener('resize', () => { u = unit(); request(); });
  if (fine && mouseEls.length) {
    addEventListener('pointermove', e => {
      mx = (e.clientX / innerWidth - 0.5) * -2;
      my = (e.clientY / innerHeight - 0.5) * -2;
      request();
    }, { passive: true });
  }
  depthEls.forEach(d => (d.el.style.willChange = 'translate'));
  request();
})();
