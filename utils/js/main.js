/* Progressive enhancement: anchor fallbacks and native details work without JS. */
(() => {
  const root = document.documentElement;
  document.querySelectorAll('a[data-email], a[data-phone]').forEach(link => {
    const phone = link.hasAttribute('data-phone');
    const attr = phone ? 'data-phone' : 'data-email';
    const mask = link.querySelector(phone ? '.phone-mask' : '.email-mask');
    const reverse = text => [...text].reverse().join('');
    const reveal = () => {
      if (!link.hasAttribute(attr)) return;
      const value = reverse(mask.textContent);
      mask.replaceWith(value);
      if (phone) {
        link.href = 'tel:' + reverse(link.dataset.phone);
      } else {
        const query = link.dataset.emailQuery;
        link.href = 'mailto:' + value.replace(/[%?#]/g, encodeURIComponent)
          + (query ? '?' + decodeURIComponent(reverse(query)) : '');
        delete link.dataset.emailQuery;
      }
      for (const name of [attr, 'tabindex', 'role', 'aria-label']) link.removeAttribute(name);
    };
    link.addEventListener('pointerenter', event => {
      if (event.pointerType !== 'touch') reveal();
    });
    link.addEventListener('focus', () => {
      if (link.matches(':focus-visible')) reveal();
    });
    // On touch, the first tap reveals the contact. A second tap follows the link.
    link.addEventListener('click', event => {
      if (!link.hasAttribute(attr)) return;
      event.preventDefault();
      reveal();
    });
    link.addEventListener('keydown', event => {
      if (link.hasAttribute(attr) && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        reveal();
      }
    });
  });
  const header = document.getElementById('site-header');
  const nav = document.getElementById('nav');
  if (header && 'ResizeObserver' in window) {
    new ResizeObserver(() => {
      root.style.setProperty('--site-header-height', `${header.offsetHeight}px`);
    }).observe(header);
  }
  if (header) {
    const updateHeaderShadow = () => header.classList.toggle('is-scrolled', window.scrollY > 0);
    window.addEventListener('scroll', updateHeaderShadow, {passive: true});
    window.addEventListener('pageshow', updateHeaderShadow);
    updateHeaderShadow();
  }
  const toggle = document.querySelector('.nav-toggle');
  const menus = [...document.querySelectorAll('.nav-details')];
  const compact = matchMedia('(max-width: 72rem)');
  const visible = el => !!el && el.getClientRects().length > 0;
  const closeMenu = () => {
    toggle.setAttribute('aria-expanded','false');
    nav.classList.remove('is-open');
    menus.forEach(menu => { menu.open = false; });
  };
  toggle.addEventListener('click', () => {
    if (toggle.getAttribute('aria-expanded') === 'true') closeMenu();
    else { toggle.setAttribute('aria-expanded','true'); nav.classList.add('is-open'); }
  });
  menus.forEach(menu => menu.addEventListener('toggle', () => {
    if (menu.open) menus.filter(other => other !== menu).forEach(other => { other.open = false; });
  }));
  compact.addEventListener('change', () => {
    const hadFocus = nav.contains(document.activeElement);
    closeMenu();
    if (compact.matches && hadFocus) toggle.focus();
  });
  document.addEventListener('click', e => {
    if (!e.target.closest('.header-inner')) closeMenu();
  });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape' || document.querySelector('dialog[open]')) return;
    const active = menus.find(menu => menu.open);
    if (active) { active.open = false; active.querySelector('summary').focus(); }
    else if (toggle.getAttribute('aria-expanded') === 'true') { closeMenu(); toggle.focus(); }
  });
  document.querySelectorAll('[data-dialog]').forEach(trigger => {
    const dialog = document.getElementById(trigger.dataset.dialog);
    if (!dialog || typeof dialog.showModal !== 'function') return;
    trigger.setAttribute('aria-haspopup','dialog');
    trigger.addEventListener('click', e => {
      e.preventDefault();
      const summary = trigger.closest('.nav-details')?.querySelector('summary');
      closeMenu();
      dialog.returnTarget = visible(trigger) ? trigger : visible(summary) ? summary : toggle;
      if (!dialog.open) dialog.showModal();
    });
  });
  nav.addEventListener('click', e => {
    const link = e.target.closest('a');
    if (!link || link.hasAttribute('data-dialog')) return;
    closeMenu();
    const dest = document.getElementById(link.hash.slice(1));
    if (dest) {
      if (!dest.hasAttribute('tabindex')) dest.setAttribute('tabindex','-1');
      dest.focus({preventScroll:true});
    }
  });
  document.querySelectorAll('dialog').forEach(dialog => {
    dialog.addEventListener('close', () => {
      if (visible(dialog.returnTarget)) dialog.returnTarget.focus({preventScroll:true});
    });
    dialog.addEventListener('click', e => {
      if (e.target !== dialog) return;
      const r = dialog.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close();
    });
  });
  root.classList.add('js');
})();
