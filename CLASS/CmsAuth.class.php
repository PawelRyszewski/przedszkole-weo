<?php

require_once __DIR__ . '/CmsThrottle.class.php';

/** Panel sign-in and sessions tied to an existing account and its current password. */
class CmsAuth
{
    // Attempts before waiting starts. People in one building often share an address, so it gets more room.
    private const ACCOUNT_LIMIT = 5;
    private const ADDRESS_LIMIT = 20;
    private const RESET_LIMIT = 5;

    /** Opens a session for correct credentials. Returns null for wrong ones or the seconds left to wait. */
    public static function signIn(string $login, string $password): ?int
    {
        $pdo = DatabaseManager::getConnection();
        $query = $pdo->prepare('SELECT id,login,password FROM users WHERE login=? LIMIT 1');
        $query->execute([$login]);
        $account = $query->fetch(PDO::FETCH_ASSOC) ?: null;
        // The stored spelling: the database also accepts other letter cases of the same login.
        $accountKey = CmsThrottle::key('login', $account['login'] ?? $login);
        $addressKey = CmsThrottle::key('login');
        $wait = CmsThrottle::attempt([$accountKey => self::ACCOUNT_LIMIT, $addressKey => self::ADDRESS_LIMIT]);
        if ($wait) { return $wait; }

        // An unknown login costs as much time as a wrong password.
        $hash = $account['password'] ?? sprintf('$2y$%02d$', PASSWORD_BCRYPT_DEFAULT_COST) . str_repeat('.', 53);
        $matches = password_verify($password, $hash) && !str_contains($password, "\0");
        if (!$account || !$matches) { return null; }

        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $account['password'] = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password=? WHERE id=? AND password=?')->execute([$account['password'], $account['id'], $hash]);
        }
        CmsThrottle::clear($accountKey);
        CmsThrottle::takeBack($addressKey);
        self::openSession($account);
        return 0;
    }

    /** Also renews the current session after its owner changes the password. */
    public static function openSession(array $account): void
    {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['login'] = $account['login'];
        $_SESSION['user_id'] = (int) $account['id'];
        $_SESSION['password_mark'] = self::mark($account['password']);
    }

    /** Ends a session whose account was removed or has a different password now. */
    public static function checkSession(): void
    {
        if (empty($_SESSION['logged_in'])) { return; }
        $query = DatabaseManager::getConnection()->prepare('SELECT password FROM users WHERE id=?');
        $query->execute([(int) ($_SESSION['user_id'] ?? 0)]);
        $hash = $query->fetchColumn();
        if (is_string($hash) && hash_equals(self::mark($hash), (string) ($_SESSION['password_mark'] ?? ''))) { return; }
        $_SESSION = ['legacy_csrf' => bin2hex(random_bytes(32))];
        session_regenerate_id(true);
    }

    /** Counts every request for a reset link, whether or not the account exists. */
    public static function resetWait(): int
    {
        return CmsThrottle::attempt([CmsThrottle::key('reset') => self::RESET_LIMIT]);
    }

    /** Lets the owner of the account sign in right after setting a new password. */
    public static function forgetMistakes(string $login): void
    {
        CmsThrottle::clear(CmsThrottle::key('login', $login));
    }

    /** The database keeps only a digest, so a copy of it does not reveal a working link. */
    public static function tokenDigest(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function waitText(int $seconds): string
    {
        return (int) ceil($seconds / 60) . ' min';
    }

    private static function mark(string $hash): string
    {
        return hash('sha256', $hash);
    }
}
