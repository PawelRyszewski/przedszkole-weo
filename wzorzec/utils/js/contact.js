// Shared delivery state. Loaded after the intake's stage validation.
// Both forms also submit and refresh their challenge without JavaScript.
(() => {
  const form = document.querySelector('[data-contact-form], [data-intake]');
  if (!form) return;
  const image = form.querySelector('[data-contact-captcha]');
  const input = form.querySelector('[name=captcha]');
  const status = form.querySelector('[data-send-status]');
  const label = form.querySelector('[data-send-label]');
  const send = label.closest('button');
  const idleLabel = label.textContent;
  const buttons = form.querySelectorAll('button');
  // Keep submit controls enabled so contact_action=send still reaches PHP.
  form.addEventListener('click', event => {
    if (form.dataset.sending) { event.preventDefault(); event.stopImmediatePropagation(); }
  }, true);
  form.addEventListener('submit', event => {
    if (event.defaultPrevented) return;
    if (form.dataset.sending) { event.preventDefault(); return; }
    if (event.submitter?.matches('[data-contact-refresh]')) {
      event.preventDefault();
      const url = new URL(image.src);
      url.searchParams.set('v', String(Date.now()));
      image.src = url.href;
      input.value = '';
      input.focus();
      return;
    }
    form.dataset.sending = '1';
    send.setAttribute('aria-busy', 'true');
    buttons.forEach(button => button.setAttribute('aria-disabled', 'true'));
    label.textContent = label.dataset.sendingLabel;
    status.hidden = false;
  });
  // A restored page must not keep its loader or blocked buttons.
  addEventListener('pageshow', () => {
    delete form.dataset.sending;
    send.removeAttribute('aria-busy');
    buttons.forEach(button => button.removeAttribute('aria-disabled'));
    label.textContent = idleLabel;
    status.hidden = true;
  });
  document.querySelector('[data-contact-notice]')?.focus();
})();
