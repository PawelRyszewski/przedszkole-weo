<?php
require_once __DIR__ . '/CmsCaptcha.class.php';

/** Public contact form. No submitted messages or addresses are stored in the database. */
class CmsContact
{
    public array $values = ['name'=>'', 'email'=>'', 'phone'=>'', 'place'=>'', 'message'=>''];
    public array $errors = [];
    public string $notice = '';
    public string $csrf;
    protected string $scope;
    protected string $sender = '';
    protected string $successNotice = 'Dziękujemy. Wiadomość została przekazana do wysyłki. Odpowiemy na podany adres e-mail.';

    public function __construct(string $scope = 'contact', string $sender = '')
    {
        if (!in_array($scope, ['contact', 'intake'], true)) { throw new InvalidArgumentException('Unknown form scope.'); }
        $this->scope = $scope;
        $this->sender = trim($sender);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
            session_set_cookie_params(['path'=>'/', 'secure'=>$secure, 'httponly'=>true, 'samesite'=>'Lax']);
            session_start();
        }
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        $_SESSION[$scope . '_csrf'] = $_SESSION[$scope . '_csrf'] ?? bin2hex(random_bytes(32));
        $this->csrf = $_SESSION[$scope . '_csrf'];
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && !isset($_GET['contact_captcha'])) {
            $this->notice = $_SESSION[$scope . '_notice'] ?? '';
            unset($_SESSION[$scope . '_notice']);
        }
    }

    public function submit(array $input, string $recipient, string $path): bool
    {
        foreach ($this->values as $key => $_) {
            $value = $input[$key] ?? '';
            // Bound retained input too, including malformed and oversized requests.
            if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || strlen($value) > 24000) {
                $this->errors[$key] = 'Podaj poprawną wartość pola.';
            } else { $this->values[$key] = trim($value); }
        }
        if (!is_string($input['contact_csrf'] ?? null) || !hash_equals($this->csrf, $input['contact_csrf'])) {
            $this->errors['form'] = 'Sesja formularza wygasła. Spróbuj ponownie z nowym kodem.';
            http_response_code(403); return false;
        }
        if (($input['contact_action'] ?? '') === 'refresh') { return false; }
        if (($input['contact_action'] ?? '') !== 'send') {
            $this->errors['form'] = 'Nieprawidłowe działanie formularza.';
            http_response_code(400); return false;
        }
        if (!$this->allowAttempt()) {
            $this->errors['form'] = 'Zbyt wiele prób. Spróbuj ponownie za 10 minut lub napisz bezpośrednio e-mail.';
            header('Retry-After: 600'); http_response_code(429); return false;
        }
        if (!CmsCaptcha::consume($this->scope . '_captcha', $input['captcha'] ?? null)) {
            $this->errors['captcha'] = 'Kod jest nieprawidłowy lub wygasł. Przepisz czarne znaki z nowego obrazka.';
        }
        foreach (['name'=>100, 'email'=>254, 'phone'=>40, 'place'=>120, 'message'=>5000] as $key => $limit) {
            $value = $this->values[$key];
            if (mb_strlen($value, 'UTF-8') > $limit || preg_match($key === 'message' ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/', $value)) {
                $this->errors[$key] = "Pole zawiera niedozwolone znaki lub przekracza limit $limit znaków.";
            }
        }
        foreach (['name'=>'Podaj imię.', 'email'=>'Podaj adres e-mail.', 'message'=>'Opisz, w czym możemy pomóc.'] as $key => $error) {
            if ($this->values[$key] === '') { $this->errors[$key] = $error; }
        }
        if ($this->values['email'] !== '' && !filter_var($this->values['email'], FILTER_VALIDATE_EMAIL)) { $this->errors['email'] = 'Podaj poprawny adres e-mail.'; }
        if ($this->errors) { http_response_code(422); return false; }
        // Rotate before delivery. A replay cannot send another message, including after a timeout.
        $this->csrf = $_SESSION[$this->scope . '_csrf'] = bin2hex(random_bytes(32));
        if (!$this->send($recipient)) {
            $this->errors['form'] = 'Nie udało się wysłać wiadomości. Spróbuj później lub skorzystaj z adresu e-mail podanego na stronie.';
            http_response_code(503); return false;
        }
        $_SESSION[$this->scope . '_notice'] = $this->successNotice;
        header('Location: ' . $path . '#zgloszenie', true, 303);
        return true;
    }

    private function allowAttempt(): bool
    {
        // Locked server-side counter survives changes of browser/session; never trust forwarded IPs.
        $dir = dirname(__DIR__) . '/.local/contact-limits';
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) { throw new RuntimeException('Contact rate-limit directory unavailable.'); }
        $file = $dir . '/' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown') . '.json';
        $handle = fopen($file, 'c+');
        if (!$handle || !chmod($file, 0600)) { throw new RuntimeException('Contact rate-limit file unavailable.'); }
        try {
            if (!flock($handle, LOCK_EX)) { throw new RuntimeException('Contact rate-limit lock unavailable.'); }
            $entries = json_decode(stream_get_contents($handle), true) ?? [];
            $entries = array_values(array_filter($entries, fn($time) => is_int($time) && $time > time() - 600));
            if (count($entries) >= 10) { return false; }
            $entries[] = time();
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, json_encode($entries, JSON_THROW_ON_ERROR)) === false || !fflush($handle)) { throw new RuntimeException('Contact rate-limit write failed.'); }
            return true;
        } finally { fclose($handle); }
    }

    private function send(string $recipient): bool
    {
        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) { return $this->deliveryFailure('invalid_recipient'); }
        $root = dirname(__DIR__);
        require_once $root . '/phpmailer/src/Exception.php';
        require_once $root . '/phpmailer/src/PHPMailer.php';
        require_once $root . '/phpmailer/src/SMTP.php';
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $transport = getenv('CMS_CONTACT_TRANSPORT') ?: 'mail';
            if (!in_array($transport, ['mail', 'smtp'], true)) { return $this->deliveryFailure('mail_config'); }
            if ($transport === 'smtp') {
                $host = getenv('CMS_SMTP_HOST') ?: '';
                $port = getenv('CMS_SMTP_PORT') ?: '587';
                if (!preg_match('/\A[a-z0-9.-]+\z/i', $host) || !filter_var($port, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>65535]]) || !getenv('CMS_SMTP_USERNAME') || !getenv('CMS_SMTP_PASSWORD')) { return $this->deliveryFailure('smtp_config'); }
                $mail->isSMTP();
                $mail->Host = $host;
                $mail->Port = (int) $port;
                $mail->SMTPAuth = true;
                $mail->Username = getenv('CMS_SMTP_USERNAME');
                $mail->Password = getenv('CMS_SMTP_PASSWORD');
                $mail->SMTPSecure = $mail->Port === 465 ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->isMail();
                // Let the hosting account choose its envelope sender; do not force an SMTP identity.
                $mail->UseSendmailOptions = false;
            }
            $mail->CharSet = 'UTF-8';
            $mail->SMTPDebug = 0;
            $mail->Timeout = 15;
            $from = $this->sender ?: (getenv($transport === 'smtp' ? 'CMS_SMTP_FROM' : 'CMS_MAIL_FROM') ?: $recipient);
            if (!filter_var($from, FILTER_VALIDATE_EMAIL)) { return $this->deliveryFailure('invalid_sender'); }
            $mail->setFrom($from, 'Pogotowie Budowlane', $transport === 'smtp');
            $mail->addAddress($recipient);
            $mail->addReplyTo($this->values['email'], $this->values['name']);
            $mail->Subject = 'Zapytanie ze strony - Pogotowie Budowlane';
            $mail->Body = "Zgłoszenie z formularza kontaktowego\n\nImię: {$this->values['name']}\nE-mail: {$this->values['email']}\nTelefon: {$this->values['phone']}\nMiejscowość: {$this->values['place']}\n\n{$this->values['message']}";
            return $mail->send();
        } catch (Throwable $error) {
            $smtpError = isset($mail) && $mail->Mailer === 'smtp' ? $mail->getSMTPInstance()->getError() : [];
            $reason = isset($mail) && $mail->Mailer === 'smtp' ? self::smtpFailureReason($error->getMessage(), $smtpError) : 'mail_transport';
            return $this->deliveryFailure($reason, $smtpError);
        }
    }

    // Inspect errors in memory; log only fixed categories and validated numeric SMTP codes.
    private static function smtpFailureReason(string $message, array $smtpError): string
    {
        $detail = strtolower($message . ' ' . ($smtpError['error'] ?? '') . ' ' . ($smtpError['detail'] ?? ''));
        if ((string) ($smtpError['smtp_code'] ?? '') === '535' || str_contains($detail, 'could not authenticate') || str_contains($detail, 'authentication') || str_contains($detail, 'auth command')) { return 'smtp_auth'; }
        if (str_contains($detail, 'certificate') || str_contains($detail, 'crypto') || str_contains($detail, 'starttls') || str_contains($detail, 'openssl')) { return 'smtp_tls'; }
        if (str_contains($detail, 'getaddrinfo') || str_contains($detail, 'getaddresses')) { return 'smtp_dns'; }
        if (str_contains($detail, 'connect')) { return 'smtp_connect'; }
        if (str_contains($detail, 'from address') || str_contains($detail, 'mail from') || str_contains($detail, 'sender')) { return 'smtp_sender'; }
        if (str_contains($detail, 'recipient')) { return 'smtp_recipient'; }
        if (str_contains($detail, 'data')) { return 'smtp_data'; }
        return 'smtp_transport';
    }

    private function deliveryFailure(string $reason, array $smtpError = []): bool
    {
        $code = (string) ($smtpError['smtp_code'] ?? '');
        $extra = (string) ($smtpError['smtp_code_ex'] ?? '');
        $code = preg_match('/\A[245][0-9]{2}\z/D', $code) ? $code : 'none';
        $extra = preg_match('/\A[245]\.[0-9]{1,3}\.[0-9]{1,3}\z/D', $extra) ? $extra : 'none';
        error_log('PogBud contact: delivery_failed reason=' . $reason . ' smtp_code=' . $code . ' smtp_code_ex=' . $extra);
        return false;
    }
}
