# Audyt bezpieczeństwa strony Kubuś Puchatek (CMS), 23 grudnia 2026 r.

Badana wersja: `711be2b` z gałęzi `main`. Przegląd kodu wszystkich gałęzi oraz próby na odizolowanej, lokalnej
kopii strony (osobny kontener, własna baza, dane z pakietu instalacyjnego, adres `http://127.0.0.1`). Strony
produkcyjnej nie testowano.

## 1. W skrócie

Aplikacja jest napisana starannie i odporna na typowe ataki. Przegląd nie wykazał sposobu na wstrzyknięcie SQL,
wyjście poza katalog plików, wykonanie własnego skryptu w przeglądarce odwiedzającego ani obejście blokad plików
wewnętrznych. Nie ma też w repozytorium haseł produkcyjnych ani danych osobowych. Znalazłem 7 ustaleń: 3 średniej
wagi (P2) i 4 niskiej (P3) lub informacyjne. Dwa najważniejsze to przestarzałe biblioteki panelu (Smarty i TinyMCE)
oraz brak dławienia liczby prób logowania.

| Waga | Liczba | Co to znaczy |
| --- | --- | --- |
| P1 (wysoka) | 0 | Brak dziury dostępnej bez logowania do panelu. |
| P2 (średnia) | 3 | Stare biblioteki panelu z lukami, brak limitu prób logowania. |
| P3 (niska) | 3 | Obrona w głąb: nagłówki, ciasteczko, uśpiony wzorzec kodu. |
| Informacyjne | 1 | Do wiedzy przy utrzymaniu. |

Wszystkie trzy ustalenia P2 są osiągalne dopiero po zalogowaniu do panelu albo ograniczone CAPTCHA, więc realne
ryzyko jest umiarkowane. Mimo to warto je zdjąć przed szerszym udostępnieniem panelu.

## 2. Zakres i metoda

**Gałęzie.** Pobrano wszystkie gałęzie i pełną historię. Kod aplikacji jest tylko na `main` (= `work`). Gałąź
`claude/compassionate-keller-c0bcgl` jest martwa (59 commitów za `main`). Katalogi `szablon/` i `wzorzec/` to
nietykalne źródła szablonu uniwersalnego, nieserwowane przez aplikację i zablokowane w `.htaccess`.

**Metody.**

1. Przegląd kodu części publicznej (`index.php`, `CLASS/`, `templates/kubus/`) i panelu (`admin/`, `CmsAdmin`),
   ze szczególną uwagą na: routing, logowanie, reset hasła, CSRF, przesyłanie i serwowanie plików, oczyszczanie
   treści HTML i SVG, dostęp do bazy.
2. Uruchomienie czystej instalacji z `database/instalacja.sql` na lokalnej bazie i przejście wszystkich 1177
   opublikowanych podstron (kody odpowiedzi, odnośniki, obrazy).
3. Sprawdzenie blokad plików wewnętrznych przez HTTP, w tym próby obejścia (`//`, `/./`, `%77`, `..`, wielkość liter).
4. Kontrola nagłówków odpowiedzi, ciasteczek sesji i wersji dołączonych bibliotek.

**Ograniczenia.** Bez produkcji i bez prawdziwego SMTP, więc dostarczanie poczty (reset hasła) sprawdzono tylko
w kodzie. Wersja serwera bazy na hostingu nieznana. Lint `php -l` czysty na całym kodzie aplikacji.

## 3. Lista ustaleń

| ID | Waga | Obszar | Ustalenie |
| --- | --- | --- | --- |
| WEO-01 | P2 | Biblioteki | Smarty 3.1.30 z publicznie znanymi lukami (RCE, ucieczka z piaskownicy) |
| WEO-02 | P2 | Biblioteki | TinyMCE 5.10.9 (gałąź bez wsparcia) z luką XSS |
| WEO-03 | P2 | Logowanie | Brak dławienia liczby prób logowania do panelu |
| WEO-04 | P3 | Nagłówki | Brak podstawowych nagłówków bezpieczeństwa i CSP |
| WEO-05 | P3 | Sesja | Ciasteczko sesji bez przedrostka `__Host-` i z domyślną nazwą |
| WEO-06 | P3 | Baza danych | Uśpiony wzorzec sklejania SQL w `DatabaseManager` i w kodzie wzorca |
| WEO-07 | Info | Logowanie | Prosta CAPTCHA i nietestowane dostarczanie poczty |

## 4. Szczegóły i propozycje rozwiązania

Odnośniki do kodu wskazują commit `711be2b`.

### WEO-01 (P2): przestarzały Smarty 3.1.30

**Co się dzieje.** Panel używa Smarty jako silnika szablonów
(`admin/Smarty/Smarty.class.php:124`, `SMARTY_VERSION = '3.1.30'`). Ta wersja ma publicznie znane luki, między innymi
krytyczne zdalne wykonanie kodu i ucieczki z piaskownicy szablonów (CVE-2017-1000480, CVE-2021-29454,
CVE-2022-29221), a także XSS w wersjach poniżej 3.1.48.

**Skutek.** Szablony panelu są tworzone przez zespół, nie przez użytkownika, więc nie ma tu bezpośredniego wejścia
dla osoby z zewnątrz. Luki Smarty są jednak realne, gdyby kiedykolwiek do szablonu trafiła treść sterowana przez
użytkownika, i obciążają audyt zależności.

**Propozycja.** Zaktualizować Smarty do najnowszej wersji 3.1.x (co najmniej 3.1.48) albo rozważyć przejście na
bieżącą gałąź 4.x/5.x. Jeśli aktualizacja jest trudna, nie przekazywać do szablonów żadnej treści z zewnątrz
i zostawić wyłącznie zaufane pliki `.tpl`.

### WEO-02 (P2): przestarzały TinyMCE 5.10.9

**Co się dzieje.** Edytor treści w panelu to TinyMCE 5.10.9 z 2023 r.
(`admin/utils/tinymice/tinymce.min.js`). Gałąź 5.x nie ma już darmowego wsparcia, a wersja ma lukę XSS
(CVE-2024-38357), naprawioną dopiero w 5.11.0 LTS (komercyjne) oraz w 6.8.4 i 7.2.0.

**Skutek.** Edytor działa w panelu zalogowanego administratora, a zapisana treść przechodzi przez własny filtr
`CmsAdmin::cleanHtml` (biała lista tagów i atrybutów), więc ryzyko trwałego XSS na stronie publicznej jest małe.
Luka dotyczy głównie bezpieczeństwa samego edytora w przeglądarce administratora.

**Propozycja.** Zaktualizować TinyMCE do gałęzi 6.x lub 7.x (wersje bezpłatne) albo do 5.11.0 LTS. Przy aktualizacji
sprawdzić zgodność dołączonej wtyczki `noneditable` używanej w kartach „Ważne informacje”.

### WEO-03 (P2): brak dławienia prób logowania

**Co się dzieje.** Logowanie do panelu (`admin/LIB/login.lib.php`) wymaga CAPTCHA i tokenu CSRF, ale nie ma żadnego
dławienia ani blokady po wielu nieudanych próbach dla danego konta czy adresu IP. Hasła są przechowywane bezpiecznie
(`password_hash`, bcrypt), a porównanie jest stałoczasowe, więc samo logowanie jest poprawne.

**Skutek.** Jedyną barierą przed zgadywaniem haseł jest CAPTCHA. Przy automatyzacji rozpoznawania obrazka obrona
słabnie, a liczba prób nie jest ograniczona po stronie serwera.

**Propozycja.** Dodać prosty licznik nieudanych prób dla pary konto i adres IP (np. w tabeli lub pliku), z rosnącym
opóźnieniem albo krótką blokadą po kilku błędach w oknie czasowym. Reset hasła ma już dławienie 60 sekund na sesję
(`admin/LIB/przypomnij-haslo.lib.php:11`), warto zastosować podobną zasadę do logowania.

### WEO-04 (P3): brak podstawowych nagłówków bezpieczeństwa

**Co się dzieje.** Strona publiczna (`index.php`, `templates/kubus/layout.php`) nie wysyła nagłówków
`X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options` ani `Content-Security-Policy`. Nagłówek `nosniff`
pojawia się tylko przy serwowaniu plików i CAPTCHA, a `Referrer-Policy` tylko na stronie zmiany hasła. Plik
`.htaccess` nie ustawia żadnych nagłówków.

**Skutek.** Brak obrony w głąb: strona może być osadzona w ramce (clickjacking), a przeglądarka nie dostaje
wskazówki co do typu treści ani polityki odsyłacza. Treść jest oczyszczana przy zapisie, więc brak CSP nie oznacza
od razu XSS, ale CSP byłaby dodatkową siatką bezpieczeństwa.

**Propozycja.** Ustawiać centralnie, dla stron publicznych i panelu: `X-Content-Type-Options: nosniff`,
`Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN` (lub `frame-ancestors` w CSP),
`Permissions-Policy` oraz możliwie wąskie `Content-Security-Policy`. Wzorem może być gotowa polityka z
`wzorzec/test-poczty.php`.

### WEO-05 (P3): ciasteczko sesji bez `__Host-`

**Co się dzieje.** Sesja panelu używa domyślnej nazwy ciasteczka i parametrów
`samesite=Lax`, `httponly`, `secure` zależnie od HTTPS (`admin/CLASS/LegacyRequestGuard.class.php:14`). Nie ma
przedrostka `__Host-`, który wiąże ciasteczko z dokładną domeną i ścieżką oraz wymusza `Secure`.

**Skutek.** Niskie. Przy wdrożeniu na współdzielonej domenie lub wielu subdomenach brak przedrostka ułatwia
podrzucenie ciasteczka z innej subdomeny. Dla strony pod własną domeną ryzyko jest znikome.

**Propozycja.** Przy pracy po HTTPS nadać ciasteczku sesji nazwę z przedrostkiem `__Host-` i ścieżkę `/`. Zmiana jest
drobna, ale warto ją zrobić razem z nagłówkami.

### WEO-06 (P3): uśpiony wzorzec sklejania SQL

**Co się dzieje.** Klasa `CLASS/DatabaseManager.class.php` ma stare pomocnicze metody `updateSql`, `deleteSql`,
`insertSql`, `selectSql`, które wstawiają nazwę tabeli i warunek `WHERE` wprost do zapytania. Aktywna aplikacja ich
nie używa: cały panel (`CmsAdmin`) korzysta z zapytań z parametrami. Wzorcowy, nieserwowany plik
`wzorzec/CLASS/GalleryPagination.class.php:9` wstawia jednak `$galleryId` wprost do zapytania.

**Skutek.** W obecnym kodzie aplikacji nie ma tu podatności. Jest to ryzyko na przyszłość: gdyby ktoś użył tych
metod z danymi od użytkownika, powstałoby wstrzyknięcie SQL. Kod we `wzorzec/` nie jest wdrażany, więc nie jest
osiągalny na produkcji.

**Propozycja.** Oznaczyć stare metody jako przestarzałe albo je usunąć, aby nie trafiły do nowego kodu. Nowe
zapytania zawsze z parametrami, jak w `CmsContent::query` i `CmsAdmin::execute`. Jeśli wzorzec gdziekolwiek
posłuży jako baza nowej strony, poprawić `GalleryPagination` na zapytanie z parametrami.

### WEO-07 (Info): CAPTCHA i poczta

CAPTCHA logowania i formularza to cztery znaki z 34-znakowego alfabetu, odpowiedź trzymana w sesji i porównywana
stałoczasowo, z nałożoną czerwoną przynętą (`CLASS/CmsCaptcha.class.php`). Spełnia rolę przy prostych botach, ale
nie zastępuje dławienia z WEO-03. Dostarczanie poczty resetu hasła (PHPMailer przez SMTP) jest poprawne w kodzie
(walidacja adresu, token 256-bitowy, link ważny 20 minut, jednorazowy), ale nie było testowane z prawdziwym SMTP.
Do potwierdzenia na hostingu.

## 5. Co sprawdziłem i działa poprawnie

| Obszar | Wynik |
| --- | --- |
| Podstrony | 1177 z 1177 opublikowanych podstron zwraca 200, canonical i jeden nagłówek H1; 0 zepsutych linków na 10011 sprawdzonych odnośnikach i obrazach. |
| Blokady plików | `env.php`, `.git`, klasy, szablony, skrypty, testy, pakiety SQL, `wzorzec/`, `szablon/`, `stopka/` zwracają 403, także przy obejściach `//`, `/./`, `%77`, `..`. |
| SQL | Aplikacja używa zapytań z parametrami przez PDO. Stare metody sklejające SQL są nieużywane. |
| Logowanie | bcrypt, `session_regenerate_id` po zalogowaniu, token CSRF, CAPTCHA, stałoczasowe porównanie. |
| Reset hasła | Token 256-bitowy, ważny 20 minut, jednorazowy, komunikat nie zdradza istnienia konta, dławienie 60 sekund. |
| CSRF | Dwie warstwy w panelu: `LegacyRequestGuard` dla starych formularzy i osobny token w `CmsAdmin`. |
| Oczyszczanie treści | `CmsAdmin::cleanHtml` z białą listą tagów i atrybutów; osadzenia tylko z `youtube-nocookie.com`. |
| Pliki SVG | `CmsMedia::cleanSvg` usuwa skrypty, `<!ENTITY>`, zdalne odwołania i zewnętrzne linki. |
| Przesyłanie plików | Rozpoznanie po zawartości, sprawdzenie MIME przez `finfo`, losowe nazwy, katalog dokumentów z `.htaccess` blokującym wykonanie. |
| Serwowanie dokumentów | `KubusResources::filePath` dopuszcza tylko `slug.rozszerzenie` albo nazwę 32-hex; brak wyjścia poza katalog. |
| Przekierowania | Stare adresy `.php` i `/galeria.php?id=` prowadzą kodem 301 do nowych; brak otwartego przekierowania. |
| Sekrety i dane | Pakiet instalacyjny ma 0 kont; brak haseł produkcyjnych i danych osobowych w repozytorium. |
| Lint | `php -l` czysty na całym kodzie aplikacji; w logach brak ostrzeżeń PHP przy przejściu serwisu. |

## 6. Kolejność napraw

1. WEO-03: dodać dławienie prób logowania (mała zmiana w logowaniu panelu).
2. WEO-04 i WEO-05: nagłówki bezpieczeństwa i przedrostek `__Host-` w jednym zadaniu.
3. WEO-01 i WEO-02: aktualizacja Smarty i TinyMCE (większa praca, do zaplanowania i przetestowania w panelu).
4. WEO-06: oznaczyć lub usunąć stare metody sklejające SQL przy najbliższej pracy w `DatabaseManager`.
5. WEO-07: potwierdzić dostarczanie poczty i wersję bazy na hostingu (pozycje z `docs/TECHNICAL_DEBT.md`).

## 7. Odtworzenie

Instalacja na czystej, lokalnej bazie z `database/instalacja.sql`, strona pod `http://127.0.0.1`, przejście
wszystkich adresów z tabeli `pages` oraz lista blokowanych ścieżek z punktu 5. Dane wyłącznie syntetyczne, bez
prób na produkcji.
