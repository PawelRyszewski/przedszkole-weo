<?php
class MainPage
{
    // Addresses of retired panel screens lead to the matching CMS section.
    private const MOVED = [
        'podstrony' => 'pages',
        'galeria-zdjec' => 'gallery',
        'uzytkownicy' => 'users',
        'aktualnosci' => 'dashboard',
        'poczta' => 'dashboard',
        'uwagi-do-zdjec' => 'dashboard',
    ];

    public function __construct($controller, $action)
    {
        // Keep old bookmarks usable; all generated panel links use the generic address.
        if ($controller === 'pretzel') {
            $query = $_GET;
            unset($query['par1'], $query['par2'], $query['par3']);
            header('Location: /admin/cms' . ($query ? '?' . http_build_query($query) : ''), true, 303);
            exit;
        }
        if (!empty($_SESSION['logged_in'])) {
            if (in_array($controller, ['cms', 'start'], true) && !$action) {
                require_once 'cms.lib.php';
                return;
            }
            $section = self::MOVED[$controller] ?? 'dashboard';
            header('Location: /admin/cms' . ($section === 'dashboard' ? '' : '?section=' . $section), true, 303);
            exit;
        }
        require_once 'head-login.lib.php';
        require_once 'menu.lib.php';
        switch ($controller) {
            case 'przypomnij-haslo':
                require_once 'przypomnij-haslo.lib.php';
                break;
            case 'zmien-haslo':
                require_once 'zmien-haslo.lib.php';
                break;
            default:
                require_once 'login.lib.php';
                break;
        }
    }
}
