<?php

class GalleryPagination
{
    public static function load($galleryId, $requestedPage)
    {
        $galleryId = (int) $galleryId;
        $perPage = 25;
        $count = DatabaseManager::selectSql("SELECT COUNT(*) AS total FROM images WHERE id_gallery = $galleryId");
        $totalPages = max(1, (int) ceil((int) $count[0]['total'] / $perPage));
        $page = filter_var($requestedPage, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $images = DatabaseManager::selectSql("SELECT name, title FROM images WHERE id_gallery = $galleryId ORDER BY queue ASC, id ASC LIMIT $perPage OFFSET $offset");

        // Keep navigation compact even for galleries with hundreds of pages.
        $numbers = array_unique(array_merge([1], range(max(1, $page - 1), min($totalPages, $page + 1)), [$totalPages]));
        $pages = [];
        $previousNumber = 0;
        foreach ($numbers as $number) {
            if ($number > $previousNumber + 1) {
                $pages[] = null;
            }
            $pages[] = $number;
            $previousNumber = $number;
        }

        return [
            'images' => $images ?: [],
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'previous' => max(1, $page - 1),
                'next' => min($totalPages, $page + 1),
                'pages' => $pages,
            ],
        ];
    }
}
