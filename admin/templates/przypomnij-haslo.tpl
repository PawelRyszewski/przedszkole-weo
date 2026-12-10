<main id="main" class="pt-auth">
 <section class="pt-auth-card">
  <h1>Odzyskaj dostęp</h1>
  {if $recovery_error}<p class="pt-alert pt-alert-error" role="alert">{$recovery_error|escape:'html'}</p>{/if}
  {if $recovery_notice}<p class="pt-alert pt-alert-success" role="status">{$recovery_notice|escape:'html'}</p>{/if}
  {if !$recovery_available}
   <p class="pt-lead">Automatyczne odzyskiwanie dostępu jest obecnie niedostępne. Poproś osobę z dostępem do panelu o ustawienie nowego hasła w sekcji „Konta”.</p>
  {else}
   <p class="pt-lead">Podaj adres e-mail swojego konta. Wyślemy link do ustawienia nowego hasła, ważny przez 20 minut.</p>
   <form method="post" class="pt-auth-form">
    <label for="recovery-login">Adres e-mail konta</label>
    <input type="email" id="recovery-login" name="login" autocomplete="username" maxlength="255" required>
    <button class="pt-button pt-primary pt-block" type="submit" name="new_password">Wyślij link</button>
   </form>
  {/if}
  <p class="pt-auth-foot"><a href="/admin">← Wróć do logowania</a></p>
 </section>
</main>
</body>
</html>
