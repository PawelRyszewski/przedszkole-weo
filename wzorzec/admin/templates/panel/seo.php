<?php
// Search settings shown first in every editor. $groups: one entry per language version.
$host = preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/iD', (string) ($_SERVER['HTTP_HOST'] ?? '')) ? strtolower($_SERVER['HTTP_HOST']) : 'localhost';
// Closed by default; opened after a save error in one of its fields.
$open = $this->error !== '' && (bool) preg_match('/\(title\)|meta description|Słowa kluczowe/u', $this->error);
$crumbs = fn($path) => $host . implode('', array_map(fn($part) => ' › ' . $part, array_filter(explode('/', (string) parse_url($path, PHP_URL_PATH)), 'strlen')));
?>
<?php $this->groupStart('Ustawienia SEO', 'seo', $open, 'Tytuł, opis i słowa kluczowe dla Google', 'pt-seo') ?>
 <p class="pt-help"><?= $this->e($help) ?></p>
 <div class="pt-seo-groups<?= count($groups) > 1 ? ' pt-seo-groups-2' : '' ?>">
  <?php foreach ($groups as $group): $lang = $group['lang']; [$titleName, $descriptionName, $keywordsName] = $group['fields']; [$titleValue, $descriptionValue, $keywordsValue] = $group['values']; ?>
   <div class="pt-seo-group">
    <?php if ($lang): ?><p class="pt-seo-lang"><span class="pt-lang"><?= strtoupper($lang) ?></span> <?= $lang === 'en' ? 'Wersja angielska' : 'Wersja polska' ?></p><?php endif ?>
    <div class="pt-snippet-wrap" aria-hidden="true">
     <p class="pt-snippet-label"><span class="pt-snippet-badge">Podgląd</span> Wynik w Google, zmieniasz go w polach poniżej.</p>
     <div class="pt-snippet" title="To tylko podgląd. Tekst zmienisz w polach poniżej.">
      <div class="pt-snippet-site">
       <img src="/utils/images/brand.svg" alt="" width="28" height="28">
       <span><strong>Pogotowie Budowlane</strong><span class="pt-snippet-url" data-snippet-url data-host="<?= $this->e($host) ?>" data-prefix="<?= $this->e($group['prefix'] ?? '') ?>"<?= isset($group['slugSource']) ? ' data-source="' . $this->e($group['slugSource']) . '"' : '' ?>><?= $this->e($crumbs($group['path'])) ?></span></span>
      </div>
      <span class="pt-snippet-title" data-snippet-title><?= $this->e($titleValue !== '' ? $titleValue : $group['defaults'][0]) ?></span>
      <span class="pt-snippet-text" data-snippet-text><?= $this->e($descriptionValue !== '' ? $descriptionValue : $group['defaults'][1]) ?></span>
     </div>
    </div>
    <?php $chip = $lang ? '<span class="pt-lang">' . strtoupper($lang) . '</span> ' : ''; $sr = $lang ? ' <span class="pt-sr">(' . ($lang === 'en' ? 'English' : 'Polski') . ')</span>' : ''; ?>
    <label for="<?= $titleName ?>"><?= $chip ?>Tytuł (title)<?= $sr ?></label>
    <input id="<?= $titleName ?>" name="<?= $titleName ?>" value="<?= $this->e($titleValue) ?>" maxlength="255" placeholder="<?= $this->e($group['defaults'][0]) ?>" data-seo="title" data-counter="60"<?= isset($group['titleSource']) ? ' data-default-source="' . $this->e($group['titleSource']) . '" data-default-suffix=" | Pogotowie Budowlane" data-follow aria-describedby="' . $titleName . '-help"' : '' ?><?= $lang === 'en' ? ' lang="en"' : '' ?>>
    <?php if (isset($group['titleSource'])): ?><p class="pt-help pt-help-tight" id="<?= $titleName ?>-help">Wypełnia się samo z <?= $this->e($group['titleName'] ?? 'tytułu strony') ?>. Gdy wpiszesz tu własny tekst, przestanie się zmieniać.</p><?php endif ?>
    <label for="<?= $descriptionName ?>"><?= $chip ?>Opis (meta description)<?= $sr ?></label>
    <textarea id="<?= $descriptionName ?>" name="<?= $descriptionName ?>" rows="3" maxlength="500" placeholder="<?= $this->e($group['defaults'][1]) ?>" data-seo="description" data-counter="160"<?= isset($group['descriptionSource']) ? ' data-default-source="' . $this->e($group['descriptionSource']) . '"' : '' ?><?= $lang === 'en' ? ' lang="en"' : '' ?>><?= $this->e($descriptionValue) ?></textarea>
    <label for="<?= $keywordsName ?>"><?= $chip ?>Słowa kluczowe (keywords)<?= $sr ?></label>
    <input id="<?= $keywordsName ?>" name="<?= $keywordsName ?>" value="<?= $this->e($keywordsValue) ?>" maxlength="500" placeholder="<?= $lang === 'en' ? 'e.g. bathroom renovation, Warsaw' : 'np. remont łazienki, Warszawa' ?>" data-seo="keywords" aria-describedby="<?= $keywordsName ?>-help"<?= $lang === 'en' ? ' lang="en"' : '' ?>>
    <p class="pt-help" id="<?= $keywordsName ?>-help">Oddziel słowa kluczowe przecinkami, np. <?= $lang === 'en' ? 'bathroom renovation, Warsaw' : 'remont łazienki, Warszawa' ?>.</p>
   </div>
  <?php endforeach ?>
 </div>
<?php $this->groupEnd() ?>
