<?php

final class CmsPageStats
{
    public static function track(int $pageId): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
            ($_SERVER['HTTP_SEC_PURPOSE'] ?? $_SERVER['HTTP_PURPOSE'] ?? '') === 'prefetch') {
            return;
        }

        try {
            $stmt = CmsContent::db()->prepare(
                'INSERT INTO page_views_daily (day,page_id,view_count) VALUES (?,?,1)
                 ON DUPLICATE KEY UPDATE view_count=view_count+1'
            );
            $stmt->execute([date('Y-m-d'), $pageId]);
        } catch (PDOException $error) {
            // Deploying the schema later must not take public pages offline.
            if ($error->getCode() !== '42S02') {
                error_log('CMS: could not count the page view: ' . $error->getMessage());
            }
        }
    }

    public static function dashboard(): ?array
    {
        $today = new DateTimeImmutable('today');
        $since = $today->modify('-6 days')->format('Y-m-d');
        try {
            $daily = CmsContent::query(
                'SELECT day,SUM(view_count) AS copies FROM page_views_daily WHERE day>=? GROUP BY day ORDER BY day',
                [$since]
            );
            $top = CmsContent::query(
                'SELECT p.id,p.title,p.url,p.route,p.public_path,SUM(v.view_count) AS copies
                 FROM page_views_daily v JOIN pages p ON p.id=v.page_id
                 WHERE v.day>=? AND p.is_published=1
                 GROUP BY p.id,p.title,p.url,p.route,p.public_path ORDER BY copies DESC,p.id LIMIT 5',
                [$since]
            );
        } catch (PDOException $error) {
            if ($error->getCode() !== '42S02') { throw $error; }
            return null;
        }
        $counts = array_column($daily, 'copies', 'day');
        $days = [];
        for ($offset = 6; $offset >= 0; --$offset) {
            $day = $today->modify("-$offset days");
            $days[$day->format('d.m')] = (int) ($counts[$day->format('Y-m-d')] ?? 0);
        }
        return [
            'today' => end($days), 'week' => array_sum($days),
            'days' => $days, 'top' => $top,
        ];
    }
}
