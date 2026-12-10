// Home page behaviour: scroll reveals, counters and the phone action bar (the request builder is in intake.js).
// Everything here enhances markup that already works without scripts.
(() => {
  const page = document.querySelector('.pb-site');
  if (!page) return;
  const root = document.documentElement;
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // --- Scroll reveals --------------------------------------------------------------------
  const revealed = Array.from(page.querySelectorAll('[data-reveal]'));
  if (revealed.length && !calm && 'IntersectionObserver' in window) {
    root.classList.add('reveal-ready');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const item = entry.target;
        observer.unobserve(item);
        item.classList.add('is-visible');
        // Afterwards the element returns to its normal styles, so hover effects are not delayed.
        setTimeout(() => { item.classList.replace('is-visible', 'is-revealed'); item.removeAttribute('data-reveal'); }, 2200);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealed.forEach((item) => observer.observe(item));
  }

  // --- Counters ----------------------------------------------------------------------------
  const counters = Array.from(page.querySelectorAll('[data-count]'));
  if (counters.length && !calm && 'IntersectionObserver' in window) {
    const run = (node) => {
      const target = Number(node.dataset.count);
      if (!Number.isFinite(target) || target < 2) return;
      const started = performance.now();
      const duration = 1100;
      const tick = (now) => {
        const t = Math.min(1, (now - started) / duration);
        node.textContent = String(Math.round(target * (1 - Math.pow(1 - t, 3))));
        if (t < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => { if (entry.isIntersecting) { observer.unobserve(entry.target); run(entry.target); } });
    }, { threshold: 0.6 });
    counters.forEach((node) => observer.observe(node));
  }

  // --- Phone action bar ----------------------------------------------------------------------
  const quickbar = page.querySelector('[data-quickbar]');
  if (quickbar && 'IntersectionObserver' in window) {
    quickbar.hidden = false;
    page.classList.add('has-quickbar');
    // Hidden while the hero, the builder or the closing contact block already offer the same action.
    const zones = [page.querySelector('.hero'), page.querySelector('.intake'), page.querySelector('.contact')].filter(Boolean);
    const inView = new Set();
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => { entry.isIntersecting ? inView.add(entry.target) : inView.delete(entry.target); });
      const visible = inView.size === 0;
      quickbar.classList.toggle('is-visible', visible);
      quickbar.inert = !visible;
    }, { threshold: 0.05 });
    zones.forEach((zone) => observer.observe(zone));
  }

  // --- Hero depth on pointer devices -----------------------------------------------------------
  const stage = page.querySelector('.visual-stage');
  if (stage && !calm && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const hero = stage.closest('.hero');
    hero.addEventListener('pointermove', (event) => {
      const box = hero.getBoundingClientRect();
      stage.style.setProperty('--px', ((event.clientX - box.left) / box.width - 0.5).toFixed(3));
      stage.style.setProperty('--py', ((event.clientY - box.top) / box.height - 0.5).toFixed(3));
    });
  }
})();
