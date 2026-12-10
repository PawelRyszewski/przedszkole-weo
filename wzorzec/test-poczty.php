<?php
// Temporary, admin-only mail diagnostic. Upload next to index.php and remove after testing.
ini_set('display_errors', '0');
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');
$nonce = bin2hex(random_bytes(16));
header("Content-Security-Policy: default-src 'none'; style-src 'nonce-$nonce'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
$root = __DIR__;
if (!is_file($root . '/admin/CLASS/LegacyRequestGuard.class.php')) {
    http_response_code(503);
    exit('Brakuje aktualnych plików panelu CMS. Wgraj je przed uruchomieniem testu.');
}
require_once $root . '/admin/CLASS/LegacyRequestGuard.class.php';
LegacyRequestGuard::startSession();
if (empty($_SESSION['logged_in'])) {
    http_response_code(403);
    exit('Zaloguj się do panelu <a href="/admin/">/admin/</a>, a potem otwórz ponownie /test-poczty.php.');
}
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET','HEAD','POST'], true)) {
    header('Allow: GET, HEAD, POST'); http_response_code(405); exit('Nieobsługiwana metoda.');
}
function mailCheckEscape($text) { return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function mailCheckRedact($text)
{
    $text = (string)$text;
    foreach (['PASSWORD','USERNAME','CMS_SMTP_PASSWORD','CMS_SMTP_USERNAME'] as $key) {
        $value = getenv($key);
        if (is_string($value) && $value !== '') { $text = str_replace($value, '[ukryte]', $text); }
    }
    $text = str_replace(__DIR__, '[katalog aplikacji]', $text);
    $text = preg_replace('/[a-z0-9.!#$%&\x27*+\/=?^_`{|}~-]+@[a-z0-9.-]+/i', '[adres e-mail]', $text);
    $text = preg_replace('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', '', $text);
    return substr($text, 0, 2000);
}
function mailCheckAddress($value)
{
    return is_string($value) && strlen($value) <= 254 && !preg_match('/[\r\n\x00]/', $value) && filter_var($value, FILTER_VALIDATE_EMAIL);
}
$cms = []; $configStatus = 'Nie odczytano ustawień CMS. Możesz podać dwa adresy w formularzu testowym.';
try {
    if (is_file($root . '/env.php')) { require_once $root . '/env.php'; }
    if (is_file($root . '/CLASS/DatabaseManager.class.php')) {
        require_once $root . '/CLASS/DatabaseManager.class.php';
        $cms = DatabaseManager::getConnection()->query("SELECT setting_key,value FROM settings WHERE setting_key IN ('email','contact_sender')")->fetchAll(PDO::FETCH_KEY_PAIR);
        $configStatus = 'Odczytano adresy z CMS. Zmiany w tym teście nie zapisują ustawień strony.';
    }
} catch (Throwable $error) { $configStatus = 'Nie udało się odczytać ustawień CMS. Wpisz adresy ręcznie; danych połączenia nie wyświetlamy.'; }
$transport = getenv('CMS_CONTACT_TRANSPORT') ?: 'mail';
$transportLabel = in_array($transport,['mail','smtp'],true) ? $transport : 'nieprawidłowa wartość';
$vendor = is_file($root . '/phpmailer/src/Exception.php') && is_file($root . '/phpmailer/src/PHPMailer.php') && is_file($root . '/phpmailer/src/SMTP.php');
$checks = [
    'Wersja PHP' => PHP_VERSION,
    'PHP zalecane dla tej instalacji' => PHP_VERSION_ID >= 80300 ? '8.3 lub nowsze - OK' : 'Zalecane PHP 8.3 lub nowsze',
    'Funkcja mail()' => is_callable('mail') ? 'dostępna' : 'niedostępna lub wyłączona',
    'Konfiguracja sendmail_path' => trim((string)ini_get('sendmail_path')) !== '' ? 'ustawiona' : 'pusta (na systemie Windows może być używana inna konfiguracja)',
    'Biblioteka PHPMailer' => $vendor ? 'pliki obecne' : 'brakuje plików biblioteki',
    'Rozszerzenie mbstring' => extension_loaded('mbstring') ? 'dostępne' : 'niedostępne',
    'Transport ustawiony dla formularzy' => $transportLabel,
    'Odczyt odbiorcy z CMS' => mailCheckAddress($cms['email'] ?? '') ? 'poprawny adres' : 'brak lub niepoprawny adres',
    'Odczyt nadawcy z CMS' => mailCheckAddress($cms['contact_sender'] ?? '') ? 'poprawny adres' : 'puste lub niepoprawne pole - sprawdź nadawcę poniżej',
];
$defaultFrom = $cms['contact_sender'] ?? '';
if ($defaultFrom === '') { $defaultFrom = getenv($transport === 'smtp' ? 'CMS_SMTP_FROM' : 'CMS_MAIL_FROM') ?: ($cms['email'] ?? ''); }
$values = $_SESSION['mail_check_values'] ?? ['recipient'=>$cms['email'] ?? '', 'sender'=>$defaultFrom];
$_SESSION['mail_check_csrf'] = $_SESSION['mail_check_csrf'] ?? bin2hex(random_bytes(32));
$result = $_SESSION['mail_check_result'] ?? null;
unset($_SESSION['mail_check_result']);
$problem = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $result = null;
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['mail_check_csrf'], $_POST['csrf'])) {
        http_response_code(403); $problem = 'Sesja testu wygasła albo test został już wykonany. Odśwież stronę.';
    } else {
        // Consume before sending: a replay of the same POST cannot deliver a second message.
        $_SESSION['mail_check_csrf'] = bin2hex(random_bytes(32));
        foreach (['recipient','sender'] as $field) {
            $values[$field] = is_string($_POST[$field] ?? null) && strlen($_POST[$field]) <= 254 ? trim($_POST[$field]) : '';
        }
        $action = $_POST['test_action'] ?? '';
        if (!in_array($action,['native','phpmailer'],true)) { http_response_code(400); $problem = 'Wybierz jeden z dwóch testów.'; }
        elseif (!mailCheckAddress($values['recipient']) || !mailCheckAddress($values['sender'])) { http_response_code(422); $problem = 'Podaj poprawny pojedynczy adres nadawcy i odbiorcy, bez dodatkowych nagłówków.'; }
        else {
            $attempts = array_values(array_filter($_SESSION['mail_check_attempts'] ?? [], static function ($time) { return is_int($time) && $time > time()-600; }));
            if (count($attempts) >= 4) { http_response_code(429); header('Retry-After: 600'); $problem = 'Wykonano już 4 próby. Kolejne testy będą dostępne za 10 minut.'; }
            else {
                $attempts[] = time(); $_SESSION['mail_check_attempts'] = $attempts;
                $id = bin2hex(random_bytes(6));
                $when = (new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')))->format('Y-m-d H:i:s T');
                $subject = 'Test poczty Pogotowie Budowlane [' . $id . ']';
                $body = "To jest test poczty hostingu.\nIdentyfikator: $id\nCzas: $when\nMetoda: $action\n";
                $warnings = []; $detail = ''; $accepted = false;
                set_error_handler(static function ($level,$message) use (&$warnings) { if(count($warnings)<6){$warnings[]=mailCheckRedact($message);} return true; }, E_WARNING | E_NOTICE);
                try {
                    if (!is_callable('mail')) { throw new RuntimeException('Funkcja mail() jest niedostępna lub wyłączona w konfiguracji PHP.'); }
                    if ($action === 'native') {
                        $headers = 'From: ' . $values['sender'] . "\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8";
                        $accepted = mail($values['recipient'], $subject, $body, $headers);
                        $detail = $accepted ? 'mail() zwróciła true.' : 'mail() zwróciła false. Lokalny transport poczty nie przyjął wiadomości.';
                    } else {
                        if (!$vendor) { throw new RuntimeException('Brakuje plików PHPMailer w katalogu phpmailer/src.'); }
                        require_once $root . '/phpmailer/src/Exception.php';
                        require_once $root . '/phpmailer/src/PHPMailer.php';
                        require_once $root . '/phpmailer/src/SMTP.php';
                        $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
                        $mailer->isMail(); $mailer->UseSendmailOptions = false; $mailer->CharSet = 'UTF-8'; $mailer->SMTPDebug = 0;
                        $mailer->setFrom($values['sender'], 'Pogotowie Budowlane', false);
                        $mailer->addAddress($values['recipient']); $mailer->Subject = $subject; $mailer->Body = $body;
                        $accepted = $mailer->send();
                        $detail = $accepted ? 'PHPMailer w trybie mail() przyjął wiadomość do wysyłki.' : 'PHPMailer zwrócił false.';
                    }
                } catch (Throwable $error) { $detail = mailCheckRedact($error->getMessage()); }
                finally { restore_error_handler(); }
                $_SESSION['mail_check_values'] = $values;
                $_SESSION['mail_check_result'] = ['accepted'=>$accepted,'method'=>$action,'id'=>$id,'when'=>$when,'detail'=>$detail,'warnings'=>$warnings];
                header('Location: /test-poczty.php', true, 303); exit;
            }
        }
    }
}
$report = "Test poczty Pogotowie Budowlane\n";
foreach ($checks as $key=>$value) { $report .= "$key: $value\n"; }
if ($result) {
    $report .= "\nMetoda: {$result['method']}\nID: {$result['id']}\nCzas: {$result['when']}\nPrzyjęto do wysyłki: " . ($result['accepted'] ? 'TAK' : 'NIE') . "\nSzczegóły: {$result['detail']}\n";
    foreach ($result['warnings'] as $warning) { $report .= "Ostrzeżenie PHP: $warning\n"; }
}
?>
<!doctype html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Test poczty hostingu</title>
<style nonce="<?= $nonce ?>">
*{box-sizing:border-box}body{margin:0;background:#fff9f3;color:#482a2b;font:16px/1.55 system-ui,sans-serif}main{max-width:960px;padding:28px 20px;margin:auto}h1{line-height:1.15;font-size:clamp(28px,5vw,42px)}h2{font-size:22px}.card{background:#fff;border:1px solid #dfc5bf;border-radius:16px;padding:24px;margin:24px 0}table{width:100%;border-collapse:collapse;table-layout:fixed}th,td{padding:10px;text-align:left;border-bottom:1px solid #ecd8d2;overflow-wrap:anywhere}th{width:45%}label{display:block;font-weight:700;margin-top:16px}input,textarea{width:100%;font:inherit;padding:12px;border:1px solid #a77a75;border-radius:8px}textarea{font:14px/1.5 ui-monospace,monospace;resize:vertical;min-height:250px}.actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}button{font:700 16px/1.4 system-ui;min-height:48px;padding:12px 18px;border:1px solid #c32932;border-radius:8px;background:#c32932;color:white;cursor:pointer}button.secondary{background:white;color:#a91d26}:focus-visible{outline:3px solid #a91d26;outline-offset:3px}.error{border:2px solid #b3222d}.ok{border:2px solid #26714d}.note{color:#735651}a{color:#a91d26}code{overflow-wrap:anywhere}@media(max-width:500px){main{padding:18px 12px}.card{padding:16px}th,td{padding:8px;font-size:14px}.actions button{width:100%}}
</style></head><body><main>
<p><a href="/admin/cms?section=settings#contact">Wróć do ustawień CMS</a></p><h1>Test poczty hostingu</h1>
<p>Ta strona jest dostępna tylko po zalogowaniu do panelu. Samo jej otwarcie nie wysyła wiadomości. Po zakończeniu diagnostyki usuń plik <code>test-poczty.php</code> z serwera.</p>
<section class="card"><h2>Sprawdzenie środowiska</h2><table><tbody><?php foreach ($checks as $key=>$value): ?><tr><th scope="row"><?= mailCheckEscape($key) ?></th><td><?= mailCheckEscape($value) ?></td></tr><?php endforeach ?></tbody></table>
<?php if ($transport !== 'mail'): ?><p class="note">Formularze strony mają wybrany inny transport. Te dwa testy sprawdzają wyłącznie mail() hostingu. Dla formularzy bez hasła ustaw <code>putenv('CMS_CONTACT_TRANSPORT=mail');</code>.</p><?php endif ?></section>
<?php if ($problem): ?><div class="card error" role="alert"><?= mailCheckEscape($problem) ?></div><?php endif ?>
<?php if ($result): ?><section class="card <?= $result['accepted'] ? 'ok' : 'error' ?>" role="status"><h2><?= $result['accepted'] ? 'Transport przyjął wiadomość do wysyłki' : 'Test zakończył się błędem' ?></h2><p><?= mailCheckEscape($result['detail']) ?></p><p>Identyfikator: <code><?= mailCheckEscape($result['id']) ?></code>. <?= $result['accepted'] ? 'Sprawdź skrzynkę odbiorczą i spam. Przyjęcie przez serwer nie potwierdza doręczenia.' : 'Skopiuj poniższy raport. Pokazuje wynik bez dostępu do logów hostingu.' ?></p></section><?php endif ?>
<section class="card"><h2>Wyślij pojedynczą wiadomość testową</h2><p class="note"><?= mailCheckEscape($configStatus) ?> Użyj własnego adresu odbiorcy. Nadawca powinien być akceptowany przez hosting. Żaden test nie wymaga danych logowania do skrzynki.</p>
<form method="post" action="/test-poczty.php"><input type="hidden" name="csrf" value="<?= mailCheckEscape($_SESSION['mail_check_csrf']) ?>">
<label for="recipient">Odbiorca testu</label><input type="email" id="recipient" name="recipient" maxlength="254" required value="<?= mailCheckEscape($values['recipient']) ?>">
<label for="sender">Nadawca testu</label><input type="email" id="sender" name="sender" maxlength="254" required value="<?= mailCheckEscape($values['sender']) ?>">
<div class="actions"><button type="submit" name="test_action" value="native">1. Test mail() PHP</button><button class="secondary" type="submit" name="test_action" value="phpmailer">2. Test PHPMailer</button></div></form></section>
<section class="card"><h2>Raport do przesłania</h2><label for="report">Skopiuj cały tekst z tego pola</label><textarea id="report" rows="14" readonly spellcheck="false"><?= mailCheckEscape($report) ?></textarea><p class="note">Raport nie zawiera danych dostępowych ani adresów odbiorcy i nadawcy. Jeśli oba testy są poprawne, a formularz nadal zgłasza błąd, sprawdź, czy wgrano komplet aktualnych klas formularza i czy używa on transportu mail.</p></section>
</main></body></html>
