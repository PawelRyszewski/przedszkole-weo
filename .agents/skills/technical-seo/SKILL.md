---
name: technical-seo
description: "Audyt i wdrażanie SEO technicznego: statusy 404/410, soft 404, własna strona błędu, routing URL, zachowanie starych adresów, przekierowania, canonical, robots/noindex, sterowanie indeksacją, hreflang, sitemap, dane JSON-LD, Open Graph i manifesty dla robotów. Użyj przy zadaniach SEO lub błędach adresów URL wpływających na indeksację; nie używaj do zwykłych zmian UI/backendu."
---

# SEO techniczne: procedura niezależna od frameworka

Obowiązują także zasady z `AGENTS.md`. Wybieraj poprawkę adekwatną do **rzeczywistej architektury i potwierdzonej usterki**. Nie kopiuj dawnych rozwiązań ani nie przeprowadzaj pełnego audytu SEO, gdy zadanie dotyczy jednego elementu. Treści stron należą do `seo-content-writing`, przenoszenie starych adresów do `source-content-migration`.

## 1. Ustal kontekst minimalnym kosztem

1. Zidentyfikuj serwer/CDN, framework lub CMS, sposób routingu, źródło treści, generator `<head>` i reguły URL. Czytaj najpierw pliki związane ze zgłoszoną usterką; poszerzaj zakres tylko w razie potrzeby.
2. Sprawdź obowiązującą konwencję domeny (www/bez www), HTTPS, ukośnika końcowego, języków oraz istniejące adresy historyczne. Nie zakładaj jednej poprawnej polityki dla wszystkich witryn.
3. Jeżeli potwierdzisz stary CMS PHP z `.htaccess` i front controllerem (`index.php?par*` lub jedna reguła na `index.php`), klasami w `CLASS/`, widokami Smarty lub PHP i PDO/MySQL, **przeczytaj `references/legacy-php-smarty.md`**. Dla innej architektury nie czytaj tej referencji; zastosuj poniższe zasady w natywnym routerze, middleware, kontrolerze, szablonie lub konfiguracji serwera.
4. Ustal, które URL-e i stany naprawdę wymagają zmian. Zbierz stan **przed** implementacją na reprezentatywnych adresach (status, `Location`, canonical i istotny HTML). Testy produkcyjne mogą być wyłącznie niedestrukcyjne.

## 2. Zachowanie HTTP i URL

- Treść dostępna publicznie: poprawne `200`; zasób nieistniejący: prawdziwe `404` (lub `410` przy celowo trwale usuniętej treści). Nie maskuj błędu przez `200`, przekierowanie na stronę główną lub sam tag `noindex`. Rozróżniaj brak zasobu od awarii (`5xx`) oraz ograniczenia dostępu (`401/403`).
- Działające adresy zachowuj, jeśli to możliwe. Trwały adres publiczny trzymaj oddzielnie od edytowalnego sluga; zmiana sluga dodaje alias z jednym `301` do bieżącego adresu. Wspólne źródło adresów (jedna klasa lub funkcja) obsługuje routing, menu, linki w treści, okruszki, canonical, sitemap i panel.
- Przeniesiona treść: trwałe `301/308` do **rzeczywiście równoważnego** adresu (strony lub sekcji z kotwicą), z zachowaniem parametrów kampanii. Nie przekierowuj arbitralnych błędnych URL-i na istniejący rekord tylko na podstawie ID lub podobieństwa ścieżki. Unikaj pętli i łańcuchów.
- Ujednolicaj tylko warianty wynikające z polityki serwisu (HTTPS, host, ukośnik, wielkość liter, parametry). Nie usuwaj globalnie slashy, jeśli łamie to katalogi, API, zasoby lub routing. Przekierowania starych zasobów (np. obrazów) wykonuj tylko, gdy plik docelowy istnieje.
- Dla stron indeksowalnych ustaw poprawny `rel="canonical"` wskazujący preferowany, dostępny URL. Bazę adresu bierz z konfiguracji witryny (zmienna środowiska lub ustawienie), a przy jej braku z bieżącego hosta, nie z wpisanej na sztywno domeny. Parametry śledzące nie zmieniają canonical. Strony paginacji powyżej pierwszej mają własny canonical. Nie kanonikalizuj wszystkich stron na `/`. Dla 404 nie publikuj canonical; `noindex` może być dodatkowym sygnałem.
- Strona błędu: adresy zablokowane regułami serwera (pliki wewnętrzne, katalogi ukryte) i nieistniejące mają kończyć się własną stroną błędu witryny z prawdziwym statusem, bez przekierowania (np. `ErrorDocument 403` i `ErrorDocument 404` kierujące do front controllera, który renderuje stronę 404). Zablokowany plik może dawać ten sam wynik co brak pliku, aby nie zdradzać jego istnienia. Strona błędu ma `noindex`, nie ma canonical, renderuje się także przy brakach danych i prowadzi dalej (strona główna, kontakt, główne sekcje). Szczegóły wyglądu: `ui-ux-quality`.
- Hosting może mieć warstwę przed `.htaccess` (serwer pośredniczący, panel, obsługa certyfikatów), która przechwytuje wybrane ścieżki (często `/.well-known/`) i zwraca własną stronę lub przekierowanie. Ustal to na produkcji kilkoma adresami, zanim zmienisz reguły, i opisz ograniczenie w dokumentacji; regułami w `.htaccess` tej warstwy nie obejdziesz.
- Sprawdź wpływ zmian na linkowanie wewnętrzne, sitemap, `robots.txt`, paginację i parametry. W serwisach wielojęzycznych zachowaj politykę URL i zapewnij zgodność `lang`, `hreflang` (łącznie z linkami zwrotnymi) oraz canonical dla każdego języka.

## 3. Indeksacja

- Rozróżnij globalny przełącznik gotowości serwisu (np. ustawienie wymuszające `noindex,follow` przed akceptacją właściciela) od indywidualnych flag stron. Włączenie indeksacji to decyzja właściciela; zapisz ją w dokumentacji.
- Panel administracyjny: `noindex,nofollow` i blokada w `robots.txt`. `robots.txt` blokuje panel oraz katalogi wewnętrzne, nie całą witrynę; dostęp robotów na serwerze testowym właściciel kontroluje sam (np. Basic Auth).
- `sitemap.xml` zawiera wyłącznie publiczne, indeksowalne adresy kanoniczne: bez stron `noindex`, rekordów-sekcji bez własnego URL, dzieci ukrytych rodziców i aliasów.
- Nie licz odwiedzin ani nie aktualizuj rekordów na podstawie żądań kończących się 404.

## 4. Metadane, dane strukturalne i granice bezpieczeństwa

- Wykorzystaj istniejący generator SEO/metadanych. Jeśli go nie ma, dodaj **najmniejszy współdzielony moduł** odpowiedni dla stosu; nie twórz osobnego systemu obok już istniejącego.
- JSON-LD generuj **z tych samych danych co widok**, przy renderowaniu: `Organization`/`WebSite` na głównej, `Service` na stronach usług, `Article` na poradnikach, `FAQPage` wyłącznie z pytań widocznych w treści, `BreadcrumbList` zgodne z okruszkami, `CollectionPage`/`ItemList` dla list, `ImageObject` dla galerii, `ContactPage` dla kontaktu. Usunięcie treści usuwa odpowiadające jej dane.
- Typ lokalnej firmy (np. `LocalBusiness` lub węższy podtyp) tylko po potwierdzeniu adresu; bez niego `Organization`. Nie wymyślaj adresu, godzin, numerów, ocen, autorów ani dat. Dane firmy bierz z pól CMS: `name` z nazwy firmy (przy jej braku z nazwy marki), adres podzielony na `streetAddress`, `addressLocality` i kod pocztowy, gdy jest; wyłącznie publiczny e-mail kontaktowy, nigdy techniczny adres nadawcy formularza ani prywatny odbiorca. Uzupełnienie lub usunięcie danych w panelu zmienia JSON-LD bez zmian w kodzie. Daty artykułów: publikacja z daty utworzenia, `dateModified` z rzeczywistej edycji (nie z odwiedzin), ze strefą czasową.
- Serializuj JSON bezpiecznie (escaping uniemożliwiający zamknięcie `</script>`), waliduj parserem i w wyrenderowanej stronie. Poprawne dane nie gwarantują wyników rozszerzonych; FAQ w wynikach Google jest ograniczone do wybranych typów witryn.
- Open Graph i ikony: `og:url` zgodny z canonical, `og:image`, `og:locale`, `og:site_name`, dla artykułów czasy publikacji i modyfikacji; komplet favicon (np. `favicon.ico`, SVG, `apple-touch-icon`) na stronie i w panelu.
- Linki zewnętrzne do źródeł oznaczaj zgodnie z polityką projektu (np. `rel="nofollow"`); sanitizer CMS musi zachowywać bezpieczne tokeny `rel` i nie nadpisywać ich przy `target="_blank"`.
- Manifesty dla agentów i robotów (np. `ai-catalog.json` lub ARD), gdy wymaga ich audyt: statyczny plik zgodny z aktualną specyfikacją, sprawdzony oficjalnym schematem, bez reklamowania nieistniejących API lub agentów (pusta lista jest poprawna), typ `application/json`, wyjątek w blokadach serwera tylko dla dokładnych ścieżek, linki wykrywania w `<head>`. Ponadto:
  - Specyfikacje i audyty zmieniają się między wersjami Lighthouse (PageSpeed bywa o wersję lub dwie za najnowszym wydaniem). Wymagane i dozwolone pola ustal ze schematu w kodzie audytu tej wersji, której używa PageSpeed, oraz najnowszej. Jeśli schematy się różnią, przygotuj jeden dokument zgodny z oboma (tylko pola dozwolone w obu, komplet pól wymaganych w którymkolwiek) i podawaj go pod wszystkimi ścieżkami.
  - Komunikat w rodzaju „Malformed JSON … Unexpected token '<'” oznacza, że pod adresem manifestu serwer oddał HTML (blokada `.json`, strona 404 lub przekierowanie hostingu), a nie błąd w treści JSON.
  - Gdy hosting przechwytuje `/.well-known/`, udostępnij ten sam dokument także pod adresem poza tym katalogiem (np. w katalogu głównym) i na niego wskaż linki wykrywania w `<head>` dla obu nazw relacji. Wariant w `/.well-known/` zostaw dla serwerów, na których działa.
  - Odpowiedź: `200`, `application/json; charset=utf-8`, krótki cache, `Access-Control-Allow-Origin: *`, `X-Robots-Tag: noindex`. Nie dopisuj do `robots.txt` niestandardowych dyrektyw dla manifestów; audyt `robots.txt` oznacza je jako błędy.
- Waliduj parametry trasy **przed** użyciem w zapytaniu; stosuj parametryzowane zapytania i kontrolę typów. Nie ujawniaj ostrzeżeń, wyjątków, ścieżek serwera ani sekretów w odpowiedzi HTTP.
- Nie zmieniaj znaczenia flag publikacji, dostępu, języka ani zachowania istniejących przekierowań bez dowodów i wyraźnego zakresu zadania.

## 5. Weryfikacja proporcjonalna do zmiany

- Porównaj **przed/po** na minimum: działającej stronie, błędnym URL-u i jednym wariancie przekierowania; dodaj szczególne przypadki zmienionego routingu (zasoby statyczne, wpisy, kategorie, ID, języki, query string, ukośnik).
- Przy zmianach globalnych wykonaj audyt wszystkich adresów z sitemap: status 200, jeden prawidłowy canonical, unikalny `title` i H1, zgodność danych strukturalnych z widoczną treścią; dla aliasów jeden skok 301 z parametrami; dla losowych adresów prawdziwe 404 bez canonical.
- Sprawdź kody HTTP żądaniami GET (nie tylko HEAD), adresy `Location`, liczbę skoków, `robots`, JSON-LD oraz brak błędów w logach. Porównaj HTML, by wykryć niezamierzone zmiany wyglądu i treści.
- Reguły serwera testuj na serwerze zbliżonym do produkcji (np. kontener Apache z rzeczywistym `.htaccess` i **wyłącznie sztucznymi plikami**, bez montowania sekretów i kodu bez interpretera). Lokalny router developerski nie zastępuje tego testu. Raportuj różnice Apache/LiteSpeed/Nginx/CDN.
- Testy bezpieczeństwa z nietypowymi parametrami wykonuj **wyłącznie lokalnie albo w autoryzowanym środowisku testowym**.
- Dane strukturalne sprawdzaj parserem JSON i odpowiednim walidatorem (np. Rich Results Test / Schema Markup Validator), gdy dostępny; nie deklaruj walidacji, której nie wykonano.
- Manifesty dla robotów sprawdzaj audytem Lighthouse w wersji z raportu PageSpeed i najnowszej (lokalnie, na serwerze z rzeczywistym `.htaccess`), a po wdrożeniu żądaniem GET na produkcji każdej ścieżki: status `200` bez przekierowania, typ JSON, treść zaczynająca się od `{`. Wynik na produkcji zależy też od warstw hostingu, więc raportuj go osobno.
- Stronę błędu sprawdź dla adresu nieistniejącego, pliku zablokowanego (np. `.json`, `.md`, katalog ukryty) i ścieżki katalogu wewnętrznego: status, brak przekierowania, własny wygląd, brak canonical.

## 6. Zakończenie

- Zgodnie z `AGENTS.md` uaktualnij CHANGELOG i **tylko właściwą dokumentację SEO/routingu**. Przy wdrożeniu przez FTP wymień pliki do wgrania i zaznacz, czy zmiana wymaga SQL.
- Podaj krótko: co było błędne, co i gdzie poprawiono, dowód przed/po dla istotnych URL-i, wyniki testów oraz ograniczenia i kroki po wdrożeniu (np. Search Console, PageSpeed na docelowej domenie). Nie obiecuj pozycji w wyszukiwarce.

Źródła referencyjne do sprawdzania w razie wątpliwości (nie czytaj rutynowo przy każdej zmianie):
- https://developers.google.com/search/docs/crawling-indexing/troubleshoot-crawling-errors
- https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- https://developers.google.com/search/docs/specialty/international/localized-versions
- https://developers.google.com/search/docs/appearance/structured-data/local-business
- https://developers.google.com/search/docs/essentials/spam-policies
