<?php
/* Smarty version 3.1.30, created on 2026-11-13 20:08:54
  from "/home/klient.dhosting.pl/mekrosltd/pogotowie-budowlane.pl/public_html/admin/templates/login.tpl" */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.30',
  'unifunc' => 'content_6af76046d93fd8_76221733',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd502ea74ac922c009322dd9acf51549697986f6b' => 
    array (
      0 => '/home/klient.dhosting.pl/mekrosltd/pogotowie-budowlane.pl/public_html/admin/templates/login.tpl',
      1 => 1794333870,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6af76046d93fd8_76221733 (Smarty_Internal_Template $_smarty_tpl) {
?>
<main id="main" class="pt-auth">
 <section class="pt-auth-card">
  <h1>Zaloguj się</h1>
  <p class="pt-lead">Usługi, zdjęcia i treści strony serwisu w jednym miejscu.</p>
  <?php if (isset($_smarty_tpl->tpl_vars['captcha_error']->value)) {?><p class="pt-alert pt-alert-error" role="alert">Sesja wygasła lub kod z obrazka jest błędny. Spróbuj ponownie.</p><?php }?>
  <?php if (isset($_smarty_tpl->tpl_vars['auth_error']->value)) {?><p class="pt-alert pt-alert-error" role="alert">Nieprawidłowy login lub hasło.</p><?php }?>
  <form method="post" class="pt-auth-form">
   <input type="hidden" name="login_csrf" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['login_csrf']->value, ENT_QUOTES, 'UTF-8', true);?>
">
   <label for="login">Login</label>
   <input id="login" name="login" autocomplete="username" required autofocus>
   <label for="password">Hasło</label>
   <input type="password" id="password" name="password" autocomplete="current-password" required>
   <label for="captcha">Przepisz czarne znaki z obrazka</label>
   <div class="pt-captcha"><img src="/admin/utils/captcha/captcha.php" alt="Kod weryfikacyjny" width="110" height="30"><input id="captcha" name="captcha" autocomplete="off" autocapitalize="off" spellcheck="false" required></div>
   <button class="pt-button pt-primary pt-block" name="sign_in">Zaloguj się</button>
  </form>
  <p class="pt-auth-foot"><a href="/admin/przypomnij-haslo">Nie pamiętasz hasła?</a></p>
 </section>
</main>
</body>
</html>
<?php }
}
