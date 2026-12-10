---
name: cms-db-migration
description: "Bezpieczne zmiany danych i schematu bazy CMS: wersjonowane, powtarzalne migracje z kontrolą stanu wejściowego, prywatną kopią i transakcją, odpowiedniki SQL dla phpMyAdmin oraz pełny pakiet bazy do instalacji przez FTP. Użyj przy imporcie treści, porządkach w bazie, nowych polach lub rekordach i aktualizacji istniejącej instalacji. Nie używaj do zmian wyłącznie w plikach bez wpływu na bazę."
---

# Migracje bazy CMS i pakiet dla hostingu bez SSH

Obowiązują zasady `AGENTS.md`. Skill nie zakłada konkretnych nazw tabel ani frameworka: nazwy, klucze i mechanizm wersji ustal w bieżącym kodzie (np. tabela wykonanych migracji, istniejące skrypty w `scripts/`).

## 1. Ustal źródło prawdy i zakres

- Ustal, która baza jest aktualna: najnowszy eksport z hostingu w repozytorium (użytkownik często commituje go jako `update`), lokalna baza integracyjna czy pełny pakiet z poprzedniego etapu. Nowe migracje opieraj na **najnowszym** stanie i zachowuj wszystkie dane użytkownika: konta, ustawienia, statystyki, późniejsze edycje.
- Baza z `wzorzec/` jest wyłącznie wejściem. Nigdy jej nie modyfikuj ani nie czyść.
- Spisz dokładnie, które tabele, wiersze i kolumny zmienia migracja oraz od czego zależą (media użyte w treściach, ustawieniach, galeriach; menu; aliasy URL; statystyki; relacje rodzic-dziecko).
- Preferuj istniejący schemat. Nowe kolumny lub tabele dodawaj tylko, gdy są konieczne, addytywnie i z uzasadnieniem. Nie zmieniaj znaczenia istniejących flag (publikacja, ukrycie, język).
- Nowe ustawienia (np. przełącznik funkcji, nazwa firmy) dodawaj tak, aby kod działał także na starej bazie bez nowego klucza: brak klucza oznacza dotychczasowe zachowanie, dopóki migracja nie zostanie zaimportowana.

## 2. Kontrakt każdej migracji

1. **Wersja:** unikalny identyfikator (np. `RRRRMMDD-opis`) zapisany w tabeli wykonanych migracji. Ponowne uruchomienie nic nie zmienia i nie nadpisuje późniejszych edycji.
2. **Kontrola stanu wejściowego:** przed zapisem porównaj zmieniane rekordy z zatwierdzonym stanem bazowym (np. `migrations/*-baseline.json` z wartościami lub sumami). Jeśli właściciel zdążył je edytować, **zatrzymaj migrację przed zapisem** i opisz kolizję. Nie nadpisuj cudzej pracy „bo tak było w planie”.
3. **Kolizje:** sprawdź unikalność slugów, adresów publicznych, nazw plików, pozycji menu i identyfikatorów, także w innych kategoriach językowych i szkicach. Kolizja zatrzymuje cały zapis.
4. **Kopia prywatna:** przed zmianą zapisz wiersze i schemat wszystkich dotykanych tabel do ignorowanego katalogu (np. `.local/backups/`) z uprawnieniami `0600`. Błąd utworzenia lub niepełny zapis kopii zatrzymuje migrację przed pierwszą zmianą. Na hostingu wymagaj dodatkowo pełnego eksportu bazy przed aktualizacją.
5. **Blokada i transakcja:** blokada przed równoległym uruchomieniem, zmiany danych w jednej transakcji, ponowna kontrola stanu przy blokadzie wierszy. DDL (np. dodanie kolumny) w MySQL/MariaDB zatwierdza transakcję niejawnie: wykonuj je osobno, addytywnie i warunkowo (tylko gdy kolumny brak).
6. **Treść HTML:** zapisuj przez ten sam sanitizer co panel, w UTF-8 (`utf8mb4`). Klasy i atrybuty potrzebne nowym treściom dodaj do listy dozwolonych sanitizera, zamiast go omijać.
7. **Usuwanie:** usuwaj tylko rekordy jednoznacznie rozpoznane (np. niezmienione treści poprzedniego projektu, nieużywane media startowe), po sprawdzeniu wszystkich odwołań. Nie usuwaj na podstawie samej widoczności. Fizycznych plików nie kasuj w tej samej migracji bez osobnego potwierdzenia. Nie stosuj `DROP` ani `TRUNCATE` na używanej bazie.
8. **Zmiana nazw tabel** (np. z nazw poprzedniego klienta na ogólne): tylko jednym `RENAME TABLE` po sprawdzeniu konfliktów i kopii, z obsługą ponowienia; kod i pakiet SQL aktualizuj razem.

## 3. Dwie ścieżki uruchomienia z jednego planu

- **CLI** (np. `php scripts/<migracja>.php`): uruchamiane tylko z wiersza poleceń, z kopią, blokadą, transakcją i czytelnym wynikiem.
- **SQL dla phpMyAdmin** (np. `aktualizacja-<temat>.sql` lub `migrations/<temat>.sql`) dla hostingu bez SSH. Najlepiej generuj go z tego samego planu operacji co CLI (np. opcja `--sql`), aby obie ścieżki dawały ten sam wynik. Zasady pliku:
  - bez `DROP`, `TRUNCATE`, `CREATE DATABASE`, `USE`;
  - aktualizacje warunkowe na wartości bazowe (`WHERE` na pierwotnej treści lub sumie), wstawianie przez `INSERT ... SELECT ... WHERE NOT EXISTS`;
  - nowe ustawienia wstawiane z wartością startową tylko wtedy, gdy klucza jeszcze nie ma, więc ponowny import nie zmienia wartości ustawionej później przez właściciela w panelu (np. stanu przełącznika);
  - wymagane wcześniejsze wersje sprawdzane w warunkach; wpis własnej wersji tylko po wykonaniu;
  - na końcu `SELECT` pokazujący wynik (zastosowano / pominięto / kolizja), bo phpMyAdmin nie pokaże logu skryptu;
  - powtórny import jest bezpieczny i nie duplikuje rekordów.
- W `docs/instalacja-ftp.md` podaj kolejność plików aktualizacji, ich wymagania wstępne i pliki aplikacji do wgrania razem z nimi.

## 4. Pełny pakiet bazy do nowej instalacji

- `baza-danych.sql` i `baza-danych.sql.gz` w katalogu głównym: ten sam eksport (identyczny po rozpakowaniu), kompletny stan wszystkich tabel i wszystkich migracji, UTF-8.
- Przeznaczenie: **import do nowej, pustej bazy** wybranej w phpMyAdmin. Bez `CREATE DATABASE`, `USE` i `DROP TABLE`. Zachowuje istniejące konta i hashe haseł, dlatego plik nie może być dostępny przez HTTP (blokada w `.htaccess`) i nie jest wgrywany na serwer.
- Nigdy nie zalecaj importu pełnego eksportu do bazy z późniejszymi danymi właściciela; do tego służą pliki aktualizacji.
- Weryfikacja pakietu: świeży import `.sql` i `.sql.gz` do osobnej bazy, porównanie wszystkich tabel wiersz po wierszu ze stanem źródłowym, zapis liczności (np. `package-counts.json`: tabele, strony, migracje, rekordy). Te same liczby podaj w `docs/instalacja-ftp.md` jako kontrolę po imporcie.
- Ujednolić zakończenie pliku eksportu (np. końcowy znak nowej linii), aby kolejne eksporty dawały czytelne różnice w Git.

## 5. Testy migracji

Na osobnej, usuwanej bazie testowej (nigdy na produkcji ani na bazie właściciela):

- odmowa zapisu, gdy rekord wejściowy został zmieniony;
- odmowa, gdy kopia nie może zostać zapisana (np. katalog tylko do odczytu), przed jakąkolwiek zmianą, także przed DDL;
- kolizje adresów, slugów i plików;
- zachowanie kont, ustawień, edycji, zdjęć wybranych przez właściciela i publikacji;
- idempotencja CLI i SQL oraz zgodność wyniku obu ścieżek;
- pełny pakiet: świeży import i porównanie wszystkich tabel.

## 6. Dokumentacja i raport

- `docs/integracja.md` (sekcja bazy): co zmieniono, jakie tabele, jak cofnąć (odtworzenie pełnej kopii do osobnej bazy i przełączenie konfiguracji).
- `docs/instalacja-ftp.md`: pełna instalacja i aktualizacja istniejącej instalacji, aktualne liczności.
- `CHANGELOG.md`: wersja migracji i wynik weryfikacji.
- Raport: co faktycznie wykonano w której bazie, a co jest tylko przygotowanym plikiem. Nie deklaruj wykonania importu na hostingu, którego nie wykonano.
