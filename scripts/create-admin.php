<?php

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require dirname(__DIR__) . '/bootstrap.php';

$login = $argv[1] ?? '';
if (!filter_var($login, FILTER_VALIDATE_EMAIL) || strlen($login) > 245) {
    fwrite(STDERR, "Użycie: php scripts/create-admin.php adres@email. Hasło odczytywane ze standardowego wejścia.\n");
    exit(1);
}
$password = rtrim((string) fgets(STDIN), "\r\n");
if (mb_strlen($password) < 12 || strlen($password) > 64) {
    fwrite(STDERR, "Hasło musi mieć co najmniej 12 znaków i nie więcej niż 64 bajty.\n");
    exit(1);
}
try {
    $query = CmsContent::db()->prepare('INSERT INTO users (login,password) VALUES (?,?)');
    $query->execute([$login, password_hash($password, PASSWORD_DEFAULT)]);
    fwrite(STDOUT, "Konto zostało utworzone.\n");
} catch (PDOException $error) {
    fwrite(STDERR, (int) ($error->errorInfo[1] ?? 0) === 1062 ? "Konto już istnieje.\n" : "Nie udało się utworzyć konta. Sprawdź konfigurację dostępu do bazy.\n");
    exit(1);
}
