# Profil: stary CMS PHP + Smarty + PDO/MySQL

**Czytaj tylko wtedy**, gdy rozpoznano podobną architekturę. Poniższe nazwy pochodzą ze starszego projektu i są **wskazówkami diagnostycznymi, nie plikami do bezwarunkowego utworzenia ani gotową łatką**. Wszystkie domeny, nazwy tras, identyfikatory i wersje należy ustalić w bieżącym repozytorium.

## Jak wykryć podobną strukturę

Typowy przepływ: `.htaccess` → `index.php?par1=…&par2=…&par3=…` → `CLASS/MainPage.class.php` (`switch` po ścieżce) → `LIB/{head,menu,container,footer}_*.lib.php` → `templates/*.tpl`; `CLASS/DatabaseManager.class.php` dostarcza PDO; tabela `pages` przechowuje np. `id`, `url`, `type`. Strona startowa bywa rekordem `start`, a 404 ma osobny rekord.

Otwórz **tylko istniejące, potrzebne** pliki z powyższych grup. Ustal faktyczną nazwę route wpisów/galerii/kontaktu, konwencję meta-tagów i relacje z szablonami. Nie zakładaj, że stary CMS ma dokładnie te pliki albo kolumny.

### Wariant nowszy: front controller z widokami PHP

Ten sam rodowód CMS bywa przebudowany: `.htaccess` kieruje wszystkie nieistniejące ścieżki na `index.php`, a ten ładuje klasę strony (np. `CLASS/<Nazwa>Site.class.php`, często adapter projektu rozszerzający wspólny rdzeń), która rozstrzyga trasę z rekordów `pages` (np. `url`, `public_path`, `parent_id`, `route`), ustala SEO i renderuje widoki PHP z `templates/<projekt>/`. Smarty zostaje wtedy tylko w ekranach logowania panelu, a klasy `MainPage`, `LIB/` i `templates/*.tpl` mogą być martwym kodem. Potwierdź, co faktycznie jest ładowane, zanim cokolwiek poprawisz lub usuniesz. Aliasy starych adresów bywają w osobnej tabeli (np. `url_aliases`: stara ścieżka → ID strony i kotwica).

## Typowe problemy: symptom → weryfikacja → kierunek poprawki

| Objaw | Zweryfikuj | Działanie po potwierdzeniu |
| --- | --- | --- |
| „Nie znaleziono” z HTTP 200 (soft 404) | Gdzie ustawiany jest status w routerze | Ustaw 404 **przed** generowaniem odpowiedzi i nagłówków |
| Błędna ścieżka przechodzi na `/start/…` | Zapytanie po numerycznym `id`; niejawne porównanie `xyz` z zerem | Sprawdź segment numeryczny przed użyciem, parametryzuj SQL, nie mapuj `xyz` na `id=0` |
| 404 przechodzi przez 302/200 | `ErrorDocument` i fallback aplikacji | Użyj wewnętrznej obsługi błędu; nie przekierowuj na publiczny URL jako strony błędu |
| Z końcowym `/` pojawia się 404 lub pętla | Kolejność reguł i przyjęta polityka URL | Znormalizuj tylko trasy, które powinny być normalizowane |
| Stare 301 nie działają | Reguły szczegółowe poniżej `RewriteRule` ogólnej | Przenieś reguły przed catch-all, po sprawdzeniu konfliktów |
| Dwa ukośniki przy www → bez www | Prefiks docelowy i `%{REQUEST_URI}` | Nie dodawaj `/` przed zmienną zawierającą początkowy ukośnik |
| PHP Warning w stopce/404 | Dostęp do `$page[0]` lub innego pustego rezultatu | Obsłuż brak danych bez zmieniania oczekiwań szablonu |
| Złośliwy lub tablicowy `par1/par2/par3` | Bezpośrednie `$_GET` w SQL, operacje na stringach | Typy i walidacja na wejściu, PDO prepared statements; test lokalny |
| Niepoprawne wykrywanie strony głównej | `strpos($path, 'start') !== false` w `switch` | Dopasowuj trasę jednoznacznie, nie po podciągu |
| Brak canonical lub JSON-LD | Każdy aktywny `head_*.lib.php` i `head_*.tpl` (lub widok nagłówka) | Jeden punkt ustalania stanu URL + bezpieczny rendering metadanych |
| CSS/JS/obrazy z dwoma lub trzema segmentami ścieżki zwracają 404 | Czy istniejące pliki są przepuszczane przed regułami front controllera | `RewriteCond %{REQUEST_FILENAME} -f` + `RewriteRule ^ - [L]` przed przepisywaniem na `index.php` |
| Publiczny plik JSON lub manifest zwraca 403 albo HTML 404 | Globalna blokada rozszerzeń (`.json`, `.md`, `.sql`) i obsługa `.well-known` przez hosting | Wyjątek tylko dla dokładnych ścieżek przed blokadą; alias `.well-known` przepisany na plik główny; poprawny MIME |
| Katalogi źródłowe lub eksport bazy dostępne przez HTTP | Reguły dla `szablon/`, `wzorzec/`, `stopka/`, `docs/`, `migrations/`, `*.sql(.gz)`, `env.php`, katalogów ukrytych | Jawna blokada `[F]`; test na serwerze z rzeczywistym `.htaccess` |
| Canonical z domeną poprzedniego klienta lub serwera testowego | Stała domena w kodzie lub w bazie wzorca | Bazę adresu z konfiguracji witryny (np. zmienna w `env.php`), przy jej braku bieżący host |
| Licznik odwiedzin rośnie dla błędnych adresów | Zapis statystyk przed rozstrzygnięciem 404 | Licz tylko po potwierdzeniu istniejącej strony |

## Architektura naprawy (tylko jeśli uzasadniona)

1. **Router przed nagłówkiem.** Rozstrzygnij trasę, istnienie zasobu, status 404 i preferowany URL **przed** dołączeniem modułu `head`. Oddziel rozpoznawanie trasy od jej renderowania. Nie dopisuj nowego rozbudowanego routera, jeśli wystarczy mała poprawka istniejącego.
2. **Dane wejściowe.** Przed zapytaniami zweryfikuj `par1/par2/par3`: czy są stringami i czy pola ID mają wyłącznie cyfry (`preg_match('/^[0-9]+$/D', ...)` lub równoważna walidacja). Zapytania parametryzuj poprzez PDO. Nie zakładaj, że samo `(int) $id` albo `id='xyz'` bezpiecznie rozpoznaje stronę. Rozróżniaj brak rekordu od innego `url` przy tym samym ID; 301 tylko dla udokumentowanego poprzedniego URL-a lub wyraźnej polityki aliasów.
3. **Centralizacja metadanych.** Jeśli potrzebny nowy moduł, np. `LIB/seo.php`, niech odpowiada tylko za ustalanie statusu, canonical i właściwych danych strukturalnych. Jeśli projekt ma już takie funkcje, rozszerz je. Moduły head pobierają gotowy stan; aktywne szablony umieszczają `<link rel="canonical">`, ewentualne `robots` i JSON-LD.
4. **404.** Dla nieistniejącej strony i plików musi być rzeczywisty status 404. Nie aktualizuj liczników odwiedzin ani rekordów istniejących podstron na podstawie przypadkowych parametrów 404. Zachowaj menu, stopkę i dotychczasowy wygląd błędu; zabezpiecz brak danych wykorzystywanych przez te szablony. Osobny wewnętrzny `404.php` + `ErrorDocument 404 /404.php` rozważ **tylko**, gdy istniejąca konfiguracja wymaga obsługi błędów serwera poza routerem. Unikaj bezmyślnego zastępowania całej tablicy `$_GET`.
5. **Rewrite.** Sprawdź faktyczną kolejność `ErrorDocument`, wymuszenia hosta i HTTPS, istniejących 301, wyjątki plików/katalogów, dopiero potem catch-all. Nie podmieniaj całego `.htaccess` wzorcem z innej domeny. Zwróć uwagę na różnice Apache/LiteSpeed oraz na zachowanie żądań z ukośnikiem i bez.
6. **Smarty i JSON-LD.** Istniejący `head_global.tpl` (lub odpowiednik) ma wyświetlać tylko prawidłowe wartości; escaping HTML dla atrybutów. Do statycznego JSON w `.tpl` można użyć `{literal}...{/literal}`; dane dynamiczne serializuj bezpiecznie do JSON po stronie PHP. Usuń nieprawidłowe białe znaki w danych kopiowanych ze źródeł; sprawdź parserem JSON i wyrenderowany wynik. `LocalBusiness` dodawaj, gdy rzeczywiście opisuje firmę, np. na stronie o firmie lub kontakcie; lokalizacja nie jest uniwersalnym zakazem na pozostałych stronach. W widokach PHP generuj JSON-LD przez `json_encode` z flagami chroniącymi przed zamknięciem tagu (`JSON_HEX_TAG`, `JSON_UNESCAPED_SLASHES`, `JSON_UNESCAPED_UNICODE`).
7. **Zachowaj kontrakty.** Nie zmieniaj semantyki `is_published`/`is_hide`, starych tras (`/pl`, `LIB/redirect.lib.php` itp.), polityki językowej, linków do agencji, panelu admina, treści czy layoutu tylko dlatego, że występowały w dawnym zgłoszeniu. Nie commituj `env.php`, sekretów ani generowanych `templates_c`.

## Testy charakterystyczne dla tego stosu

- Najpierw zbierz bazę odniesienia na kilku **istniejących** adresach, w tym `/`, kontakt, wpis/lista/galeria, prawidłowym `/{url}/{id}`, starym przekierowaniu, nieistniejącej podstronie, brakującym obrazie, `/start/xyz`, wariancie z ukośnikiem, HTTP/www. Użyj GET, nie wyłącznie HEAD.
- Sprawdź po zmianie HTTP `200/301/404` stosownie do przeznaczenia, dokładny `Location`, liczbę przekierowań, poprawny canonical, `noindex` na stronie błędu jeżeli projekt tego wymaga, brak `Warning/Fatal` i niezamierzonego HTML; dla większych zmian wykonaj próbkę wielu rekordów `pages`.
- Nietypowe parametry (`?par1[]=x`, niecyfrowy `par2`, apostrof w segmencie) i próby SQL injection testuj **wyłącznie lokalnie lub na autoryzowanym stagingu**. Nie wykonuj ataków na serwer publiczny.
- W lokalnym środowisku uwzględnij różnice PHP, PDO, Apache/LiteSpeed, konfigurację rewrite, bazę testową i cache/OPcache. W razie porównywania hosta z lokalnym vhost można stosować `curl --resolve` i `--noproxy '*'` (aby przypadkowo nie trafić na zdalny serwer). Testy E2E/zrzuty ekranu 404 wykonaj, jeśli zmieniono jego renderowanie.
- W raporcie rozdziel: **potwierdzone usterki**, **naprawy**, **niezmienione zachowania** oraz **ryzyka środowiskowe**. Nie narzucaj `commit + push` z dawnego zadania; obowiązują aktualne polecenie i `AGENTS.md`.
- Lokalnie stosuj router developerski dla `php -S` odtwarzający granice `.htaccess`, a reguły serwera sprawdzaj osobno w kontenerze Apache 2.4 z rzeczywistym `.htaccess` i sztucznym katalogiem publicznym (bez kodu PHP i `env.php`). Różnice LiteSpeed opisz jako ryzyko środowiskowe.

## Przykładowy pomiar pojedynczej trasy

```bash
curl -sS -o /dev/null -D - 'https://example.test/nieistniejaca-strona'
curl -sS -L -o /dev/null -w '%{http_code} %{num_redirects} %{url_effective}\n' 'https://example.test/stary-url'
```

Dostosuj host, port i środowisko. Na produkcji wykonuj tylko nieszkodliwe odczyty.
