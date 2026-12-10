<?php

// Page view statistics for the panel, read from page_views (one counter per day, page or event
// and language). Every method works on whole days in Polish time.
class CmsStats
{
    public const MONTHS = ['styczeń', 'luty', 'marzec', 'kwiecień', 'maj', 'czerwiec', 'lipiec', 'sierpień', 'wrzesień', 'październik', 'listopad', 'grudzień'];
    public const MONTHS_OF = ['stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia'];
    public $available = true;
    public $today;
    private $pdo;

    public function __construct(PDO $pdo, ?DateTimeImmutable $today = null)
    {
        $this->pdo = $pdo;
        $this->today = ($today ?? new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')))->setTime(0, 0);
        try { $this->pdo->query('SELECT 1 FROM page_views LIMIT 1'); }
        catch (PDOException $e) { $this->available = false; }
    }

    // The requested month (YYYY-MM) if it is valid and not in the future; otherwise the current month.
    public function monthStart($requested = null)
    {
        $current = $this->today->modify('first day of this month');
        if (!is_string($requested) || !preg_match('/^(20[0-9]{2})-(0[1-9]|1[0-2])$/D', $requested)) { return $current; }
        $month = new DateTimeImmutable($requested . '-01', $this->today->getTimezone());
        $first = $this->firstMonth();
        if ($month > $current) { return $current; }
        return $month < $first ? $first : $month;
    }
    public function firstMonth()
    {
        $current = $this->today->modify('first day of this month');
        if (!$this->available) { return $current; }
        $day = $this->pdo->query('SELECT MIN(day) FROM page_views')->fetchColumn();
        return $day ? min($current, (new DateTimeImmutable($day, $this->today->getTimezone()))->modify('first day of this month')) : $current;
    }
    public function monthName(DateTimeImmutable $month) { return self::MONTHS[(int) $month->format('n') - 1] . ' ' . $month->format('Y'); }
    public function dayName(DateTimeImmutable $day) { return (int) $day->format('j') . ' ' . self::MONTHS_OF[(int) $day->format('n') - 1]; }

    public function total(DateTimeImmutable $from, DateTimeImmutable $to)
    {
        if (!$this->available) { return 0; }
        $stmt = $this->pdo->prepare('SELECT COALESCE(SUM(views),0) FROM page_views WHERE day BETWEEN ? AND ?');
        $stmt->execute([$from->format('Y-m-d'), $to->format('Y-m-d')]);
        return (int) $stmt->fetchColumn();
    }

    // Views for each day of a month: [day number => views], future days are null.
    public function daily(DateTimeImmutable $month)
    {
        $days = [];
        $last = (int) $month->format('t');
        for ($day = 1; $day <= $last; $day++) { $days[$day] = $month->setDate((int) $month->format('Y'), (int) $month->format('n'), $day) > $this->today ? null : 0; }
        if (!$this->available) { return $days; }
        $stmt = $this->pdo->prepare('SELECT DAY(day) AS d, SUM(views) AS v FROM page_views WHERE day BETWEEN ? AND ? GROUP BY day');
        $stmt->execute([$month->format('Y-m-01'), $month->format('Y-m-t')]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) { $days[(int) $row['d']] = (int) $row['v']; }
        return $days;
    }

    // Views per page or event between two days, most viewed first: [[item_id, views], ...].
    public function items($kind, ?DateTimeImmutable $from = null, ?DateTimeImmutable $to = null, $limit = null)
    {
        if (!$this->available) { return []; }
        $sql = 'SELECT item_id, SUM(views) AS views FROM page_views WHERE kind=? AND item_id>0';
        $args = [$kind];
        if ($from && $to) { $sql .= ' AND day BETWEEN ? AND ?'; array_push($args, $from->format('Y-m-d'), $to->format('Y-m-d')); }
        $sql .= ' GROUP BY item_id ORDER BY views DESC, item_id';
        if ($limit !== null) { $sql .= ' LIMIT ' . max(1, (int) $limit); }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($args);
        return array_map(fn($row) => [(int) $row['item_id'], (int) $row['views']], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    // [item_id => views] for quick lookups in lists.
    public function itemMap($kind, ?DateTimeImmutable $from = null, ?DateTimeImmutable $to = null)
    {
        $map = [];
        foreach ($this->items($kind, $from, $to) as [$id, $views]) { $map[$id] = $views; }
        return $map;
    }
}
