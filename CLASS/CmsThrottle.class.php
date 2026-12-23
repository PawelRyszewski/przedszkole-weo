<?php

/** Slows down repeated attempts on the login and password reset forms. Counted in the database, not in the session. */
class CmsThrottle
{
    private const FIRST_WAIT = 30;
    private const MAX_WAIT = 900;

    /**
     * Counts one attempt for every key (key => attempts before waiting starts).
     * Returns the seconds left to wait; 0 lets the attempt through.
     */
    public static function attempt(array $limits): int
    {
        return self::guard(function (PDO $pdo) use ($limits) {
            $pdo->exec('DELETE FROM login_attempts WHERE last_attempt_at<DATE_SUB(CURRENT_TIMESTAMP,INTERVAL 1 DAY)');
            $wait = self::wait($pdo, array_keys($limits));
            if ($wait) { return $wait; }
            // One statement per key, so simultaneous requests cannot slip under the limit.
            // Assignments run from left to right: the wait is based on the new number of attempts.
            $count = $pdo->prepare('INSERT INTO login_attempts (attempt_key,attempts,last_attempt_at) VALUES (?,1,CURRENT_TIMESTAMP)
                ON DUPLICATE KEY UPDATE
                attempts=IF(blocked_until>CURRENT_TIMESTAMP,attempts,IF(last_attempt_at<DATE_SUB(CURRENT_TIMESTAMP,INTERVAL 1 HOUR),1,attempts+1)),
                last_attempt_at=IF(blocked_until>CURRENT_TIMESTAMP,last_attempt_at,CURRENT_TIMESTAMP),
                blocked_until=IF(blocked_until>CURRENT_TIMESTAMP,blocked_until,
                    IF(attempts>=?,DATE_ADD(CURRENT_TIMESTAMP,INTERVAL LEAST(' . self::MAX_WAIT . ',' . self::FIRST_WAIT . '*POW(2,LEAST(attempts-?,10))) SECOND),NULL))');
            foreach ($limits as $key => $limit) {
                $count->execute([$key, $limit, $limit]);
                if (!$count->rowCount()) { return max(1, self::wait($pdo, [$key])); }
            }
            return 0;
        });
    }

    /** Forgets the attempts of one key, e.g. after a correct password. */
    public static function clear(string $key): void
    {
        self::guard(fn(PDO $pdo) => (int) $pdo->prepare('DELETE FROM login_attempts WHERE attempt_key=?')->execute([$key]));
    }

    /** Takes back one counted attempt and leaves the earlier ones. */
    public static function takeBack(string $key): void
    {
        self::guard(fn(PDO $pdo) => (int) $pdo->prepare('UPDATE login_attempts SET attempts=attempts-1,blocked_until=NULL WHERE attempt_key=? AND attempts>0')->execute([$key]));
    }

    /** Without the table the panel still opens, but attempts are not limited. */
    public static function available(): bool
    {
        return self::guard(fn(PDO $pdo) => (int) ($pdo->query('SELECT 1 FROM login_attempts LIMIT 1') !== false)) === 1;
    }

    /** The key keeps neither the address nor the login in a readable form. */
    public static function key(string $form, string $login = ''): string
    {
        return hash('sha256', $form . '|' . self::address() . '|' . mb_strtolower(trim($login)));
    }

    private static function address(): string
    {
        $address = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        // A private address belongs to the hosting proxy, which adds the visitor as the last entry.
        if (!filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $entries = explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''));
            $address = filter_var(trim(end($entries)), FILTER_VALIDATE_IP) ?: $address;
        }
        // One IPv6 connection usually has a whole /64 network.
        $packed = (string) @inet_pton($address);
        return strlen($packed) === 16 ? bin2hex(substr($packed, 0, 8)) : $address;
    }

    private static function wait(PDO $pdo, array $keys): int
    {
        $query = $pdo->prepare('SELECT MAX(TIMESTAMPDIFF(SECOND,CURRENT_TIMESTAMP,blocked_until)) FROM login_attempts
            WHERE blocked_until>CURRENT_TIMESTAMP AND attempt_key IN (' . implode(',', array_fill(0, count($keys), '?')) . ')');
        $query->execute($keys);
        return (int) $query->fetchColumn();
    }

    private static function guard(callable $operation): int
    {
        try {
            return $operation(DatabaseManager::getConnection());
        } catch (PDOException $error) {
            if ($error->getCode() !== '42S02') { throw $error; }
            error_log('Cms login attempts are not limited: import database/aktualizacje/20261223-proby-logowania.sql.');
            return 0;
        }
    }
}
