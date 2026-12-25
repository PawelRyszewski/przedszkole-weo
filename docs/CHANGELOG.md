# Zmiany

## 2026-12-23

- Logowanie do panelu ogranicza powtarzane próby. Po 5 błędach dla jednego loginu albo 20 z jednego adresu trzeba odczekać od 30 sekund do 15 minut. Zmiana lub reset hasła kończy pozostałe sesje konta, a usunięcie konta od razu odbiera dostęp. Link do zmiany hasła jest w bazie zapisany tylko jako skrót, a prośby o niego mają osobny limit. Nieznany login i błędne hasło dają odpowiedź w podobnym czasie. Dodano tabelę `login_attempts`, plik `20261223-proby-logowania.sql` i test `tests/admin-login.cjs`.
- Aktualizacja bazy unieważnia linki do zmiany hasła wysłane przed wdrożeniem, więc nowy link można zamówić bez czekania.
- Edytor kart „Ważnych informacji” ma przycisk „Wstaw datę”, kalendarz z podglądem oraz zmianę i usuwanie daty po kliknięciu kartki. Edytor, podgląd szablonu i strona główna korzystają ze wspólnego stylu. Zapis zachowuje wygląd także przy edycji dawnej karty fotografa. Rozszerzono testy edytora i zapisu.
- „Ustawienia” mają pole „Godziny otwarcia”. Kontakt i stopka pokazują te same dni, godziny i wyjątki z ikoną zegara. Puste pole ukrywa oba bloki. Dodano testy zapisu, zachowania wierszy, obsługi błędów i usuwania godzin.
- „Ustawienia” mają dwa niezależne przełączniki maskowania e-maili i telefonów. Rozszerzono ochronę o telefony w Kontakcie, stopce i treściach oraz o krótkie teksty strony głównej. Domyślnie ukryty jest tylko e-mail. Poprawiono odstępy na małych ekranach i dodano testy wszystkich kombinacji przełączników.
- Nowa zakładka „Ustawienia” nad „Kontami” skupia nazwę placówki, adres, telefony, e-mail, numer rachunku i link do mapy. Zapis strony głównej pomija te pola. Stopka, Kontakt i rozpoznane kopie danych w treści korzystają z nowych wartości. Dodano test zapisu, kontroli danych i czyszczenia pól.
- Stopka, Kontakt, treść podstron i karty ważnych informacji maskują adresy e-mail. PHP odwraca znaki, CSS odwraca je wizualnie i rozmywa, a skrypt po interakcji przywraca tekst do kopiowania oraz link pocztowy. Publiczny opis meta pomija adresy. Dodano test obsługi myszą, klawiaturą i dotykiem.

## 2026-12-22

- W „Podstronach” dodano sortowanie po dacie i nazwie w obu kierunkach oraz daty przy tytułach. Wybrana kolejność zostaje przy filtrowaniu, zmianie liczby wyników, stronicowaniu i powrocie z edytora. Dopasowano pola do wąskich ekranów i rozszerzono testy listy.
- Profile pracowników przeniesiono w panelu wyłącznie do „Kadry”. „Podstrony” pomijają je na liście, w wyszukiwaniu, licznikach i wyborze strony nadrzędnej. Stare odnośniki do edycji profilu otwierają „Kadrę”. Dodano testy rozdzielenia sekcji i ochrony przed usunięciem profilu z „Podstron”.
- W „Kadrze” można przeciągać pracowników za uchwyt lub zmieniać ich kolejność strzałkami. Panel zapisuje kolejność automatycznie. Strona publiczna pomija ukryte profile, które po publikacji wracają na swoje miejsce.
- Nad „Podstronami” dodano zakładkę „Kadra”. Pozwala zarządzać profilami pracowników, ich zdjęciami i widocznością oraz zmieniać zdjęcie główne i wprowadzenie nad listą. Usuwanie profilu wymaga potwierdzenia, zdjęcia pozostają w Mediach. Zabezpieczono stronę zbiorczą przed usunięciem. Długie nazwiska zawijają się w ścieżce nawigacji profilu.
- Karty w „Ważnych informacjach” mają opcjonalne daty „Widoczna od” i „Widoczna do”. Strona główna uwzględnia je w czasie polskim, a ręczne ukrycie nadal ma pierwszeństwo. Pola dodaje aktualizacja `20261222-terminy-waznych-informacji.sql` albo pełny pakiet nowej instalacji.
- Karty w „Ważnych informacjach” można przeciągać lub przesuwać strzałkami. Kolejność zapisuje się po przesunięciu i obejmuje także paski informacyjne oraz karty ukryte.
- Aktualizacja `20261222-dni-otwarte.sql` dodaje kartę „Dni Otwarte” w „Ważnych informacjach” przed kartą „Fotograf w przedszkolu”. Kartę można edytować i ukryć w panelu. Oba pełne pakiety bazy zawierają nową kartę.

## 2026-12-16

- Menu „Na tej stronie” na podstronie „O przedszkolu” zawiera skrót do przycisków „Procedury dla rodziców”, gdy dostępny jest co najmniej jeden dokument.
- Rozkłady dnia można porządkować przez przeciąganie lub strzałkami. Zapisana kolejność wyznacza kolejność ich przycisków na stronie głównej.
- Dwie procedury dla rodziców są dostępne pod blokiem RODO na stronie „O przedszkolu”. Edycja nazw i załączników jest w panelu tej podstrony.
- Panel pozwala dodawać, edytować, ukrywać i usuwać dodatkowe rozkłady dnia. Każdy opublikowany rozkład ma przycisk na stronie głównej i własne okno z tabelą lub dokumentem.
- Zdjęcie w treści „O przedszkolu” można podmienić, opisać lub usunąć w edytorze podstrony.
- Zdjęcia w nagłówkach podstron mają wspólny układ i proporcje 16:10 jak w Galerii. Zapis samego zdjęcia lub ikony zachowuje formatowanie treści.
- Kafelki ofert mają domyślne ikony tematyczne. W edytorze można wybrać inną ikonę niezależnie od zdjęcia podstrony.
- Przy edycji podstrony można wyczyścić pole zdjęcia przyciskiem „Usuń wybór”.
- W albumach można usunąć pojedyncze zdjęcie z siatki lub listy. Plik jest nadal dostępny w Mediach.

## 2026-12-15

- „Plan zajęć” i „Rozkład dnia” otwierają się na stronie głównej w oknach takich jak jadłospis. Tabelę można pobrać w PDF lub wydrukować. W trybie dokumentu okno pokazuje odnośniki do pliku.

- Nagłówek Orkiestry pokazuje zdjęcie wybrane w panelu również wtedy, gdy jest ono częścią galerii na tej samej stronie. „Usuń wybór” przywraca domyślną ilustrację po zapisie.

- Nagłówek „Filmy” ma teraz taki sam rozmiar zdjęcia jak „Galeria”. Zamiast klocków domyślnie pokazuje drewnianą kamerę i klaps filmowy.

- Na liście podstron można usuwać pojedyncze lub zaznaczone pozycje. Ekran potwierdzenia pokazuje tytuły i adresy. Panel sprawdza zaznaczenie jeszcze raz przed zapisem i zachowuje zdjęcia oraz niezaznaczone podstrony podrzędne.
- Lista podstron pozwala wybrać 25, 50, 100 lub wszystkie wyniki. Panel zapamiętuje wybór niezależnie od Mediów i Galerii.
- W zakładce „Plan zajęć” można edytować opis nad tabelą lub dokumentem. Obie zakładki, „Plan zajęć” i „Podstrony”, korzystają z tej samej treści i ostrzegają o konflikcie edycji.
- W „Ramowym rozkładzie dnia” można zmienić lub ukryć podpis grup na stronie, w PDF i na wydruku tabeli.
- Po porównaniu z DOCX uzupełniono rok szkolny 2026/2027 i nazwę wydawnictwa WSiP w opisie planu. Panel obsługuje pojedynczy rok i rok szkolny. Migracja `20261215-plan-zajec.sql` pomija opisy zmienione w CMS. Sprawdzono ponowny import i oba pakiety pełnej instalacji.
- Odnośniki do PDF w procedurach, planach, treściach i eksporcie korzystają z `target="_blank"`. Podgląd otwiera się w nowej karcie, a przycisk pobierania zapisuje plik.
- W panelu można zmieniać nazwy czterech przycisków dla rodziców. Domyślna nazwa rozkładu to „Rozkład dnia 5 i 6-latków”.
- Wyrównano odstęp między skrótami i materiałami dla rodziców do odstępu między kafelkami.
- Dodano pod skrótami strony głównej obie procedury, Plan zajęć 2026 i Rozkład dnia 5- i 6-latków. W panelu można wymienić dokumenty, ukryć przyciski i opublikować plany w formie dokumentu lub edytowalnej tabeli z wydrukiem i PDF.
- Nagłówek i stopka używają nazwy placówki z ustawień CMS. Nazwa w danych startowych to „Przedszkole Publiczne Kubuś Puchatek”.

## 2026-12-14

- Na ekranach szerszych niż 2000 px ilustracja misia w nagłówku strony głównej jest większa o około 12%.
- Na ekranach szerszych niż 2000 px publiczny obszar roboczy ma do 1920 px, a typografia i odstępy rosną wraz z szerokością okna.
- Wyrównano kafelek jadłospisu i odstępy w rzędzie skrótów. Bezpośrednio pod skrótami są „Ważne informacje”. Blok o przedszkolu i aktualności zajmują pełną szerokość kontenera poniżej.
- Dodano przełącznik widoczności owoców w jadłospisie. Ukrycie kolumny zachowuje wpisy i obowiązuje także w PDF oraz na wydruku.
- W panelu Jadłospis dodano przyciski pobierania PDF i drukowania zapisanej tabeli posiłków. Dokument obejmuje okres, widoczne posiłki i informację o alergenach.
- Formularz logowania do panelu przyjmuje zwykły login zapisany w bazie oraz adres e-mail.

## 2026-12-11

- Uporządkowano podstronę Orkiestra Kubusia Puchatka: śródtytuły „I zaczęło się”, „Własnoręcznie tworzymy instrumenty muzyczne”, „W Urzędzie Miasta” i „Nasze koncerty”, zdjęcia w siatce z opisami alternatywnymi i powiększeniem, filmy obok siebie. Usunięto powtórzony w treści tytuł strony i podtytuł. Zmiana treści jest w `database/aktualizacje/20261211-orkiestra.sql` oraz w pełnym pakiecie SQL i GZIP. Grupa zdjęć lub filmów w treści dowolnej podstrony (`<div>` ze zdjęciami albo ramkami YouTube) układa się teraz w siatkę bez dodatkowych klas, a puste ramki filmów mają tło.
- Kadra pedagogiczna, Kronika i Orkiestra Kubusia Puchatka mają w nagłówku ilustracje poglądowe w stylu pozostałych sekcji (stół nauczycieli, album z pracami dzieci, kącik z instrumentami), w rozmiarach 1200 i 640 px WebP. Zdjęcie główne ustawione w CMS nadal ma pierwszeństwo, chyba że to samo zdjęcie jest już w treści.
- Strony publiczne: daty wpisów mają polski zapis („16 listopada 2026” zamiast „2026-11-16”), listy wpisów i albumów pokazują 24 karty na stronę, więc rzędy siatki są pełne, a karty podstron nie powtarzają tytułu listy (np. w Kadrze widać samo imię i nazwisko). Ścieżka nawigacji pokazuje stronę nadrzędną (np. „Dla rodziców”, „Kronika”, „Galeria”). Nagłówek wpisu nie powtarza zdjęcia, które jest już w treści. Tekst wpisów ma czytelną długość wiersza (do 72 znaków), a tabele, zdjęcia i filmy zachowują pełną szerokość. Przyciski na stronie 404 stoją w jednym rzędzie.
- Sekcja Menu w panelu nie pokazuje już etykiet „EN”, ostrzeżeń o braku nazwy angielskiej ani pól „Nazwa po angielsku”, bo strona publiczna ma tylko wersję polską. Języki strony określa `CmsSite::LANGUAGES`; dopisanie `'en'` przywraca pola. Zapisane wcześniej nazwy angielskie pozostają w bazie bez zmian, a własny link wymaga nazwy.
- Ujednolicono wygląd panelu: zwykła wielkość liter w menu, przyciskach i tytułach kart, jeden rozmiar tytułów kart, kolory z jednej palety (bez brązowych etykiet i różowego tła logowania), przyklejony przycisk zapisu na stronach Strona główna i Jadłospis oraz nawigacja „Na tej stronie”. Pulpit pokazuje kafle liczb w pełnych rzędach, Jadłospis pięć dni w jednym rzędzie, a karty ważnych informacji mają akcje w jednym rzędzie i przycisk „Dodaj kartę”. Media i Galerie pokazują 24, 48 lub 96 elementów w pełnych rzędach siatki. Lista podstron ma szerokie wyszukiwanie, bez podwójnego przycisku „Dodaj podstronę” i powtórzonej etykiety widoczności. Stronicowanie ma te same opisy i licznik stron we wszystkich sekcjach. Ikona kosza wyświetla się znowu (pomocnik ikon odrzucał nazwy z cyfrą). Logowanie prosi o adres e-mail i ma opis dotyczący przedszkola. Zasady układu opisuje `docs/UI_LAYOUT_QUALITY.md`.
- Lokalny router deweloperski (`scripts/dev-router.php`) serwuje `utils/vendor/` i `admin/utils/library.css` tak jak Apache, więc podgląd lokalny pokazuje galerię PhotoSwipe, ikony kontaktu i style Mediów.
- Usunięto powtarzany podpis pod ilustracjami w sześciu publicznych sekcjach.
- Usunięto albumy z listy, wyszukiwarki i liczników zakładki „Podstrony”. Dawne odnośniki do edycji albumów prowadzą do zakładki „Galerie”.
- Poprawiono import aktualizacji galerii w phpMyAdmin po błędzie 1064 wywołanym przez automatycznie dopisany `LIMIT`. Zaktualizowano też pełny pakiet SQL i GZIP.
- Dodano zakładkę Galerie z obsługą istniejących i nowych albumów, publikacją, wgrywaniem i wyborem zdjęć z biblioteki, usuwaniem zaznaczonych zdjęć oraz kategorią Galerie w Mediach.
- Ujednolicono Media, filtry, rozmiary przycisków i zarządzanie kategoriami. Po usunięciu kategorii jej pliki pozostają w bibliotece.
- Przycisk „Podgląd szablonu” otwiera okno z bieżącym wyglądem karty, treścią i ikoną.
- Cztery wskazane jadłospisy z października 2026 są dostępne jako tabele i grafiki z podglądem.
- Dodano osobne ilustracje nagłówkowe dla rodziców, galerii i dokumentów.
- Podstrona Religia ma odświeżony układ i działa także pod podanym krótszym adresem.
- Zajęcia plastyczne mają uporządkowany opis technik i podpisaną galerię prac.
- Rozwinięto opisy planu zajęć, gimnastyki, rytmiki i logopedii.
- Zaktualizowano nazwę przedszkola w logo stopki.
- Cień pływającego nagłówka pojawia się po rozpoczęciu przewijania.
- Zwiększono odstępy w menu głównym na komputerze i w menu rozwijanym.
## 2026-12-10

- W pakiecie SQL uzupełnień po audycie 287 instrukcji `INSERT ... SELECT` otrzymało `FROM DUAL`. Usunięto w ten sposób błąd składni 1064, który zatrzymywał import w phpMyAdmin na serwerach wymagających `FROM` przed `WHERE`. Wynik importu się nie zmienia. Rozszerzono instrukcję wznowienia importu.

- Poprawiono zgodność importu SQL przy różnych regułach sortowania UTF-8. Dodano instrukcję wznowienia po błędzie 1267.

- Przycisk otwierający jadłospis na stronie głównej ma etykietę „Zobacz aktualny jadłospis”.

- Po porównaniu ze źródłem uzupełniono wpis z marca 2026, 54 pliki graficzne, podpisy albumu, dawne odnośniki do miniatur i odnośnik do dni otwartych. Podstrona Kontakt prowadzi do wyznaczania trasy w Mapach Google.

- Zmieniono podpis marki w nagłówku na „Prywatne Przedszkole Publiczne” i zmniejszono typografię. Menu pozostaje przy górnej krawędzi podczas przewijania. Na telefonie rozwija się pod nagłówkiem.

- W panelu można dodawać i trwale usuwać karty ważnych informacji oraz zmieniać ich widoczność niezależnie od innych ustawień. Po zmianie liczby widocznych kart układ dopasowuje szerokość ostatniego rzędu.

- Ujednolicono kontakt w stopce według opublikowanych danych przedszkola. Dodano numer komórkowy i wspólne pola kontaktowe w panelu.
- Jadłospis otwiera się w oknie na stronie głównej. W panelu można wybrać grafikę lub tabelę z informacją o alergenach oraz podać zakres dat obowiązywania.

- Zintegrowano wygląd i treść strony głównej z szablonu z panelem PHP i MariaDB.
- Do nowej bazy zaimportowano 1175 podstron, archiwa i albumy. Zaktualizowano odnośniki i dodano przekierowania dla starych adresów.
- Dodano edycję i przełączniki ważnych informacji, bloków strony głównej, posiłków i godzin.
- Przygotowano pakiet instalacyjny bez poprzednich danych i kont. Przetestowano instalację oraz podstawowe ścieżki publiczne i edycyjne lokalnie.

### Pełny pakiet instalacyjny po audycie

- Zapisano stan po audycie wprost w pełnym eksporcie SQL i GZIP. Na MariaDB 10.3.39 odtworzono błąd 1064, a następnie sprawdzono pełny import oraz ponowienie aktualizacji na MariaDB 10.3.39 i MySQL 8.0.46.

### Kategorie biblioteki mediów

- Panel pozwala dodawać i zmieniać kategorie, filtrować pliki, przełączać siatkę i listę oraz przenosić grupę zaznaczonych plików. Ustawienie kategorii działa też przy wgrywaniu mediów z edytora i przy wyborze grafiki jadłospisu.
- Biblioteka jadłospisu domyślnie pokazuje kategorię „Jadłospisy”. Najnowsza grafika z importu jest w tej kategorii, 99 starszych jest w archiwum. Edytor podstron pozwala wstawić link do obrazu z biblioteki.

### Szablony tabeli jadłospisu

- Panel wczytuje trzy szablony przepisane z październikowych grafik, wraz z oznaczeniami alergenów. Daty ustawia się dla aktualnej publikacji.
- Zakres pod nagłówkiem jadłospisu jest pogrubiony i zaczyna się od „od”, a daty oddziela łącznik.

### Edycja kart „Ważne informacje”

- Dodano prosty edytor formatowania, podgląd ikon Lucide i cztery szablony wyglądu. Akcje edytowania, ukrywania i usuwania mają odrębne kolory. Strona główna dopasowuje układ do widocznych kart i wybranego szablonu.

### Grupy podstron

- Edytor podstron pozwala przypisać istniejącą grupę, utworzyć nową albo usunąć przypisanie. Lista podstron pokazuje grupy i pozwala użyć ich jako filtra.

### Statystyki na Pulpicie

- Pulpit pokazuje liczbę opublikowanych i ukrytych podstron, plików i kategorii mediów oraz dzienne odsłony i ranking stron z ostatnich siedmiu dni.

### Wygląd publicznych podstron

- Treść podstron zajmuje szerokość głównego kontenera. Poprawiono typografię nagłówków, akapitów, linków, list i tabel. Paginacja pokazuje numery i oznacza bieżącą stronę.

### Podgląd zdjęć

- Albumy i zdjęcia w treści podstron otwierają się w PhotoSwipe. Podgląd pokazuje pełny obraz, obsługuje strzałki, gesty, powiększenie i powrót fokusu po zamknięciu.
- Podgląd zdjęć zachowuje odstęp między treścią podstrony a listą jej podstron.

### Podpisy grafik jadłospisów

- Nadano grafikom jadłospisów podpisy z opublikowanych wpisów. Na telefonie przycisk zamykania biblioteki mieści się przy tytule, a wyniki układają się od góry.

### Kategorie podstron w panelu

- Edycja podstrony pozwala przypisać ją do kategorii pokazywanych przez przyciski nad listą. Własne kategorie pojawiają się w tym samym pasku.

### Zwarta biblioteka mediów

- Kategorie są dostępne jako przyciski z licznikami. Siatka ma stałe miniatury 96 × 72 px, a wąska lista 32 × 26 px. Nazwa pliku otwiera jego szczegóły i akcje.
- Biblioteka zapamiętuje liczbę rekordów w przeglądarce. Można wyświetlić 25, 50, 100 albo wszystkie pliki i przypisać kategorię całemu zaznaczeniu.

### Aktualności na stronie głównej

- Panel pozwala wybrać 2, 3, 4 lub 5 najnowszych wpisów albo wskazać konkretne opublikowane aktualności. Tytuły prowadzą do rzeczywistych artykułów.

### Podgląd kart ważnych informacji

- Formularz karty pokazuje na żywo wybrany układ, ikonę, tytuł i skrót treści. Podgląd używa stylów publicznych kart.

### Podstrona „O przedszkolu”

- Dodano layout z wprowadzeniem, nawigacją po treści i ośmioma sekcjami. Długie dokumenty prawne są rozwijane. Dwie ilustracje poglądowe mają osobne warianty WebP dla różnych szerokości ekranu.

### Tygodniowa tabela jadłospisu

- Szablony mają podgląd pełnego tygodnia, z dniami w wierszach oraz osobnymi kolumnami na posiłki i owoce. Kody alergenów i legenda są wyróżnione.
- Tabela przechodzi na układ dziennych kart przy małej szerokości. Owoce można edytować dla każdego dnia, a pusta kolumna jest pomijana.

### Dostęp do biblioteki mediów

- Wgrywanie plików i zarządzanie kategoriami są rozwijane, aby lista oraz filtry były wyżej po otwarciu biblioteki.

### Podstrona „Oferta”

- Wyróżniono dojście do planu i podstron zajęć. Program został podzielony na czytelne sekcje, a podglądy zajęć na responsywne karty. Nagłówek korzysta z ilustracji poglądowej w dwóch rozmiarach WebP.

### Podstrona „Kontakt”

- Wyróżniono telefony i e-mail oraz oddzielono dane dojazdu od danych do płatności. Nowy układ korzysta z publicznych ustawień kontaktowych CMS i zachowuje pozostałą treść strony. Nagłówek ma ilustrację poglądową w dwóch rozmiarach WebP.

### Planowanie dojazdu w Kontakcie

- Dodano formularz z adresem wyjazdu i uzupełnionym adresem przedszkola. Mapa satelitarna po wysłaniu formularza pokazuje trasę samochodową na stronie. Pełne wskazówki są dostępne w Mapach Google.

### Nagłówki bezpieczeństwa odpowiedzi

- Wspólna klasa `CmsSecurityHeaders` wysyła na całej stronie i w panelu nagłówki X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Cross-Origin-Opener-Policy i Permissions-Policy.
- Strona publiczna dodaje politykę bezpieczeństwa treści (CSP) z jednorazowym identyfikatorem (nonce) dla jedynego skryptu wbudowanego, bez `unsafe-inline` dla skryptów. Panel nie wysyła CSP, aby zachować działanie edytora treści.

### Prefiks __Host- dla ciasteczka sesji panelu

- Na połączeniu HTTPS ciasteczko sesji panelu nazywa się `__Host-weoadmin` (Secure, path=/, bez domeny), co wiąże je z jednym hostem. Lokalny HTTP zachowuje domyślną nazwę.

### Usunięcie nieużywanych metod SQL z DatabaseManager

- `DatabaseManager` został ograniczony do fabryki połączenia PDO. Usunięto nieużywane w kodzie witryny metody sklejające zapytania z nazwy tabeli i warunku (`selectSql`, `selectSqlGroup`, `selectSqlGroupAndCountRows`, `updateSql`, `deleteSql`, `insertSql`, `incrementValue`), aby nie kusiły do budowania zapytań z danych.

### Sprostowanie raportu z audytu

- Wszystkie 9 testów z `tests/` i `php -l` na 622 plikach powtórzono na pełnej lokalnej kopii. [Wyniki i sprostowanie](audyt-bezpieczenstwa-2026-12-25.md#2-zakres-i-metoda).
