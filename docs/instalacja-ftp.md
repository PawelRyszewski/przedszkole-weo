# Instalacja CMS przez FTP

Wymagania obejmują PHP 8.1 lub nowszy z PDO MySQL, DOM, mbstring, GD z WebP i fileinfo do przesyłania dokumentów, bazę MariaDB 10.3+ lub MySQL 8 i serwer Apache 2.4 lub LiteSpeed obsługujący reguły `.htaccess`.

1. Utwórz nową, pustą bazę. W phpMyAdmin wczytaj `database/instalacja.sql.gz` lub odpowiadający mu plik `database/instalacja.sql`. Pakiet nie zawiera kont administratorów. Dotychczasową bazę oraz pliki zachowaj w kopii do czasu odbioru.
2. Do katalogu domeny wgraj `.htaccess`, `index.php`, `bootstrap.php`, `robots.txt`, `CLASS/`, `admin/`, `phpmailer/`, `templates/`, `utils/` i `uploads/`. Dołącz ukryte pliki `.htaccess` z `admin/` i `uploads/`. Katalog `uploads/import/` ma około 394 MiB. Pomiń źródłowe `wzorzec/`, `szablon/`, `stopka/` oraz `database/`, `docs/`, `scripts/`, katalogi Git i pliki agenta. Zachowaj istniejące dyrektywy hostingu dotyczące wersji PHP i certyfikatów.
3. Na podstawie `env.example.php` utwórz prywatny `env.php` z danymi nowej bazy i adresem HTTPS witryny. Użytkownik PHP musi mieć prawo do zapisu w `admin/templates_c/`, `admin/cache/` oraz `uploads/` i podkatalogach zapisu zdjęć. W razie potrzeby utwórz dwa katalogi cache.
4. Utwórz konto administratora poleceniem `php scripts/create-admin.php adres@example.org` na maszynie z dostępem do bazy. Polecenie czyta pierwszą linię ze standardowego wejścia. Przy samym FTP wygeneruj lokalnie hash metodą PHP `password_hash($password, PASSWORD_DEFAULT)`, a następnie w phpMyAdmin dodaj wiersz do `users` z nazwą użytkownika lub adresem e-mail w polu `login` i hashem w polu `password`. Odzyskiwanie hasła przez e-mail jest dostępne dla kont używających adresu e-mail jako loginu i wymaga konfiguracji `CMS_SMTP_HOST`, `CMS_SMTP_USERNAME`, `CMS_SMTP_PASSWORD`, `CMS_SMTP_FROM`, `CMS_RESET_BASE_URL` i opcjonalnie `CMS_SMTP_PORT`.
5. Otwórz panel pod `/admin/` i sprawdź stopkę oraz `/kontakt`. Stopka wszystkich stron korzysta z jednego zestawu danych z serwisu źródłowego. W panelu można go zmienić w sekcji **Strona główna**. Na `/kontakt` dostępne są dane kontaktowe i odnośniki. Formularz kontaktowy ze starego serwisu pozostaje poza pakietem.
6. Sprawdź najważniejsze podstrony, archiwum, dokumenty, zdjęcia oraz 301 ze starych URL-i. Wgraj nową instalację w oddzielnym katalogu domeny lub wykonaj przełączenie po odbiorze. Jeśli przy wdrożeniu nadpisujesz dotychczasowy katalog, po potwierdzeniu nowego działania usuń konflikujące pliki `galeria.php`, `filmy.php`, `dokumenty.php`, `przedszkole.php` i `kontakt.php` oraz ewentualne stare katalogi, które przechwytują trasy. Indeksację włącz z ustawień strony głównej po potwierdzeniu danych.

## Lokalnie

Po skonfigurowaniu bazy i zmiennych z `env.example.php` uruchom z katalogu repozytorium `php -S 127.0.0.1:3000 scripts/dev-router.php`. Apache używa dołączonych konfiguracji `.htaccess`.


## Aktualizacja kontaktu i jadłospisu

1. Wyeksportuj kopię istniejącej bazy. W phpMyAdmin wykonaj `database/aktualizacje/20261210-kontakt.sql`. Skrypt dodaje zweryfikowany numer komórkowy i wpis wersji w tabeli `settings`. Ponowny import zachowuje wartość już zapisaną w panelu. Dotychczasowy jadłospis z datą poniedziałku działa w trybie tabeli i pokazuje zakres od poniedziałku do piątku.
2. Wgraj `utils/css/site.css`, `admin/utils/panel.css` i `admin/utils/panel.js`.
3. Wgraj `CLASS/CmsAdmin.class.php`, `CLASS/KubusHome.class.php` oraz `admin/templates/panel/layout.php`, `meals.php`, `media-field.php`, `settings.php` z tego samego katalogu.
4. Wgraj `templates/kubus/footer.php`, `layout.php`, `meal-card.php`, `meal-range.php`, `page.php` i `weekly-menu.php` z tego samego katalogu. Zmiana korzysta z istniejącej konfiguracji.
5. Sprawdź kontakt w stopce, obie opcje jadłospisu, zakres dat pod tytułem i link do pełnej grafiki. W razie cofnięcia przywróć poprzednią wersję plików oraz poprzednią kopię bazy do osobnej bazy i przełącz konfigurację.

Pliki `database/instalacja.sql` i `database/instalacja.sql.gz` są pełnymi pakietami dla nowych instalacji. Zawierają 1177 stron publicznych, 4955 obrazów w bibliotece i pustą tabelę kont.


## Aktualizacja kart ważnych informacji

1. Wgraj `admin/utils/panel.css`, `utils/css/style.css` i `utils/css/site.css`.
2. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/settings.php`, `admin/templates/panel/home-notices.php`, `templates/kubus/layout.php` i `templates/kubus/notices.php`.
3. Otwórz **Strona główna → Ważne informacje**. Dodaj kartę, sprawdź jej widoczność, a po weryfikacji usuń kartę testową.

Aktualizacja korzysta z istniejącej tabeli `home_notices` i nie wymaga importu SQL ani zmiany konfiguracji.


## Aktualizacja pływającego menu

Wgraj `utils/css/site.css` i `utils/js/main.js`, a następnie `templates/kubus/header.php` i `templates/kubus/layout.php`. Sprawdź podpis „Prywatne Przedszkole Publiczne”, przewijanie strony i rozwijanie menu mobilnego. Zmiana nie wymaga importu SQL ani zmiany konfiguracji.


## Uzupełnienia po audycie treści

W istniejącej instalacji wgraj katalog `uploads/import/uzupelnienie/` oraz `index.php`. Po wykonaniu kopii bazy zaimportuj w phpMyAdmin `database/aktualizacje/20261210-audyt-tresci.sql`. Skrypt porównuje stan rekordów z wersją bazową. Jeśli zwróci komunikat o różnicy stanu wejściowego, uzgodnij aktualizację zmienionych rekordów względem bieżących treści. Nowa instalacja z pełnego pakietu zawiera już te uzupełnienia.


## Etykieta przycisku jadłospisu

Wgraj `templates/kubus/meal-card.php`. Zmiana nie wymaga importu SQL ani zmiany konfiguracji.


### Wznowienie importu po błędzie MySQL 1267 lub 1064

Jeżeli import zakończył się błędem 1267 (niezgodne reguły sortowania) albo błędem składni 1064 przy `INSERT INTO asset_redirects ... WHERE @audit_apply`, poprzednia część pełnego pliku zatwierdziła już podstawowe tabele i dane. Rozpoczęta część uzupełnień nie została zatwierdzona i serwer wycofał ją po przerwaniu importu. Błąd 1064 zgłaszają serwery, które wymagają `FROM` przed `WHERE`. Poprawione pliki używają `FROM DUAL`. Zrób kopię tej bazy i do tej samej bazy zaimportuj tylko poprawiony plik `database/aktualizacje/20261210-audyt-tresci.sql`. Wynik `Zastosowano` potwierdza wgranie uzupełnień, a `Już zastosowano` oznacza, że baza już je zawiera. Wynik `Pominięto: stan wejściowy różni się...` oznacza, że baza nie odpowiada stanowi po części podstawowej. Wtedy odtwórz instalację z pełnego pakietu w nowej, pustej bazie. W instalacji bez własnych zmian po poprawnym imporcie powinno być 1177 publicznych stron i 4955 obrazów w bibliotece.

Poprawione `database/instalacja.sql` oraz `database/instalacja.sql.gz` służą do importu do nowej, pustej bazy. Jeżeli import zakończył się wcześniej i brakuje podstawowych tabel lub danych, odtwórz instalację w nowej, pustej bazie z pełnego pakietu.

Poprawka błędu 1064 zmienia wyłącznie `database/aktualizacje/20261210-audyt-tresci.sql`, `database/instalacja.sql` i `database/instalacja.sql.gz`. Pliki bazy nie są wgrywane przez FTP, tylko importowane w phpMyAdmin. Poprawka nie wymaga wgrywania plików aplikacji ani zmian konfiguracji. Wersję serwera bazy sprawdzisz na stronie głównej phpMyAdmin, w polu **Wersja serwera**. Aplikacja wymaga MySQL 8 lub MariaDB 10.3+.

Pełny pakiet zawiera gotowy stan po audycie jako zwykłe instrukcje INSERT. Do wznowienia przerwanego importu użyj aktualizacji opisanej wyżej. Oba warianty sprawdzono na czystych instancjach MariaDB 10.3.39 i MySQL 8.0.46.

## Kategorie mediów i wybór odnośnika w edytorze

1. Po zapisaniu kopii bazy zaimportuj `database/aktualizacje/20261210-kategorie-mediow.sql`. Przy nowej instalacji wystarczy pełny pakiet.
2. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/media.php`, `media-field.php`, `media-picker.php`, `meals.php` i `page-editor.php` z tego samego katalogu oraz `admin/utils/panel.css` i `admin/utils/panel.js`.
3. Otwórz Media i sprawdź oba widoki oraz filtr. W edytorze treści wybierz wstawianie łącza, a następnie przycisk obok pola URL. Grafiki powiązane z historycznymi wpisami są w kategorii „Archiwalne jadłospisy”, a najnowsza grafika z importu jest w kategorii „Jadłospisy”.

## Szablony i daty jadłospisu

Wgraj `admin/templates/panel/meal-templates.php`, `admin/templates/panel/meals.php`, `admin/utils/panel.js`, `CLASS/CmsAdmin.class.php` oraz `templates/kubus/meal-range.php`. W panelu Jadłospis wybierz Tabelę posiłków, wczytaj jeden z szablonów i sprawdź pola. Zmiana nie wymaga osobnego importu SQL.

## Edytor sekcji Ważne informacje

1. Po zapisaniu kopii bazy zaimportuj `database/aktualizacje/20261210-wazne-informacje.sql`.
2. Wgraj `utils/vendor/lucide/` i `utils/css/site.css`, następnie `CLASS/CmsAdmin.class.php`, `CLASS/KubusHome.class.php`, `admin/utils/panel.css`, `admin/utils/panel.js`, `admin/templates/panel/layout.php`, `admin/templates/panel/home-notices.php`, `admin/templates/panel/notice-fields.php`, `templates/kubus/layout.php` i `templates/kubus/notices.php`.
3. Otwórz Stronę główną w panelu. Edytor uruchamia się po otwarciu formularza karty. Ustawienie domyślne zachowuje wygląd istniejących kart.

## Grupy podstron

Po zapisaniu kopii bazy zaimportuj `database/aktualizacje/20261210-grupy-podstron.sql`. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/pages.php`, `admin/templates/panel/page-editor.php` i `admin/utils/panel.css`. Grupy można ustawić przy dodawaniu lub edycji podstrony, a następnie wybrać na liście podstron.

## Statystyki na Pulpicie

Po zapisaniu kopii bazy zaimportuj `database/aktualizacje/20261210-statystyki.sql`. Wgraj `CLASS/CmsPageStats.class.php`, następnie `bootstrap.php`, `index.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/dashboard.php` i `admin/utils/panel.css`. Odsłony naliczają się od momentu wdrożenia. Sprawdź Pulpit po otwarciu publicznej podstrony.

## Wygląd podstron i paginacja

Wgraj `utils/css/site.css`, następnie `templates/kubus/layout.php` i `templates/kubus/page.php`. Sprawdź podstronę z treścią i drugą stronę listy galerii. Zmiana nie wymaga SQL.

## Podgląd zdjęć na podstronach

Wgraj `utils/vendor/photoswipe/`, `utils/js/photo-gallery.js`, `utils/css/site.css` i `CLASS/CmsPageImages.class.php`, następnie `bootstrap.php`, `templates/kubus/layout.php` i `templates/kubus/page.php`. Otwórz album i sprawdź podgląd zdjęcia, strzałki oraz zamknięcie klawiszem Esc. Zmiana nie wymaga SQL.

Korekta odstępu między zdjęciami a listą podstron znajduje się w `templates/kubus/page.php`. Pliki `utils/vendor/photoswipe/LICENSE` i `utils/vendor/photoswipe/photoswipe.css` mają ujednolicone zakończenia linii. Zmiana nie wymaga SQL.

## Podpisy grafik jadłospisów

Po aktualizacji kategorii zaimportuj `database/aktualizacje/20261210-podpisy-jadlospisow.sql`. Skrypt uzupełnia puste nazwy grafik tytułami źródłowymi. Wgraj `CLASS/CmsAdmin.class.php` i `admin/utils/panel.css`, a w bibliotece Jadłospisy sprawdź nazwę i wyszukiwanie po dacie.

### Kolejność aktualizacji istniejącej instalacji

W phpMyAdmin wykonaj kopię bazy. Jeżeli wcześniejszy import urwał się na błędzie 1064, dokończ najpierw aktualizację audytu treści według opisanej procedury. Następnie wczytaj pliki z `database/aktualizacje/` w kolejności:

1. `20261210-kategorie-mediow.sql`
2. `20261210-wazne-informacje.sql`
3. `20261210-grupy-podstron.sql`
4. `20261210-statystyki.sql`
5. `20261210-podpisy-jadlospisow.sql`

Po zmianach bazy wgraj pliki aplikacji i publiczne zasoby wymienione w sekcjach powyżej. Dla nowej, pustej bazy wystarczy `database/instalacja.sql.gz` lub odpowiadający mu plik SQL.

### Wspólne kategorie podstron

Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/pages.php` i `admin/templates/panel/page-editor.php`. Funkcja korzysta z istniejących tabel grup podstron. Jeśli zostały już zainstalowane, dodatkowy import SQL jest zbędny.

### Kompaktowe widoki mediów

Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/media-details.php`, `admin/templates/panel/media.php`, `admin/utils/panel.css` i `admin/utils/panel.js`. Sprawdź kategorię Jadłospisy oraz opcje liczby rekordów. Zmiana korzysta z istniejących tabel biblioteki.

### Wybór aktualności

Wgraj `CLASS/CmsAdmin.class.php`, `CLASS/KubusHome.class.php`, `admin/templates/panel/settings.php`, `admin/templates/panel/home-news.php`, `admin/utils/panel.css`, `admin/utils/panel.js` i `templates/kubus/news.php`. Domyślnie strona pokazuje dwie najnowsze aktualności. Konfiguracja zapisuje się w istniejącej tabeli `settings`, bez importu SQL.

### Podgląd szablonu kart

Wgraj `CLASS/CmsAdmin.class.php`, `CLASS/KubusHome.class.php`, `admin/templates/panel/notice-fields.php`, `admin/utils/panel.css`, `admin/utils/panel.js` i `templates/kubus/notices.php`. Podgląd otwiera się w formularzu edycji karty. Zmiana nie wymaga importu SQL.

### Podstrona „O przedszkolu”

Wgraj katalog `utils/images/przedszkole/` i plik `utils/css/about-page.css`. Następnie wgraj `CLASS/KubusAbout.class.php`, `templates/kubus/about-page-banner.php`, `templates/kubus/about-page-content.php`, `templates/kubus/layout.php` i `templates/kubus/page.php`. Otwórz `/przedszkole` i sprawdź nawigację oraz rozwijane dokumenty. Sekcje korzystają z zawartości CMS. Zmiana nie wymaga importu SQL.

### Tygodniowy układ jadłospisu i podgląd szablonów

Wgraj `utils/css/meal-week.css` i `templates/kubus/meal-week.php`. Następnie wgraj `CLASS/CmsAdmin.class.php`, `CLASS/KubusHome.class.php`, `admin/templates/panel/layout.php`, `admin/templates/panel/meals.php`, `admin/templates/panel/meal-templates.php`, `admin/utils/panel.css`, `admin/utils/panel.js`, `templates/kubus/layout.php`, `templates/kubus/meal-card.php` i `templates/kubus/weekly-menu.php`. Dane owoców trafiają do istniejącego zapisu jadłospisu. Zmiana nie wymaga importu SQL.

Zwinięty formularz wgrywania mediów wymaga aktualizacji `admin/templates/panel/media.php`, `admin/utils/panel.css`, `admin/utils/panel.js` oraz `CLASS/CmsAdmin.class.php`.

### Podstrona „Oferta”

Wgraj katalog `utils/images/oferta/`, plik `utils/css/family-pages.css` i klasę `CLASS/KubusOffer.class.php`. Następnie wgraj `templates/kubus/family-page-illustration.php`, `offer-page-banner.php`, `offer-page-children.php` i `offer-page-content.php` z tego samego katalogu. Na końcu wgraj `templates/kubus/layout.php` oraz `templates/kubus/page.php`. Otwórz `/oferta-edukacyjna/` i sprawdź przejścia do planu oraz zajęć. Zmiana nie wymaga SQL ani zmiany konfiguracji.

### Podstrona „Kontakt”

Wgraj katalog `utils/images/kontakt/`, `utils/css/family-pages.css`, `utils/vendor/lucide/wallet-cards.svg` i `CLASS/KubusContact.class.php`. Następnie wgraj `templates/kubus/contact-page-banner.php`, `contact-page-content.php` oraz `family-page-illustration.php` z tego samego katalogu. Na końcu wgraj `templates/kubus/layout.php` i `templates/kubus/page.php`. Jeśli obie podstrony wdrażasz razem, użyj wspólnych plików z najnowszej wersji. Otwórz `/kontakt` i sprawdź adres, odnośniki do połączenia, e-mail i dojazd. Zmiana nie wymaga SQL ani zmiany konfiguracji.

### Planer dojazdu w Kontakcie

Wgraj `utils/css/family-pages.css`, `utils/js/contact-route.js` i `CLASS/KubusContact.class.php`. Następnie wgraj `templates/kubus/contact-route.php`, `templates/kubus/contact-page-content.php` i `templates/kubus/layout.php`. Otwórz `/kontakt#dojazd`, wpisz adres startowy i sprawdź, czy mapa pokazuje trasę do wybranego celu. Do wdrożenia wystarczą pliki FTP, bez importu SQL i zmian konfiguracji.

## Aktualizacje z 11 grudnia 2026

### Odstępy w menu

Wgraj `utils/css/site.css` i `templates/kubus/layout.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Cień nagłówka

Wgraj `utils/css/site.css`, `utils/js/main.js` oraz `templates/kubus/layout.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Nazwa w stopce

Wgraj `templates/kubus/footer.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Opisy podstron oferty

W istniejącej bazie zaimportuj przez phpMyAdmin `database/aktualizacje/20261211-opisy-oferty.sql`. Aktualizacja obejmuje strony z treścią importowaną. Świeża instalacja zawiera opisy w `database/instalacja.sql` i `database/instalacja.sql.gz`.

### Zajęcia plastyczne

Wgraj `utils/css/site.css` oraz `templates/kubus/page.php` i `templates/kubus/layout.php`. Dla istniejącej bazy zaimportuj `database/aktualizacje/20261211-zajecia-plastyczne.sql` po wykonaniu kopii. Pełny pakiet zawiera tę zmianę.

### Religia

Wgraj `utils/css/site.css` oraz `templates/kubus/page.php` i `templates/kubus/layout.php`. Dla istniejącej bazy zaimportuj `database/aktualizacje/20261211-religia.sql` po wykonaniu kopii. Pełny pakiet zawiera tę zmianę.

### Ilustracje nagłówków

Najpierw wgraj sześć plików WebP z `utils/images/sekcje/`, następnie `utils/css/family-pages.css` i `templates/kubus/section-page-banner.php`, `templates/kubus/page.php` oraz `templates/kubus/layout.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Cztery wzorce jadłospisu

Sprawdź obecność czterech źródłowych plików WebP w `uploads/import/images/newsy/` według `admin/templates/panel/meal-templates.php`. Wgraj `admin/utils/panel.js`, `admin/utils/panel.css`, potem `admin/templates/panel/meal-templates.php`, `admin/templates/panel/meals.php` i `CLASS/CmsAdmin.class.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Podgląd kart ważnych informacji

Wgraj `admin/utils/panel.css` i `admin/utils/panel.js`, potem `admin/templates/panel/notice-fields.php` oraz `CLASS/CmsAdmin.class.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji.

### Panel Mediów

Wgraj `admin/utils/library.css`, `admin/utils/panel.js`, `admin/templates/panel/layout.php`, `admin/templates/panel/media.php`, `admin/templates/panel/media-details.php` i `CLASS/CmsAdmin.class.php`. Ta poprawka nie wymaga SQL.

### Zakładka Galerie i przypisania zdjęć

W istniejącej instalacji wykonaj eksport bazy. Po wcześniejszej aktualizacji kategorii mediów zaimportuj w phpMyAdmin `database/aktualizacje/20261211-galerie.sql`. Ten sam plik można uruchomić przez klienta `mariadb`. Następnie wgraj `admin/utils/library.css`, `admin/utils/panel.js`, `CLASS/CmsAlbum.class.php`, `admin/templates/panel/galleries.php`, `CLASS/CmsAdmin.class.php` i `admin/templates/panel/layout.php`. Nowa instalacja zawiera kategorię w pełnym pakiecie SQL i GZIP.

Jeśli import zatrzymał się na błędzie 1064 przy `FOR UPDATE LIMIT 0, 25`, pobierz poprawiony `database/aktualizacje/20261211-galerie.sql` i zaimportuj go do tej samej bazy. To wystarczy również wtedy, gdy phpMyAdmin wyświetlił błąd na końcu pełnego pakietu po zaimportowaniu podstawowych tabel. Wynik „Galerie: kategoria jest gotowa” potwierdza wykonanie aktualizacji. Wynik „Galerie: aktualizacja już wykonana” oznacza, że można korzystać z kategorii. Poprawka nie wymaga ponownego wgrywania panelu przez FTP.

### Albumy wyłączone z listy podstron

Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/pages.php` i `admin/templates/panel/page-editor.php`. Aktualizacja nie wymaga importu SQL.

### Podpisy ilustracji

Wgraj `utils/css/about-page.css`, `utils/css/family-pages.css`, `templates/kubus/about-page-banner.php`, `templates/kubus/about-page-content.php`, `templates/kubus/family-page-illustration.php` i `templates/kubus/layout.php`. Aktualizacja nie wymaga importu SQL.

### Spójność panelu

Wgraj najpierw nowe ikony `admin/utils/vendor/lucide/pencil.svg` i `admin/utils/vendor/lucide/plus.svg`, potem `admin/utils/panel.css` i `CLASS/CmsAdmin.class.php` (nowy numer wersji stylów). Następnie wgraj `admin/templates/head-login.tpl`, `admin/templates/login.tpl` oraz z katalogu `admin/templates/panel/` pliki `dashboard.php`, `galleries.php`, `home-notices.php`, `meals.php`, `media.php`, `pages.php` i `settings.php`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji. Po wgraniu odśwież panel i sprawdź logowanie, Pulpit, Stronę główną (karty ważnych informacji), Jadłospis, Podstrony, Media i Galerie.

### Menu bez wersji angielskiej

Wgraj w tej kolejności `CLASS/CmsSite.class.php`, `CLASS/CmsAdmin.class.php` i `admin/templates/panel/menu.php`. Kolejność jest ważna: nowy szablon i klasa panelu korzystają ze stałej `CmsSite::LANGUAGES`. Aktualizacja nie wymaga SQL ani zmiany konfiguracji. Po wgraniu otwórz **Menu**, rozwiń „Edytuj” przy dowolnej pozycji i zapisz ją bez zmian.

### Dopracowanie stron publicznych

Wgraj w tej kolejności: `CLASS/KubusHome.class.php` i `utils/css/site.css`, potem `index.php`, a na końcu `templates/kubus/layout.php` (nowa wersja `site.css`), `templates/kubus/page.php` i `templates/kubus/not-found.php`. Szablon `page.php` korzysta z nowej funkcji dat i zmiennych z `index.php`, dlatego wgrywaj go po nich. Aktualizacja nie wymaga SQL ani zmiany konfiguracji. Po wgraniu sprawdź listę „Dla rodziców”, dowolny wpis z kroniki, album w galerii, Kadrę i nieistniejący adres (strona 404).

### Ilustracje Kadry, Kroniki i Orkiestry

Najpierw wgraj sześć nowych plików z `utils/images/sekcje/`: `kadra-1200.webp`, `kadra-640.webp`, `kronika-1200.webp`, `kronika-640.webp`, `orkiestra-1200.webp` i `orkiestra-640.webp`. Potem wgraj `utils/css/family-pages.css`, a na końcu `templates/kubus/layout.php` (nowa wersja `family-pages.css`). Aktualizacja nie wymaga SQL ani zmiany konfiguracji. Po wgraniu sprawdź nagłówki `/kadra-pedagogiczna/kadra-pedagogiczna/`, `/kronika/` i `/orkiestra-kubusia-puchatka/`.

### Orkiestra Kubusia Puchatka

Wgraj `utils/css/site.css`, potem `templates/kubus/layout.php` (nowa wersja `site.css`). Następnie wykonaj eksport bazy i zaimportuj w phpMyAdmin `database/aktualizacje/20261211-orkiestra.sql`. Wynik „Orkiestra: treść uporządkowana” potwierdza zmianę. „Orkiestra: aktualizacja już wykonana” oznacza, że plik zaimportowano wcześniej. „Orkiestra: pominięto, bo treść zmieniono wcześniej w panelu” oznacza, że treść strony była edytowana po imporcie i pozostała bez zmian. Nowa instalacja zawiera tę treść w pełnym pakiecie `database/instalacja.sql` i `database/instalacja.sql.gz`. Zmiana nie wymaga konfiguracji. Po wgraniu sprawdź `/orkiestra-kubusia-puchatka/`, `/filmy/koncert` i `/oferta-edukacyjna/zajecia-dydaktyczne/98/zajecia-plastyczne/`.

## Logowanie zwykłą nazwą użytkownika

Wgraj `admin/templates/login.tpl`. W formularzu można wpisać login istniejącego konta w tabeli `users`. Zmiana nie wymaga importu SQL.

## PDF i drukowanie jadłospisu

Wgraj `admin/utils/vendor/lucide/download.svg`, `admin/utils/vendor/lucide/printer.svg` i cały katalog `admin/utils/vendor/meal-pdf/`. Następnie wgraj `admin/utils/meal-export.css`, `admin/utils/meal-export.js`, `CLASS/KubusHome.class.php` i `templates/kubus/meal-week.php`. Na końcu wgraj `admin/templates/panel/meal-export.php`, `admin/templates/panel/meals.php` i `admin/templates/panel/layout.php`. Do lokalnego routera dołącz `scripts/dev-router.php`. Aktualizacja nie wymaga importu SQL ani konfiguracji serwera.

## Widoczność owoców w jadłospisie

Wgraj `CLASS/KubusHome.class.php` oraz `admin/templates/panel/meals.php`. Aktualizacja nie wymaga importu SQL.

## Układ bloków strony głównej

Wgraj nowy widok `templates/kubus/meal-dialog.php`, potem `utils/css/style.css` i `utils/css/site.css`. Następnie wgraj razem `templates/kubus/home.php`, `templates/kubus/quick.php`, `templates/kubus/meal-card.php` i `templates/kubus/layout.php`. Aktualizacja nie wymaga importu SQL.

## Układ na szerokich ekranach

Wgraj `utils/css/style.css` z układem szerokiego ekranu i powiększonym misiem, a następnie `templates/kubus/layout.php`, który odświeża wersję arkusza w pamięci podręcznej. Aktualizacja nie wymaga importu SQL ani zmian konfiguracji.

## Procedury i plany dla rodziców

1. Wgraj cały katalog `templates/kubus/resources/` z czterema dokumentami i danymi początkowymi tabel. Wgraj `uploads/dokumenty-panelu/.htaccess` razem z katalogiem i nadaj PHP prawo zapisu w tym katalogu. Ukryty plik `.htaccess` blokuje bezpośredni dostęp do plików przesłanych przez panel.
2. Wgraj `utils/css/parent-resources.css`, `admin/utils/panel.css`, `admin/utils/panel.js` i `admin/utils/meal-export.js`. Sprawdź obecność katalogu `admin/utils/vendor/meal-pdf/` z instalacji eksportu jadłospisu.
3. Wgraj `CLASS/KubusResources.class.php`, `CLASS/CmsSite.class.php` i `CLASS/CmsAdmin.class.php`, a potem `bootstrap.php`.
4. Wgraj widoki publiczne `templates/kubus/parent-resources.php`, `templates/kubus/routine-page.php`, `templates/kubus/schedule-content.php`, `templates/kubus/schedule-table.php` i `templates/kubus/schedule-export.php`. Następnie wgraj `templates/kubus/home.php`, `templates/kubus/page.php`, `templates/kubus/layout.php`, `templates/kubus/header.php` i `templates/kubus/footer.php`.
5. Wgraj widoki panelu `admin/templates/panel/home-procedures.php`, `admin/templates/panel/resource-file.php`, `admin/templates/panel/schedule.php`, `admin/templates/panel/settings.php`, `admin/templates/panel/meal-export.php` i `admin/templates/panel/layout.php`. Na końcu wgraj `index.php`. Do lokalnego routera dołącz `scripts/dev-router.php`.

Przesyłanie dokumentów wymaga rozszerzenia PHP `fileinfo`. Aktualizacja korzysta z istniejącej tabeli `settings` i jest gotowa do wgrania bez importu SQL. Po wdrożeniu sprawdź oba PDF-y, zapis tabeli i przesłanie dokumentu w panelu. Nowe ustawienia pojawią się w bazie przy pierwszym zapisie danego materiału.

## Odstępy w skrótach

Wgraj `utils/css/parent-resources.css`, następnie razem `templates/kubus/parent-resources.php`, `templates/kubus/home.php` i `templates/kubus/layout.php`. Wystarczy aktualizacja plików bez SQL i zmian konfiguracji.

## Nazwy przycisków dla rodziców

Wgraj `CLASS/KubusResources.class.php`, `CLASS/CmsAdmin.class.php` i `admin/templates/panel/resource-label.php`, a potem `admin/templates/panel/home-procedures.php`, `admin/templates/panel/schedule.php` i `templates/kubus/parent-resources.php`. Zmiana korzysta z istniejących ustawień bez importu SQL i zmian konfiguracji.

## PDF w nowej karcie

Wgraj `CLASS/CmsContent.class.php` i `admin/utils/meal-export.js`, następnie `admin/templates/panel/meal-export.php` oraz pliki z `templates/kubus/` o nazwach `parent-resources.php`, `schedule-content.php`, `schedule-export.php`, `layout.php` i `notices.php`. Wystarczy aktualizacja plików bez SQL i zmian konfiguracji.

## Plan zajęć 2026/2027

1. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/schedule.php`, `templates/kubus/schedule-export.php` oraz `templates/kubus/resources/defaults.php`. Panel przyjmuje rok lub dwa kolejne lata rozdzielone ukośnikiem. Dla planu zapisanego wcześniej w CMS sprawdź pole „Rok lub rok szkolny” i w razie potrzeby wpisz `2026/2027`.
2. Po wykonaniu kopii bazy zaimportuj w phpMyAdmin `database/aktualizacje/20261215-plan-zajec.sql`. Aktualizacja uzupełnia wydawnictwo WSiP w opisie podstrony „Plan zajęć” po aktualizacji opisów oferty. Jeśli skrypt zgłosi pominięcie zmodyfikowanej treści, sprawdź w panelu pierwszy akapit podstrony. Dokument źródłowy wymienia „wydawnictw WSiP oraz Mac”.

Do nowej instalacji służą pełne pakiety `database/instalacja.sql` i `database/instalacja.sql.gz`. Po imporcie każdy zawiera 15 tabel, w tym 1178 rekordów w `pages`, 4955 w `images` i 27 w `settings`, w tym 9 znaczników migracji. Zmiana działa z dotychczasową konfiguracją.

## Podpis grup w ramowym rozkładzie dnia

Wgraj `utils/css/parent-resources.css`, `admin/utils/meal-export.js`, `templates/kubus/resources/defaults.php`, `CLASS/KubusResources.class.php` oraz `CLASS/CmsAdmin.class.php`. Następnie wgraj `templates/kubus/schedule-content.php`, `templates/kubus/schedule-export.php`, `templates/kubus/layout.php`, `admin/templates/panel/schedule.php` i `admin/templates/panel/layout.php`. Aktualizacja działa bez importu SQL i zmian konfiguracji.

## Edycja opisu nad planem zajęć

Wgraj kolejno `admin/utils/panel.js`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/layout.php`, `admin/templates/panel/page-editor.php` i `admin/templates/panel/schedule.php`. Sprawdź, czy w zakładce „Plan zajęć” widać dotychczasowe akapity z podstrony. Aktualizacja działa bez importu SQL i zmian konfiguracji.

## Liczba wyników w Podstronach

Wgraj `admin/utils/panel.css`, `CLASS/CmsAdmin.class.php` i `admin/templates/panel/pages.php`. Zmiana nie wymaga SQL ani zmian konfiguracji.

## Usuwanie podstron

Wgraj `admin/utils/panel.css`, `CLASS/CmsAdmin.class.php` oraz `admin/templates/panel/pages.php`. Te same trzy pliki zawierają też wybór liczby wyników. Nie trzeba importować SQL ani zmieniać konfiguracji. Aby sprawdzić wdrożenie bez usuwania danych, zaznacz dwie pozycje, kliknij „Usuń zaznaczone”, sprawdź tytuły i wybierz „Anuluj”.

## Zdjęcie w nagłówku strony Filmy

Wgraj najpierw `utils/images/sekcje/filmy-640.webp` i `utils/images/sekcje/filmy-1200.webp`, potem `utils/css/family-pages.css`, a na końcu `templates/kubus/layout.php`. Sprawdź nagłówek pod adresem `/filmy`. Zmiana nie wymaga SQL ani zmian konfiguracji.

## Zdjęcie w nagłówku Orkiestry

Wgraj `templates/kubus/page.php` i `admin/templates/panel/page-editor.php`. Nagłówek odczyta wcześniej zapisane zdjęcie bez ponownego zapisu. Sprawdź `/orkiestra-kubusia-puchatka/`. Aktualizacja nie wymaga SQL ani zmian konfiguracji.

## Okna planu zajęć i rozkładu dnia

1. Wgraj nowe widoki `templates/kubus/schedule-dialog.php` i `templates/kubus/schedule-file-actions.php`.
2. Wgraj `utils/css/site.css`, `utils/css/parent-resources.css` i `admin/utils/meal-export.js`.
3. Wgraj `templates/kubus/schedule-content.php`, `templates/kubus/schedule-export.php`, `templates/kubus/parent-resources.php`, `templates/kubus/home.php` i `templates/kubus/layout.php`.
4. Otwórz oba okna ze strony głównej i sprawdź format opublikowany w panelu. Aktualizacja nie wymaga SQL ani zmian konfiguracji.

## Usuwanie zdjęcia z albumu

Wgraj `admin/utils/library.css`, `CLASS/CmsAdmin.class.php` i `admin/templates/panel/galleries.php`. Zmiana działa z dotychczasową bazą i konfiguracją.

## Usuwanie wyboru zdjęcia podstrony

Wgraj `admin/templates/panel/page-editor.php`. Kliknij „Usuń wybór” przy zdjęciu i zapisz podstronę. Zmiana działa z dotychczasową bazą i konfiguracją.

## Ikony na liście ofert

1. Wgraj `utils/vendor/lucide/book-open.svg`, `utils/vendor/lucide/cross.svg`, `utils/vendor/lucide/dumbbell.svg`, `utils/vendor/lucide/languages.svg` i `utils/vendor/lucide/palette.svg`.
2. Wgraj `admin/utils/panel.css`, `admin/utils/panel.js` i `utils/css/family-pages.css`.
3. Wgraj `CLASS/KubusOffer.class.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/page-editor.php`, `templates/kubus/offer-page-children.php` i `templates/kubus/layout.php`. Ręczne wybory ikon zapisują się w istniejącej tabeli ustawień. Zmiana działa z dotychczasową bazą i konfiguracją.

## Wspólny układ zdjęć nagłówków

Wgraj `utils/css/family-pages.css` i `admin/utils/panel.js`. Następnie wgraj `CLASS/CmsAdmin.class.php`, `templates/kubus/family-page-illustration.php`, `templates/kubus/about-page-banner.php`, `templates/kubus/page.php`, `templates/kubus/layout.php` oraz `admin/templates/panel/page-editor.php`. Zmiana działa z dotychczasową bazą i konfiguracją.

## Edycja zdjęcia w treści „O przedszkolu”

Wgraj `CLASS/KubusAbout.class.php`, `CLASS/CmsAdmin.class.php`, `templates/kubus/about-page-content.php` i `admin/templates/panel/page-editor.php`. W edytorze podstrony sprawdź pole „Zdjęcie w treści”. Pierwszy zapis z tego pola korzysta z istniejącej tabeli `settings`. Zmiana działa z dotychczasową bazą i konfiguracją.

## Dodatkowe rozkłady dnia

1. Wgraj `admin/templates/panel/routine-list.php`, `utils/css/parent-resources.css` i `admin/utils/meal-export.js`.
2. Wgraj `CLASS/KubusResources.class.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/schedule.php`, `admin/templates/panel/resource-file.php` i `admin/templates/panel/layout.php`.
3. Wgraj `templates/kubus/layout.php`, `templates/kubus/parent-resources.php`, `templates/kubus/routine-page.php`, `templates/kubus/schedule-dialog.php`, `templates/kubus/schedule-content.php` i `templates/kubus/schedule-export.php`, a potem `index.php`.
4. W panelu otwórz „Ramowy rozkład dnia”, sprawdź zapisany rozkład i dodaj kolejny. Do zapisu używana jest istniejąca tabela `settings`. Aktualizacja działa bez importu SQL i zmian konfiguracji.

## Procedury pod RODO na stronie „O przedszkolu”

1. Wgraj `admin/templates/panel/about-procedures.php`, `templates/kubus/about-procedure-links.php`, `admin/utils/panel.css` i `utils/css/about-page.css`.
2. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/page-editor.php`, `admin/templates/panel/settings.php`, `admin/templates/panel/resource-file.php` oraz `admin/templates/panel/resource-label.php`.
3. Wgraj `templates/kubus/about-page-content.php`, `templates/kubus/parent-resources.php`, `templates/kubus/page.php` i `templates/kubus/layout.php`.
4. Sprawdź przyciski pod RODO oraz formularze w „Podstrony → O przedszkolu → Procedury dla rodziców”. Po wgraniu całości można usunąć stary widok `admin/templates/panel/home-procedures.php`. Dotychczasowe dokumenty i ustawienia zostają w swoich katalogach i rekordach. Aktualizacja działa z dotychczasową bazą i konfiguracją.

## Kolejność rozkładów dnia

Wgraj `admin/utils/panel.css`, `admin/utils/panel.js`, `CLASS/KubusResources.class.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/layout.php` i `admin/templates/panel/routine-list.php`. W panelu przesuń jeden z co najmniej dwóch rozkładów i odśwież stronę główną. Kolejność jest zapisywana w istniejącej tabeli `settings`. Aktualizacja działa bez importu SQL i zmian konfiguracji.

## Odsyłacz do procedur w menu O przedszkolu

Wgraj razem `templates/kubus/about-page-content.php` i `templates/kubus/about-procedure-links.php`. W menu „Na tej stronie” kliknij „Procedury dla rodziców”, aby przejść do przycisków z dokumentami. Aktualizacja działa bez importu SQL i zmian konfiguracji.

## Karta Dni Otwarte na stronie głównej

Po wykonaniu kopii bazy zaimportuj w phpMyAdmin `database/aktualizacje/20261222-dni-otwarte.sql`. W panelu **Strona główna → Ważne informacje** sprawdź kartę „Dni Otwarte” bezpośrednio przed kartą fotografa. Wynik importu informuje także o wcześniejszym wykonaniu aktualizacji, istniejącej karcie lub braku oryginalnej karty fotografa. Aktualizacja wymaga tylko importu SQL.

Pełne pakiety `database/instalacja.sql` i `database/instalacja.sql.gz` służą do nowej instalacji. Zawierają 15 tabel, w tym 1178 rekordów w `pages`, 4955 w `images`, 7 w `home_notices` i 28 w `settings`, w tym 10 znaczników migracji.

## Kolejność kart w Ważnych informacjach

1. Wgraj `admin/utils/panel.css`, `admin/utils/panel.js` i `utils/css/site.css`.
2. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/layout.php`, `admin/templates/panel/home-notices.php`, `admin/templates/panel/routine-list.php`, `templates/kubus/notices.php` i `templates/kubus/layout.php`.
3. W **Strona główna → Ważne informacje** przesuń kartę i odśwież stronę główną. Aktualizacja korzysta z istniejącego pola `home_notices.sort_order` i działa bez importu SQL oraz zmian konfiguracji.

## Terminy widoczności kart w Ważnych informacjach

1. Po zapisaniu kopii bazy zaimportuj w phpMyAdmin `database/aktualizacje/20261222-terminy-waznych-informacji.sql`. Wynik „Dodano daty widoczności kart” albo „Daty widoczności kart są już dostępne” potwierdza przygotowanie bazy.
2. Wgraj `admin/utils/panel.css`, a następnie `CLASS/KubusHome.class.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/home-notices.php`, `admin/templates/panel/notice-fields.php` i `templates/kubus/notices.php`.
3. W **Strona główna → Ważne informacje → Edytuj kartę** ustaw okres widoczności i zapisz. Kartę obejmuje cały dzień wskazany jako data końcowa w czasie polskim.

Pełne pakiety `database/instalacja.sql` i `database/instalacja.sql.gz` zawierają 16 tabel, w tym 1178 rekordów w `pages`, 4955 w `images`, 7 w `home_notices` i 29 w `settings`, w tym 11 znaczników migracji.

## Zarządzanie kadrą w panelu

1. Wgraj `admin/utils/panel.css`, `admin/utils/panel.js` i `utils/css/site.css`.
2. Wgraj nowy widok `admin/templates/panel/staff.php` oraz `admin/templates/panel/media-field.php`, `CLASS/CmsSite.class.php` i `admin/templates/panel/layout.php`.
3. Wgraj `templates/kubus/page.php`, `templates/kubus/layout.php` i na końcu `CLASS/CmsAdmin.class.php`.
4. W panelu otwórz **Kadra** nad **Podstronami**. Porównaj profile ze stroną publiczną i sprawdź podgląd w **Edytuj zdjęcie i opis**.

Aktualizacja korzysta z istniejących podstron. Nie wymaga importu SQL ani zmian konfiguracji.

## Kolejność pracowników w zakładce Kadra

1. Na instalacji z zakładką „Kadra” wgraj `admin/utils/panel.css` i `admin/utils/panel.js`. Mechanizm korzysta z biblioteki Sortable i ikony uchwytu obecnych już przy rozkładach dnia.
2. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/layout.php` oraz `admin/templates/panel/staff.php`. Odśwież otwarte formularze kadry.
3. W **Kadra → Pracownicy** przeciągnij profil za uchwyt po lewej lub użyj strzałki. Poczekaj na potwierdzenie i odśwież publiczną stronę kadry. Przy mniej niż dwóch profilach panel pomija przyciski zmiany kolejności.

Dotychczasowy układ zostaje zachowany do pierwszego przesunięcia. Aktualizacja nie wymaga importu SQL ani zmian konfiguracji.

## Profile pracowników wyłącznie w Kadrze

1. Na instalacji z zakładką „Kadra” wgraj kolejno `CLASS/CmsAdmin.class.php` i `admin/templates/panel/page-editor.php`. Odśwież otwarte edytory podstron.
2. W „Podstronach” wyszukaj stronę kadry. Na liście pozostaje strona zbiorcza. Edycję poszczególnych pracowników otworzysz w „Kadrze”.

Aktualizacja nie usuwa profili ani zdjęć. Nie wymaga importu SQL ani zmian konfiguracji.

## Sortowanie listy Podstron

1. Wgraj `admin/utils/panel.css` i `admin/utils/panel.js`.
2. Wgraj `CLASS/CmsAdmin.class.php`, następnie `admin/templates/panel/layout.php`, `admin/templates/panel/page-editor.php` i `admin/templates/panel/pages.php`. Ten zestaw obejmuje też poprzednią poprawkę ukrywającą profile pracowników.
3. Odśwież „Podstrony”. Obok pola „Na stronie” wybierz kolejność w polu „Sortuj”. Sprawdź zmianę strony wyników i powrót z edytora. Przy pozycjach bez daty wpisu „Dodano” oznacza dzień dodania do CMS.

Bez importu SQL i zmian konfiguracji. Nie trzeba usuwać żadnych plików.

## Maskowanie publicznych adresów e-mail

1. Wgraj nowy plik `CLASS/CmsEmail.class.php`, następnie `utils/css/site.css` i `utils/js/main.js`.
2. Wgraj `templates/kubus/layout.php`, który ładuje klasę i nowe wersje zasobów. Następnie wgraj `templates/kubus/contact-page-banner.php`, `templates/kubus/footer.php` oraz `templates/kubus/notices.php`.
3. Na stronie Kontakt sprawdź kartę i stopkę. Każdy adres odsłania się osobno po najechaniu, użyciu Tab lub dotknięciu. Przy aktywnej pamięci podręcznej HTML odśwież również zapisane wersje stron.

Bez importu SQL i zmian konfiguracji. Adresy zapisane w CMS pozostają bez zmian.

## Wspólne dane przedszkola w Ustawieniach

1. Wgraj `admin/utils/panel.css`, `CLASS/KubusContactReferences.class.php`, `CLASS/KubusContact.class.php` oraz nowy widok `admin/templates/panel/contact.php`.
2. Wgraj kolejno `templates/kubus/layout.php`, `templates/kubus/header.php`, `templates/kubus/footer.php` i `templates/kubus/notices.php`.
3. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/settings.php` i `admin/templates/panel/page-editor.php`. Odśwież formularze.
4. W „Ustawieniach” sprawdź dane, w tym numer rachunku. Po zapisie sprawdź Kontakt, stopkę i opłaty w „O przedszkolu”.

Nie ma importu SQL ani zmian konfiguracji. Nowe klucze w istniejącej tabeli ustawień zapisuje formularz.

## Ustawienia i osobna ochrona e-maila oraz telefonów

Lista zawiera też pliki poprzedniego kroku. Wystarczy wgrać aktualne wersje jeden raz.

1. Wgraj `admin/utils/panel.css`, `utils/css/site.css` i `utils/js/main.js`.
2. Wgraj `CLASS/KubusContact.class.php`, `CLASS/KubusContactReferences.class.php`, `CLASS/CmsContactLinks.class.php` i `admin/templates/panel/contact.php`.
3. Wgraj `CLASS/CmsAdmin.class.php`, `admin/templates/panel/settings.php` i `admin/templates/panel/page-editor.php`.
4. Podmień razem widoki publiczne `templates/kubus/layout.php`, `templates/kubus/header.php`, `templates/kubus/hero.php`, `templates/kubus/about.php`, `templates/kubus/contact-page-banner.php`, `templates/kubus/footer.php` i `templates/kubus/notices.php`. Używają wspólnej klasy i wymagają tej samej wersji.
5. Po wgraniu całości usuń poprzedni plik `CLASS/CmsEmail.class.php`, jeśli występuje. Odśwież pamięć podręczną HTML, jeśli jest aktywna.
6. W „Ustawieniach” nad „Kontami” sprawdź dane i wybierz, co maskować. Domyślnie e-mail jest ukryty, a numery telefonów widoczne. Na stronie Kontakt i w stopce sprawdź odsłanianie każdej pozycji osobno.

Bez importu SQL i zmian konfiguracji. Przełączniki są zapisywane w istniejącej tabeli ustawień.

## Godziny otwarcia w Kontakcie i stopce

Aktualizacja zakłada działającą zakładkę „Ustawienia” z przełącznikami ochrony kontaktu.

1. Wgraj nowy widok `templates/kubus/opening-hours.php` oraz style `utils/css/site.css` i `utils/css/family-pages.css`.
2. Wgraj kolejno `CLASS/KubusContact.class.php`, `CLASS/CmsAdmin.class.php` oraz `admin/templates/panel/contact.php`.
3. Wgraj `templates/kubus/layout.php`, następnie `templates/kubus/contact-page-banner.php` i `templates/kubus/footer.php`.
4. W „Ustawieniach” sprawdź godziny i wyjątki w sekcji „Dane kontaktowe”. Jeśli pole jest puste po zmianie opisu „O przedszkolu”, uzupełnij je. Po zapisaniu sprawdź kartę na stronie Kontakt oraz stopkę. Wyczyszczenie i zapisanie pola ukrywa godziny w obu miejscach.

Bez importu SQL, usuwania plików i zmian konfiguracji. Pierwszy zapis z nowego formularza dodaje klucz `opening_hours` w tabeli `settings`.

## Kartka z datą w edytorze „Ważnych informacji”

1. Wgraj nowy wspólny arkusz `utils/css/notice-date.css`, a następnie `admin/utils/panel.css` i `admin/utils/panel.js`.
2. Wgraj `templates/kubus/layout.php`, a następnie `utils/css/style.css`. Reguły wyświetlania kartki są teraz we wspólnym arkuszu.
3. Wgraj kolejno `CLASS/KubusHome.class.php`, `CLASS/CmsAdmin.class.php`, `admin/templates/panel/layout.php`, `admin/templates/panel/home-notices.php` i `admin/templates/panel/notice-fields.php`.
4. Odśwież panel. W „Ważnych informacjach” otwórz kartę fotografa. Sprawdź wygląd daty w edytorze i podglądzie. W nowej karcie wybierz „Wstaw datę” i sprawdź automatycznie dobrany dzień tygodnia.

Bez importu SQL, usuwania plików i zmian konfiguracji. Aktualizacja korzysta z wtyczki dołączonej do istniejącej instalacji TinyMCE.

## Limit prób logowania i sesje panelu

Wgraj całość za jednym razem i do końca aktualizacji nie loguj się do panelu.

1. Wykonaj eksport bazy, a potem zaimportuj w phpMyAdmin `database/aktualizacje/20261223-proby-logowania.sql`. Plik dodaje tabelę `login_attempts` i unieważnia niewykorzystane linki do zmiany hasła. Można go bezpiecznie zaimportować ponownie.
2. Wgraj nowe klasy `CLASS/CmsThrottle.class.php` i `CLASS/CmsAuth.class.php`.
3. Wgraj `admin/index.php`, następnie `admin/LIB/login.lib.php`, `admin/LIB/przypomnij-haslo.lib.php`, `admin/LIB/zmien-haslo.lib.php` i `admin/templates/login.tpl`.
4. Wgraj `CLASS/CmsAdmin.class.php` i `admin/templates/panel/users.php`.
5. Zaloguj się ponownie. Wszystkie wcześniejsze sesje wygasają jeden raz, a w miejsce niewykorzystanego linku do zmiany hasła można od razu zamówić nowy. W „Kontach” nie powinno być komunikatu o wyłączonym limicie.
6. Sprawdź, czy serwer rozróżnia adresy odwiedzających. Na telefonie z internetem komórkowym wpisz 5 razy błędne hasło do swojego loginu, za szóstym razem pojawi się prośba o odczekanie. W tym czasie zaloguj się na komputerze w innej sieci. Jeśli komputer też każe czekać, hosting przekazuje aplikacji jeden wspólny adres i trzeba to zgłosić przed dalszym używaniem limitu.

Bez zmian konfiguracji i usuwania plików. Bez importu SQL logowanie działa, ale limit jest wyłączony, o czym przypomina komunikat w „Kontach”.

## Aktualizacja nagłówków bezpieczeństwa

Wgraj najpierw nowy plik `CLASS/CmsSecurityHeaders.class.php`, a następnie `bootstrap.php`, `index.php`, `admin/CLASS/LegacyRequestGuard.class.php` i `templates/kubus/layout.php`. Sprawdź w przeglądarce stronę główną, galerię, `/kontakt` z mapą i film, a w panelu edytor treści. Zmiana nie wymaga importu SQL ani zmiany konfiguracji.

## Aktualizacja ciasteczka sesji panelu

Wgraj `admin/CLASS/LegacyRequestGuard.class.php`. Po wgraniu zalogowani administratorzy zalogują się ponownie, bo zmienia się nazwa ciasteczka sesji na HTTPS. Zmiana nie wymaga importu SQL ani zmiany konfiguracji.

## Aktualizacja DatabaseManager

Wgraj `CLASS/DatabaseManager.class.php`. Zmiana usuwa nieużywane metody pomocnicze i nie wymaga importu SQL ani zmiany konfiguracji.
