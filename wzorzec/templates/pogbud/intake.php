<?php
// Shared request composer for the home page and contact page.
$form = $this->contactForm;
$answers = $form->answers;
$selected = fn($key, $value) => ($key === 'topic' ? in_array($value, $answers['topic'], true) : $answers[$key] === $value) ? ' checked' : '';
// Placement: the home page uses the dark variant; the contact page passes $intakeVariant = 'light'.
$variant = ($intakeVariant ?? 'dark') === 'light' ? 'light' : 'dark';
$eyebrow = $intakeEyebrow ?? '02 / Zgłoszenie';
// Topics of a request, by its kind. Faults follow the scope named in the offer; every list ends with "Inne".
$topics = $form->topics;
$kinds = [
    'awaria' => ['Awaria lub pilna naprawa', 'siren'],
    'remont' => ['Remont lub wykończenie', 'paint-roller'],
    'biuro' => ['Biuro lub lokal firmy', 'building-2'],
];
$urgencies = ['pilne' => 'Jak najszybciej', 'dni' => 'W ciągu kilku dni', 'termin' => 'Termin do uzgodnienia'];
?>
<section id="zgloszenie" class="intake<?= $variant === 'light' ? ' intake--light' : '' ?>" aria-labelledby="intake-title"><div class="wrap">
<div class="intake__head" data-reveal><div class="eyebrow"><?= $this->e($eyebrow) ?></div><h2 id="intake-title">Wyślij zgłoszenie w minutę</h2><p>Opisz sprawę w trzech krokach i wyślij wiadomość bezpośrednio ze strony. Podgląd zgłoszenia pomoże sprawdzić szczegóły przed wysłaniem.</p></div>
<?php if ($form->notice): ?><div class="intake__success" role="status" tabindex="-1" data-intake-notice><span class="intake__success-icon"><?= $this->icon('circle-check') ?></span><div><div class="eyebrow">Zgłoszenie wysłane</div><h3>Twoja wiadomość jest już u nas</h3><p><?= $this->e($form->notice) ?></p><form method="get" action="<?= $this->e($this->path()) ?>#zgloszenie"><button class="btn" type="submit">Wyślij kolejne zgłoszenie <?= $this->icon('arrow-right') ?></button></form></div></div><?php else: ?>
<?php if ($form->errors): ?><div class="intake__errors" role="alert" tabindex="-1" data-intake-notice><h3>Sprawdź zgłoszenie</h3><ul><?php foreach ($form->errors as $key=>$error): ?><li><?php if (in_array($key, ['name','email','phone','place','other','note','captcha'], true)): ?><a href="#intake-<?= $key ?>"><?= $this->e($error) ?></a><?php else: ?><?= $this->e($error) ?><?php endif ?></li><?php endforeach ?></ul></div><?php endif ?>
<form class="intake__grid" data-intake method="post" action="<?= $this->e($this->path()) ?>#zgloszenie" novalidate data-initial-stage="<?= $form->errors ? (isset($form->errors['kind']) ? 1 : (array_intersect(array_keys($form->errors), ['topic','other','place','phone','name','email']) ? 2 : 3)) : 1 ?>">
<input type="hidden" name="contact_csrf" value="<?= $this->e($form->csrf) ?>">
<button type="submit" name="contact_action" value="send" hidden>Wyślij zgłoszenie</button>
<div class="intake__form">
<ol class="intake__stages" aria-label="Etapy zgłoszenia">
<li data-stage-indicator="1" aria-current="step"><span class="stage-no">1</span><span class="stage-name">Co się dzieje</span></li>
<li data-stage-indicator="2"><span class="stage-no">2</span><span class="stage-name">Zakres i kontakt</span></li>
<li data-stage-indicator="3"><span class="stage-no">3</span><span class="stage-name">Pilność i opis</span></li>
</ol>
<section class="intake__stage" data-stage="1" aria-labelledby="intake-stage-1">
<p class="intake__stage-label">Etap 1 z 3</p>
<fieldset class="intake__step"><legend id="intake-stage-1" tabindex="-1">Co się dzieje?</legend><div class="choice-row choice-row--kinds">
<?php foreach ($kinds as $key => [$label, $icon]): ?><label class="choice choice--kind"><input type="radio" name="kind" value="<?= $key ?>" data-label="<?= $this->e($label) ?>"<?= $selected('kind', $key) ?>><span><?= $this->icon($icon) ?><?= $this->e($label) ?></span></label><?php endforeach ?>
</div>
<p class="intake__alert" data-intake-alert hidden role="note"><?= $this->icon('triangle-alert') ?><span><strong>Zagrożenie życia, pożar albo zapach gazu?</strong> Najpierw zadzwoń pod 112 (pogotowie gazowe: 992). Przy przecieku zakręć zawór wody, jeśli możesz to zrobić bezpiecznie.</span></p>
</fieldset>
<p class="intake__error" data-stage-error hidden></p>
<div class="intake__nav"><button class="btn intake__next" type="button" hidden data-stage-next>Dalej <?= $this->icon('arrow-right') ?></button></div>
</section>
<section class="intake__stage" data-stage="2" aria-labelledby="intake-stage-2">
<p class="intake__stage-label">Etap 2 z 3</p>
<h3 class="intake__stage-title" id="intake-stage-2" tabindex="-1">Zakres i kontakt</h3>
<fieldset class="intake__step" data-intake-topics><legend>Czego dotyczy?</legend>
<?php foreach ($topics as $key => $labels): ?><div class="choice-row" data-topics="<?= $key ?>"><?php foreach ($labels as $label): ?><label class="choice"><input type="checkbox" name="topic[]" value="<?= $this->e($label) ?>"<?= $selected('topic', $label) ?>><span><?= $this->e($label) ?></span></label><?php endforeach ?><label class="choice choice--other"><input type="checkbox" name="topic[]" value="Inne"<?= $selected('topic', 'Inne') ?> data-topic-other aria-controls="intake-other-box" aria-expanded="false"><span><?= $this->icon('pen-line') ?>Inne</span></label></div><?php endforeach ?>
<div class="intake__other" id="intake-other-box" data-other-box><label for="intake-other">Czego dotyczy zgłoszenie?</label><input id="intake-other" name="other" type="text" maxlength="120" autocomplete="off" placeholder="np. pęknięty parapet, wymiana grzejnika" value="<?= $this->e($answers['other']) ?>"></div>
<p class="intake__hint" data-topics-hint>Najpierw wybierz rodzaj zgłoszenia.</p>
</fieldset>
<div class="intake__step intake__row">
<div class="field"><label for="intake-place">Gdzie?</label><input id="intake-place" name="place" list="intake-places" autocomplete="address-level2" maxlength="80" placeholder="np. Warszawa, Piaseczno" value="<?= $this->e($form->values['place']) ?>"><datalist id="intake-places"><?php foreach ($this->localities() as $place): ?><option value="<?= $this->e($place) ?>"></option><?php endforeach ?></datalist></div>
<div class="field"><label for="intake-phone">Telefon do kontaktu</label><input id="intake-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="24" placeholder="np. 600 000 000" value="<?= $this->e($form->values['phone']) ?>" aria-describedby="intake-phone-hint"><p class="intake__hint" id="intake-phone-hint" data-phone-hint>Oddzwonimy, żeby dopytać o szczegóły.</p></div>
</div>
<div class="intake__step intake__row"><div class="field"><label for="intake-name">Imię *</label><input id="intake-name" name="name" type="text" autocomplete="given-name" maxlength="100" required value="<?= $this->e($form->values['name']) ?>"></div><div class="field"><label for="intake-email">E-mail *</label><input id="intake-email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= $this->e($form->values['email']) ?>"></div></div>
<p class="intake__error" data-stage-error hidden></p>
<div class="intake__nav"><button class="btn intake__back" type="button" hidden data-stage-back>Wstecz</button><button class="btn intake__next" type="button" hidden data-stage-next>Dalej <?= $this->icon('arrow-right') ?></button></div>
</section>
<section class="intake__stage" data-stage="3" aria-labelledby="intake-stage-3">
<p class="intake__stage-label">Etap 3 z 3</p>
<h3 class="intake__stage-title" id="intake-stage-3" tabindex="-1">Pilność i opis</h3>
<fieldset class="intake__step field"><legend>Jak pilne?</legend><div class="choice-row"><?php foreach ($urgencies as $key => $label): ?><label class="choice"><input type="radio" name="urgency" value="<?= $key ?>" data-label="<?= $this->e($label) ?>"<?= $selected('urgency', $key) ?>><span><?= $this->e($label) ?></span></label><?php endforeach ?></div></fieldset>
<div class="intake__step field"><label for="intake-note">Opis <small>(opcjonalnie)</small></label><textarea id="intake-note" name="note" rows="4" maxlength="800" aria-describedby="intake-note-hint"><?= $this->e($answers['note']) ?></textarea><p class="intake__hint" id="intake-note-hint" data-note-hint>Co się stało lub co planujesz, metraż, stan miejsca, oczekiwany termin.</p></div>
<div class="intake__step field intake__captcha"><label for="intake-captcha">Przepisz czarne znaki z obrazka *</label><p class="intake__hint" id="intake-captcha-hint">Wpisz 4 czarne znaki, pomijając czerwone. Kod jest ważny przez 5 minut.</p><div class="intake__captcha-row"><img src="<?= $this->e($this->path()) ?>?contact_captcha=1&amp;v=<?= $this->e(bin2hex(random_bytes(6))) ?>" alt="Obrazek z kodem do przepisania" width="110" height="30" data-contact-captcha><button class="btn" type="submit" name="contact_action" value="refresh" formnovalidate data-contact-refresh>Nowy obrazek</button></div><input id="intake-captcha" name="captcha" maxlength="4" required autocomplete="off" autocapitalize="off" spellcheck="false" aria-describedby="intake-captcha-hint"></div>
<p class="intake__hint">Dane wykorzystamy do odpowiedzi na Twoje zgłoszenie. Zdjęcia możesz dosłać na adres e-mail podany w Kontakcie.</p>
<p class="intake__error" data-stage-error hidden></p>
<div class="intake__nav"><button class="btn intake__back" type="button" hidden data-stage-back>Wstecz</button><button class="btn urgent intake__send" type="submit" name="contact_action" value="send" data-intake-send><?= $this->icon('mail') ?><span data-send-label data-sending-label="Wysyłanie zgłoszenia...">Wyślij zgłoszenie</span></button></div>
<p class="form-send-status" data-send-status role="status" aria-live="polite" aria-atomic="true" hidden><span class="form-send-spinner" aria-hidden="true"></span><span>Wysyłanie zgłoszenia. Poczekaj chwilę.</span></p>
</section>
</div>
<aside class="ticket" aria-labelledby="ticket-title">
<div class="ticket__head"><span id="ticket-title">Twoje zgłoszenie</span><span class="ticket__progress" data-intake-progress role="status" aria-live="polite">0 z 5 informacji</span></div>
<div class="ticket__bar" aria-hidden="true"><span data-intake-bar></span></div>
<dl class="ticket__rows">
<div data-row="kind"><dt>Rodzaj</dt><dd data-empty="do wyboru">do wyboru</dd></div>
<div data-row="topic"><dt>Zakres</dt><dd data-empty="do wyboru">do wyboru</dd></div>
<div data-row="place"><dt>Miejscowość</dt><dd data-empty="do wpisania">do wpisania</dd></div>
<div data-row="phone"><dt>Telefon</dt><dd data-empty="do wpisania">do wpisania</dd></div>
<div data-row="urgency"><dt>Pilność</dt><dd data-empty="do wyboru">do wyboru</dd></div>
<div data-row="note"><dt>Opis</dt><dd data-empty="opcjonalny">opcjonalny</dd></div>
</dl>
<p class="ticket__note"><?= $this->icon('shield-check') ?><span>Sprawdź szczegóły, przepisz kod i wyślij zgłoszenie w ostatnim kroku. Termin i zakres prac potwierdzimy po kontakcie.</span></p>
</aside>
</form>
<?php endif ?>
</div></section>
