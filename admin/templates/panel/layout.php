<?php
[$pageTitle, $pageLead] = self::SECTIONS[$this->section];
$sectionUrl = fn($key) => '/admin/cms' . ($key === 'dashboard' ? '' : '?section=' . $key);
$primaryActions = [
    'dashboard' => ['/', 'Otwórz stronę ↗', true],
    'pages' => [$this->pageListQuery(['new' => 1]) . '#editor', 'Dodaj podstronę', false],
    'menu' => ['#add', 'Dodaj pozycję', false],
    'users' => ['#add', 'Dodaj konto', false],
];
$staffEditor = $this->section === 'staff' && $this->editing && $this->staffPage && $this->editorAvailable && !isset($_GET['remove']);
if ($this->section === 'staff' && !$this->editing && $this->staffPage) {
    $primaryActions['staff'] = [$sectionUrl('staff') . '&new=1', 'Dodaj pracownika', false];
} elseif ($staffEditor && !empty($this->record['is_published']) && $this->staffPage['is_published']) {
    $primaryActions['staff'] = [$this->pageLink($this->record), 'Zobacz na stronie', true];
}
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="pt-csrf" content="<?= $this->e($_SESSION['cms_csrf']) ?>">
<title><?= $this->e($pageTitle) ?> - Panel Kubuś Puchatek</title>
<link rel="icon" href="/utils/images/favicon.svg" type="image/svg+xml">
<script>document.documentElement.classList.add("js")</script>
<link rel="stylesheet" href="/admin/utils/panel.css?v=<?= self::VERSION ?>">
<?php if ($this->section === 'settings'): ?><link rel="stylesheet" href="/utils/css/notice-date.css?v=1"><?php endif ?>
<?php if (in_array($this->section, ['media', 'galleries'], true)): ?><link rel="stylesheet" href="/admin/utils/library.css?v=<?= self::VERSION ?>"><?php endif ?>
<?php if ($this->section === 'meals'): ?>
<link rel="stylesheet" href="/utils/css/meal-week.css?v=1">
<link rel="stylesheet" href="/admin/utils/meal-export.css?v=1">
<?php endif ?>
<?php if (isset(KubusResources::SCHEDULES[$this->section])): ?><link rel="stylesheet" href="/utils/css/parent-resources.css?v=5"><?php endif ?>
<?php if (($this->section === 'menu' && !$this->editing) || ($this->section === 'staff' && count($this->records) > 1) || in_array($this->section, ['settings', 'daily-routine'], true)): ?><script src="/admin/utils/vendor/sortable/Sortable.min.js?v=1.15.6" defer></script>
<?php endif ?>
<script src="/admin/utils/panel.js?v=<?= self::VERSION ?>" defer></script>
<?php if ($staffEditor || in_array($this->section, ['pages', 'settings', 'activity-plan'], true)): ?>
<script src="/admin/utils/tinymice/tinymce.min.js"></script>
<script src="/admin/utils/tinymice/pl.js"></script>
<?php endif ?>
</head>
<body>
<a class="pt-skip" href="#pt-main">Przejdź do treści</a>
<div class="pt-shell cms-admin">
 <aside class="pt-sidebar">
  <div class="pt-sidebar-top">
   <a class="pt-brand" href="/admin/cms"><img src="/utils/images/favicon.svg" alt="" width="40" height="37"><span><strong>KUBUŚ PUCHATEK</strong><small>Panel strony</small></span></a>
   <button class="pt-nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="pt-nav">Menu</button>
  </div>
  <div class="pt-sidebar-body" id="pt-nav">
   <nav class="pt-nav" aria-label="Sekcje panelu">
    <?php foreach (self::SECTIONS as $key => [$label]): ?>
     <a href="<?= $sectionUrl($key) ?>"<?= $this->section === $key ? ' aria-current="page"' : '' ?>><?= $this->e($label) ?></a>
    <?php endforeach ?>
   </nav>
   <div class="pt-sidebar-foot">
    <a class="pt-site-link" href="/" target="_blank" rel="noopener">Otwórz stronę <span aria-hidden="true">↗</span></a>
    <p class="pt-user">Zalogowano jako<br><strong><?= $this->e($_SESSION['login'] ?? '') ?></strong></p>
    <form method="post" action="/admin/cms"><button class="pt-button pt-ghost pt-block" name="logout" value="1">Wyloguj się</button></form>
   </div>
  </div>
 </aside>
 <main class="pt-main" id="pt-main" tabindex="-1">
  <header class="pt-page-head">
   <div>
    <p class="pt-eyebrow">Panel strony</p>
    <h1><?= $this->e($pageTitle) ?></h1>
    <p class="pt-lead"><?= $this->e($pageLead) ?></p>
   </div>
   <?php if (isset($primaryActions[$this->section])): [$href, $label, $external] = $primaryActions[$this->section]; ?>
    <a class="pt-button <?= $external ? 'pt-ghost' : 'pt-primary' ?>" href="<?= $this->e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>><?= $this->e($label) ?></a>
   <?php endif ?>
  </header>
  <?php if ($this->flash): ?><div class="pt-alert pt-alert-success" role="status"><?= $this->e($this->flash) ?></div><?php endif ?>
  <?php if ($this->error): ?><div class="pt-alert pt-alert-error" role="alert"><?= $this->e($this->error) ?></div><?php endif ?>
  <?php require __DIR__ . '/' . (isset(KubusResources::SCHEDULES[$this->section]) ? 'schedule' : $this->section) . '.php'; ?>
 </main>
 <?php if (($staffEditor || in_array($this->section, ['pages', 'meals'], true) || ($this->section === 'galleries' && $this->record)) && CmsMedia::galleryId(CmsContent::db())) { require __DIR__ . '/media-picker.php'; } ?>
</div>
</body>
</html>
