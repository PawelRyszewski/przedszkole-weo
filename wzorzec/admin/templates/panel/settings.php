<?php $value=fn($key)=>$this->e($_POST[$key] ?? $this->settings[$key] ?? ''); ?>
<form method="post" enctype="multipart/form-data" class="pt-editor pt-settings">
<?php $this->csrf(); ?><input type="hidden" name="action" value="settings">
<?php $this->groupStart('Nagłówek strony głównej','hero'); ?>
<?php foreach (['hero_location_pl'=>'Podpis nad nagłówkiem','hero_title_pl'=>'Nagłówek','hero_accent_pl'=>'Wyróżnienie nagłówka','hero_subtitle_pl'=>'Wprowadzenie'] as $key=>$label): ?><label for="<?= $key ?>"><?= $label ?></label><textarea id="<?= $key ?>" name="<?= $key ?>" rows="2"><?= $value($key) ?></textarea><?php endforeach ?>
<?php $this->groupEnd(); $this->groupStart('Zdjęcie główne','images'); $this->mediaField('hero_background',$_POST['hero_background'] ?? $this->settings['hero_background'] ?? '', 'Zdjęcie główne','image','Materiał ilustracyjny. Nie podpisuj go jako realizacji firmy.'); ?>
<label for="hero_image_alt">Opis zdjęcia (ALT)</label><input id="hero_image_alt" name="hero_image_alt" value="<?= $value('hero_image_alt') ?>">
<?php $this->groupEnd(); $this->groupStart('Kontakt','contact'); ?>
<p class="pt-help">Wpisz rzeczywiste dane firmy. Puste pola nie są wyświetlane na stronie.</p>
<?php foreach (['phone'=>'Telefon','email'=>'E-mail','address'=>'Adres','map_url'=>'Link do mapy (HTTPS)'] as $key=>$label): ?><label for="<?= $key ?>"><?= $label ?></label><input id="<?= $key ?>" name="<?= $key ?>" value="<?= $value($key) ?>"<?= $key==='email' ? ' type="email"' : '' ?>><?php endforeach ?>
<p class="pt-help">Na adres E-mail otrzymasz zgłoszenia z formularzy.</p>
<label for="contact_sender">Nadawca wiadomości</label><input id="contact_sender" name="contact_sender" type="email" maxlength="254" value="<?= $value('contact_sender') ?>" placeholder="formularz@twoja-domena.pl" aria-describedby="contact-sender-hint">
<p class="pt-help" id="contact-sender-hint">Wpisz adres w domenie obsługiwanej przez hosting. Jeśli pole jest puste, użyjemy adresu E-mail. Odpowiedź na zgłoszenie trafi na adres podany przez klienta.</p>
<?php $this->groupEnd(); $this->groupStart('SEO strony głównej','seo'); $home=$this->homeSeo['pl'] ?? []; ?>
<?php foreach (['seo_title_pl'=>['title_seo','Tytuł strony'],'seo_description_pl'=>['description','Opis w wyszukiwarce'],'seo_keywords_pl'=>['keywords','Słowa kluczowe (opcjonalnie)']] as $name=>[$column,$label]): ?><label for="<?= $name ?>"><?= $label ?></label><textarea id="<?= $name ?>" name="<?= $name ?>" rows="2"><?= $this->e($_POST[$name] ?? $home[$column] ?? '') ?></textarea><?php endforeach ?>
<input type="hidden" name="site_ready" value="0"><label class="pt-check"><input type="checkbox" name="site_ready" value="1"<?= ($this->settings['site_ready'] ?? '0') === '1' ? ' checked' : '' ?>> Treści i dane kontaktowe zatwierdzone. Zezwól wyszukiwarkom na indeksację.</label>
<p class="pt-help">Przed włączeniem sprawdź ofertę, treści źródłowe, zdjęcia, obszar działania i kontakt. Sekcje Cennik, Zasięg i Jak przygotować się do prac edytujesz w Podstronach (adresy sekcja-*).</p>
<?php $this->groupEnd(); ?>
<div class="pt-savebar"><button class="pt-button pt-primary">Zapisz zmiany</button></div>
</form>
