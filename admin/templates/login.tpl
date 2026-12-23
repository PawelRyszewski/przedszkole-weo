<main id="main" class="pt-auth">
 <section class="pt-auth-card">
  <h1>Zaloguj się</h1>
  <p class="pt-lead">Teksty, zdjęcia i jadłospis strony przedszkola w jednym miejscu.</p>
  {if isset($captcha_error)}<p class="pt-alert pt-alert-error" role="alert">Sesja wygasła lub kod z obrazka jest błędny. Spróbuj ponownie.</p>{/if}
  {if isset($auth_error)}<p class="pt-alert pt-alert-error" role="alert">Nieprawidłowy login lub hasło.</p>{/if}
  {if isset($login_wait)}<p class="pt-alert pt-alert-error" role="alert">Za dużo prób logowania. Spróbuj ponownie za {$login_wait|escape:'html'}.</p>{/if}
  <form method="post" class="pt-auth-form">
   <input type="hidden" name="login_csrf" value="{$login_csrf|escape:'html'}">
   <label for="login">Login lub adres e-mail</label>
   <input id="login" name="login" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus>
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
