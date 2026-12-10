<?php
/* Smarty version 3.1.30, created on 2026-11-14 16:37:52
  from "/home/klient.dhosting.pl/mekrosltd/pogotowie-budowlane.pl/public_html/admin/templates/przypomnij-haslo.tpl" */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.30',
  'unifunc' => 'content_6af880508989e7_53597474',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd99d9db9c07507cbe23c0fb8180e2797e5eb2f9c' => 
    array (
      0 => '/home/klient.dhosting.pl/mekrosltd/pogotowie-budowlane.pl/public_html/admin/templates/przypomnij-haslo.tpl',
      1 => 1794333870,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af880508989e7_53597474 (Smarty_Internal_Template $_smarty_tpl) {
?>
<main id="main" class="pt-auth">
 <section class="pt-auth-card">
  <h1>Odzyskaj dostęp</h1>
  <?php if ($_smarty_tpl->tpl_vars['recovery_error']->value) {?><p class="pt-alert pt-alert-error" role="alert"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['recovery_error']->value, ENT_QUOTES, 'UTF-8', true);?>
</p><?php }?>
  <?php if ($_smarty_tpl->tpl_vars['recovery_notice']->value) {?><p class="pt-alert pt-alert-success" role="status"><?php echo htmlspecialchars($_smarty_tpl->tpl_vars['recovery_notice']->value, ENT_QUOTES, 'UTF-8', true);?>
</p><?php }?>
  <?php if (!$_smarty_tpl->tpl_vars['recovery_available']->value) {?>
   <p class="pt-lead">Automatyczne odzyskiwanie dostępu jest obecnie niedostępne. Poproś osobę z dostępem do panelu o ustawienie nowego hasła w sekcji „Konta”.</p>
  <?php } else { ?>
   <p class="pt-lead">Podaj adres e-mail swojego konta. Wyślemy link do ustawienia nowego hasła, ważny przez 20 minut.</p>
   <form method="post" class="pt-auth-form">
    <label for="recovery-login">Adres e-mail konta</label>
    <input type="email" id="recovery-login" name="login" autocomplete="username" maxlength="255" required>
    <button class="pt-button pt-primary pt-block" type="submit" name="new_password">Wyślij link</button>
   </form>
  <?php }?>
  <p class="pt-auth-foot"><a href="/admin">← Wróć do logowania</a></p>
 </section>
</main>
</body>
</html>
<?php }
}
