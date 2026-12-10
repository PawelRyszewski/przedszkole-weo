(() => {
  const nav = document.querySelector('#site-nav');
  const toggle = document.querySelector('.menu-toggle');
  if (!nav || !toggle) return;
  const header = nav.closest('.header');
  const page = nav.closest('.pb-site');
  const updateHeaderOffset = () => {
    page.style.setProperty('--pb-anchor-offset', `${Math.ceil(header.getBoundingClientRect().height) + 16}px`);
  };
  new ResizeObserver(updateHeaderOffset).observe(header);
  const mobile = matchMedia('(max-width:850px)');
  const expanded = (button, value) => { button.setAttribute('aria-expanded', String(value)); document.getElementById(button.getAttribute('aria-controls')).hidden = !value; updateHeaderOffset(); };
  const adapt = () => { nav.hidden = mobile.matches; toggle.setAttribute('aria-expanded', String(!mobile.matches)); updateHeaderOffset(); };
  adapt(); mobile.addEventListener('change', adapt);
  toggle.addEventListener('click', () => expanded(toggle, toggle.getAttribute('aria-expanded') !== 'true'));
  document.querySelectorAll('.submenu-toggle').forEach(button => {
    expanded(button, false);
    button.addEventListener('click', () => expanded(button, button.getAttribute('aria-expanded') !== 'true'));
    button.closest('li').addEventListener('keydown', event => {
      if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') { expanded(button, false); button.focus(); event.stopPropagation(); }
    });
  });
  nav.addEventListener('keydown', event => { if (event.key === 'Escape' && mobile.matches) { expanded(toggle, false); toggle.focus(); } });
  nav.addEventListener('click', event => {
    if (mobile.matches && event.target.closest('a[href]')) expanded(toggle, false);
  });
  document.addEventListener('click', event => { if (!nav.contains(event.target) && event.target !== toggle) document.querySelectorAll('.submenu-toggle').forEach(button => expanded(button, false)); });
})();

// "Na tej stronie": marks the section currently being read; the list works as plain links without it.
(() => {
  const links = Array.from(document.querySelectorAll('.page-toc a[href^="#"]'));
  if (!links.length || !('IntersectionObserver' in window)) return;
  const byId = new Map(links.map((link) => [decodeURIComponent(link.hash.slice(1)), link]));
  const headings = Array.from(byId.keys()).map((id) => document.getElementById(id)).filter(Boolean);
  const mark = (id) => links.forEach((link) => link.setAttribute('aria-current', String(link === byId.get(id))));
  const observer = new IntersectionObserver((entries) => {
    const visible = entries.filter((entry) => entry.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
    if (visible.length) mark(visible[0].target.id);
  }, { rootMargin: '-15% 0px -70% 0px' });
  headings.forEach((heading) => observer.observe(heading));
})();

// Reveal mailto links on pointer, keyboard or touch interaction, not on page load.
(() => {
  const reverse = value => Array.from(value).reverse().join('');
  const revealText = span => {
    span.textContent = reverse(span.textContent);
    span.removeAttribute('data-mailto-text');
  };
  const reveal = event => {
    const link = event.target.closest?.('a[data-mailto-reversed][href^="mailto:"]');
    if (link) {
      link.setAttribute('href', 'mailto:' + reverse(link.getAttribute('href').slice(7)));
      link.querySelectorAll('[data-mailto-text]').forEach(revealText);
      link.removeAttribute('data-mailto-reversed');
      return;
    }
    const span = event.target.closest?.('[data-mailto-text]');
    if (span) revealText(span);
  };
  ['pointerover', 'focusin', 'pointerdown', 'click', 'auxclick', 'contextmenu'].forEach(type => {
    document.addEventListener(type, reveal, true);
  });
})();