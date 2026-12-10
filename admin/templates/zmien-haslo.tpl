<main id="main" class="pt-auth">
 <section class="pt-auth-card">
  <h1>Nowe hasło</h1>
  {if $reset_done}
   <p class="pt-alert pt-alert-success" role="status">Hasło zostało zmienione. Link został wykorzystany i nie zadziała ponownie.</p>
   <a class="pt-button pt-primary pt-block" href="/admin">Zaloguj się</a>
  {elseif $isUser}
   {if $reset_error}<p class="pt-alert pt-alert-error" role="alert">{$reset_error|escape:'html'}</p>{/if}
   <p class="pt-lead">Wybierz długie, unikalne hasło, którego nie używasz w innych serwisach.</p>
   <form method="post" class="pt-auth-form">
    <label for="new-password">Nowe hasło</label>
    <input type="password" id="new-password" name="password" autocomplete="new-password" minlength="12" maxlength="64" required>
    <label for="confirm-password">Powtórz hasło</label>
    <input type="password" id="confirm-password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="64" required>
    <p class="pt-help">Od 12 do 64 znaków.</p>
    <button class="pt-button pt-primary pt-block" type="submit" name="new_password">Zapisz nowe hasło</button>
   </form>
  {else}
   <p class="pt-alert pt-alert-error" role="status">Ten link wygasł, jest nieprawidłowy albo został już wykorzystany. Ze względów bezpieczeństwa działa tylko raz i przez 20 minut.</p>
   <a class="pt-button pt-block" href="/admin/przypomnij-haslo">Wyślij nowy link</a>
  {/if}
  <p class="pt-auth-foot"><a href="/admin">← Wróć do logowania</a></p>
 </section>
</main>
</body>
</html>
