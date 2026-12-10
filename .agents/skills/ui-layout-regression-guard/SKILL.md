---
name: ui-layout-regression-guard
description: "Bramka jakości dla każdej zmiany układu: macierz szerokości i stanów (także pustych, częściowych i pełnych danych z CMS oraz przełączników panelu), kontrola przepełnień, pustych obszarów, duplikatów, kolizji, łamania etykiet, przyklejonych elementów, paska akcji, menu mobilnego, dialogów, braku JS, reflow i zrzutów przed/po, także dla współdzielonych komponentów i panelu. Użyj razem z ui-ux-quality przy zmianach layoutu, formularzy, tabel, kart, nagłówka, widoku mobilnego lub przewijania. Nie używaj przy zmianach bez wpływu na wygląd."
---

# Kontrola regresji układu

Skill nie narzuca wyglądu. Wzorzec wizualny projektu opisuje `szablon/` oraz, jeśli istnieje, `docs/UI_LAYOUT_QUALITY.md`; jego wymagania mają pierwszeństwo przed domyślną macierzą poniżej.

## 1. Zakres kontroli

- Ustal, które komponenty zmieniasz i **gdzie są współdzielone** (nagłówek, menu, stopka, karty, baner podstron, FAQ, formularze, tabele, panel). Sprawdzasz każdy typ strony używający komponentu, nie tylko ekran ze zgłoszenia.
- Przed zmianą zrób zrzuty stanu wyjściowego tych samych widoków; po zmianie powtórz je w tych samych warunkach. Zrzuty trzymaj w ignorowanym katalogu (np. `.local/test-results/`).
- Przed zrzutem poczekaj na zdekodowanie obrazów, także ładowanych leniwie (przewiń stronę lub wymuś ładowanie), i na fonty.

## 2. Domyślna macierz

| Wymiar | Wartości |
| --- | --- |
| Szerokość (CSS px) | 320, 360, 390, 768, 1024, 1440; dodatkowo 1920 lub szersza, gdy kontener rośnie na dużych ekranach |
| Wysokość | typowa oraz niska (np. 320x400 dla długiego menu, 1440x800 dla przyklejonych kolumn) |
| Dane | puste listy i sekcje, typowe dane, długie tytuły i treści z edytora, długie słowa i adresy e-mail; **każda kombinacja pól opcjonalnych z CMS** w zmienianym komponencie: brak, część, komplet |
| Stany | otwarte menu mobilne i podmenu, dialog (z Escape), formularz z błędami, w trakcie wysyłania i po sukcesie, fokus klawiatury; **oba położenia przełączników panelu** (np. formularz włączony i wyłączony) |
| Środowisko | bez JavaScript, `prefers-reduced-motion`, reflow 200% (np. 720 CSS px przy skali 2; to symulacja, nie zastępuje powiększenia przeglądarki ani technologii asystujących) |
| Panel | wszystkie sekcje panelu, logowanie i odzyskiwanie hasła w szerokości telefonu i desktopu |

## 3. Kryteria niezaliczenia

- **Poziome przewijanie strony** na dowolnej szerokości (np. `document.documentElement.scrollWidth > innerWidth`). Nie maskuj go globalnym `overflow-x: hidden` na `html`/`body`; usuń przyczynę (`minmax(0, 1fr)` w siatkach, `min-width: 0`, zawijanie, `overflow-wrap: anywhere` dla długich słów). Szerokie tabele przewijają się lokalnie we własnym kontenerze.
- **Kolizje**: nachodzenie tekstu na obraz lub przyciski, karty nachodzące na CTA, elementy przykryte przez przyklejony nagłówek lub dolny pasek akcji.
- **Łamanie etykiet** litera pod literą lub pojedyncze słowa w zbyt wąskich kolumnach; przyciski z obciętym tekstem.
- **Niedostępne akcje**: przycisk poza ekranem, zasłonięty, nieosiągalny klawiaturą lub z celem dotykowym poniżej 24x24 px (zalecane 44x44 dla głównych akcji na telefonie).
- **Przesunięcia układu** (CLS) po załadowaniu JS, fontów lub obrazów.
- **Puste obszary:** kolumna lub karta wyraźnie niższa od sąsiedniej bez powodu (orientacyjnie poniżej ok. 60% wysokości na desktopie), sekcja z nagłówkiem bez treści, pusta komórka siatki, niepełny ostatni rząd tam, gdzie liczbę elementów kontroluje kod, pusta etykieta lub ikona bez wartości. Dotyczy także stanu po uzupełnieniu danych w CMS.
- **Duplikaty:** ta sama informacja (np. telefon, e-mail) widoczna dwukrotnie w jednym widoku.
- **Niespójność stanów:** komponent wygląda poprawnie tylko przy obecnych danych produkcyjnych, a po dodaniu lub usunięciu pola w panelu traci wyrównanie, proporcje lub styl.
- Błędy konsoli, obrazy z 404, puste kontenery po ukryciu danych w CMS.

## 4. Typowe pułapki i bezpieczne wzorce

- **Przyklejony nagłówek:** pozostaje w normalnym przepływie (`position: sticky`), jego wysokość mierz (np. `ResizeObserver`) i ustaw `scroll-padding-top`, aby kotwice i link „przejdź do treści” nie lądowały pod nagłówkiem. Długie menu mobilne przewija się we własnym kontenerze z uwzględnieniem wysokości okna.
- **Stan zależny od JS:** klasę typu `html.js` ustawiaj skryptem w `<head>`, zanim wyrenderuje się nagłówek, aby zwinięcie menu nie zmieniało wysokości po załadowaniu. Bez JS menu i treść są w pełni widoczne. Gdy CSS jest wstawiony do dokumentu, pierwsze malowanie następuje przed skryptami `defer`, więc każdy układ zależny od JS musi wynikać z tej klasy; jeśli główny skrypt się nie wykona (błąd, blokada), skrypt w `<head>` zdejmuje klasę po zdarzeniu `load`.
- **Nagłówek na wąskich ekranach:** logo, przełącznik języka, skrót połączenia i przycisk menu mieszczą się w jednym wierszu na 320 i 360 px. Element drugorzędny ukrywaj poniżej progu, zamiast pozwalać na zawinięcie nagłówka; po każdej zmianie nagłówka zmierz jego wysokość na tych szerokościach.
- **Dolny pasek akcji na telefonie:** rezerwuj miejsce (`padding-bottom`/`scroll-padding-bottom`), ukrywaj pasek przy otwartym menu i gdy widoczny jest formularz, stopka lub główne CTA.
- **Przyklejone kolumny boczne:** tylko na szerokich i wystarczająco wysokich oknach (warunek `min-height` w media query), aby dół kolumny nie był niedostępny.
- **Nagłówki:** `text-wrap: pretty` zamiast `balance`, gdy `balance` zwęża krótkie tytuły; skala `clamp()` dopasowana do kolumny, w której nagłówek występuje.
- **Animacje:** tylko `transform` i `opacity`; wejścia bloków tylko z JS (bez JS treść widoczna od razu) i tylko dla bloków poniżej pierwszego ekranu; `prefers-reduced-motion` je wyłącza. Nie używaj do wejść animacji sterowanych przewijaniem (`animation-timeline: view()`): bloki na krawędzi okna są półprzezroczyste w chwili audytu i dają błędy kontrastu. Nie używaj `content-visibility` na sekcjach, jeśli zaburza audyty i kotwice.
- **Ozdobne warstwy za zdjęciami** (przesunięte ramki, karty, plamy) łatwo wychodzą poza kontener na telefonie i kolidują z sąsiednią kolumną. Jeśli są, sprawdź je na każdej szerokości; prostszy i bezpieczniejszy jest cień samego zdjęcia.
- **Obrazy:** jawne wymiary lub `aspect-ratio`; kadrowanie przez `object-fit` i `object-position`, sprawdzone na każdej szerokości.
- **Siatki galerii i kart:** przy układach z kaflami różnej wielkości sprawdź każdy próg kolumn, aby nie powstawały puste pola. Liczbę elementów na stronę ustaw jako wielokrotność liczby kolumn.
- **Warianty zależne od danych:** wariant wybiera serwer i oznacza klasą modyfikatora; style wariantu przypinasz do tej klasy, a bazowy wygląd sekcji pozostaje poprawny bez niej. Ukrywanie drugiego wystąpienia informacji też realizuj klasą stanu, nie edycją treści w bazie.
- **Wdrożenie przez FTP częściami:** właściciel może wgrać nowy CSS bez nowego widoku (lub odwrotnie). Sprawdź, że taka mieszanka nie rozbija układu, podbij wersję zasobów i wymień w instrukcji wszystkie pliki, które trzeba wgrać razem.

## 5. Automatyzacja

- Utrzymuj test układu w projekcie (np. `tests/layout.cjs` w Playwright), parametryzowany adresem (`BASE_URL`) i ścieżką przeglądarki ze zmiennych środowiska. Test przechodzi przez listę stron i szerokości, sprawdza przepełnienie, wybrane kolizje (porównanie prostokątów kluczowych elementów), widoczność akcji, brak błędów konsoli i obrazów z 404, a następnie zapisuje zrzuty.
- Test stanów danych: na bazie testowej ustaw komplet danych opcjonalnych, potem je wyczyść (lub przełącz funkcję w panelu), a na końcu przywróć stan wyjściowy. Dla każdego wariantu sprawdź układ miarami, nie tylko zrzutem: obecność lub brak panelu, wyśrodkowanie, kolejność elementów na telefonie, stosunek wysokości sąsiednich kolumn, brak duplikatów.
- Gdy zmiana dotyczy wiernego odwzorowania szablonu, porównaj wybrane wymiary (np. wysokość hero na 390 i 1440 px) ze statycznym `szablon/` serwowanym tylko do odczytu, z tolerancją.
- Zrzuty do oceny przez agenta rób w skali 1; zrzuty dla człowieka w skali 2.
- Pułapki automatyzacji, które dają fałszywe wyniki:
  - `scroll-behavior: smooth` sprawia, że `scrollTo` w teście kończy się później; przewijaj z `behavior: 'instant'` albo czekaj na koniec przewijania;
  - przed pomiarem i zrzutem poczekaj na zakończenie przejść i animacji (np. `document.getAnimations()` zakończone) oraz na zdjęcie klas wejścia;
  - zrzut całej strony lub elementu powiela albo przesuwa elementy przyklejone (nagłówek, kolumna boczna); stan przyklejenia oceniaj na zrzutach okna po przewinięciu do kolejnych miejsc;
  - axe uruchamiaj w stanie zaraz po wczytaniu (z aktywnymi efektami wejścia) i po przewinięciu, bo audyt PageSpeed widzi stan początkowy;
  - dane testowe pod rzeczywistym CSP podawaj przez przechwycenie żądania jako osobną odpowiedź, nie przez wstrzykiwanie skryptów lub stylów do strony;
  - porównania tekstu normalizuj (twarde spacje, białe znaki), jeśli serwer dodaje typografię.

## 6. Zakończenie

- Nie uznawaj poprawki za skończoną na podstawie jednego zrzutu. W raporcie podaj szerokości, stany i strony, które sprawdzono, oraz te, których nie sprawdzono (np. Safari, Firefox, rzeczywiste urządzenia).
- Utrwalone decyzje układu (np. kiedy nagłówek jest przyklejony, progi kolumn, kolejność sekcji na telefonie) dopisz do `docs/UI_LAYOUT_QUALITY.md`. Jeśli pliku nie ma, a zmiana dotyczy wspólnego layoutu, utwórz go z sekcjami: wzorzec wizualny, komponenty wspólne, bramka (szerokości i stany), decyzje układu, znane ograniczenia. Opisuj zasady i progi, nie historię zmian (ta należy do `CHANGELOG.md`).
