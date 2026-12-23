<?php $me = (string) ($_SESSION['login'] ?? ''); $total = count($this->records); ?>
<section class="pt-panel" aria-labelledby="accounts-title">
 <div class="pt-panel-heading"><h2 id="accounts-title">Konta z dostępem <span class="pt-count"><?= $total ?></span></h2></div>
 <p class="pt-help">Każda osoba powinna mieć własne konto. Usunięcie konta od razu odbiera dostęp do panelu, a zmiana hasła kończy pozostałe sesje tego konta.</p>
 <?php if (!CmsThrottle::available()): ?><p class="pt-alert pt-alert-error" role="alert">Limit prób logowania jest wyłączony. Zaimportuj aktualizację bazy „20261223-proby-logowania.sql”.</p><?php endif ?>
 <?php foreach ($this->records as $row): $id = (int) $row['id']; $self = hash_equals((string) $row['login'], $me); ?>
  <article class="pt-account">
   <div class="pt-row-main">
    <h3><?= $this->e($row['login']) ?></h3>
    <p class="pt-row-tags">
     <?php if ($self): ?><span class="pt-badge pt-badge-live">To Ty</span><?php endif ?>
     <?php if (!filter_var($row['login'], FILTER_VALIDATE_EMAIL)): ?><span class="pt-badge pt-badge-draft">Bez odzyskiwania hasła</span><?php endif ?>
     <span class="pt-muted">Od <?= $this->e((new DateTimeImmutable((string) $row['created_at']))->format('d.m.Y')) ?></span>
    </p>
   </div>
   <details class="pt-account-tools">
    <summary class="pt-button pt-small pt-ghost">Zmień hasło</summary>
    <form method="post" class="pt-password-form">
     <?php $this->csrf() ?><input type="hidden" name="action" value="user_password"><input type="hidden" name="id" value="<?= $id ?>">
     <input type="text" name="login" value="<?= $this->e($row['login']) ?>" autocomplete="username" hidden>
     <label for="password-<?= $id ?>">Nowe hasło</label>
     <input type="password" id="password-<?= $id ?>" name="password" minlength="12" maxlength="64" autocomplete="new-password" required>
     <label for="confirm-<?= $id ?>">Powtórz hasło</label>
     <input type="password" id="confirm-<?= $id ?>" name="password_confirmation" minlength="12" maxlength="64" autocomplete="new-password" required>
     <button class="pt-button pt-small pt-primary">Zapisz nowe hasło</button>
    </form>
   </details>
   <?php if (!$self && $total > 1): ?>
    <form method="post" class="pt-inline" data-confirm="Usunąć konto <?= $this->e($row['login']) ?>? Ta osoba straci dostęp do panelu.">
     <?php $this->csrf() ?><input type="hidden" name="action" value="user_delete"><input type="hidden" name="id" value="<?= $id ?>">
     <button class="pt-link-danger">Usuń konto</button>
    </form>
   <?php endif ?>
  </article>
 <?php endforeach ?>
</section>

<form id="add" method="post" class="pt-panel">
 <?php $this->csrf() ?>
 <input type="hidden" name="action" value="user_add">
 <h2>Dodaj konto</h2>
 <div class="pt-columns pt-columns-3">
  <div><label for="new-login">Adres e-mail</label><input id="new-login" name="login" type="email" maxlength="255" autocomplete="off" required value="<?= $this->e(($this->record['action'] ?? '') === 'user_add' ? ($this->record['login'] ?? '') : '') ?>"></div>
  <div><label for="new-password">Hasło</label><input id="new-password" name="password" type="password" minlength="12" maxlength="64" autocomplete="new-password" required></div>
  <div><label for="new-confirm">Powtórz hasło</label><input id="new-confirm" name="password_confirmation" type="password" minlength="12" maxlength="64" autocomplete="new-password" required></div>
 </div>
 <p class="pt-help">Login to adres e-mail, na który przyjdzie link do odzyskania hasła. Hasło: od 12 do 64 znaków; przekaż je osobiście lub przez menedżer haseł.</p>
 <button class="pt-button pt-primary">Utwórz konto</button>
</form>
