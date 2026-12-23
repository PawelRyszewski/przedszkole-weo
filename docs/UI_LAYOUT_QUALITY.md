# Jakość układu

Zasady i progi układu, które obowiązują przy zmianach widoków. Historia zmian jest w `CHANGELOG.md`.

## Wzorzec wizualny

- Strona publiczna: szablony `templates/kubus/` i style `utils/css/`.
- Panel: `admin/utils/panel.css` (wspólny), `admin/utils/library.css` (tylko Media i Galerie), `utils/css/meal-week.css` (podgląd tygodnia w Jadłospisie). Nowe style panelu biorą kolory ze zmiennych `:root` (`--ink`, `--muted`, `--accent`, `--surface`, `--surface-2`, `--line`, `--line-strong`). Kolor zapisany na sztywno dopuszczamy tylko dla stanów (ostrzeżenie, usuwanie, sukces).

## Komponenty wspólne panelu

Panel obsługuje osoba bez znajomości HTML i CSS, dlatego każdy ekran używa tych samych wzorców:

- **Teksty interfejsu** piszemy zwykłą wielkością liter (bez wersalików i rozstrzelenia), także w menu bocznym, przyciskach i tytułach kart.
- **Karta** (`.pt-panel`) ma tytuł 1,3 rem. Tytuł karty może być `h2` albo `legend` w `fieldset.pt-panel`; oba wyglądają tak samo. Grupa opcji wewnątrz karty (`fieldset` bez `.pt-panel`) ma tytuł w stylu etykiety pola.
- **Przyciski:** jeden przycisk główny (`.pt-primary`) na kartę lub nagłówek strony, akcja usuwania w czerwonym stylu (`.pt-danger`), pozostałe zwykłe. Ta sama akcja nie występuje dwa razy w jednym widoku (np. „Dodaj podstronę” tylko w nagłówku strony).
- **Przycisk otwierający ukryty formularz** to `summary.pt-button` ze strzałką wskazującą stan (zamknięty, otwarty). Systemowego trójkąta `summary` nie pokazujemy obok przycisku.
- **Ikony** pochodzą z `admin/utils/vendor/lucide/` (ISC) i są wstawiane przez `CmsAdmin::icon()`. Nowa ikona wymaga wgrania pliku SVG przed szablonem, który jej używa.
- **Pola formularzy i przyciski w jednym wierszu** (wyszukiwanie, filtry, liczba wyników) mają wysokość co najmniej 44 px i wyrównanie do środka.
- **Długie formularze** (Strona główna, Jadłospis) mają przycisk zapisu w przyklejonym pasku `.pt-form-actions` u dołu okna.
- **Stan widoczności** pokazuje jeden element: przełącznik z ikoną oka. Nie dublujemy go etykietą „Widoczna” w tym samym wierszu listy.
- **Stronicowanie** pod każdą długą listą: „← Poprzednia strona”, licznik „Strona X z Y”, „Następna strona →”.

## Decyzje układu

- W zakładce „Ustawienia” pola kontaktowe tworzą dwie kolumny na komputerze i jedną na telefonie. Pasek zapisu i podglądu pozostaje dostępny podczas przewijania. Test `node tests/admin-contact.cjs` zapisuje dane, dlatego wymaga jednorazowej lokalnej bazy z danymi startowymi oraz `BASE_URL`, `CMS_SESSION_ID` i opcjonalnie `CHROMIUM_PATH`. Sprawdza położenie zakładki, formularz, błędy i zgodność danych publicznych. Przywraca wartości z formularza.
- Pole „Godziny otwarcia” zajmuje całą szerokość pod telefonami. W Kontakcie godziny są pod e-mailem, w stopce zamykają dane kontaktowe. W obu miejscach sprawdź zachowanie wierszy, zawijanie długiego tekstu i utrzymanie zakresu godzin w jednym wierszu, jeśli mieści się na ekranie. Po wyczyszczeniu pola znika również ikona zegara. Test `admin-contact.cjs` obejmuje też stan, w którym podano wyłącznie godziny.
- W „Ochronie przed botami” cała etykieta zmienia zaznaczenie. Przy szerokości 320 px sprawdź oba wiersze, pola nazwy i rachunku oraz pasek zapisu. Test `admin-contact.cjs` sprawdza cztery kombinacje ustawień, niezależne odsłanianie numerów myszą, klawiaturą i dotykiem, poprawność linków oraz widoczność rachunku. Na stronie Kontakt i w stopce „Pokaż numer” zajmuje miejsce numeru telefonu, więc odsłonięcie danych nie przesuwa kolejnych elementów.

- Przycisk „Pokaż e-mail” odsłania tylko wybrany adres. Na telefonie pierwsze dotknięcie pokazuje tekst do skopiowania, drugie otwiera pocztę. Test `node tests/public-email.cjs` korzysta z lokalnej instalacji z danymi startowymi, `BASE_URL` i opcjonalnego `CHROMIUM_PATH`. Sprawdza źródło HTML, rozmycie, odsłanianie, klawiaturę, dotyk, wersję bez JS i stabilność wysokości karty na ekranach 320 do 1440 px. Przechwytuje kliknięcia bez uruchamiania klienta poczty.

- Dwa przyciski procedur pod RODO mają po połowie dostępnej szerokości z uwzględnieniem odstępu. Przy jednym opublikowanym dokumencie przycisk zajmuje pełną szerokość. Na telefonie ikona i strzałka znajdują się nad etykietą, aby zostawić miejsce na długą nazwę.
- Skrót „Procedury dla rodziców” w spisie treści „O przedszkolu” pojawia się przy co najmniej jednym dostępnym dokumencie. Spis treści zachowuje kolejność sekcji na stronie.

- Okna jadłospisu, planu zajęć i rozkładu dnia korzystają ze wspólnego układu. Zamknięcie pozostaje widoczne podczas przewijania treści. Tygodniowy plan przewija się w bok na wąskim ekranie. Polecenie „Drukuj” drukuje otwartą tabelę.

- Strona publiczna powyżej 2000 px szerokości okna korzysta z kontenera do 1920 px. Bazowy rozmiar czcionki skaluje się od 112,5% do 125% ustawienia przeglądarki. Typografia, ikony i odstępy oparte na `rem` rosną proporcjonalnie.
- Strona główna: skróty i Jadłospis mają równe kolumny oraz wspólny odstęp. Przy czterech kafelkach układ ma 1, 2 lub 4 kolumny. Po „Ważnych informacjach” blok o przedszkolu i aktualności wykorzystują pełną szerokość kontenera.
- Skróty i materiały dla rodziców tworzą jedną grupę z odstępem `--s3` między rzędami i kolumnami. Siatka ma jedną kolumnę na telefonie, do dwóch od 38 rem i od 66 rem dopasowuje liczbę kolumn do widocznych materiałów i dostępnej szerokości. Pięć materiałów mieści się w jednym rzędzie na szerokim ekranie. Tygodniowy plan przewija się wewnątrz kontenera tabeli na wąskim ekranie.
- Strona publiczna, listy podstron (wpisy, albumy, kadra): 24 karty na stronę, bo siatka `.page-cards` ma 2, 3 lub 4 kolumny. Karta nie powtarza tytułu listy na początku swojego tytułu.
- Strona publiczna, wpis: ścieżka nawigacji Strona główna / strona nadrzędna / wpis. Akapity, listy i śródtytuły mają do 72 znaków w wierszu. Tabele, zdjęcia i osadzone filmy zajmują pełną szerokość karty treści.
- Zdjęcie wybrane do nagłówka podstrony korzysta z siatki Galerii i kadru 16:10. Domyślne ilustracje sekcji wskazuje mapa `$illustratedSection` w `templates/kubus/layout.php`. Automatyczne okładki albumów korzystają z układu albumu. Test `tests/admin-pages.cjs` porównuje zdjęcie Orkiestry z wyborem w panelu oraz wymiary zdjęcia oferty z Galerią.
- Strona publiczna, zdjęcia w treści: `<div>` z elementami `<figure>` jest siatką bez dodatkowych klas (edycja w panelu jej nie psuje). Na telefonie 2 kolumny, a przy nieparzystej liczbie pierwsze zdjęcie zajmuje cały wiersz; od 40 rem 3 kolumny; pojedyncze zdjęcie do 46 rem szerokości. Miniatury mają proporcje 4:3. `<div>` z ramkami YouTube to siatka kolumn od 18 rem. Zajęcia plastyczne zachowują własną siatkę (`.page-copy--art`).
- Daty na stronie publicznej mają zapis „16 listopada 2026” (`KubusHome::dateLabel()`), a atrybut `datetime` zachowuje format ISO.
- Liczba elementów na stronie w Mediach i Galeriach: 24, 48, 96 lub wszystkie. Siatka ma 2, 3, 4, 6 lub 8 kolumn zależnie od szerokości kontenera, więc pełne strony wypełniają całe rzędy.
- Pulpit: 4 kafle liczb (bez statystyk odwiedzin) w 2 lub 4 kolumnach, 6 kafli w 2, 3 lub 6 kolumnach. Liczby w kaflach stoją na jednej linii, nawet gdy etykieta zajmuje dwa wiersze.
- Jadłospis: dni tygodnia w jednym rzędzie od 80 rem szerokości, poniżej w siatce automatycznej.
- Ramowy rozkład dnia: każdy wiersz ma uchwyt i strzałki z obszarem klikalnym co najmniej 44 × 44 px. Na wąskim ekranie strzałki przechodzą pod tytuł, a pojedynczy rozkład zajmuje całą szerokość wiersza.
- Ważne informacje: uchwyt i strzałki mają obszar klikalny co najmniej 44 × 44 px. Kolejność kart w panelu odpowiada kolejności na stronie głównej. Pasek informacyjny zajmuje pełną szerokość w wybranym miejscu.
- „Wstaw datę” jest pierwszym przyciskiem w edytorze karty. Wygląd kartki w edytorze, oknie wyboru, podglądzie szablonu i na stronie pochodzi z `utils/css/notice-date.css`. Na telefonie podgląd szablonu i strona pokazują zwarty układ poziomy. Sprawdź najdłuższy dzień tygodnia, dotyk, klawiaturę i możliwość wpisania tekstu po wstawieniu kartki do pustego pola. Test `node tests/admin-notices.cjs` sprawdza też zapis, ponowną edycję i usunięcie daty z zachowaniem opisu.
- Edytor karty grupuje daty w polu „Okres widoczności”. Na wąskim ekranie pola dat są jedno pod drugim. Lista pokazuje termin i wynikający z niego stan karty, także gdy jest zaplanowana lub po terminie.
- Karty ważnych informacji: akcje (Edytuj, Ukryj lub Pokaż, Usuń) w jednym rzędzie, a otwarty formularz edycji zajmuje całą szerokość karty.
- Menu boczne panelu poniżej 900 px chowa się pod przyciskiem „Menu”.
- „Kadra” od dwóch profili pokazuje uchwyt i strzałki z polem dotykowym co najmniej 44 × 44 px. Na małym ekranie strzałki są obok przełącznika widoczności, a edycja i usuwanie poniżej. Aktywny przycisk pozostaje w zasięgu wzroku po przesunięciu. Bez JavaScriptu menu mobilne przewija się ze stroną i działają strzałki. Edytor zostawia miejsce na przyklejony pasek zapisu podczas nawigacji klawiaturą.

## Bramka

Przed uznaniem zmiany układu za gotową:

- szerokości: co najmniej 390 px i 1440 px, przy zmianach wspólnych stylów dodatkowo 768 px i 1024 px;
- brak poziomego przewijania strony i błędów konsoli;
- stany: pusta lista, lista z wieloma stronami, otwarty i zamknięty formularz w `details`, komunikat błędu po zapisie;
- zrzuty całej strony zniekształcają elementy przyklejone (menu boczne, pasek zapisu), więc ich położenie oceniaj na zrzucie okna.

## Lista podstron

Pola „Sortuj” i „Na stronie” zachowują swoje etykiety po zawinięciu paska filtrów. Na telefonie zajmują oddzielne wiersze. Zmiana wartości odświeża wyniki, a bez JavaScriptu służy do tego „Zastosuj”. Po przejściu do `#own-pages` nagłówek powinien być widoczny pod mobilnym menu. Pod tytułem widnieje data wpisu lub dzień dodania do CMS.

Test `node tests/admin-pages.cjs` wymaga lokalnej instalacji z danymi startowymi, zmiennej `BASE_URL` i identyfikatora zalogowanej sesji testowej w `CMS_SESSION_ID`. Opcjonalnie można wskazać `CHROMIUM_PATH`. Test przechodzi przez limity, zaznaczanie klawiaturą i dotykiem, listę pustą, podgląd usuwania oraz anulowanie. Kończy się przed trwałym usunięciem danych. Sprawdza też brak pracowników i albumów na liście i w wyborze strony nadrzędnej, dostępność strony kadry, dawne odnośniki do edytorów oraz odrzucenie próby usunięcia profilu z „Podstron”. Porównuje sortowanie dat na kolejnych stronach z pełnym zestawem wyników, sprawdza oba kierunki sortowania tytułów, zmianę filtrów, powrót z edytora i nieprawidłową wartość sortowania.

## Kadra

Test `node tests/admin-staff.cjs` zapisuje dane. Uruchamiaj go tylko na lokalnej, tymczasowej bazie z pakietu instalacyjnego, z tymi samymi zmiennymi co test podstron. Sprawdza edycję i przywracanie okładki, publikację i usuwanie profilu, odrzucanie nieaktualnych danych, dostęp do właściwych rekordów, długie nazwiska i układ przycisków. Porównuje kolejność z publiczną listą po przeciąganiu, użyciu klawiatury i publikacji ukrytego profilu. Sprawdza też przesuwanie strzałkami bez JavaScriptu.

## Znane ograniczenia

- Nie sprawdzono przeglądarek Safari i Firefox ani rzeczywistych urządzeń.
- Siatki Mediów i Galerii używają zapytań kontenera (`@container`) i selektora `:has()`. Starsze przeglądarki pokażą układ domyślny bez wyrównania liczby kolumn.
