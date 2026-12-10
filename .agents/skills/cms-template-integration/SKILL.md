---
name: cms-template-integration
description: "Integracja statycznego HTML z CMS wyłącznie przy obecności szablon/, wzorzec/ i wzorzec/structure.md. Zachowaj źródła bez zmian, uwzględnij opcjonalne stopka/ oraz projektową specyfikację in-spac.md, jeśli istnieje. Obejmuje widoki, menu, panel admina, porządki bazy, pakiet wdrożeniowy i weryfikację. Nie stosuj do zwykłych poprawek ani projektów bez tej struktury."
---

# Integracja szablonu HTML z CMS

**Cel:** utworzyć działający projekt CMS **bezpośrednio w katalogu nadrzędnym**, obok `szablon/`, `wzorzec/` i ewentualnie `stopka/`, z wyglądem szablonu i logiką wzorca. `szablon/` i `wzorzec/` są **zawsze tylko do odczytu**; `stopka/` pozostaje nietknięta do zakończenia integracji i weryfikacji.

Skill opisuje proces, nie wygląd. Każdy projekt ma inną strukturę wizualną: kolory, siatkę, typy sekcji i komponenty zawsze wyprowadzaj z bieżącego `szablon/`, nigdy z poprzedniego wdrożenia.

Powiązane skille (wczytuj, gdy dany etap występuje): `cms-db-migration` (każda zmiana bazy i pakiet SQL), `source-content-migration` (treści z istniejącej witryny lub PDF), `seo-content-writing` (nowe teksty), `contact-form-delivery` (formularze i poczta), `site-images` (grafiki), `ui-ux-quality` i `ui-layout-regression-guard` (wygląd i regresje), `technical-seo` (routing, canonical, schema).

## 0. Warunek uruchomienia: wykonaj przed jakąkolwiek zmianą

1. Ustal katalog roboczy projektu `ROOT` (nie zgaduj na podstawie pojedynczej nazwy). W `ROOT` muszą istnieć naraz: `szablon/`, `wzorzec/`, `wzorzec/structure.md`.
2. Sprawdź, czy `szablon/` zawiera rzeczywisty statyczny projekt HTML z zasobami oraz czy `wzorzec/` zawiera kod CMS. Weryfikuj istnienie plików, nie tylko nazwy katalogów (pliki-zaślepki typu `tutaj-wrzucic-*.txt` nie spełniają warunku). Sprawdź też `ROOT/stopka/`: jeżeli istnieje, traktuj go jako dodatkowy wzorzec dolnej części stopki wraz z jej logo i zasobami. Jego brak nie aktywuje skilla samodzielnie ani nie uprawnia do wymyślenia zawartości lub adresu weo.pl.
3. Jeżeli którykolwiek warunek jest niespełniony: **nie stosuj tego skilla i nie kopiuj ani nie zmieniaj plików**. Wskaż brakujący warunek. Nie twórz katalogów wejściowych, żeby sztucznie spełnić warunek. Jeśli w `ROOT` istnieje `materialy-bez-cms/`, obowiązuje skill `php-site-without-cms`; gdy jednocześnie jest kompletny `wzorzec/`, zapytaj raz, który tryb wybrać.
4. **Specyfikacja indywidualna**: dopiero po spełnieniu warunków wczytaj `ROOT/in-spac.md`, jeśli istnieje. Jeśli go nie ma, a ten skill jest zainstalowany **lokalnie w tym projekcie** jako `ROOT/.agents/skills/cms-template-integration/`, sprawdź lokalny `in-spac.md` obok `SKILL.md`. Wybierz tylko pierwsze dostępne źródło z rzeczywistymi ustaleniami projektu. Plik zawierający wyłącznie pusty wzór nie dodaje wymagań. Plik `in-spac.md` w globalnej instalacji skilla to **wzór**, nie konfiguracja wszystkich projektów. Brak specyfikacji nie blokuje integracji; nie dopowiadaj brakujących wymagań.
5. Bez wyjątków: **nigdy nie zapisuj, nie przenoś, nie usuwaj i nie formatuj** niczego w `szablon/` i `wzorzec/`, także `structure.md`. `stopka/` również nie zmieniaj podczas prac; wyjątek dotyczący ewentualnego usunięcia całego `stopka/` po odbiorze opisano w sekcji 5. Porządki wykonuj w kopii CMS w `ROOT`. Nie uruchamiaj narzędzi budowania, które zapiszą cache lub artefakty do źródeł. Bazę z `wzorzec/` (np. `baza-danych.sql`) traktuj wyłącznie jako wejście, nigdy jako cel zapisu.
6. Przed pierwszą zmianą zapisz sumy kontrolne wszystkich plików `szablon/`, `wzorzec/` i `stopka/` (np. `docs/source-integrity.json` ze ścieżką i SHA-256). Na końcu porównaj je ponownie; to jest dowód nienaruszenia źródeł.
7. **Pytanie startowe:** po sprawdzeniu warunków i odczytaniu `in-spac.md`, a przed pierwszą zmianą, ustal odpowiedź na pytanie startowe z `AGENTS.md` (strona do importu treści, 1a metadane, 1b nowe zdjęcia na podstawie galerii). Zadaj je raz, tylko gdy odpowiedzi nie ma w zadaniu, w `in-spac.md` ani w `docs/integracja.md`, i zapisz ją w sekcji „Ustalenia startowe” w `docs/integracja.md`. Dalej:
   - brak strony źródłowej: treści pochodzą z `szablon/` (jako układ, nie fakty), dokumentów właściciela i `seo-content-writing`;
   - jest strona: po integracji wykonaj import według `source-content-migration` (zakres metadanych według 1a), a zdjęcia galerii według `site-images` (1b).

## 1. Rozpoznanie: minimalny potrzebny kontekst

- Pobierz wszystkie gałęzie i sprawdź, czy integracja nie została już rozpoczęta. Kolejny etap rozwijaj na istniejącym wyniku w `ROOT`, zachowując nowszy wygląd, dane i późniejsze edycje.
- Przeczytaj `wzorzec/structure.md`: potraktuj go jako mapę architektury, tras, tabel i relacji DB. **Potwierdź założenia w faktycznym kodzie i schemacie.** Wzorzec bywa wynikiem wcześniejszego wdrożenia, a `structure.md` może opisywać starszą wersję (inne klasy, nazwy tabel, silnik widoków). Wtedy źródłem prawdy jest kod; rzeczywistą mapę zapisz w `docs/integracja.md`, a rozbieżność w `docs/TECHNICAL_DEBT.md`, bez modyfikowania `structure.md`.
- Jeżeli znaleziono projektowy `in-spac.md`, odczytaj z niego jedynie skonkretyzowane wymagania: identyfikację projektu, zakres, źródła treści, treści i branding, zachowanie menu i stopki, zasoby, ograniczenia i kryteria odbioru. Pomijaj puste pola oraz przykłady. Zachowaj ten plik bez zmian, chyba że zadanie jawnie wymaga jego aktualizacji.
- Ustal technologię CMS, punkt wejścia, routing, źródło menu, widoki/szablony, dostęp do danych, panel administracyjny, mechanizm migracji i konwencje `utils/`. Nie przeglądaj wszystkich plików bez potrzeby.
- Przejrzyj **wszystkie** pliki HTML w `szablon/` (nie tylko `index.html`) oraz CSS/JS: typografię, kolory, odstępy, układ, breakpointy, komponenty, interakcje, ikony oraz mapę użytych obrazów/fontów/bibliotek. Oddziel makietowe treści od danych, które powinny pochodzić z CMS. Teksty i dane firmy z makiety nie są potwierdzonym faktem.
- Jeśli jest `stopka/`, odczytaj jego HTML, style, logo i dokładny adres odnośnika do weo.pl.
- Sporządź mapę odwzorowania: `sekcja/komponent szablonu → cel sekcji → widok/komponent CMS → tabela/pole → formularz panelu → źródło treści`. Uwzględnij zachowanie istniejących funkcji, tras, SEO i panelu admina. Sekcja bez wiarygodnych danych (np. opinie, liczby realizacji) zostaje pominięta lub wypełniona faktycznym materiałem, nigdy fikcją.

## 2. Budowa projektu w ROOT

- Kolejność decyzji: wyraźne polecenie użytkownika i obowiązkowa ochrona danych/źródeł > zweryfikowane wymagania projektowe z `in-spac.md` > faktyczna architektura CMS w kodzie (opisana w `structure.md`) > wygląd `szablon/` oraz `stopka/` > domyślne zalecenia skilla. Gdy specyfikacja przeczy działającemu kodowi, zweryfikuj przyczynę; nie zgaduj i nie łam zabezpieczeń.
- Bazą implementacji jest **kopia potrzebnych plików CMS z `wzorzec/` do `ROOT`**, z zachowaniem struktury wymaganej przez CMS. `szablon/` dostarcza wyglądu i zasobów, nie zastępuje logiki CMS.
- **Nie twórz docelowego projektu w podkatalogu** (`ROOT/nowy/`, `ROOT/output/` itp.). Wynik to pliki i katalogi projektu bezpośrednio w `ROOT`, obok katalogów źródłowych.
- Przed kopiowaniem sprawdź, czy w `ROOT` są już pliki użytkownika lub wcześniejsza implementacja; nie nadpisuj ich w ciemno. Zachowaj istniejące repozytorium `.git`, `AGENTS.md`, `.agents/`, konfigurację lokalną i zmiany użytkownika; rozstrzygaj kolizje na podstawie różnic. Nie kopiuj z CMS cudzych sekretów (`env.php`, hasła, `pass.htpasswd`) ani plików wyłącznie tymczasowych (`templates_c`, cache); nie usuwaj zależności wymaganych do uruchomienia.
- Kod witryny oddziel od wspólnego rdzenia CMS: np. klasa projektu rozszerzająca istniejącą klasę strony (adapter) oraz osobny katalog widoków projektu (`templates/<projekt>/`). Nie przepisuj rdzenia, gdy wystarczy adapter. Nie przenoś nazw poprzedniego klienta do nowych klas, tabel, kluczy ustawień ani tekstów; jeśli wzorzec ich używa, zachowaj zgodność i ewentualną zmianę nazw wykonaj osobną, bezpieczną migracją.
- Zamień **publiczny frontend** na widoki zgodne z silnikiem CMS (np. PHP, Smarty `.tpl`, Twig, Blade, komponenty frameworka), używając istniejącego układu nagłówek/menu/treść/stopka. Wspólne elementy (nagłówek, stopka, okruszki, baner podstron, blok FAQ, karta kontaktu, CTA) wydziel jako części wielokrotnego użytku, z parametrami zamiast kopii. Unikaj duplikatów layoutów, CSS i JavaScript.
- Odwzoruj projekt możliwie wiernie: czcionki, szerokości, wyrównania, odstępy, grafiki, RWD, stany interakcji i działanie elementów. Nie podmieniaj dobrego projektu na prowizoryczny interfejs. Nie dodawaj sekcji ani dekoracji, których szablon nie przewiduje, bez uzasadnienia.
- Wszystko, co widoczne i zmienne, ma być edytowalne w CMS: teksty sekcji, krótkie opisy kart, zdjęcia i ALT, CTA, dane kontaktowe, SEO. Jeśli model CMS nie ma potrzebnego pola, rozszerz go minimalnie (addytywna migracja) i dodaj pole w panelu, zamiast wpisywać treść w widoku. Sekcje strony głównej wiąż ze stabilnym identyfikatorem rekordu, nie ze slugiem, żeby edycja adresu nie odłączała treści. Rekordy pełniące rolę sekcji nie są publicznymi podstronami: bez własnego URL i bez wpisu w sitemap.
- Każde pole opcjonalne (dane kontaktowe, firma i adres, mapa, zdjęcie sekcji, lead) ma dopracowany wygląd **zarówno puste, jak i wypełnione**, w każdej kombinacji, według `ui-ux-quality` (sekcja „Dane z CMS”). To, że pole jest dziś puste w bazie, nie zwalnia z ostylowania stanu po jego uzupełnieniu. Przełączniki funkcji w panelu (np. formularz włączony/wyłączony) muszą dawać kompletny układ bez pustych kolumn.
- Flagi publikacji i widoczności respektuj wszędzie, także w sekcjach strony głównej, FAQ, listach i sitemap. Ukryty rodzic ukrywa dzieci i nie przenosi ich na wyższy poziom menu.

## 3. Menu, dane i panel administracyjny

- **Menu musi działać z CMS**: pozycje, linki, hierarchia, widoczność, kolejność i stan aktywny pochodzą z istniejącego mechanizmu CMS (kod/DB/API), nie z na stałe wpisanych linków makiety. Dla menu mobilnego zachowaj te same dane i poprawne zachowanie otwierania, rozwijania, klawiatury, fokusowania i przewijania długiej listy.
- Przestrzegaj istniejącego routingu i adresów stron. Podłącz do CMS także inne widoczne elementy dynamiczne (treści, aktualności, poradniki, galerie, formularze, stopka), jeśli należą do wdrażanego widoku. Nie wyłączaj istniejących funkcji, walidacji, uwierzytelniania, ochrony formularzy ani SEO.
- Jeśli brak potwierdzonego źródła danych, nie wymyślaj nazw tabel, rekordów ani danych firmy; oznacz brak w raporcie i zastosuj bezpieczne rozwiązanie zgodne z projektem (puste pole, ukryty blok).
- **Panel administracyjny:** dostosuj wygląd wszystkich istniejących ekranów (logowanie, odzyskiwanie hasła, listy, formularze, media, menu, ustawienia, komunikaty, puste stany) do palety i typografii szablonu, zwykle jednym wspólnym arkuszem panelu. Nie zmieniaj identyfikatorów, nazw pól, endpointów, uprawnień, CSRF ani logiki zapisu dla samego wyglądu. Sprawdź użyteczność przy realnej skali danych (np. setki podstron: grupy, wyszukiwanie, stronicowanie). Przy polach ustawień dodaj krótkie opisy: co jest publiczne, a co techniczne, jaki format jest oczekiwany i jak pole wpływa na stronę; walidacja odrzuca typowe pomyłki.
- Dla typowych struktur korzystaj z istniejących relacji CMS: np. lista poradników jako rodzic, a artykuły jako jego dzieci; strona oferty jako rodzic usług. Dodaj w panelu skróty, które ustawiają właściwego rodzica, zamiast osobnego magazynu treści.
- Porządki w bazie docelowej (usunięcie treści poprzedniego klienta, nieużywanych mediów i demonstracyjnych rekordów) wykonuj wyłącznie według `cms-db-migration`: odcisk stanu wejściowego, prywatna kopia, transakcja, znacznik wersji i odpowiednik SQL dla phpMyAdmin.

## 4. Pakiet wdrożeniowy

- Docelowy hosting często nie ma SSH. Przygotuj według `cms-db-migration`: pełny eksport bazy do świeżej instalacji (`.sql` i zgodny `.sql.gz`) oraz osobne pliki aktualizacji dla istniejącej instalacji.
- Konfiguracja: `env.example.php` (lub odpowiednik) bez sekretów, prywatny `env.php` ignorowany przez Git i blokowany przez HTTP, opcjonalny adres kanoniczny witryny jako ustawienie, a nie stała w kodzie.
- `.htaccess` (lub konfiguracja serwera) blokuje katalogi źródłowe (`szablon/`, `wzorzec/`, `stopka/`), klasy, widoki, skrypty, migracje, testy, dokumentację, eksporty SQL/gzip, JSON z danymi, pliki `.md`, konfigurację i katalogi ukryte; przepuszcza istniejące pliki publiczne przed front controllerem. Panel i katalog uploadów mają własne zabezpieczenia (brak wykonywania skryptów w uploadach).
- Dla pracy lokalnej przygotuj router developerski (np. `scripts/dev-router.php` dla `php -S`) odtwarzający te same granice dostępu co `.htaccess`. Nie zastępuje on testu rzeczywistej konfiguracji serwera.
- Adresy zablokowane i nieistniejące kończą się własną stroną błędu witryny, a nie stroną hostingu ani przekierowaniem (`technical-seo`, punkt „Strona błędu”). Ewentualne manifesty dla robotów dostają wyjątki dla dokładnych ścieżek przed regułami blokującymi.
- Linie dodane do głównego `.htaccess` przez hosting lub właściciela (np. wybór wersji PHP) zachowaj; w aktualizacjach podawaj zmiany tego pliku jako linie do dopisania, a nie plik do nadpisania.
- Opisz instalację w `docs/instalacja-ftp.md`: import bazy przez phpMyAdmin do nowej pustej bazy, pliki do wgrania i pominięcia (`szablon/`, `wzorzec/`, `stopka/`, `.git/`, `.agents/`, `.local/`, `docs/`, `tests/`, narzędzia), konfiguracja `env.php`, katalogi wymagające zapisu, wymagane wersje PHP i rozszerzenia, pierwsze logowanie, kontrola po instalacji.

## 5. Dolna stopka z katalogu `stopka/` (gdy występuje)

Te reguły obowiązują w każdym trybie: przy integracji z CMS i przy stronie bez CMS z `materialy-bez-cms/` (zob. `php-site-without-cms`, sekcja o stopce).

- `ROOT/stopka/` jest **dodatkowym źródłem wyglądu dolnej części footera** (np. HTML/CSS/logo), a nie kolejnym projektem docelowym. Zintegruj dolny fragment z istniejącym layoutem/komponentem stopki CMS; unikaj dublowania `<footer>`, skryptów i stylów. Jeżeli katalogu nie ma, użyj zwykłej stopki CMS i zgłoś brak źródłowego wzoru; nie twórz arbitralnie odnośnika do agencji.
- **Strona główna:** odnośnik z logo lub podpisu wykonawcy prowadzi **dokładnie do adresu w domenie `weo.pl` podanego w oryginalnym `stopka/`**; nie zamieniaj go automatycznie na inny. Zachowaj także jego ścieżkę i atrybuty (np. `title`). Jeśli URL jest niejasny, nie zgaduj; wskaż brak danych.
- **Wszystkie podstrony, w tym 404:** usuń ze stopki **klikalny odnośnik do `weo.pl`**, także jeżeli otacza logo lub podpis. Logo i tekst mogą pozostać jako nieklikalne elementy. Warunek strony głównej ustal z routingu/CMS, a nie z kruchego porównywania fragmentu URL. Nie usuwaj niezwiązanych odnośników stopki.
- **Logo:** zawsze skopiuj plik logo **wykorzystywany przez `stopka/`** do właściwego katalogu zasobów (np. `utils/images/`), nawet gdy logo jest nieklikalne. Wszystkie widoki ładują ten sam plik; nie zastępuj go tekstem ani prowizorycznym SVG.
- **Styl:** dostosuj kolorystykę, kontrast, typografię, odstępy i responsywność dolnej stopki do `szablon/`. Zachowaj strukturę i charakter stopki z `stopka/`, ale nie przenoś obcych kolorów ani globalnych reguł CSS mogących nadpisać resztę strony (style ogranicz do klasy komponentu).
- **Copyright:** bieżący rok generuj dynamicznie po stronie serwera (np. PHP `date('Y')`, Smarty `{$smarty.now|date_format:"%Y"}` lub natywny mechanizm silnika). Sprawdź wynik w wyrenderowanym HTML.
- **Górna część stopki:** możesz ją dodać lub rozbudować (nawigacja, kontakt, CTA) tylko gdy poprawia kompletność widoku; elementy zależne od danych podłącz do CMS. Nie wymyślaj danych kontaktowych.
- **Po ukończeniu:** katalog `stopka/` **można usunąć** wyłącznie po skopiowaniu zasobów, weryfikacji strony głównej i podstron, upewnieniu się, że kod nie odwołuje się do `stopka/`, i sprawdzeniu, czy nie zawiera dodatkowych plików użytkownika. W razie wątpliwości pozostaw go jako źródło (zablokowane w `.htaccess`) i poinformuj o tym. Nie usuwaj `szablon/` ani `wzorzec/`.

## 6. Grafiki, fonty, biblioteki i sprzątanie

- Skopiuj **używane** zasoby z `szablon/` do właściwych katalogów wyniku. Respektuj konwencję CMS (np. `utils/images/`, `utils/fonts/`, `utils/css/`, `utils/js/`, `utils/vendor/`); nie narzucaj tych nazw, jeśli CMS używa innych. Zaktualizuj wszystkie ścieżki. Przy zmianie CSS/JS podbij wersję zasobu w adresie (np. `?v=`), jeśli projekt tak cache'uje.
- Brakujące lub słabe obrazy przygotuj według `site-images`. Nie rysuj ręcznie złożonych ikon, logotypów ani ilustracji jako SVG/CSS; użyj istniejących zasobów lub licencjonowanej biblioteki ikon. Fonty tylko z licencją pozwalającą na self-hosting (np. OFL), z plikiem licencji obok.
- Nowe biblioteki umieszczaj zgodnie ze standardem projektu (np. `utils/vendor/`, Composer, npm); nie twórz drugiego systemu zależności. Preferuj istniejące rozwiązania i bezpłatne licencje komercyjne.
- W **wynikowej kopii CMS** usuń grafikę demonstracyjną, nieużywane style, skrypty, biblioteki i pliki `*.tpl` **dopiero po sprawdzeniu odwołań** w widokach, kodzie, konfiguracji, bazie, routingu, `include`/`extends` i dynamicznym ładowaniu. Nie usuwaj pliku tylko dlatego, że nie występuje w prostym wyszukiwaniu tekstowym, ani szablonów panelu admina bez dowodu. Kod oznaczony w `structure.md` jako martwy, ale wymagany przez właściciela do zachowania, zostaw. Nigdy nie sprzątaj `wzorzec/` ani `szablon/`.

## 7. Weryfikacja i zakończenie

- Sprawdź uruchomienie CMS oraz kluczowe ścieżki: strona główna, podstrony i menu (także mobilne), formularze, treści dynamiczne, prawdziwe 404, panel admina z rzeczywistym logowaniem na bazie testowej (zapis widoczny na stronie publicznej, upload, publikacja, CSRF). Nie uruchamiaj destrukcyjnych migracji ani testów zapisu na produkcji.
- Sprawdź komponenty zasilane danymi z CMS w stanie pustym i pełnym (na bazie testowej uzupełnij wszystkie pola opcjonalne, a potem je wyczyść), z oboma położeniami przełączników panelu.
- Dla wdrożonego `stopka/` zweryfikuj na stronie głównej dokładny URL weo.pl, na co najmniej dwóch podstronach i na 404 brak klikalnego linku, wyświetlanie logo, spójność kolorystyczną i dynamiczny rok.
- Porównaj renderowany wygląd z `szablon/` (np. statyczny szablon serwowany tylko do odczytu na osobnym porcie) na telefonie i desktopie. Wykonaj bramkę `ui-layout-regression-guard`: szerokości, brak poziomego przewijania, obrazy bez 404, konsola bez błędów, klawiatura, działanie bez JavaScript.
- Sprawdź SEO według `technical-seo`: statusy 200/301/404, canonical, sitemap tylko z indeksowalnymi stronami, dane strukturalne zgodne z widoczną treścią.
- Zmierz wydajność według `web-performance` (Lighthouse mobile i desktop na serwerze z kompresją, kilka typów stron) i podaj wyniki jako laboratoryjne.
- Zweryfikuj usunięte pliki i zasoby (każde usunięcie ma potwierdzenie braku zależności). Porównaj sumy z `docs/source-integrity.json`: `szablon/`, `wzorzec/` i `stopka/` muszą być **bez zmian**.
- Dokumentacja wyniku w `ROOT/docs/` (lub lokalizacji przyjętej przez projekt):
  - `integracja.md`: tabela `element szablonu → widok/mechanizm → dane i miejsce edycji w panelu`, routing i bezpieczeństwo, baza i migracje, lokalne uruchomienie, lista testów z tym, co sprawdzają, oraz czego nie testowano.
  - `instalacja-ftp.md`: instalacja i aktualizacja bez SSH.
  - `CHANGELOG.md`, `TECHNICAL_DEBT.md` (braki danych, ograniczenia hostingu, rozbieżności `structure.md`), opcjonalnie `UI_LAYOUT_QUALITY.md` z ustaleniami układu.
  - `structure.md` wykorzystuj jako źródło, ale **nie modyfikuj go**.
- Jeśli zastosowano `in-spac.md`, sprawdź spełnienie **konkretnych** kryteriów odbioru i zaznacz niespełnione warunki. Nie kopiuj specyfikacji do publicznych zasobów ani nie publikuj w niej sekretów.
- Raportuj krótko: jakie widoki i mechanizmy podłączono, skąd CMS pobiera menu, jak włączono `stopka/`, jakie migracje i pakiety SQL przygotowano, które zasoby uporządkowano/usunięto, jakie obrazy wygenerowano, wyniki testów oraz brakujące dane/ograniczenia. Nie deklaruj udanej integracji, jeśli dynamiczne menu lub backend nie działają.

**Priorytet:** integralność katalogów źródłowych `szablon/` i `wzorzec/` oraz danych > działający CMS > prawdziwość danych firmy > zgodność stopki i oryginalnego adresu weo.pl > wierność wzorcowi graficznemu > edytowalność w CMS > reużycie i prostota > eliminacja zbędnych plików.
