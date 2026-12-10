<?php

/** Credentials are read only at delivery time; no transport is assumed configured. */
function cmsPasswordResetMailConfig()
{
    $names = ['CMS_SMTP_HOST', 'CMS_SMTP_USERNAME', 'CMS_SMTP_PASSWORD', 'CMS_SMTP_FROM', 'CMS_RESET_BASE_URL'];
    $config = [];
    foreach ($names as $name) {
        $value = getenv($name);
        if (!is_string($value) || $value === '') { return null; }
        $config[$name] = $value;
    }
    if (!filter_var($config['CMS_RESET_BASE_URL'], FILTER_VALIDATE_URL)) { return null; }
    $base = parse_url($config['CMS_RESET_BASE_URL']);
    if (!$base || ($base['scheme'] ?? '') !== 'https' || empty($base['host']) || isset($base['user']) || isset($base['pass']) || isset($base['query']) || isset($base['fragment']) || !in_array($base['path'] ?? '', ['', '/'], true)) { return null; }
    if (!preg_match('/\A[a-z0-9.-]+\z/i', $config['CMS_SMTP_HOST']) || !filter_var($config['CMS_SMTP_FROM'], FILTER_VALIDATE_EMAIL)) { return null; }
    $port = getenv('CMS_SMTP_PORT');
    $port = $port === false || $port === '' ? 587 : filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    if (!$port) { return null; }
    $config['port'] = $port;
    return $config;
}

function cmsSendPasswordResetMail($recipient, $token, $config)
{
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) { return false; }
    $root = dirname(__DIR__, 3);
    require_once $root . '/phpmailer/src/Exception.php';
    require_once $root . '/phpmailer/src/PHPMailer.php';
    require_once $root . '/phpmailer/src/SMTP.php';
    $link = rtrim($config['CMS_RESET_BASE_URL'], '/') . '/admin/zmien-haslo/' . $token;
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['CMS_SMTP_HOST'];
        $mail->Port = $config['port'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['CMS_SMTP_USERNAME'];
        $mail->Password = $config['CMS_SMTP_PASSWORD'];
        $mail->SMTPSecure = $config['port'] === 465 ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0;
        $mail->Timeout = 15;
        $mail->setFrom($config['CMS_SMTP_FROM'], 'CMS');
        $mail->addAddress($recipient);
        $mail->Subject = 'CMS - zmiana hasła do panelu';
        $mail->Body = "Poproszono o zmianę hasła do panelu CMS.\n\nOtwórz poniższy link w ciągu 20 minut:\n" . $link . "\n\nLink można wykorzystać tylko raz. Jeśli to nie Twoja prośba, zignoruj tę wiadomość.";
        return $mail->send();
    } catch (\Throwable $error) {
        error_log('Cms password recovery: message delivery failed.');
        return false;
    }
}
