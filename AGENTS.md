# Codex - stałe zasady pracy

Cel: poprawny, bezpieczny, modułowy i łatwy w utrzymaniu kod przy minimalnej niezbędnej złożoności oraz oszczędnym wykorzystaniu kontekstu. Zasady obowiązują każdego agenta pracującego w tym repozytorium (Codex, Claude i inne).

## Kontekst i zakres

- Najpierw ustal, czego dotyczy zadanie. Szukaj celowo (`rg`, nazwy symboli, powiązane pliki); nie skanuj całego repozytorium ani nie czytaj całej dokumentacji domyślnie.
- Czytaj tylko potrzebne fragmenty kodu, odpowiednie `AGENTS.md`, instrukcje projektu i dokumenty z `docs/`. Poszerzaj analizę, gdy dowody są niewystarczające. Nie powtarzaj bez potrzeby tych samych odczytów i poleceń.
- Na początku pracy pobierz wszystkie zdalne gałęzie i sprawdź najnowsze commity, także te od użytkownika (np. opisane jako `update`). Mogą zawierać świeży eksport bazy z hostingu, ręczne korekty CSS lub nowe materiały. Pracuj na najnowszym stanie, nie cofaj ręcznych poprawek użytkownika i nie nadpisuj nowszych danych starszym eksportem.
- Zmieniaj tylko obszar wskazany w zadaniu. Gdy skrypt lub generator obsługuje więcej plików niż zlecono (np. wszystkie zdjęcia witryny, a zadanie dotyczy jednej sekcji), ogranicz go do zakresu zadania i sprawdź w `git status`, że nic poza nim się nie zmieniło. Zmiany poza zakresem zaproponuj w raporcie, nie wdrażaj.
- Zgłoszenie właściciela o zachowaniu produkcji (przekierowania, strony błędów, blokady adresów, komunikaty audytów) traktuj jako objaw do potwierdzenia. Sprawdź je odczytem kilku różnych adresów produkcji (bez zapisu i bez prób ataku) i ustal, która warstwa odpowiada (serwer pośredniczący hostingu, `.htaccess`, aplikacja), zanim uogólnisz wniosek w raporcie lub poprawce.
- Wykorzystuj znane już ustalenia; przy dużych, wieloetapowych pracach zapisuj zwięzły stan, decyzje i następne kroki w istniejącym dokumencie projektu (np. `docs/integracja.md` lub plan migracji z listą etapów), zamiast utrzymywać długą historię w rozmowie. Ukończony punkt oznacz w planie w tym samym commicie, który go zamyka (sekcja „Commity i wnioski”).
- Pytaj wyłącznie wtedy, gdy brakująca informacja istotnie wpływa na poprawność lub bezpieczeństwo, a nie da się jej ustalić samodzielnie. Wyjątkiem jest jednorazowe pytanie startowe opisane niżej. Dyspozycja właściciela przekazana w zadaniu ma pierwszeństwo przed wcześniejszymi decyzjami w dokumentacji; zapisz, która decyzja została zastąpiona.

## Pytanie startowe (raz na projekt)

Na samym początku prac nad projektem (integracja CMS, budowa strony bez CMS z `materialy-bez-cms/` albo pierwsze zadanie dotyczące treści), **przed pierwszą zmianą w plikach**, zadaj użytkownikowi jedno pytanie. Wszystkie podpunkty zadaj w jednej wiadomości:

> 1. Czy jest strona, z której mam zaimportować treść? Jeśli tak, podaj jej adres.
>    - 1a. Czy importować także metadane (`title`, meta description, słowa kluczowe, H1, Open Graph, znane daty)?
>    - 1b. Czy wygenerować na świeżo nowe zdjęcia na podstawie istniejącej galerii (te same tematy, bez znaków wodnych), zamiast używać oryginalnych plików?

- **Nie pytaj**, jeśli odpowiedź już istnieje: w treści zadania, w `in-spac.md` (sekcja „Pytanie startowe”) albo w `docs/integracja.md` (sekcja „Ustalenia startowe”). Odpowiedź „nie” też jest odpowiedzią.
- Gdy odpowiedź na pkt 1 brzmi „nie”, pomiń 1a i 1b.
- Odpowiedź zapisz z datą w `docs/integracja.md`, w sekcji „Ustalenia startowe” (utwórz ją, jeśli jej brak; w projekcie bez CMS ten sam plik pełni rolę dziennika ustaleń). Kolejne sesje czytają ją stamtąd i nie pytają ponownie. Zmiana decyzji wymaga wyraźnego polecenia użytkownika i aktualizacji tego zapisu.
- Skutki odpowiedzi opisują `source-content-migration` (pkt 1 i 1a) oraz `site-images` (pkt 1b). Bez odpowiedzi nie importuj treści ani nie generuj zdjęć galerii; prace niezależne od odpowiedzi możesz w tym czasie rozpoznawać bez zmian w plikach.

## Implementacja

- Wprowadzaj najmniejszą spójną zmianę realizującą cel. Respektuj architekturę, styl, API i zachowanie istniejącego projektu; nie wykonuj niepowiązanych refaktoryzacji ani redesignu.
- Preferuj istniejące funkcje, komponenty, narzędzia i biblioteki. Nie duplikuj logiki, nie twórz zbędnych wrapperów ani abstrakcji „na przyszłość”.
- Projektuj sensowne granice modułów, małe odpowiedzialności i czytelne kontrakty. Ograniczaj sprzężenie i zależności cykliczne, ale nie mnoż warstw, plików czy interfejsów bez korzyści. W CMS wielokrotnego użytku trzymaj wspólny rdzeń pod nazwami ogólnymi, a kod konkretnej witryny w osobnej klasie lub katalogu widoków projektu; nie wprowadzaj nazw poprzedniego klienta do nowych tabel, klas ani tekstów.
- Nowe zależności możesz instalować bez pytania, jeśli są rzeczywiście potrzebne, utrzymywane, bezpłatne w użyciu komercyjnym, zgodne licencyjnie i niewymagające płatnych usług dla używanej funkcji. Sprawdź licencję, bezpieczeństwo i wpływ na rozmiar; aktualizuj lockfile. W projektach bez procesu budowania nie wprowadzaj go bez potrzeby.
- Stosuj istniejące i18n/l10n: oddziel teksty od logiki, obsługuj pluralizację i braki tłumaczeń, używaj standardowych formatterów dat, stref czasowych, liczb i walut. Nie zmieniaj polityki URL/cookies/języka bez potrzeby; przy zmianach wielojęzycznego SEO sprawdź `lang`, `hreflang` i canonical.
- Obsługuj błędy na właściwej granicy: nie ukrywaj wyjątków pustym `catch`, oddzielaj komunikaty użytkownika od diagnostyki. Korzystaj z istniejącego loggera i odpowiednich poziomów logowania; logi strukturalne/identyfikatory korelacji dodawaj tylko, gdy rzeczywiście pomogą. Nie ujawniaj sekretów ani zbędnych danych osobowych.
- Treści i ustawienia, które właściciel ma zmieniać (teksty, zdjęcia, ALT, menu, dane kontaktowe, SEO), umieszczaj w CMS (w projekcie bez CMS: w plikach treści, np. `content/`), a nie na sztywno w widokach. Stałe w kodzie zostawiaj tylko dla etykiet interfejsu.

## Fakty i dane firmy

- Nie wymyślaj danych firmy ani dowodów zaufania: telefonu, e-maila, adresu, cen, opinii, ocen, liczby realizacji, stażu, gwarancji, certyfikatów, godzin pracy, oddziałów, czasu dojazdu ani dat publikacji. Teksty i dane z makiety nie są potwierdzonym faktem.
- Brakujące dane zostaw puste i edytowalne w CMS. Brak zapisz w raporcie i w `docs/TECHNICAL_DEBT.md`.
- **Puste pole w panelu (lub w pliku treści) nie zwalnia ze stylizacji.** Każdy element zasilany danymi z CMS lub plików treści ma wyglądać spójnie bez danych, z częścią danych i po ich pełnym uzupełnieniu przez właściciela. Brak danych nie może zostawiać dużych pustych miejsc, a ta sama informacja nie może pojawiać się dwa razy w jednym widoku. Szczegóły: `ui-ux-quality`, sekcja „Dane z CMS”.
- Dane podane wprost przez właściciela w zadaniu (np. nazwa firmy, telefon, e-mail, adres) są potwierdzone. Wprowadź je do CMS migracją i do pełnego pakietu bazy (`cms-db-migration`), a w projekcie bez CMS do pliku z danymi firmy, nie na sztywno w widokach.
- Ilustracji generowanych lub poglądowych nie przedstawiaj jako zdjęć realizacji firmy.

## Skille

Każdy skill jest w `.agents/skills/<nazwa>/SKILL.md`. Wczytuj go dopiero, gdy zadanie pasuje do opisu; nie wczytuj wszystkich na zapas.

| Skill | Kiedy używać |
| --- | --- |
| `cms-template-integration` | Przeniesienie statycznego HTML do CMS, **tylko** gdy w jednym katalogu istnieją `szablon/`, `wzorzec/` i `wzorzec/structure.md`. Oba katalogi źródłowe są nietykalne; wynik powstaje obok nich w katalogu głównym. |
| `php-site-without-cms` | **Gdy w katalogu głównym istnieje `materialy-bez-cms/`**: analiza materiałów, import treści (z plików lub zrzutu bazy) i budowa strony bez CMS: czysty HTML renderowany przez PHP, logiczny podział katalogów (zasoby publiczne, kod, szablony, treści, konfiguracja), te same zasady UI/UX, SEO i bezpieczeństwa oraz **ta sama stopka z katalogu `stopka/`** (reguły jak w trybie CMS: link weo.pl tylko na głównej). Katalog materiałów jest nietykalny. Jeśli istnieje też `wzorzec/`, zapytaj raz, który tryb obowiązuje. |
| `cms-db-migration` | Każda zmiana danych lub schematu bazy CMS: import, porządki, nowe rekordy, pakiet SQL dla FTP/phpMyAdmin, aktualizacja istniejącej instalacji. |
| `source-content-migration` | Przeniesienie treści z istniejącej witryny, PDF lub innego dokumentu właściciela, z zachowaniem adresów, metadanych i wierności tekstu. |
| `seo-content-writing` | Pisanie lub rozbudowa treści stron usług, lokalizacji, poradników i FAQ. |
| `contact-form-delivery` | Formularze kontaktowe i zgłoszeniowe, CAPTCHA, wysyłka poczty na hostingu i jej diagnostyka. |
| `site-images` | Dobór, generowanie, optymalizacja i podmiana grafik oraz galerii. |
| `ui-ux-quality` | Zmiany UI, UX, CSS, dostępności, responsywności lub grafiki. Nie przy zadaniach wyłącznie backendowych. |
| `ui-layout-regression-guard` | Dodatkowo przy każdej zmianie układu, formularza, tabeli, kart, paska akcji, nagłówka, widoku mobilnego lub przewijania. Jeśli istnieje `docs/UI_LAYOUT_QUALITY.md`, uwzględnij jego wymagania. |
| `technical-seo` | 404, routing URL, przekierowania, canonical, indeksacja, sitemap, `robots`, `hreflang`, JSON-LD, manifesty dla robotów. Szczegóły stosu czytaj dopiero po rozpoznaniu architektury. |
| `web-performance` | Wynik PageSpeed/Lighthouse, Core Web Vitals (LCP, CLS, TBT), krytyczny CSS, fonty, wagi i kadry obrazów, cache, ruch bez kosztu wydajności, regresje po zmianie treści lub zdjęć. |

- Przy integracji CMS uporządkuj również **docelową bazę danych**: porównaj istniejące podstrony z nową strukturą, menu, treściami i odwołaniami. Usuń tylko rekordy jednoznacznie zbędne (np. treści poprzedniego klienta), po sprawdzeniu ich zależności (media, menu, relacje, aliasy, statystyki, SEO), wykonaniu kopii zapasowej oraz przygotowaniu bezpiecznej, weryfikowalnej migracji według `cms-db-migration`. Uwzględnij przekierowania 301 dla usuwanych adresów z rzeczywistymi zamiennikami; nie przekierowuj wszystkich 404 na stronę główną. Nie usuwaj stron tylko dlatego, że są ukryte lub nieopublikowane. **Nigdy nie czyść bazy wzorcowej**; operacje na produkcji wymagają odrębnego, wyraźnego zlecenia i zabezpieczeń.

## Styl pisania

- **Zakaz długich myślników:** w nowo tworzonych tekstach, komunikatach UI, dokumentacji, komentarzach i raportach nie używaj znaków `—` (pauza) ani `–` (półpauza). Zastępuj je łącznikiem `-`, dwukropkiem, przecinkiem lub osobnym zdaniem. Nie zmieniaj cytatów, danych wejściowych (np. treści przenoszonej dosłownie ze źródła), składni kodu ani istniejących treści niezwiązanych z zadaniem.
- Teksty dla użytkowników pisz naturalnym językiem odbiorcy, konkretnie i bez marketingowych ogólników. Szczegóły w `seo-content-writing`.

## Bezpieczeństwo i kontrola zmian

- Traktuj dane wejściowe, uprawnienia, sekrety i zależności jako granice zaufania; sprawdzaj adekwatne ryzyka (np. XSS, CSRF, SQL injection), stosuj zabezpieczenia stosu technologicznego, nie własną kryptografię.
- Sekrety (dane bazy, SMTP, klucze) trzymaj wyłącznie w ignorowanych plikach konfiguracyjnych (np. `env.php`) lub zmiennych środowiska. Do repozytorium trafia tylko przykład bez wartości (np. `env.example.php`). Nie podawaj haseł w raportach, logach, testach ani rozmowie.
- Pliki wewnętrzne (klasy, widoki, skrypty, migracje, testy, dokumentacja, eksporty SQL, JSON z danymi, katalogi źródłowe i ukryte) mają być niedostępne przez HTTP. Wyjątki dla plików publicznych (np. `sitemap.xml`, manifest dla robotów) dodawaj jako dokładne ścieżki.
- Chroń pracę użytkownika: nie usuwaj niezwiązanych zmian, nie stosuj destrukcyjnych poleceń Git ani nie wykonuj nieodwracalnych migracji bez weryfikacji ryzyka i możliwości odzyskania danych. Przy nieakceptowalnym ryzyku zatrzymaj operację i opisz przeszkodę.
- Commity twórz według sekcji „Commity i wnioski”. Nie wykonuj `push`, wdrożeń ani destrukcyjnych działań zewnętrznych bez wyraźnego polecenia; zgoda na push do gałęzi roboczej (w zadaniu lub w ustawieniach sesji) jest takim poleceniem tylko dla tej gałęzi.

## Weryfikacja i dokumentacja

- Po zmianie uruchom najpierw najwęższą sensowną weryfikację (test powiązanej funkcji, lint, typowanie). Poszerz do testów integracyjnych/E2E lub pełnego zestawu, gdy uzasadniają to zasięg i ryzyko. Nie powtarzaj kosztownych testów bez nowej przyczyny.
- Testy zapisujące dane uruchamiaj wyłącznie na osobnej, lokalnej lub tymczasowej bazie; po teście przywróć ustawienia i usuń własne rekordy. Nie wysyłaj e-maili na zewnętrzne skrzynki w testach (używaj lokalnego przechwytywania poczty) i nie testuj zapisu ani ataków na produkcji.
- Testy nie powinny zależeć od ścieżek jednego środowiska: adres serwera, nazwę bazy i ścieżkę przeglądarki przekazuj zmiennymi środowiska z rozsądnymi wartościami domyślnymi.
- Zmiany wydajności oceniaj na podstawie pomiarów, gdy są dostępne (np. czas operacji, zapytania DB, rozmiar zasobów, Core Web Vitals). Nie wprowadzaj mikrooptymalizacji kosztem czytelności. Wyniki laboratoryjne opisuj jako laboratoryjne.
- Dla istotnych ścieżek sprawdź zachowanie użytkownika, przypadki błędów i możliwe regresje. Nigdy nie deklaruj uruchomienia testu ani audytu, którego nie wykonałeś (np. Safari, Firefox, rzeczywisty hosting, doręczenie poczty, Search Console).
- Przy zmianie responsywnego UI testuj co najmniej reprezentatywny telefon i desktop, a przy zmianach wspólnych layoutów dodatkowe szerokości i stany. Szczegółową macierz kontroli określa `ui-layout-regression-guard`. Żadnej poprawki CSS nie uznawaj za ukończoną, jeśli nie sprawdzono, czy nie stworzyła przepełnienia, pionowo łamanych etykiet, kolizji elementów lub niedostępnych akcji.
- **Dokumentuj każdą faktyczną zmianę w projekcie** (kod, style, konfiguracja, zależności, testy, migracje), również drobną: dopisz konkretny wpis do istniejącego `CHANGELOG.md`, a gdy go brak, do `docs/CHANGELOG.md`. Drobne poprawki z jednego zadania grupuj w jeden rzeczowy wpis; nie twórz wpisów za same analizy.
- Aktualizuj tylko dokumentację techniczną, którą zmiana unieważnia lub rozszerza (zwykle `docs/`); nie twórz duplikatów. Język dokumentacji dopasuj do istniejącego projektu. Czytaj końcówkę changeloga, jeśli do dopisania wpisu nie jest potrzebna całość.
- Gdy wdrożenie odbywa się przez FTP, każda zmiana ma w `docs/instalacja-ftp.md` (lub odpowiedniku) **pełną** listę plików do wgrania (widoki, CSS, JS, klasy, panel) oraz ewentualny plik SQL do phpMyAdmin. Zaznacz wprost, gdy zmiana nie wymaga SQL ani zmian konfiguracji. Częściowe wgranie (np. nowy CSS ze starym widokiem) to realne ryzyko: nowe warianty stylów przypinaj do nowych klas, aby taka mieszanka nie rozbijała strony.
- Listę plików poprawki twórz z `git diff --name-status` względem ostatniej wdrożonej wersji, a nie z pamięci, i sprawdź ją, nakładając poprawkę na kopię poprzedniej wersji (wynik ma być identyczny z bieżącym kodem). Podaj kolejność wgrywania: najpierw nowe pliki, do których inne się odwołują (obrazy, fonty, zasoby), potem kod, na końcu pliki treści i konfiguracji; pliki usunięte kasuj dopiero po wgraniu całości.
- Plików, które właściciel zmienia ręcznie na serwerze (np. główny `.htaccess` z linią wyboru wersji PHP dodaną przez hosting), nie umieszczaj w paczce do nadpisania. Podaj dokładne linie do dopisania lub zmiany i miejsce w pliku, a w repozytorium zachowaj wersję bez ustawień właściwych tylko dla jednego serwera.
- Istotny dług techniczny w zmienianym obszarze odnotuj w istniejącym rejestrze lub `docs/TECHNICAL_DEBT.md` (miejsce, skutek, priorytet, zalecenie, status). Nie duplikuj zgłoszeń; po naprawie zaktualizuj status. Nie rozszerzaj zadania o poboczne refaktoryzacje.
- Na końcu sprawdź `git diff` i krótko podaj: wynik, przeprowadzone testy, zaktualizowane dokumenty, commity (skrót i tytuł) oraz realne ryzyka/blokery. Zwięzłe rekomendacje oddziel od wykonanych prac.

## Commity i wnioski

Historia commitów jest dziennikiem projektu i głównym materiałem do ulepszania tego szablonu (`AGENTS.md`, skille, `JAK-UZYWAC.md`). Ma pozwolić po czasie, bez dostępu do rozmowy, odtworzyć, co zrobiono, dlaczego, jak to sprawdzono i czego się nauczono.

- **Jeden zrealizowany punkt, jeden commit.** Punktem jest każde polecenie lub poprawka zgłoszona przez właściciela, etap planu prac, naprawa błędu lub regresji. Commit powstaje zaraz po weryfikacji punktu, zanim zaczniesz następny. Nie łącz kilku punktów w jednym commicie i nie zostawiaj ukończonej pracy bez commita. Duży punkt możesz podzielić na kilka commitów, jeśli każdy zostawia działający stan.
- W tym samym commicie co zmiana: testy, wpis w `CHANGELOG.md`, lista plików do wgrania przez FTP, dokumentacja, której punkt dotyczy, i oznaczenie punktu w planie prac.
- Opis commita piszesz według wzoru poniżej. Treść w języku zgodnym z historią repozytorium (przy jej braku w języku dokumentacji), ale nazwy pól (`Powód:`, `Zmiany:`, `Weryfikacja:`, `Wdrożenie:`, `Wniosek:`) zawsze bez zmian, aby dało się je wyszukać we wszystkich projektach:

```text
Krótki tytuł: co zmieniono (do ok. 70 znaków)

Powód: polecenie, uwaga lub zgłoszenie właściciela (streszczenie, przy
ocenach wyglądu krótki cytat) albo wykryty błąd i jego objaw.
Zmiany: najważniejsze decyzje i pliki; odrzucone warianty i dlaczego.
Weryfikacja: testy i pomiary z wynikami; czego nie sprawdzono.
Wdrożenie: lista plików FTP, plik SQL albo "bez wdrożenia".

Wniosek: ogólna zasada na kolejne projekty albo "brak".
```

- Linia `Wniosek:` stoi w ostatnim akapicie opisu, razem z ewentualnymi innymi stopkami (np. `Co-Authored-By:`), aby `git log` mógł ją wyodrębnić. Wpisuj ją zawsze; „brak” oznacza, że punkt przemyślano i nie przyniósł nowej zasady.
- Wniosek formułuj bez nazw klientów, danych firmy, adresów, kolorów i sekretów, tak aby dało się go przenieść do skilla. Najcenniejsze są: poprawki po uwagach właściciela (co odrzucił i dlaczego), błędne diagnozy i ich korekta, zachowanie hostingu, różnice wersji narzędzi audytu, testy, które wyłapały realny błąd, oraz reguły szablonu, które okazały się błędne lub niepełne (napisz wtedy, którą regułę i jak zmienić).
- Korekta po uwadze właściciela to nowy commit, który wskazuje poprawiany commit (skrót) i to, co cofa. Nie przepisuj historii już wypchniętej (`commit --amend`, `rebase`, `push --force`).
- W opisach commitów nie umieszczaj haseł, kluczy, danych dostępowych ani danych osobowych.
- Gdy właściciel zezwolił na push do gałęzi roboczej, wypychaj każdy commit od razu po jego utworzeniu: środowiska w chmurze są tymczasowe i niewypchnięta praca przepada.
- Zebranie wniosków przed aktualizacją szablonu (po pobraniu wszystkich gałęzi):

```bash
git log --all --date=short --grep="^Wniosek:" --format="%h %ad %s%n  %(trailers:key=Wniosek,valueonly,separator=%x2C )"
```

  Przejrzyj też commity bez tej linii (np. ręczne poprawki właściciela) przez `git show --stat <skrót>`. Sposób przeniesienia wniosków do szablonu opisuje `JAK-UZYWAC.md`, sekcja „Utrzymanie szablonu”.

## Priorytety

Bezpieczeństwo i poprawność > wymagania zadania > prawdziwość danych > zgodność z projektem > prostota i utrzymywalna modułowość > wydajność. Oszczędzaj tokeny poprzez selektywny kontekst, nie poprzez pomijanie ważnej weryfikacji.
