# Struktura projektu Pretzel (mapa dla modelu LLM)

Ten plik opisuje, jak zbudowana jest strona klubu Pretzel (Sopot): gdzie co leży, którędy przechodzi żądanie, z jakich funkcji korzystać i jak wygląda baza danych z `baza-danych.sql`. Przeczytaj go przed zmianą kodu. Szczegóły wdrożenia i testów są w `docs/pretzel-redesign.md`, historia prac w `agents.md`.

- Stan opisu: 10 listopada 2026, gałąź `main` po scaleniu PR #15 (SEO: 404, przekierowania, hreflang, JSON-LD).
- Źródłem prawdy jest kod. Jeśli ten plik mówi co innego niż kod, wierz kodowi i popraw ten plik w tym samym commicie.
- `structure.md` jest blokowany w `.htaccess` (403) jak `agents.md` i `README.md`.

## 1. Najważniejsze w skrócie

| Co | Jak jest |
| --- | --- |
| Język i środowisko | PHP bez frameworka, bez Composera i bez procesu budowania. PDO + MariaDB/MySQL. Apache lub LiteSpeed z `.htaccess`. |
| Wersja PHP | **8.1+**. `PretzelMedia::detect()` używa stałej `IMAGETYPE_AVIF` (od PHP 8.1); na 8.0 każde wgranie obrazu w panelu kończy się błędem 500. Nagłówek dumpa podaje PHP 8.0.30, ale to wersja phpMyAdmina na hostingu, a nie potwierdzona wersja domeny. Składnia kodu (`match`, `str_starts_with`, `??=`, funkcje strzałkowe) działa od 8.0. |
| Hosting | dhosting, LiteSpeed, MariaDB 10.3.36. Serwer testowy za Basic Auth. Domena produkcyjna nieustalona. |
| Strona publiczna | `index.php` → `CLASS/PretzelSite.class.php` → widoki PHP w `templates/pretzel/`. |
| Panel | `/admin/pretzel` → `admin/index.php` → `CLASS/PretzelAdmin.class.php` → widoki w `admin/templates/panel/`. Smarty 4 obsługuje tylko logowanie i reset hasła. |
| Języki | PL i EN. Język rekordu `pages` to `pages.category` (1 = Polski, 3 = Angielski). Wydarzenia, FAQ i ustawienia mają kolumny lub klucze `_pl` i `_en`. |
| Strefa czasowa | `Europe/Warsaw` wszędzie (daty wydarzeń, statystyki, „nadchodzące”). |
| Konfiguracja | `env.php` (poza Gitem) ustawia zmienne przez `putenv()`. Panel ma osobny `admin/env.php`. |
| Martwy kod | `CLASS/MainPage.class.php`, `LIB/`, `templates/*.tpl`, `utils/php/`, stare pliki w `utils/css`, `utils/js`, `utils/images` (poza `pretzel/`) i `utils/pdf`. Usunięte w etapie porządków i przywrócone commitem 5f7fb9b. Nic ich nie ładuje. Nie rozwijaj ich i nie usuwaj bez zgody właściciela. |

## 2. Mapa katalogów i plików

Status: **aktywny** (używany przez stronę lub panel), **CLI** (tylko z wiersza poleceń), **zaślepka** (stary adres, który celowo zwraca 404 lub 410), **martwy** (nic go nie ładuje).

### Katalog główny

| Ścieżka | Status | Rola |
| --- | --- | --- |
| `index.php` | aktywny | Front controller strony: ładuje `env.php`, `DatabaseManager`, `GalleryPagination`, `PretzelContent`, `PretzelSite`, ustawia strefę czasu, wywołuje `(new PretzelSite())->render()`. |
| `.htaccess` | aktywny | HTTPS i brak `www`, blokady plików wewnętrznych, usuwanie ukośnika na końcu, przepisywanie adresów na `index.php?par1=…&par2=…&par3=…`, typy MIME, cache. |
| `env.php` | aktywny, poza Gitem | `putenv('HOST=…')`, `DB_NAME`, `USERNAME`, `PASSWORD`, opcjonalnie `PRETZEL_SITE_URL`. Nie commitować. |
| `robots.txt` | aktywny | `Disallow: /admin/`, `/weo/`. |
| `baza-danych.sql` | dane | Eksport phpMyAdmin z hostingu (6.11.2026). Tylko do nowej, pustej bazy (brak `DROP TABLE`). Zawiera hash hasła konta panelu: nigdy publicznie. |
| `README.md`, `agents.md`, `agent.md`, `structure.md` | dokumentacja | Opis projektu, dziennik etapów, wcześniejsza przebudowa, ta mapa. Zablokowane w `.htaccess`. |
| `docs/` | dokumentacja | `pretzel-redesign.md` (wdrożenie, panel, testy), `design-assets.md` (grafiki, licencje, efekty), `audit-20261021.md`, `prompt-seo-aktualizacja.md`. Część „Porządki” w `pretzel-redesign.md` opisuje usunięte pliki, które 5f7fb9b przywrócił. |
| `5.jpg`, `5-opis.jpg` | materiał | Projekt graficzny i jego opis. Zablokowane w `.htaccess`. |
| `mail.php` | zaślepka | Zwraca 410. Stary formularz SMTP innego klubu. |
| `pass.htpasswd` | stary plik | Zablokowany. Basic Auth w `.htaccess` jest zakomentowany. |
| `.gitlab-ci.yml` | wdrożenie | GitLab CI: `master` → produkcja, inne gałęzie → serwer testowy, przez `lftp mirror -R` (tylko dodaje i nadpisuje, nie kasuje plików na serwerze). |

### `CLASS/` (logika strony i panelu)

| Plik | Status | Rola |
| --- | --- | --- |
| `DatabaseManager.class.php` | aktywny | Jedno połączenie PDO z `getenv()`, `utf8mb4`, `ERRMODE_EXCEPTION`. Stare helpery SQL (patrz sekcja 5.1). |
| `PretzelContent.class.php` | aktywny | Dostęp do danych i bezpieczne adresy: ustawienia, zapytania, kategorie językowe, wydarzenia, zdjęcia, walidacja URL, obrazów i dźwięku. |
| `PretzelSite.class.php` | aktywny | Routing, język, SEO (title, description, canonical, hreflang, JSON-LD), przekierowania 301, menu, render widoków, licznik wyświetleń. |
| `GalleryPagination.class.php` | aktywny | Strona galerii po 25 zdjęć z numeracją. |
| `PretzelMedia.class.php` | aktywny | Biblioteka mediów: typy plików, rozpoznawanie po zawartości, czyszczenie SVG, ścieżki. |
| `PretzelStats.class.php` | aktywny | Odczyt statystyk z `pretzel_views` dla panelu. |
| `PretzelAdmin.class.php` | aktywny | Cały panel `/admin/pretzel`: sekcje, ładowanie danych, zapis (akcje POST), upload, sanitacja HTML, pomocnicze funkcje widoków. |
| `MainPage.class.php` | martwy | Kontroler dawnej strony Smarty. |

### `templates/pretzel/` (widoki strony; wykonywane w kontekście `PretzelSite`, więc `$this` to obiekt strony)

| Plik | Co renderuje |
| --- | --- |
| `header.php` | `<head>` (title, description, keywords, robots dla 404, canonical, hreflang, Open Graph, CSS, skrypty efektów, JSON-LD) i nagłówek z menu głównym oraz przełącznikiem języka. Dołącza `icons.php`. |
| `home.php` | Strona główna: hero, taśmy, 4 najbliższe wydarzenia, filtr brzmień, o klubie, zdjęcia, FAQ (4 pierwsze), przycisk muzyki. |
| `page.php` | Wszystkie inne widoki: lista wydarzeń, wydarzenie, galeria z paginacją, FAQ, kontakt, o klubie, rezerwacje i współpraca, treść podstrony z bazy, blog (`news`), 404. |
| `footer.php` | Stopka: kontakt, mapa, menu stopki, profile społecznościowe. |
| `event-card.php`, `filters.php`, `photos.php`, `faq.php`, `tapes.php` | Fragmenty dołączane przez `home.php` i `page.php`. |
| `icons.php` | Funkcja `pretzelIcon($name)`: wypisuje ikonę SVG (ścieżki wbudowane). |

### `utils/` (zasoby publiczne)

| Ścieżka | Status | Rola |
| --- | --- | --- |
| `utils/css/pretzel.css` | aktywny | Główny arkusz strony. |
| `utils/css/home-experience.css` | aktywny | Tylko strona główna. |
| `utils/css/fx.css` | aktywny | Warstwa efektów. |
| `utils/js/pretzel.js` | aktywny | Menu na telefonie, FAQ, lightbox zdjęć, wejścia elementów bez efektów, odliczanie na stronie wydarzenia. |
| `utils/js/fx/*.js` | aktywny | Moduły efektów rejestrowane przez `PretzelFX.register(name, setup)` z `fx-core.js`: `fx-core` (bramka ruchu, Lenis, wskaźnik, zegar 140 BPM), `fx-intro`, `fx-laser` (WebGL/OGL), `fx-tapes`, `fx-sound` (podkład Opus/MP3 na żądanie), `fx-type`, `fx-cursor`, `fx-scenes`, `fx-cards`. Kolejność ładowania: `PretzelSite::fxScripts()`. |
| `utils/vendor/` | aktywny | Lokalne GSAP (+ ScrollTrigger, SplitText, ScrambleText), Lenis, OGL. |
| `utils/images/pretzel/` | aktywny | Logo, favicon, tło, plakaty startowe, zdjęcia galerii (`gallery/` i `gallery/thumb/`), ziarno. |
| `utils/audio/pretzel/` | aktywny | `podklad.opus`, `podklad.mp3`. |
| `utils/fonts/pretzel/` | aktywny | Barlow Condensed Bold (OFL). |
| `utils/ajax/fetch-gallery-images.php` | zaślepka | Zwraca 410. |
| `utils/php/` (`helpers.php`, druga kopia PHPMailera), pozostałe pliki `utils/css`, `utils/js`, `utils/images`, `utils/pdf`, `utils/fonts/Brown-Light.*` | martwy | Pozostałości dawnej witryny. `utils/php` jest zablokowany w `.htaccess`; reszta jest publicznie dostępna. |

### `admin/` (panel)

| Ścieżka | Status | Rola |
| --- | --- | --- |
| `admin/.htaccess` | aktywny | Blokuje `CLASS`, `LIB`, `Smarty`, `templates`, `templates_c`, `env.php`, `setup.php`; przepisuje adresy na `admin/index.php?par1=…`; `utils/` obsługuje bez przepisywania. |
| `admin/index.php` | aktywny | Sesja (`LegacyRequestGuard::startSession`), walidacja `par1..par3`, CSRF starych formularzy, inicjalizacja Smarty, `new MainPage($controller, $par2, $par3)`. |
| `admin/env.php` | aktywny, poza Gitem | Konfiguracja bazy dla panelu; opcjonalnie zmienne SMTP resetu hasła. |
| `admin/setup.php` | aktywny | `$GLOBALS['admin_url'] = 'weo'` (stała dawnego panelu). |
| `admin/CLASS/MainPage.class.php` | aktywny | Router panelu: zalogowany → `pretzel.lib.php` albo 303 z dawnego adresu (`podstrony` → `?section=pages` itd.); niezalogowany → logowanie lub reset hasła. |
| `admin/CLASS/LegacyRequestGuard.class.php` | aktywny | Bezpieczna sesja, CSRF dawnych formularzy (`legacy_csrf`), `fail()`, dopisywanie tokenu do formularzy. |
| `admin/CLASS/DatabaseManager.class.php` | aktywny | Kopia połączenia PDO dla panelu (`insertSql` zwraca `lastInsertId`). |
| `admin/LIB/*.lib.php` | aktywny | `login`, `przypomnij-haslo`, `zmien-haslo`, `head-login`, `menu` (Smarty) oraz `pretzel.lib.php`, który ładuje klasy i wywołuje `(new PretzelAdmin())->render()`. |
| `admin/templates/*.tpl` | aktywny | Szablony Smarty logowania i resetu hasła. |
| `admin/templates/panel/*.php` | aktywny | Widoki panelu (`$this` to `PretzelAdmin`): `layout.php` (szkielet, menu sekcji, komunikaty), po jednym pliku na sekcję (`dashboard`, `stats`, `events`, `gallery`, `media`, `faq`, `settings`, `pages`, `menu`, `users`), `stats-summary.php` (wspólny dla Pulpitu i Statystyk), `seo.php` (blok „Ustawienia SEO”), `media-field.php` (pole pliku), `media-picker.php` (okno biblioteki). |
| `admin/utils/panel.css`, `admin/utils/panel.js` | aktywny | Wygląd i usprawnienia panelu. Formularze działają bez JS. `panel.js` zawiera m.in. `openMediaPicker({kind, multiple, format, title})`, zapis w tle, przeciąganie (Sortable), TinyMCE. |
| `admin/utils/tinymice/`, `admin/utils/vendor/sortable/`, `admin/utils/vendor/lucide/` | aktywny | TinyMCE (edytor treści podstron), Sortable 1.15.6, ikony Lucide (wstawiane przez `PretzelAdmin::icon()`). |
| `admin/utils/captcha/captcha.php` | aktywny | Obrazek captcha logowania (`$_SESSION['captcha']`, ważny 5 minut). |
| `admin/utils/php/sendMailRestartPassword.php` | aktywny | `pretzelPasswordResetMailConfig()` i `pretzelSendPasswordResetMail()` (PHPMailer z `phpmailer/src`). |
| `admin/php.php` | zaślepka | Zwraca 404. |
| `admin/Smarty/`, `admin/templates_c/` | poza Gitem | Biblioteka Smarty 4 i skompilowane szablony. Muszą istnieć na serwerze. |

### Pozostałe

| Ścieżka | Status | Rola |
| --- | --- | --- |
| `uploads/` | aktywny | Pliki z panelu: `uploads/pretzel/<24 znaki hex>.webp` (także `.avif`, `.svg`, `.mp3`, `.opus`) i miniatury `uploads/thumb/pretzel/`. Poza Gitem. `uploads/.htaccess` blokuje wykonywanie skryptów. |
| `phpmailer/src/` | aktywny | PHPMailer używany przez reset hasła. |
| `scripts/` | CLI | Migracje i narzędzia (sekcja 7). Zablokowany w `.htaccess`; każdy skrypt kończy się 404 poza CLI. |
| `migrations/` | CLI | `20261021_pretzel.sql` (tabele `pretzel_*`), `pretzel-content.json` (treści startowe), `20261021-media.json` (manifest zdjęć). |
| `tests/` | test | Testy PHP i Python (sekcja 9). |
| `LIB/`, `templates/*.tpl` | martwy | Dawna strona Smarty. Zablokowane w `.htaccess`. |

## 3. Przepływ żądania: strona publiczna

1. **`.htaccess`** (kolejność ma znaczenie):
   1. `www.` → 301 na domenę bez `www`; HTTP → 301 na HTTPS (uwzględnia `X-Forwarded-Proto`).
   2. 403 dla katalogów wewnętrznych (`CLASS`, `LIB`, `templates`, `scripts`, `migrations`, `tests`, `docs`, `phpmailer`, `utils/php`, `admin/CLASS` itd.), plików z kropką, `agents.md`, `README.md`, `structure.md`, `5.jpg`, `pass.htpasswd`, każdego `.sql`, `env.php`, `setup.php`.
   3. `/admin…` przechodzi do `admin/.htaccess`.
   4. Adres kończący się `/` (poza istniejącymi katalogami) → jeden 301 na adres bez ukośnika.
   5. Istniejące pliki są serwowane bezpośrednio.
   6. 1–3 segmenty `[a-zA-Z0-9_.-]` (w 2. i 3. także przecinek) → `index.php?par1=…&par2=…&par3=…` z zachowaniem query (`QSA`).
   7. `ErrorDocument 404` → `/index.php?par1=blad404`.
2. **`index.php`** tworzy `PretzelSite`.
3. **`PretzelSite::__construct()`**:
   1. `withoutTrailingSlash($_SERVER)`: jeśli ścieżka kończy się `/`, ustawia `$redirect` i kończy (zapas na serwery, gdzie reguła z `.htaccess` nie zadziałała).
   2. Wczytuje `settings`, opublikowane FAQ i `routePages()`.
   3. Dzieli `REQUEST_URI` na segmenty (`requestSegments()`). Dla `/index.php` używa `par1..par3`.
   4. Ustala język: `?lang=pl|en` ma pierwszeństwo, potem `defaultLanguage($first)`, a gdy adres pasuje do rekordu tylko w jednym języku, wygrywa język tego rekordu.
   5. Ustala trasę (`$route`) według tabeli poniżej.
   6. Ładuje dane trasy: wydarzenia (`home`: 4 nadchodzące; `events`: wszystkie opublikowane z filtrem `?genre=`), zdjęcia (`home`: 6 losowych z galerii 40; `gallery`: strona `?page=` po 25).
   7. `olderAddressRedirect($_SERVER)`: jeśli żądany adres różni się od kanonicznego (numer rekordu, alias, zbędne `?lang=`), ustawia 301 na adres kanoniczny, zachowując pozostałe parametry (`genre`, `page`, `utm_*`).
4. **`render()`**: przy `$redirect` wysyła 301 i nic więcej. W przeciwnym razie `header.php` + (`home.php` albo `page.php`) + `footer.php`, a na końcu `recordView()` zapisuje wyświetlenie.

### Trasy (`$route`)

| Trasa | Przykładowe adresy | Skąd dane | Uwagi |
| --- | --- | --- | --- |
| `home` | `/`, `/en` (aliasy: `start`, `de`, `it`, `sv`, `es`, `fr`, `nor`) | `pages` z `route='home'` (id 1 PL, 93 EN), `pretzel_settings` | Adresy `/` i `/en` są stałe (`LEGACY_URLS`); `pages.url` (`start`, `en`) nie jest używany w linkach. |
| `events` | `/wydarzenia`, `/events` (+ alias `imprezy`) | `pretzel_events` | `?genre=` filtruje po `PretzelContent::GENRES`. |
| `event` | `/wydarzenia/{slug}`, `/events/{slug}` | `pretzel_events` (`slug`, `is_published=1`) | Drugi segment `6` oznacza listę (stary numer rekordu). |
| `about`, `gallery`, `faq`, `contact`, `booking`, `collaboration`, `rules`, `privacy` | adres z `pages.url` danego języka, np. `/o-klubie`, `/about-us` | `pages` z `route=…` i `category` języka | Każda trasa ma też stare aliasy (`routeAliases()`) i dopuszcza numer rekordu jako drugi segment (`/kontakt/31`); oba prowadzą 301 na adres kanoniczny. Rekord nieopublikowany daje 404 (wyjątek: `faq` bez rekordu działa). |
| `news` | `/blog`, `/blog/7`, `/blog/{id}/{url}` | `pages` z `route='news'` (id 7) i `type='news'` | Wycofany blog. Nie ma przekierowań starych adresów. |
| `page` | `/{pages.url}`, opcjonalnie `/{url}/{id}` | `pages` typu `subpage` lub `news`, opublikowane, bez `route` | Własne podstrony z panelu. Adres nie może być zarezerwowany (`reservedPageSlugs()`). |
| `404` | wszystko inne, `blad404` | – | Kod 404, `noindex, follow`, brak canonical i hreflang, wyświetlenie nie jest liczone. |

### Adresy kanoniczne i linki

- Linki generuj wyłącznie przez `$this->url($route, $lang)`, `$this->eventUrl($event, $lang)`, `$this->paginationUrl($n)` i `$this->withQuery($url, [...])`. Adresy podstron pochodzą z bazy (`pages.url`) i zmieniają się w panelu.
- Dwie wersje językowe jednej trasy mogą mieć ten sam `url` (dziś tylko `faq`, rekordy 914 i 915). Wtedy wersja nie domyślna dostaje `?lang=` (`/faq?lang=en`), a domyślną wskazuje `defaultLanguage()`.
- `canonical()` = `siteUrl()` + `canonicalPath()`. `siteUrl()` bierze `PRETZEL_SITE_URL` (tylko `https://domena`), a bez niego schemat i host z żądania.

## 4. Przepływ żądania: panel

1. `admin/.htaccess` → `admin/index.php?par1=…`.
2. `admin/index.php`: start sesji, walidacja `par1..par3` (400 przy złym formacie), dla POST spoza panelu `pretzel` i logowania sprawdza `legacy_csrf`, ładuje Smarty, tworzy `admin/CLASS/MainPage`.
3. `MainPage`:
   - niezalogowany: `head-login` + `menu`, potem `login` (domyślnie), `przypomnij-haslo` albo `zmien-haslo/{token}`;
   - zalogowany i `par1` to `pretzel` lub `start` bez akcji: `pretzel.lib.php` → `PretzelAdmin`;
   - zalogowany, inny adres: 303 na `/admin/pretzel?section=…` (mapa `MOVED`).
4. **Logowanie** (`admin/LIB/login.lib.php`): captcha (5 min) + `login_csrf` + `password_verify()` na `users.password`. Po sukcesie `session_regenerate_id()`, `$_SESSION['login']`, `$_SESSION['logged_in']=true`, przekierowanie na `/admin/pretzel`.
5. **Reset hasła**: wymaga zmiennych `PRETZEL_SMTP_HOST`, `PRETZEL_SMTP_USERNAME`, `PRETZEL_SMTP_PASSWORD`, `PRETZEL_SMTP_FROM`, `PRETZEL_RESET_BASE_URL` (https) i opcjonalnie `PRETZEL_SMTP_PORT` (domyślnie 587). Bez nich formularz mówi, że odzyskiwanie jest niedostępne. Token: 64 znaki hex w `users.password_hash_link`, ważny 20 minut (`hash_expire`). Login konta musi być adresem e-mail.
6. **`PretzelAdmin::__construct()`**:
   1. Bez `$_SESSION['logged_in']` → 403.
   2. POST z `logout` → wylogowanie.
   3. Ustawia ciasteczko `pretzel_staff=1` (400 dni), żeby wizyty personelu nie liczyły się w statystykach.
   4. Sekcja z `?section=` (klucze `SECTIONS`, domyślnie `dashboard`), token `$_SESSION['pretzel_csrf']`.
   5. POST: pole `csrf` musi pasować, potem `save()`: transakcja + `applyAction()`. Po sukcesie przekierowanie (lub JSON przy nagłówku `X-Pretzel-Ajax: 1`).
   6. GET: `loadRecords()` dla sekcji; `?id=N` lub `?new=1` otwiera edytor; `?section=media&format=json` zwraca bibliotekę jako JSON dla okna wyboru.

### Adresy panelu

| Adres | Co pokazuje |
| --- | --- |
| `/admin` | Logowanie. |
| `/admin/pretzel` | Pulpit (`dashboard`). |
| `/admin/pretzel?section=stats&month=YYYY-MM` | Statystyki wybranego miesiąca. |
| `/admin/pretzel?section=events&id=N#editor`, `&new=1#editor` | Edytor wydarzenia. Tak samo dla `faq` i `pages`. |
| `/admin/pretzel?section=gallery&page=N` | Galeria po 50 zdjęć na stronę panelu. |
| `/admin/pretzel?section=media&type=image\|audio\|unused&q=…&page=N` | Biblioteka mediów po 40 plików. |
| `/admin/pretzel?section=settings`, `menu`, `users` | Ustawienia strony głównej i kontaktu, menu, konta. |

### Akcje POST (`applyAction()`)

Każdy formularz wysyła `csrf`, `action` i zwykle `id`. Akcja działa tylko w swojej sekcji (`?section=`).

| Sekcja | `action` | Co robi |
| --- | --- | --- |
| `settings` | `settings` | Zapisuje wszystkie klucze `pretzel_settings` (walidacja e-maili, `https`, wymaganych tekstów), obrazy `hero_background` i `about_image`, podkład `soundtrack_opus`/`soundtrack_mp3` oraz SEO stron głównych PL/EN (`pages` z `route='home'`). |
| `events` | `event` | Dodaje lub zapisuje wydarzenie (slug `[a-z0-9-]`, data `Y-m-d\TH:i`, brzmienia z listy, plakat wymagany, `ticket_url` https, SEO per język). Zapis z edytora zeruje `is_demo`. |
| `events` | `duplicate` | Tworzy nieopublikowaną kopię (`…-kopia`, `…-kopia-2`). |
| `events`, `faq` | `delete` | Usuwa rekord (plakat trafia do sprzątania plików). |
| `events`, `pages`, `faq` | `toggle_visibility` | Przełącza `is_published` („oczko”). Listy (`events`, `gallery`, `faq` jako strony) są zawsze widoczne. |
| `faq` | `faq`, `move_faq`, `reorder_faq` | Zapis pytania, strzałki góra/dół, kolejność po przeciągnięciu. |
| `pages` | `page` | Zapis podstrony: adres `[a-z0-9-]`, unikalny (poza parą PL/EN tej samej trasy), niezarezerwowany; treść przez `cleanHtml()`; język (`category`); grupa „Menu” w edytorze. Strony tras `list` zachowują treść i tytuł (tytuł galerii można zmienić) i są zawsze opublikowane. |
| `pages` | `editor_image`, `delete_page` | Obraz z edytora TinyMCE (JSON `location`); usunięcie własnej podstrony (strony tras i ukryte są chronione) razem z jej pozycjami menu. |
| `gallery` | `gallery`, `gallery_from_library`, `photo`, `move_photo`, `reorder_photos`, `delete_photo` | Wgranie 1–25 zdjęć, dodanie z biblioteki, podpis, kolejność, usunięcie (wiersz w galerii 40; plik zostaje, jeśli jest w bibliotece). |
| `media` | `media_upload`, `media_title`, `media_delete` | Wgranie plików do biblioteki (po jednym na żądanie z JS), nazwa, usunięcie (zablokowane, gdy plik jest używany). |
| `menu` | `menu_add`, `menu_save`, `menu_delete`, `move_menu`, `reorder_menu`, `toggle_visibility` | Pozycje menu głównego i stopki. |
| `users` | `user_add`, `user_password`, `user_delete` | Konta: login e-mail, hasło 12–64 znaków, nie można usunąć siebie ani ostatniego konta. |

Kody błędów zapisu: `InvalidArgumentException` → 422 (komunikat dla użytkownika), `OutOfBoundsException` → 404, brak CSRF → 403, za duże pliki → 413, `PDOException` → 422 (1062: zajęty adres, 1366: znak spoza `utf8`, np. emoji), inne → 500. Wszystkie zmiany w jednej transakcji; przy błędzie nowo zapisane pliki są kasowane.

## 5. Funkcje do wykorzystania

Sygnatury są skrócone. „Statyczna” oznacza wywołanie `Klasa::metoda()`.

### 5.1 `DatabaseManager`

| Funkcja | Opis |
| --- | --- |
| `getConnection()` (statyczna) | Zwraca współdzielony obiekt PDO. Używaj w nowym kodzie przez `PretzelContent::db()`. |
| `selectSql($sql)`, `selectSqlGroup($sql)`, `selectSqlGroupAndCountRows($sql)`, `updateSql($table, $set, $where)`, `deleteSql($table, $where)`, `insertSql($table, $set, $duplicateKey)`, `incrementValue(...)` | Stare helpery. `$where` i `$sql` są wklejane do zapytania bez parametrów, więc nie podawaj im danych od użytkownika. W nowym kodzie używaj zapytań z parametrami (`PretzelContent::query()`). |

### 5.2 `PretzelContent` (statyczne)

| Element | Opis |
| --- | --- |
| `GENRES` | Lista brzmień wydarzeń: `HARD TECHNO`, `TECHNO`, `HOUSE`, `HARDGROOVE`, `BOUNCE`, `INDUSTRIAL`, `SCHRANZ`, `JUNGLE`, `DOWNTEMPO`, `TECH HOUSE`, `ELECTRO`. |
| `SOCIAL_PROFILES` | Klucze ustawień profili: `instagram_url`, `facebook_url`, `tiktok_url`, `youtube_url`, `soundcloud_url` → [nazwa, przykład]. |
| `db()` | PDO. |
| `settings()` | Wszystkie ustawienia jako `[setting_key => value]`. |
| `query($sql, $params = [])` | Zapytanie przygotowane, wynik `fetchAll(FETCH_ASSOC)`. Podstawowy sposób czytania danych. |
| `languageCategoryId('pl'\|'en')` | Id kategorii języka (`pages_categories`, po nazwie „Polski”/„Angielski”). Wyjątek, gdy brak. |
| `languageForCategory($id)` | `'pl'`, `'en'` albo `null`. |
| `safeUrl($value, $fallback = '')` | Przepuszcza tylko ścieżkę lokalną (`/…`, bez `//` i `..`) albo `https://` bez loginu i hasła. |
| `image($path, $fallback)` | Lokalny, istniejący plik obrazu albo `$fallback`. Zewnętrzne obrazy są odrzucane. |
| `photoImage($name, $thumb = false)` | Adres zdjęcia z `images.name` (względnego do `/uploads/` albo `/utils/images/pretzel/…`), opcjonalnie miniatury. |
| `audio($path)` | Lokalny plik `.mp3`/`.opus` z `/uploads` lub `/utils/audio` albo `''`. |
| `events($genre = '', $limit = null, $upcoming = false)` | Opublikowane wydarzenia: najpierw nadchodzące rosnąco, potem minione malejąco. |
| `photos($random = false, $limit = 6)` | Zdjęcia galerii 40. |
| `demoPhotos()` | Zdjęcia zastępcze, gdy galeria jest pusta. |

### 5.3 `PretzelSite`

Stałe i właściwości:

| Element | Opis |
| --- | --- |
| `FX_VERSION` | Wersja do `?v=` w CSS i JS strony. Zmień ją przy każdej zmianie tych plików. |
| `MENU_ROUTES` | Trasy, które mogą być w menu, z domyślnymi nazwami PL/EN. |
| `MENUS` | `main` (Menu główne), `footer` (Stopka). |
| `$lang`, `$route`, `$settings`, `$page`, `$event`, `$events`, `$photos`, `$faq`, `$genre`, `$pagination`, `$redirect`, `$routePages` | Stan bieżącego widoku, dostępny w szablonach przez `$this`. |

Funkcje statyczne:

| Funkcja | Opis |
| --- | --- |
| `routeAliases()` | Trasa → lista starych i dodatkowych adresów (pierwszy segment). |
| `reservedPageSlugs()` | Adresy, których nie może dostać własna podstrona. |
| `defaultLanguage($first)` | Język adresu bez `?lang=`. |
| `routePages()` | `[route][lang] => wiersz pages` dla rekordów z `route`. Przed migracją SEO używa stałych id. |
| `routePath($pages, $route, $lang)` | Ścieżka trasy w języku albo `null`. |
| `menuRows()` | Wiersze `pretzel_menu` albo `null`, gdy tabeli nie ma. |
| `defaultTitle($route, $lang, $pageTitle)`, `defaultDescription($route, $lang, $settings)` | Teksty SEO, gdy rekord ich nie ma. |
| `siteUrl()` | `https://domena` z `PRETZEL_SITE_URL` albo z żądania; `''` przy złym hoście. |
| `withoutTrailingSlash($server)` | Adres bez ukośnika na końcu albo `null`. |
| `countableRequest($server, $cookies)` | Czy liczyć wyświetlenie (GET, nie robot, nie prefetch, nie personel). |

Funkcje obiektu (do użycia w szablonach):

| Funkcja | Opis |
| --- | --- |
| `e($value)` | Escapowanie HTML. Każdą wartość z bazy wypisuj przez `e()`. |
| `t($pl, $en)` | Tekst w bieżącym języku. |
| `setting($key)` | Ustawienie w bieżącym języku: najpierw `{key}_{lang}`, potem `{key}`. |
| `soundtrack()` | Pliki podkładu `[format => [url, type]]`; pusta tablica ukrywa przycisk muzyki. |
| `menu('main'\|'footer')` | Linki menu: `label`, `href`, `current`, `newTab`. Pomija ukryte pozycje, ukryte strony i pozycje bez nazwy w danym języku. |
| `url($route, $lang = null)` | Adres trasy (`home`, `events`, `about`…, `page`, `event`). |
| `eventUrl($event, $lang = null)` | Adres wydarzenia pod adresem listy wydarzeń. |
| `withQuery($url, $params)`, `paginationUrl($page)` | Dodanie parametrów do adresu, adres strony galerii. |
| `photoUrl($photo, $thumb = false)` | Adres zdjęcia lub miniatury. |
| `dateParts($date)`, `dateBadge($date)`, `eventStart($event, $now = null)` | Data wydarzenia: części, ramka daty, start z etykietą (dziś, jutro, za N dni, trwa teraz przez 8 godzin, odbyło się). |
| `title()`, `description()`, `keywords()` | Meta dane widoku (rekord SEO, wydarzenie albo wartości domyślne). |
| `canonicalPath()`, `canonical()` | Ścieżka i pełny adres kanoniczny; `''` na 404. |
| `olderAddressRedirect($server)` | Adres 301 dla starego adresu albo `null`. |
| `languageAlternates()` | `['pl' => …, 'en' => …, 'x-default' => …]` tylko gdy obie wersje istnieją i są opublikowane. |
| `nightClubJsonLd()` | JSON-LD `NightClub` na `home` i `contact` z danych panelu; nic nie jest zgadywane. |
| `fxScripts()` | Lista skryptów efektów z `?v=`. |
| `render()`, `recordView($server, $cookies)` | Wysłanie strony i zapis wyświetlenia. |

### 5.4 `GalleryPagination`

`load($galleryId, $requestedPage)` (statyczna) zwraca `['images' => [...], 'pagination' => ['current', 'total', 'previous', 'next', 'pages']]`; 25 zdjęć na stronę, `null` w `pages` oznacza wielokropek.

### 5.5 `PretzelMedia` (statyczne)

| Element | Opis |
| --- | --- |
| `GALLERY_URL` | `biblioteka-mediow`: `pages.url` rekordu biblioteki (id 916 w dumpie). |
| `TYPES` | Rozszerzenie → [rodzaj `image`/`audio`, etykieta]. JPG i PNG są zapisywane jako WebP. |
| `MAX_IMAGE_BYTES`, `MAX_AUDIO_BYTES` | 8 MB i 20 MB. |
| `galleryId($pdo)` | Id rekordu biblioteki albo `null` przed migracją. |
| `url($name)`, `nameFromUrl($url)` | Zamiana `images.name` ↔ adres publiczny. |
| `extension()`, `kind()`, `label()` | Rozszerzenie, rodzaj, etykieta. |
| `detect($file, $originalName)` | Format po zawartości: `[format, rozszerzenie zapisu]`; wyjątek dla nieobsługiwanych plików. Wymaga PHP 8.1+ (`IMAGETYPE_AVIF`). |
| `cleanSvg($svg)` | Biała lista elementów i atrybutów SVG; usuwa skrypty, zdarzenia, linki zewnętrzne. |
| `localFile($url, $kinds)` | Adres lokalnego pliku biblioteki albo `''`. |

### 5.6 `PretzelStats`

`new PretzelStats($pdo, $today = null)`; `$available` jest `false`, gdy nie ma `pretzel_views`. Metody: `monthStart($ym)`, `firstMonth()`, `monthName()`, `dayName()`, `total($from, $to)`, `daily($month)` (`[dzień => wyświetlenia|null]`), `items($kind, $from, $to, $limit)` (`[[item_id, views], ...]`), `itemMap($kind, $from, $to)`.

### 5.7 `PretzelAdmin` (funkcje publiczne dla widoków panelu)

| Funkcja | Opis |
| --- | --- |
| `SECTIONS`, `ROUTE_PAGES`, `HIDDEN_ROUTES` (`home`, `news`), `HIDDEN_PAGES` (`[19]`), `VERSION` | Sekcje menu panelu; strony tras z nazwą, miejscem w menu i typem (`text`: edytowalna treść, `list`: treść budowana z danych); strony ukryte w panelu; wersja `?v=` CSS i JS panelu. |
| `e()`, `field($key)`, `csrf()`, `label($key)` | Escapowanie, wartość pola edytowanego rekordu, ukryte pole CSRF, nazwa pola. |
| `icon($name)`, `visibilityToggle($id, $live, $name)` | Ikona Lucide, przycisk „oczko”. |
| `groupStart($title, $id, $open, $hint, $class)`, `groupEnd()`, `seoBlock($groups, $help)`, `mediaField($name, $value, $label, $kind, $help, $options)` | Zwijane grupy formularza, blok SEO, pole pliku z biblioteką. |
| `views($n)`, `viewsCell($id)`, `plural($n, $one, $few, $many)`, `eventDate($value)`, `isUpcoming($value)`, `fileSize($bytes)` | Formatowanie liczb, dat i rozmiarów po polsku. |
| `pageLink($row)`, `eventLink($row, $lang)`, `eventsPath($lang)`, `pageLanguage($row)`, `routeRecord($route, $lang)`, `pageById($id)`, `isHiddenPage($row)`, `seoDefaults($row)`, `customPages()` | Adresy i dane stron dla list i edytorów. |
| `menuPlaces($kind, $target)`, `menuBadges($kind, $target)`, `menuItem($row)` | Gdzie strona jest w menu i jak pozycja menu wygląda w panelu. |
| `mediaItem($row, $usage)`, `mediaQuery($change)`, `mediaTitle($url)`, `serverUploadLimit()` | Dane pliku biblioteki, adres widoku biblioteki, nazwa pliku, limit serwera. |

Ważne funkcje prywatne: `upload($file, $kinds)` → `storeMedia()` (`storeImage()`: WebP do 1920 px szerokości, miniatura 480 px, obrót EXIF; `storeAvif()`; SVG przez `cleanSvg()`) → `registerMedia()` (każdy wgrany plik trafia też do biblioteki). `cleanHtml($html)`: biała lista tagów treści podstron. `removeUnreferencedImage($path)`: kasuje plik z `uploads/pretzel` tylko wtedy, gdy nie używa go żaden wiersz `images`, plakat, ustawienie ani treść strony. `move()`: kolejność strzałkami.

### 5.8 Inne funkcje

| Funkcja | Plik | Opis |
| --- | --- | --- |
| `pretzelIcon($name)` | `templates/pretzel/icons.php` | Ikona SVG strony. |
| `LegacyRequestGuard::startSession()`, `validCsrf()`, `fail($status, $message)`, `positiveInt($value)`, `validateLegacyFields()`, `decorateForms($html)` | `admin/CLASS/LegacyRequestGuard.class.php` | Sesja i ochrona dawnych formularzy panelu. |
| `pretzelPasswordResetMailConfig()`, `pretzelSendPasswordResetMail($to, $token, $config)` | `admin/utils/php/sendMailRestartPassword.php` | Konfiguracja i wysyłka resetu hasła. |
| `PretzelFX.register(name, setup)`, `PretzelFX.beat`, `PretzelFX.pointer` | `utils/js/fx/fx-core.js` | Rejestr modułów efektów, zegar rytmu, pozycja wskaźnika. |
| `openMediaPicker({kind, multiple, format, title})` | `admin/utils/panel.js` | Okno wyboru plików z biblioteki; zwraca `Promise` z wybranymi plikami albo `null`. |

## 6. Baza danych (`baza-danych.sql`)

Eksport phpMyAdmin 5.1.0 z MariaDB 10.3.36, baza `air3sh_pretzels`, 6 listopada 2026. 16 tabel, silnik InnoDB. **Nie ma kluczy obcych**: powiązania istnieją tylko w kodzie, więc spójność pilnuje panel (np. usunięcie podstrony kasuje jej pozycje menu).

Kodowanie: tabele `pretzel_*` mają `utf8mb4_unicode_ci`; `pages`, `images`, `users` mają `utf8` z `utf8_polish_ci`; `pages_categories` i stare tabele mają `utf8`. Połączenie to `utf8mb4`. W kolumnach `utf8` nie zapiszesz emoji (błąd 1366, panel pokazuje czytelny komunikat).

### 6.1 Diagram powiązań

```mermaid
erDiagram
    pages_categories ||--o{ pages : "category = id (język)"
    pages ||--o{ images : "id = id_gallery (typ gallery: 40, 916)"
    pages ||--o| pretzel_content_backup : "id = page_id"
    pages ||--o{ pretzel_menu : "kind='page' target = id, kind='route' target = route"
    pages ||--o{ pretzel_views : "kind='page': item_id = id"
    pretzel_events ||--o{ pretzel_views : "kind='event': item_id = id"
    pretzel_settings }o--o{ images : "value = ścieżka pliku (tło, zdjęcie, podkład)"
    pretzel_events }o--o| images : "poster = ścieżka pliku"
```

### 6.2 Tabele używane przez aplikację

#### `pages`: podstrony, strony tras i kontenery galerii (25 wierszy, AUTO_INCREMENT 917)

| Kolumna | Typ | Znaczenie |
| --- | --- | --- |
| `id` | int, PK | Numer rekordu. Stare adresy mogą go zawierać (`/kontakt/31`). |
| `url` | varchar(255) | Adres bez ukośnika, `[a-z0-9-]`. Nie ma unikalnego indeksu; panel pilnuje, żeby był unikalny (wyjątek: para PL/EN jednej trasy). |
| `route` | varchar(32), NULL | Trasa strony klubu: `home`, `events`, `news`, `about`, `gallery`, `faq`, `contact`, `booking`, `collaboration`, `rules`, `privacy`. `NULL` dla własnych podstron i galerii. **UNIQUE (`route`, `category`)**: jeden rekord na trasę i język. |
| `title` | varchar(255) | Nazwa strony (nagłówek). |
| `title_seo` | varchar(255) | `<title>`; pusty = `PretzelSite::defaultTitle()`. |
| `content` | text | HTML treści (po `cleanHtml()`). Dla tras typu `list` nie jest pokazywany. |
| `description` | varchar(1500) | Meta description. |
| `keywords` | varchar(2500) | Słowa kluczowe rozdzielone „, ”. |
| `type` | varchar(255) | `subpage` (strony), `gallery` (kontenery zdjęć), `news` (wpisy bloga; w dumpie brak). |
| `category` | int | Język: `pages_categories.id` (1 Polski, 3 Angielski). Dla galerii 0. |
| `is_published` | tinyint | 1 = widoczna na stronie. |
| `created_at` | datetime | Używane do sortowania wpisów `news`. |
| `img`, `img_title`, `content_short`, `show_in_menu`, `who_fill`, `visit`, `queue`, `queue_menu`, `is_hide`, `event_date` | różne | Kolumny dawnej strony. Aktywny kod ich nie czyta. Przy `INSERT` trzeba podać `show_in_menu` i `who_fill` (NOT NULL bez domyślnej wartości); panel wpisuje 0 i 1. Menu pochodzi z `pretzel_menu`, nie z `show_in_menu`. |

Indeksy: PK `id`, UNIQUE `route` (`route`, `category`).

#### `pages_categories`: języki stron (8 wierszy)

`id`, `name`, `url` (nieużywany). Wiersze: 1 Polski, 2 Niemiecki, 3 Angielski, 4 Włoski, 5 Francuski, 6 Norweski, 7 Hiszpański, 8 Szwedzki. Kod rozpoznaje tylko „Polski” i „Angielski” po nazwie (`PretzelContent::languageCategoryId()`).

#### `images`: zdjęcia galerii i biblioteka mediów (28 wierszy, AUTO_INCREMENT 4851)

| Kolumna | Znaczenie |
| --- | --- |
| `id` | PK. |
| `name` | Plik: względny do `/uploads/` (`pretzel/<hex>.webp`) albo bezwzględny (`/utils/images/pretzel/...`, `/utils/audio/pretzel/...`). Zamiana na adres: `PretzelMedia::url()`. |
| `title` | Podpis zdjęcia (alt) albo nazwa pliku w bibliotece. |
| `id_gallery` | `pages.id` rekordu typu `gallery`: **40** = galeria na stronie (główna i `/galeria`), **916** = biblioteka mediów (szukana po `url='biblioteka-mediow'`, nie po id). 41 (`slider`) jest pusty i nieużywany. |
| `queue` | Kolejność w galerii lub bibliotece. |
| `id_realestate` | Pozostałość dawnej strony, zawsze `NULL`. |
| `created_at` | Data dodania. |

Ten sam plik może mieć wiersz w galerii 40 i w bibliotece 916 (dziś 11 zdjęć galerii jest w obu). Usunięcie z galerii kasuje tylko wiersz; plik znika z dysku dopiero, gdy nic go nie używa.

#### `pretzel_events`: wydarzenia (4 wiersze, AUTO_INCREMENT 7)

| Kolumna | Znaczenie |
| --- | --- |
| `id` | PK. |
| `title` | Nazwa. |
| `slug` | Adres `/wydarzenia/{slug}`, **UNIQUE**, `[a-z0-9-]`, nie może być `6`. |
| `starts_at` | Start w czasie polskim (datetime). |
| `lineup` | Tekst lineupu. |
| `genres` | Lista z `PretzelContent::GENRES` rozdzielona przecinkami (`FIND_IN_SET`). |
| `description_pl`, `description_en` | Opis. |
| `poster` | Ścieżka plakatu (lokalny obraz). |
| `ticket_url` | Link do biletów (https) albo pusty. |
| `is_published` | 1 = na stronie. |
| `is_demo` | 1 = wydarzenie startowe do zastąpienia; Pulpit przypomina o nim. |
| `seo_title_pl/en`, `seo_description_pl/en`, `seo_keywords_pl/en` | SEO per język; puste = nazwa i opis. |
| `created_at` | timestamp. |

Indeksy: PK, UNIQUE `slug`, KEY (`is_published`, `starts_at`). W dumpie są 4 wydarzenia startowe (`is_demo=1`), wszystkie nieopublikowane: `pretzel-goes-hard`, `no-sad-techno`, `basement-house`, `tribute-to-crystal-castles`.

#### `pretzel_faq`: pytania (8 wierszy)

`id`, `question_pl`, `answer_pl`, `question_en`, `answer_en`, `sort_order`, `is_published` (domyślnie 1). Strona główna pokazuje 4 pierwsze opublikowane.

#### `pretzel_menu`: menu główne i stopka (7 wierszy)

| Kolumna | Znaczenie |
| --- | --- |
| `id` | PK (unsigned). |
| `menu` | `main` albo `footer`. |
| `kind` | `route` (strona klubu), `page` (własna podstrona), `link` (dowolny adres). |
| `target` | Dla `route`: klucz trasy (`events`…); dla `page`: `pages.id` jako tekst; dla `link`: adres `/…` albo `https://…`. |
| `label_pl`, `label_en` | Własne nazwy; puste = nazwa domyślna (`MENU_ROUTES` albo tytuł podstrony). Bez nazwy w danym języku pozycja się nie pokazuje. |
| `sort_order` | Kolejność w obrębie menu. |
| `is_visible` | 1 = widoczna. |
| `new_tab` | Tylko dla `link`. |

Indeks: KEY `menu_order` (`menu`, `sort_order`). W dumpie: `main` = events, about, gallery, faq, contact; `footer` = rules, privacy. Pozycja `route` znika, gdy rekord strony w danym języku jest nieopublikowany.

#### `pretzel_settings`: ustawienia strony (27 wierszy)

`setting_key` (PK), `value` (text). Klucze z sufiksem `_pl`/`_en` mają wersje językowe (`PretzelSite::setting()` wybiera właściwą).

| Klucz | Znaczenie |
| --- | --- |
| `hero_title_pl/en`, `hero_accent_pl/en`, `hero_subtitle_pl/en`, `hero_location_pl/en` | Nagłówek strony głównej (wymagane). |
| `hero_background` | Tło strony głównej (lokalny obraz). |
| `about_title_pl/en`, `about_accent_pl/en`, `about_summary_pl/en` | Sekcja „O klubie” na głównej (wymagane). |
| `about_image` | Zdjęcie sekcji „O klubie”. |
| `address` | Adres klubu („ul. Kościuszki 16, Sopot”). JSON-LD dzieli go na ulicę i miasto po ostatnim przecinku. |
| `email`, `booking_email` | E-maile kontaktowe (walidowane). |
| `map_url` | Link do mapy (https, wymagany). |
| `instagram_url`, `facebook_url`, `tiktok_url`, `youtube_url`, `soundcloud_url` | Profile w stopce i `sameAs` JSON-LD; puste są pomijane (w dumpie wszystkie puste). |
| `soundtrack_opus`, `soundtrack_mp3` | Podkład muzyczny; pusty ukrywa dany format. |

Panel zapisuje tylko klucze, które już są w tabeli, plus profile i podkład. Nowe ustawienie wymaga więc dodania wiersza w migracji (albo dopisania klucza do listy w `applyAction()`).

#### `pretzel_views`: statystyki wyświetleń (52 wiersze)

| Kolumna | Znaczenie |
| --- | --- |
| `day` | Data (czas polski). |
| `kind` | `page` (`item_id` = `pages.id`), `event` (`item_id` = `pretzel_events.id`), `other` (widok bez rekordu, `item_id=0`), `legacy` (dzienne sumy dawnej strony z `daily_views`, `item_id=0`). |
| `item_id` | Id rekordu albo 0. |
| `lang` | `pl` albo `en`. |
| `views` | Licznik (unsigned). |

PK (`day`, `kind`, `item_id`, `lang`), KEY `item` (`kind`, `item_id`). Zapis: `INSERT … ON DUPLICATE KEY UPDATE views=views+1` w `PretzelSite::recordView()`. Bez IP, ciasteczek i danych odwiedzających. Odczyt: `PretzelStats`.

#### `pretzel_migrations`: wykonane migracje (7 wierszy)

`version` (PK), `applied_at`. W dumpie: `20261021_pretzel`, `20261021_hyphens`, `20261021_supplied_media`, `20261021_seo`, `20261022_views`, `20261022_media`, `20261022_menu`.

#### `pretzel_content_backup`: kopia treści sprzed przebudowy (19 wierszy)

`page_id` (PK = `pages.id`), `original_row` (JSON całego wiersza `pages` przed migracją `20261021_pretzel`; treści poprzedniego klubu). Nikt jej nie czyta; to archiwum na wypadek potrzeby odtworzenia.

#### `users`: konta panelu (1 wiersz, AUTO_INCREMENT 6)

`id` (PK), `login` (e-mail; w dumpie `admin`, więc reset hasła dla tego konta nie zadziała), `password` (hash bcrypt, `password_hash`/`password_verify`), `password_hash_link` (token resetu), `hash_expire` (ważność tokenu), `created_at`. Hash nigdy nie opuszcza bazy; lista kont w panelu czyta tylko `id`, `login`, `created_at`.

### 6.3 Tabele dawnej strony (aktywny kod ich nie używa)

| Tabela | Wiersze | Uwagi |
| --- | --- | --- |
| `daily_views` | 2 | Dawne dzienne sumy. Jednorazowo skopiowane do `pretzel_views` jako `legacy` przez migrację `20261022_views`. |
| `monthly_views` | 4 | Dawne miesięczne wyświetlenia per adres. |
| `views_history` | 0 | Pusta. |
| `images_comments` | 0 | Pusta (AUTO_INCREMENT 22). |
| `news_categories` | 2 | „Kategoria główna”, „Testowa kategoria”. |

Nie usuwaj ich bez zgody właściciela.

### 6.4 Wiersze `pages` w dumpie

| id | url | route | język | typ | publiczny adres |
| --- | --- | --- | --- | --- | --- |
| 1 | start | home | PL | subpage | `/` |
| 93 | en | home | EN | subpage | `/en` |
| 6 | wydarzenia | events | PL | subpage | `/wydarzenia` |
| 913 | events | events | EN | subpage | `/events` |
| 27 | o-klubie | about | PL | subpage | `/o-klubie` |
| 94 | about-us | about | EN | subpage | `/about-us` |
| 30 | galeria | gallery | PL | subpage | `/galeria` |
| 95 | gallery | gallery | EN | subpage | `/gallery` |
| 914 | faq | faq | PL | subpage | `/faq` |
| 915 | faq | faq | EN | subpage | `/faq?lang=en` |
| 31 | kontakt | contact | PL | subpage | `/kontakt` |
| 98 | contact | contact | EN | subpage | `/contact` |
| 28 | rezerwacje | booking | PL | subpage | `/rezerwacje` |
| 96 | reservations | booking | EN | subpage | `/reservations` |
| 29 | vip-room | collaboration | PL | subpage | `/vip-room` |
| 97 | viproom | collaboration | EN | subpage | `/viproom` |
| 54 | regulamin | rules | PL | subpage | `/regulamin` |
| 99 | regulations | rules | EN | subpage | `/regulations` |
| 55 | polityka-prywatnosci | privacy | PL | subpage | `/polityka-prywatnosci` |
| 100 | privacy-policy | privacy | EN | subpage | `/privacy-policy` |
| 7 | blog | news | PL | subpage | `/blog` (wycofany, ukryty w panelu) |
| 19 | wiadomosc-zostala-wyslana | – | PL | subpage | `/wiadomosc-zostala-wyslana` (wycofana, ukryta w panelu) |
| 40 | galeria-zarzadzanie | – | – | gallery | brak (kontener zdjęć galerii) |
| 41 | slider | – | – | gallery | brak (pusty, nieużywany) |
| 916 | biblioteka-mediow | – | – | gallery | brak (kontener biblioteki mediów) |

Wszystkie są opublikowane (`is_published=1`). Strony tras `events`, `gallery` i `faq` są w panelu typu `list`: edytuje się ich adres i SEO, a treść buduje się z wydarzeń, zdjęć i pytań.

### 6.5 Stałe numery w kodzie

| Wartość | Gdzie | Znaczenie |
| --- | --- | --- |
| `40` | `PretzelContent::photos()`, `PretzelSite`, `PretzelAdmin` | Galeria zdjęć strony (`images.id_gallery`). |
| `biblioteka-mediow` | `PretzelMedia::GALLERY_URL` | Rekord biblioteki mediów (id 916 w dumpie). |
| `1`, `93` | `PretzelAdmin::homePage()` przed migracją | Strona główna PL i EN. |
| `19` | `PretzelAdmin::HIDDEN_PAGES` | Wycofana strona „wiadomość wysłana”. |
| `6`, `7` | `PretzelSite` | Stare numery list wydarzeń i bloga w adresach. |
| `LEGACY_ROUTE_PAGES` | `PretzelSite` | Id rekordów tras sprzed migracji SEO (gdy brak kolumny `route`). |

## 7. Migracje i narzędzia CLI (`scripts/`)

| Plik | Funkcja | Wersja w `pretzel_migrations` |
| --- | --- | --- |
| `migrate.php` | Uruchamia wszystko po kolei: `migrations/20261021_pretzel.sql`, treści z `pretzel-content.json` (kopia starych wierszy do `pretzel_content_backup`), zamianę długich myślników, potem poniższe funkcje. | `20261021_pretzel`, `20261021_hyphens` |
| `import-supplied-media.php` | `pretzelImportSuppliedMedia($pdo, $root)`: zdjęcia galerii, tło i zdjęcie „O klubie” z manifestu. | `20261021_supplied_media` |
| `seo-migration.php` | `pretzelMigrateSeo($pdo)`: kolumna `pages.route`, przypisanie tras, brakujące rekordy (EN wydarzeń, FAQ PL/EN), pola SEO wydarzeń, opisy; `pretzelSeoExcerpt($html, $limit)`. | `20261021_seo` |
| `views-migration.php` | `pretzelMigrateViews($pdo)`: tabela `pretzel_views`, import `daily_views` jako `legacy`. | `20261022_views` |
| `media-migration.php` | `pretzelMigrateMediaLibrary($pdo, $root)`: rekord biblioteki, ustawienia podkładu, pliki używane przez stronę. | `20261022_media` |
| `menu-migration.php` | `pretzelMigrateMenu($pdo)`: tabela `pretzel_menu` z dotychczasowym menu i stopką. | `20261022_menu` |
| `export-database.php` | Zrzut bazy na stdout (z `DROP TABLE`, przenośne sortowania przez `sql-compatibility.php`). | – |
| `sql-compatibility.php` | `pretzelPortableSchema($schema)`: zamienia sortowania MariaDB 11 na zgodne z MySQL 5.7/8 i starszą MariaDB. | – |
| `vendor/build-vendor.sh`, `vendor/ogl-entry.js` | Budowanie lokalnej kopii OGL. | – |

Wzorzec nowej migracji: plik `scripts/<nazwa>-migration.php` z funkcją `pretzel…(PDO $pdo): array`; zmiany schematu (`CREATE TABLE IF NOT EXISTS`, `ALTER` po sprawdzeniu `SHOW COLUMNS`) poza transakcją, bo w MySQL zatwierdzają się same; dane w transakcji; na końcu wpis wersji do `pretzel_migrations`; wywołanie z `migrate.php`; test na tabelach tymczasowych. Kod strony musi działać także przed migracją (wzorce: `menuRows()` zwraca `null`, `PretzelStats::$available`, `routePages()` z `LEGACY_ROUTE_PAGES`).

## 8. Zasady i pułapki

- **Zapytania**: zawsze z parametrami (`PretzelContent::query($sql, $params)`, `$this->execute()` w panelu). Nazwy tabel i kolumn tylko ze stałych w kodzie.
- **Wyjście HTML**: każda wartość przez `e()`. Treść podstron jest już oczyszczona przez `cleanHtml()` i wypisywana bez escapowania. Adresy z bazy przez `safeUrl()`, obrazy przez `image()`/`photoImage()`, dźwięk przez `audio()`.
- **Pliki**: tylko lokalne i tylko przez `upload()` w panelu (rozpoznanie po zawartości, losowa nazwa, WebP). Nie zapisuj plików poza `uploads/pretzel` i `uploads/thumb/pretzel`.
- **Czas**: `Europe/Warsaw`; porównania „nadchodzące” robi PHP, nie `NOW()` bazy.
- **Cache CSS/JS**: po zmianie plików strony zmień `PretzelSite::FX_VERSION`, po zmianie panelu `PretzelAdmin::VERSION`.
- **Znaczenie flag**: `is_published` decyduje o widoczności; `is_hide` to pozostałość i nie jest czytana. Nie zmieniaj znaczenia żadnej z nich.
- **Dump**: `baza-danych.sql` importuj tylko do pustej bazy. Działającą bazę aktualizuj przez `php scripts/migrate.php` po backupie.
- **Sekrety**: `env.php` i `admin/env.php` nigdy do repozytorium; żadnych haseł w kodzie ani w dokumentacji.
- **Martwy kod**: nie rozwijaj `CLASS/MainPage.class.php`, `LIB/`, `templates/*.tpl`, `utils/php/`.
- **Serwer**: reguły `.htaccess` sprawdzaj na lokalnym Apache (`tests/apache-routing.py`), ale produkcja to LiteSpeed; nie poprawiaj reguł tylko na podstawie lokalnego Apache.
- **Znany problem**: `uploads/.htaccess` nie ma już nagłówków bezpieczeństwa dla SVG (`nosniff`, CSP), usuniętych w 5f7fb9b. Przez to `tests/apache-routing.py` kończy się błędem na `pretzel/logo.svg`.
- **Wdrożenie**: GitLab CI wgrywa przez `lftp mirror -R`, który nie kasuje plików. Nie używaj `mirror --delete` bez wykluczeń, bo skasowałby `uploads/` i `env.php`.

## 9. Testy

Zmienne do testów lokalnych: `HOST`, `DB_NAME`, `USERNAME`, `PASSWORD` (baza testowa), `PRETZEL_PHP` (ścieżka do PHP), opcjonalnie `CHROMIUM_BINARY`. Testy PHP działają na tabelach tymczasowych i nie zmieniają danych.

| Polecenie | Co sprawdza |
| --- | --- |
| `php tests/routing-regression.php`, `php tests/routing-unicode.php [--admin]` | Adresy, języki, publikacja, SEO stron i wydarzeń, kodowanie znaków. |
| `php tests/seo.php` | `siteUrl`, 404 z `noindex`, ukośnik, przekierowania starych adresów, hreflang, JSON-LD. |
| `php tests/seo-migration.php`, `php tests/media-import.php`, `php tests/views.php`, `php tests/menu.php`, `php tests/media-library.php` | Migracje i funkcje danego obszaru. |
| `php tests/admin-html.php`, `php tests/admin-regression.php` | Sanitacja HTML, walidacja i zapis panelu, uploady. |
| `php tests/gallery-pagination.php`, `php tests/sql-compatibility.php` | Paginacja galerii, przenośność schematu. |
| `python3 tests/site-smoke.py [adres]`, `browser-smoke.py`, `homepage-experience.py`, `fx-experience.py`, `supplied-media.py` | Działająca strona (HTTP i Playwright/Chromium). |
| `python3 tests/admin-panel.py [adres]`, `admin-login.py`, `entrypoints-smoke.py --local-auth` | Panel w przeglądarce, logowanie, stare adresy (tylko lokalnie). |
| `runuser -u nobody -- python3 tests/apache-routing.py` | Prawdziwe reguły `.htaccess` na Apache (bez PHP i bazy). |

Pełny opis każdego testu: `docs/pretzel-redesign.md`, sekcja „Weryfikacja”.

## 10. Jak dodać typowe rzeczy

- **Nowe ustawienie strony**: wiersz w `pretzel_settings` (migracja), pole w `admin/templates/panel/settings.php`, nazwa w `PretzelAdmin::FIELD_LABELS`, odczyt w szablonie przez `$this->setting('klucz')` (wersje językowe jako `klucz_pl` i `klucz_en`).
- **Nowa akcja panelu**: formularz z `$this->csrf()`, ukrytymi `action` i `id`; gałąź `elseif ($action === '…' && $this->section === '…')` w `applyAction()`; dane przez `text()`, `required()`, `id()`, `checked()`, `keywords()`; błąd dla użytkownika jako `InvalidArgumentException`; komunikat w `$this->message`, powrót przez `$this->redirect`.
- **Nowa sekcja panelu**: klucz w `PretzelAdmin::SECTIONS`, gałąź w `loadRecords()`, plik `admin/templates/panel/<sekcja>.php`.
- **Nowa strona klubu (trasa)**: klucz w `PretzelSite::MENU_ROUTES` i `routeAliases()`, wpis w `PretzelAdmin::ROUTE_PAGES`, rekordy `pages` z `route` dla PL i EN (migracja), gałąź widoku w `templates/pretzel/page.php`, teksty w `defaultTitle()`/`defaultDescription()`.
- **Nowa kolumna lub tabela**: migracja według wzorca z sekcji 7 i kod odporny na stan sprzed migracji.
- **Zmiana CSS/JS**: edytuj aktywne pliki z sekcji 2 i zmień `FX_VERSION` lub `VERSION`.
