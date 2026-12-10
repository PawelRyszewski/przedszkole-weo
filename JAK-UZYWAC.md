# Szablon uniwersalny: jak przygotować nowy projekt

Ten katalog to punkt startowy dla kolejnych wdrożeń: „statyczny HTML + CMS” albo strony bez CMS (czysty HTML renderowany przez PHP) z katalogu `materialy-bez-cms/`. Zawiera zasady pracy agentów i skille zebrane z wcześniejszych projektów. Nie zawiera danych żadnego klienta.

## Zawartość

| Ścieżka | Rola |
| --- | --- |
| `AGENTS.md` | Stałe zasady pracy i mapa skilli (czyta Codex i inni agenci) |
| `CLAUDE.md` | Dołącza `AGENTS.md` dla Claude Code |
| `.agents/skills/cms-template-integration/` | Integracja `szablon/` z CMS z `wzorzec/`, wraz z wzorem specyfikacji `in-spac.md` |
| `.agents/skills/php-site-without-cms/` | Strona bez CMS z materiałów w `materialy-bez-cms/`: analiza, import treści, PHP bez frameworka, struktura katalogów |
| `.agents/skills/cms-db-migration/` | Bezpieczne migracje bazy, pliki SQL dla phpMyAdmin, pełny pakiet bazy |
| `.agents/skills/source-content-migration/` | Przeniesienie treści i adresów ze starej witryny lub PDF |
| `.agents/skills/seo-content-writing/` | Pisanie treści usług, poradników i FAQ |
| `.agents/skills/contact-form-delivery/` | Formularze, CAPTCHA, poczta na hostingu |
| `.agents/skills/site-images/` | Zdjęcia, ilustracje, warianty responsywne, manifest pochodzenia |
| `.agents/skills/ui-ux-quality/` | Jakość interfejsu, dostępność, ruch i dopracowanie, wyszukiwarka, strona błędu |
| `.agents/skills/ui-layout-regression-guard/` | Bramka regresji układu (szerokości, stany, przepełnienia) |
| `.agents/skills/technical-seo/` | 404 i strona błędu, przekierowania, canonical, indeksacja, sitemap, dane strukturalne, manifesty dla robotów |
| `.agents/skills/web-performance/` | PageSpeed i Core Web Vitals: pomiar, CSS krytyczny, fonty, kadry obrazów, cache, raport przed/po |
| `szablon/` | Miejsce na statyczny projekt HTML (wszystkie strony, CSS, JS, obrazy) |
| `wzorzec/` | Miejsce na kod CMS, eksport bazy i `structure.md` |
| `stopka/` | Opcjonalny wzór dolnej stopki z logo wykonawcy |

## Kroki dla nowego projektu

1. Skopiuj zawartość tego katalogu (łącznie z ukrytym `.agents/`) do katalogu głównego nowego repozytorium.
2. Wgraj projekt HTML do `szablon/` i usuń plik-zaślepkę z instrukcją.
3. Wgraj kod CMS do `wzorzec/` wraz z eksportem bazy i usuń plik-zaślepkę. **`wzorzec/structure.md` musi opisywać dokładnie ten kod.** Jeśli jako wzorca używasz wyniku wcześniejszego wdrożenia (nowszej wersji CMS), podmień także `structure.md` na opis tej wersji; nieaktualny opis wydłuża rozpoznanie i agent musi go korygować w dokumentacji wyniku.
4. Sprawdź `stopka/`: dokładny adres odnośnika do weo.pl i plik logo. Jeśli stopka nie jest potrzebna, usuń katalog przed startem.
5. Skopiuj `.agents/skills/cms-template-integration/in-spac.md` do katalogu głównego jako `in-spac.md` i wypełnij tylko pola, które są ustalone (źródła treści, potwierdzone dane firmy, menu, polityka adresów, hosting). Puste pola nie są poleceniami.
   Na początku prac agent zada raz **pytanie startowe**: czy jest strona, z której importować treść, a jeśli tak, to czy (1a) importować metadane i czy (1b) wygenerować na świeżo zdjęcia na podstawie istniejącej galerii. Możesz odpowiedzieć z góry w sekcji „Pytanie startowe” w `in-spac.md`; wtedy agent nie pyta. Odpowiedź jest zapisywana w `docs/integracja.md` i kolejne sesje z niej korzystają.
6. Zleć agentowi integrację. Kolejne etapy (treści, migracja starej witryny, formularze, grafiki) zlecaj osobno; agent dobierze skille według tabeli w `AGENTS.md`. Każdy ukończony punkt agent zamyka osobnym commitem z opisem powodu, weryfikacji i wniosku (`AGENTS.md`, sekcja „Commity i wnioski”).
7. Po każdym eksporcie bazy z hostingu commituj go do repozytorium, aby kolejne migracje bazowały na aktualnych danych.

## Strona bez CMS

1. Skopiuj zawartość tego katalogu do nowego repozytorium, ale **nie wgrywaj** niczego do `wzorzec/` (usuń ten katalog razem z zaślepką).
2. Utwórz w katalogu głównym `materialy-bez-cms/` i wgraj tam wszystko, co masz: projekt graficzny lub HTML, teksty (DOCX, PDF, TXT), zrzut bazy starej strony, zdjęcia, logo, fonty. Agent traktuje ten katalog jako nietykalne źródło.
3. Opcjonalnie: `szablon/` z gotowym projektem HTML (dodatkowe źródło wyglądu) i wypełniony `in-spac.md` (pola o CMS są pomijane).
4. Sprawdź `stopka/` tak samo jak w trybie CMS: dokładny adres odnośnika do weo.pl i plik logo. Agent zbuduje z niego dolną stopkę według tych samych reguł (link do weo.pl tylko na stronie głównej, na podstronach i 404 logo bez linku, oryginalny plik logo, rok generowany automatycznie, kolorystyka dopasowana do strony). Jeśli stopka nie jest potrzebna, usuń katalog przed startem.
5. Zleć budowę strony. Agent zada pytanie startowe, przeanalizuje materiały, zaimportuje treści z plików lub bazy i zbuduje stronę według skilla `php-site-without-cms`, z tymi samymi zasadami UI/UX, SEO, stopki i bezpieczeństwa co w trybie CMS.
6. Na hostingu ustaw katalog domeny na `public/`, jeśli panel na to pozwala; instrukcję wdrożenia agent zapisze w `docs/instalacja-ftp.md`.

## Co warto podać agentowi od razu

Te informacje oszczędzają poprawek po wdrożeniu (w obu trybach; miejsce na nie jest w `in-spac.md`, sekcja 11):

- Ustawienia hostingu w głównym `.htaccess`, które dodał panel lub Ty (np. linia wybierająca wersję PHP). Agent nie nadpisze wtedy tego pliku, tylko poda linie do dopisania.
- Czy hosting przechwytuje adresy `/.well-known/` lub zablokowane pliki własną stroną albo przekierowaniem (jeśli nie wiesz, agent sprawdzi to na produkcji).
- Oczekiwany ruch na stronie: tempo slidera i przejść, czy chcesz animacje wejścia sekcji, czy podpisywać ilustracje jako poglądowe. Agent zapisze decyzje w dokumentacji i nie będzie ich zmieniać bez polecenia.
- Wynik PageSpeed na produkcji (zrzut lub link do raportu) przy zgłaszaniu błędów audytu; wersja Lighthouse z raportu ma znaczenie.

## Wgrywanie poprawek przez FTP

- Każda zmiana ma w `docs/instalacja-ftp.md` pełną listę plików i kolejność wgrywania (najpierw nowe zasoby i obrazy, potem kod, na końcu pliki treści). Pliki usunięte skasuj na serwerze dopiero po wgraniu całości.
- Gdy wgrywasz kilka poprawek naraz, użyj listy zbiorczej, jeśli agent ją przygotował, zamiast łączyć listy ręcznie.

## Utrzymanie szablonu

- Wnioski z kolejnych wdrożeń dopisuj do właściwego skilla jako zasady ogólne, bez nazw klientów, kolorów, adresów i danych projektu.
- Nie dodawaj tu wypełnionych specyfikacji ani dokumentacji konkretnych wdrożeń.

### Skąd brać wnioski

Źródłem jest historia commitów zakończonego (lub trwającego) projektu. Agent zamyka każdy zrealizowany punkt osobnym commitem z powodem, zmianami, weryfikacją, wdrożeniem i linią `Wniosek:` (`AGENTS.md`, sekcja „Commity i wnioski”). Uzupełniająco: `docs/CHANGELOG.md`, `docs/TECHNICAL_DEBT.md` i ustalenia w `docs/integracja.md`.

Procedura aktualizacji szablonu:

1. Pobierz wszystkie gałęzie projektu (`git fetch --all`) i zbierz wnioski poleceniem z `AGENTS.md`.
2. Przejrzyj osobno commity korekt (zmiany cofnięte lub poprawione po uwagach właściciela) i ręczne commity właściciela. Pokazują, czego szablon nie przewidział.
3. Każdy wniosek uogólnij: usuń nazwy, dane i kolory projektu, zostaw zasadę i jej powód. Dopisz go do właściwego skilla lub `AGENTS.md`, bez powielania istniejących reguł; regułę błędną popraw zamiast dopisywać obok sprzeczną.
4. Zmianę szablonu też zamknij commitem według tego samego wzoru, z wymienieniem projektów lub commitów, z których pochodzą wnioski (skróty commitów, bez danych klienta w treści skilli).

### Praca z repozytorium, która ułatwia późniejsze wnioski

- Pull requesty scalaj zwykłym scaleniem (merge commit), a nie przez „squash”: spłaszczenie łączy opisy wszystkich punktów w jeden i utrudnia ich późniejsze wyodrębnienie.
- Własne ręczne commity (np. świeży eksport bazy, poprawka CSS, nowe materiały) opisuj choćby jednym zdaniem: co i dlaczego, zamiast samego `update`. Agent nie musi wtedy zgadywać celu zmiany, a wniosek z Twojej poprawki trafia do szablonu.
