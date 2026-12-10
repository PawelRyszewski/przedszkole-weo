// Structured request stages; delivery and validation are handled by PHP.
(() => {
  const page = document.querySelector('.pb-site');
  const form = page?.querySelector('[data-intake]');
  if (!form) { page?.querySelector('[data-intake-notice]')?.focus(); return; }
  page.querySelector('[data-intake-notice]')?.focus();

  const field = (name) => Array.from(form.querySelectorAll(`[name="${name === 'topic' ? 'topic[]' : name}"]`));
  const checked = (name) => field(name).filter((input) => input.checked);
  const rows = Object.fromEntries(Array.from(form.querySelectorAll('[data-row]')).map((row) => [row.dataset.row, row]));
  const progress = form.querySelector('[data-intake-progress]');
  const bar = form.querySelector('[data-intake-bar]');
  const alertBox = form.querySelector('[data-intake-alert]');
  const noteHint = form.querySelector('[data-note-hint]');
  const topicsHint = form.querySelector('[data-topics-hint]');
  const otherBox = form.querySelector('[data-other-box]');
  const otherInput = form.elements.other;
  const phoneInput = form.elements.phone;
  const phoneHint = form.querySelector('[data-phone-hint]');
  const phoneHintText = phoneHint?.textContent || '';
  const hints = {
    awaria: 'Co się stało i od kiedy, czy miejsce jest zabezpieczone, jak się tam dostać.',
    remont: 'Metraż, stan lokalu, oczekiwany efekt i orientacyjny termin.',
    biuro: 'Powierzchnia, godziny dostępu do lokalu i oczekiwany termin zakończenia.',
  };
  const required = ['kind', 'topic', 'place', 'phone', 'urgency'];
  const stages = Array.from(form.querySelectorAll('[data-stage]'));
  const indicators = Array.from(form.querySelectorAll('[data-stage-indicator]'));
  let urgencyTouched = Boolean(form.querySelector('[name=urgency]:checked'));
  let current = 1;
  let values = {};

  const clean = (value) => value.trim().replace(/\s+/g, ' ');
  // A number is accepted when it has 9-15 digits and only phone punctuation around them.
  const phoneValue = () => {
    const value = clean(phoneInput?.value || '');
    const digits = value.replace(/\D/g, '');
    return { value, valid: value === '' || (/^\+?[\d\s()-]+$/.test(value) && digits.length >= 9 && digits.length <= 15) };
  };

  const setRow = (name, value) => {
    const row = rows[name];
    if (!row) return;
    const cell = row.querySelector('dd');
    const text = value || cell.dataset.empty;
    if (cell.textContent === text) return;
    cell.textContent = text;
    row.toggleAttribute('data-filled', Boolean(value));
    if (value) {
      row.classList.remove('is-fresh');
      void row.offsetWidth;
      row.classList.add('is-fresh');
    }
  };

  const update = () => {
    const kind = checked('kind')[0];
    form.querySelectorAll('[data-topics]').forEach((group) => {
      const active = Boolean(kind) && group.dataset.topics === kind.value;
      group.hidden = !active;
      // Answers of another kind do not travel with the request.
      if (!active) group.querySelectorAll('input').forEach((input) => { input.checked = false; });
    });
    topicsHint.hidden = Boolean(kind);
    alertBox.hidden = kind?.value !== 'awaria';
    if (kind) noteHint.textContent = hints[kind.value];
    if (kind && !urgencyTouched) {
      field('urgency').forEach((input) => { input.checked = kind.value === 'awaria' && input.value === 'pilne'; });
    }

    // "Inne" reveals a short text field; its text replaces the word in the summary.
    const otherToggle = checked('topic').find((input) => input.hasAttribute('data-topic-other'));
    form.querySelectorAll('[data-topic-other]').forEach((input) => input.setAttribute('aria-expanded', String(input === otherToggle)));
    if (otherBox) otherBox.hidden = !otherToggle;
    const other = otherToggle ? clean(otherInput.value) : '';
    const topics = checked('topic').map((input) => (input === otherToggle ? (other ? `Inne: ${other}` : 'Inne') : input.value));

    const phone = phoneValue();
    phoneInput?.setAttribute('aria-invalid', String(!phone.valid));
    if (phoneHint) {
      phoneHint.textContent = phone.valid ? phoneHintText : 'Sprawdź numer: wpisz 9 cyfr albo numer z kierunkowym, np. +48 600 000 000.';
      phoneHint.classList.toggle('intake__hint--error', !phone.valid);
    }

    const urgency = checked('urgency')[0];
    const note = form.elements.note.value.trim();
    values = {
      kind: kind?.dataset.label || '',
      topic: topics.join(', '),
      place: clean(form.elements.place.value),
      phone: phone.valid ? phone.value : '',
      urgency: urgency?.dataset.label || '',
      note,
    };
    Object.entries(values).forEach(([name, value]) => setRow(name, name === 'note' && value.length > 120 ? `${value.slice(0, 117)}…` : value));

    const filled = required.filter((name) => values[name]).length;
    const label = filled === required.length ? 'Komplet informacji' : `${filled} z ${required.length} informacji`;
    if (progress.textContent !== label) progress.textContent = label;
    bar.style.width = `${(filled / required.length) * 100}%`;

  };

  // --- Three stages: what happens; scope, place and phone; urgency and description ---------
  const problems = (stage) => {
    const list = [];
    if (stage === 1 && !values.kind) list.push(['Wybierz, co się dzieje.', field('kind')[0]]);
    if (stage === 2) {
      const other = checked('topic').find((input) => input.hasAttribute('data-topic-other'));
      if (!checked('topic').length) list.push(['Zaznacz, czego dotyczy zgłoszenie.', form.querySelector('[data-topics]:not([hidden]) input')]);
      else if (other && !otherInput.value.trim()) list.push(['Wpisz, czego dotyczy zgłoszenie (pole „Inne”).', otherInput]);
      if (!values.place) list.push(['Wpisz miejscowość.', form.elements.place]);
      if (!values.phone) list.push(['Wpisz numer telefonu do kontaktu (9 cyfr albo z kierunkowym).', phoneInput]);
      if (!form.elements.name.value.trim()) list.push(['Podaj imię.', form.elements.name]);
      if (!form.elements.email.value.trim() || !form.elements.email.validity.valid) list.push(['Podaj poprawny adres e-mail.', form.elements.email]);
    }
    if (stage === 3) {
      if (!values.urgency) list.push(['Wybierz, jak pilne jest zgłoszenie.', field('urgency')[0]]);
      if (form.elements.captcha.value.trim().length !== 4) list.push(['Przepisz 4 czarne znaki z obrazka.', form.elements.captcha]);
    }
    return list;
  };
  const showProblems = (stage) => {
    const box = stages[stage - 1].querySelector('[data-stage-error]');
    const list = problems(stage);
    [form.elements.place, otherInput].forEach((input) => input.removeAttribute('aria-invalid'));
    list.forEach(([, target]) => { if (target && target.type !== 'radio' && target.type !== 'checkbox') target.setAttribute('aria-invalid', 'true'); });
    box.hidden = !list.length;
    box.textContent = list.map(([text]) => text).join(' ');
    if (list.length) list[0][1]?.focus();
    return !list.length;
  };
  const go = (stage, { focus = true } = {}) => {
    current = stage;
    stages.forEach((panel) => { panel.hidden = Number(panel.dataset.stage) !== stage; });
    indicators.forEach((item) => {
      const number = Number(item.dataset.stageIndicator);
      item.toggleAttribute('aria-current', number === stage);
      if (number === stage) item.setAttribute('aria-current', 'step');
      item.classList.toggle('is-done', number < stage);
    });
    if (!focus) return;
    const heading = stages[stage - 1].querySelector('[tabindex="-1"]');
    heading?.focus({ preventScroll: true });
    // Keep the start of the new stage in view, below the sticky header.
    const top = form.getBoundingClientRect().top;
    if (top < 0 || top > innerHeight * 0.6) form.scrollIntoView({ block: 'start', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
  };
  form.addEventListener('click', (event) => {
    if (event.target.closest('[data-stage-next]') && showProblems(current)) go(current + 1);
    if (event.target.closest('[data-stage-back]')) go(current - 1);
  });
  // Enter in a text field moves on instead of doing nothing.
  form.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || event.target.tagName === 'BUTTON' || event.target.tagName === 'A') return;
    event.preventDefault();
    if (current < 3) stages[current - 1].querySelector('[data-stage-next]')?.click();
    else form.requestSubmit(form.querySelector('[data-intake-send]'));
  });

  form.addEventListener('input', (event) => {
    if (event.target.name === 'urgency') urgencyTouched = true;
    update();
    const box = stages[current - 1].querySelector('[data-stage-error]');
    if (!box.hidden && !problems(current).length) { box.hidden = true; box.textContent = ''; }
  });
  form.addEventListener('change', (event) => {
    // Move straight to the new field once "Inne" is chosen.
    if (event.target.matches('[data-topic-other]') && event.target.checked) otherInput.focus();
  });
  form.addEventListener('submit', (event) => {
    if (event.submitter?.matches('[data-contact-refresh]')) {
      event.preventDefault();
      const image = form.querySelector('[data-contact-captcha]');
      const url = new URL(image.src); url.searchParams.set('v', String(Date.now()));
      image.src = url.href; form.elements.captcha.value = ''; form.elements.captcha.focus();
      return;
    }
    for (let stage = 1; stage <= 3; stage++) {
      if (problems(stage).length) { event.preventDefault(); go(stage); showProblems(stage); return; }
    }
  });
  // Links marked with data-intake-kind (hero cards, phone bar) open the builder with that kind chosen.
  page.addEventListener('click', (event) => {
    const link = event.target.closest?.('[data-intake-kind]');
    if (!link) return;
    const input = field('kind').find((item) => item.value === link.dataset.intakeKind);
    if (!input) return;
    input.checked = true;
    update();
    // The kind is chosen, so the visitor continues with the second stage.
    setTimeout(() => go(2), 0);
  });
  update();
  go(Number(form.dataset.initialStage) || 1, { focus: false });
  form.querySelectorAll('[data-stage-next], [data-stage-back]').forEach(button => { button.hidden = false; });
})();
