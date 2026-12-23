<?php
$retry = $this->error && ($_POST['action'] ?? '') === 'contact';
$data = $retry ? $_POST : $this->settings;
$value = fn($key) => $this->e($data[$key] ?? '');
?>
<form method="post" class="kubus-editor" id="contact-settings">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="contact">
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Dane kontaktowe</legend>
        <p class="pt-help">Zmiany pojawią się w zakładce Kontakt i w stopce. Pozostaw puste pole, aby ukryć daną informację.</p>
        <div class="pt-columns">
            <div>
                <label for="brand_name">Nazwa placówki</label>
                <input id="brand_name" name="brand_name" value="<?= $value('brand_name') ?>" maxlength="255" required>
                <label for="email">E-mail przedszkola</label>
                <input id="email" name="email" type="email" value="<?= $value('email') ?>" maxlength="254">
            </div>
            <div>
                <label for="phone">Telefon stacjonarny</label>
                <input id="phone" name="phone" type="tel" value="<?= $value('phone') ?>" maxlength="32">
                <label for="mobile_phone">Telefon komórkowy</label>
                <input id="mobile_phone" name="mobile_phone" type="tel" value="<?= $value('mobile_phone') ?>" maxlength="32">
            </div>
        </div>
        <label for="opening_hours">Godziny otwarcia</label>
        <textarea id="opening_hours" name="opening_hours" rows="3" maxlength="500" aria-describedby="hours-help"><?= $value('opening_hours') ?></textarea>
        <p id="hours-help" class="pt-help pt-help-tight">Wpisz dni i godziny. Każdy wiersz pojawi się osobno w Kontakcie i w stopce. Wyczyść pole, aby ukryć godziny.</p>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Ochrona przed botami</legend>
        <p class="pt-help">Zaznacz dane, które chcesz rozmyć. Odwiedzający odsłonią je po najechaniu, użyciu klawisza Tab lub dotknięciu.</p>
        <div class="pt-columns">
            <?php foreach (['protect_email' => 'Ukryj adresy e-mail', 'protect_phone' => 'Ukryj numery telefonów'] as $key => $label):
                $enabled = $retry ? isset($data[$key]) : ($data[$key] ?? ($key === 'protect_email' ? '1' : '0')) === '1';
            ?>
                <label class="kubus-check pt-contact-option">
                    <input type="checkbox" name="<?= $key ?>" value="1" <?= $enabled ? 'checked' : '' ?>>
                    <?= $label ?>
                </label>
            <?php endforeach ?>
        </div>
        <input type="hidden" name="contact_protection" value="1">
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Adres i dojazd</legend>
        <div class="pt-columns">
            <div>
                <label for="address">Adres przedszkola</label>
                <textarea id="address" name="address" rows="2" maxlength="500" aria-describedby="address-help"><?= $value('address') ?></textarea>
                <p class="pt-help pt-help-tight" id="address-help">W drugim wierszu wpisz kod pocztowy i miejscowość.</p>
            </div>
            <div>
                <label for="map_url">Link do mapy (opcjonalnie)</label>
                <input type="url" id="map_url" name="map_url" placeholder="https://" value="<?= $value('map_url') ?>" maxlength="2000" aria-describedby="map-help">
                <p class="pt-help pt-help-tight" id="map-help">Puste pole pozwala wyznaczać trasę na podstawie adresu przedszkola.</p>
            </div>
        </div>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Płatności</legend>
        <label for="bank_account">Numer konta przedszkola</label>
        <input id="bank_account" name="bank_account" value="<?= $value('bank_account') ?>" maxlength="50" aria-describedby="account-help">
        <p id="account-help" class="pt-help pt-help-tight">Wpisz 26 cyfr ze spacjami lub bez. Przed zapisem sprawdź numer rachunku.</p>
    </fieldset>
    <div class="pt-form-actions">
        <button class="pt-button pt-primary">Zapisz ustawienia</button>
        <a class="pt-button pt-ghost" href="/kontakt" target="_blank" rel="noopener" aria-label="Podgląd strony Kontakt">Podgląd <?= $this->icon('external-link') ?></a>
    </div>
</form>
