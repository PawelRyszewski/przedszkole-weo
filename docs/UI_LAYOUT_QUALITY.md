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

- Okna jadłospisu, planu zajęć i rozkładu dnia korzystają ze wspólnego układu. Zamknięcie pozostaje widoczne podczas przewijania treści. Tygodniowy plan przewija się w bok na wąskim ekranie. Polecenie „Drukuj” drukuje otwartą tabelę.

- Strona publiczna powyżej 2000 px szerokości okna korzysta z kontenera do 1920 px. Bazowy rozmiar czcionki skaluje się od 112,5% do 125% ustawienia przeglądarki. Typografia, ikony i odstępy oparte na `rem` rosną proporcjonalnie.
- Strona główna: skróty i Jadłospis mają równe kolumny oraz wspólny odstęp. Przy czterech kafelkach układ ma 1, 2 lub 4 kolumny. Po „Ważnych informacjach” blok o przedszkolu i aktualności wykorzystują pełną szerokość kontenera.
- Skróty i materiały dla rodziców tworzą jedną grupę z odstępem `--s3` między rzędami i kolumnami. Przy czterech odnośnikach siatka ma jedną kolumnę na telefonie, dwie od 38 rem i cztery od 66 rem. Przy ukryciu materiału pozostałe zajmują pełną szerokość. Tygodniowy plan przewija się wewnątrz kontenera tabeli na wąskim ekranie.
- Strona publiczna, listy podstron (wpisy, albumy, kadra): 24 karty na stronę, bo siatka `.page-cards` ma 2, 3 lub 4 kolumny. Karta nie powtarza tytułu listy na początku swojego tytułu.
- Strona publiczna, wpis: ścieżka nawigacji Strona główna / strona nadrzędna / wpis. Nagłówek nie pokazuje zdjęcia, które jest już w treści. Akapity, listy i śródtytuły mają do 72 znaków w wierszu; tabele, zdjęcia i osadzone filmy zajmują pełną szerokość karty treści.
- Strona publiczna, nagłówek sekcji: ilustracja poglądowa 1200 i 640 px WebP o proporcjach 16:10, przypisana do dokładnego adresu w `$illustratedSection` (`templates/kubus/layout.php`), z własnym odcieniem tła w `family-pages.css`. Zdjęcie główne z CMS ma pierwszeństwo, chyba że to samo zdjęcie jest w treści.
- Wyjątkiem jest Orkiestra. Zdjęcie wybrane w CMS zawsze ma pierwszeństwo w nagłówku, także gdy jest w galerii poniżej. Test `tests/admin-pages.cjs` porównuje źródło obrazu z wyborem w panelu.
- Strona publiczna, zdjęcia w treści: `<div>` z elementami `<figure>` jest siatką bez dodatkowych klas (edycja w panelu jej nie psuje). Na telefonie 2 kolumny, a przy nieparzystej liczbie pierwsze zdjęcie zajmuje cały wiersz; od 40 rem 3 kolumny; pojedyncze zdjęcie do 46 rem szerokości. Miniatury mają proporcje 4:3. `<div>` z ramkami YouTube to siatka kolumn od 18 rem. Zajęcia plastyczne zachowują własną siatkę (`.page-copy--art`).
- Daty na stronie publicznej mają zapis „16 listopada 2026” (`KubusHome::dateLabel()`), a atrybut `datetime` zachowuje format ISO.
- Liczba elementów na stronie w Mediach i Galeriach: 24, 48, 96 lub wszystkie. Siatka ma 2, 3, 4, 6 lub 8 kolumn zależnie od szerokości kontenera, więc pełne strony wypełniają całe rzędy.
- Pulpit: 4 kafle liczb (bez statystyk odwiedzin) w 2 lub 4 kolumnach, 6 kafli w 2, 3 lub 6 kolumnach. Liczby w kaflach stoją na jednej linii, nawet gdy etykieta zajmuje dwa wiersze.
- Jadłospis: dni tygodnia w jednym rzędzie od 80 rem szerokości, poniżej w siatce automatycznej.
- Karty ważnych informacji: akcje (Edytuj, Ukryj lub Pokaż, Usuń) w jednym rzędzie, a otwarty formularz edycji zajmuje całą szerokość karty.
- Menu boczne panelu poniżej 900 px chowa się pod przyciskiem „Menu”.

## Bramka

Przed uznaniem zmiany układu za gotową:

- szerokości: co najmniej 390 px i 1440 px, przy zmianach wspólnych stylów dodatkowo 768 px i 1024 px;
- brak poziomego przewijania strony i błędów konsoli;
- stany: pusta lista, lista z wieloma stronami, otwarty i zamknięty formularz w `details`, komunikat błędu po zapisie;
- zrzuty całej strony zniekształcają elementy przyklejone (menu boczne, pasek zapisu), więc ich położenie oceniaj na zrzucie okna.

## Lista podstron

Test `node tests/admin-pages.cjs` wymaga lokalnej instalacji z danymi startowymi, zmiennej `BASE_URL` i identyfikatora zalogowanej sesji testowej w `CMS_SESSION_ID`. Opcjonalnie można wskazać `CHROMIUM_PATH`. Test przechodzi przez limity, zaznaczanie klawiaturą i dotykiem, listę pustą, podgląd usuwania oraz anulowanie. Kończy się przed trwałym usunięciem danych.

## Znane ograniczenia

- Nie sprawdzono przeglądarek Safari i Firefox ani rzeczywistych urządzeń.
- Siatki Mediów i Galerii używają zapytań kontenera (`@container`) i selektora `:has()`. Starsze przeglądarki pokażą układ domyślny bez wyrównania liczby kolumn.
