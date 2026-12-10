---
name: ui-ux-quality
description: "Projektowanie, implementacja i audyt UI/UX, CSS, formularzy, responsywności, dostępności, grafik, ruchu i animacji, wyszukiwarki treści, strony błędu, wydajności frontendu i zachowania interfejsu, także panelu administracyjnego. Obejmuje wygląd komponentów zasilanych danymi z CMS w stanie pustym, częściowym i pełnym. Use for frontend visual or interaction changes and UX reviews. Do not use for backend-only, database, API or infrastructure tasks without user-facing changes."
---

# UI/UX: wdrożenie i weryfikacja

Stosuj tę umiejętność wyłącznie wtedy, gdy zadanie dotyczy wyglądu, interakcji lub doświadczenia użytkownika. Zasady ogólne, testowanie i dokumentowanie pozostają w `AGENTS.md`; nie powtarzaj ich tutaj. Przy zmianach układu stosuj dodatkowo `ui-layout-regression-guard`.

Każdy projekt ma własną strukturę wizualną. Nie przenoś kolorów, sekcji, efektów ani komponentów z innych wdrożeń; wyprowadzaj je z bieżącego projektu. Poniższe zasady dotyczą jakości, proporcji i zachowania, nie konkretnego wyglądu.

## 1. Rozpoznaj lokalny wzorzec

- Sprawdź komponenty i design system w zmienianym obszarze: kolory, typografię, odstępy, siatkę, szerokość kontenera, stany, ikony, breakpointy i używane biblioteki. Przy wdrażaniu makiety źródłem jest `szablon/`.
- Jeżeli istnieje dokumentacja projektu dotycząca UI (np. `docs/UI_LAYOUT_QUALITY.md`), czytaj odpowiednią część, nie całe `docs/`.
- Utrzymaj zastaną identyfikację. Nie dodawaj konkurencyjnego systemu stylów, nowej biblioteki UI ani niezamówionego redesignu. Warstwę odświeżenia wizualnego, jeśli jest zlecona, dodawaj jako osobny arkusz nadpisujący bazę, z zachowaniem palety.
- Przy projektowaniu nowej sekcji zachowaj spójne rytmy, proporcje, hierarchię treści i czytelność; „więcej przestrzeni” nie oznacza automatycznie „więcej białego tła”.
- Panel administracyjny ma należeć do tej samej marki (paleta, typografia, przyciski, pola), ale zachowuje układ roboczy: czytelne tabele, formularze i komunikaty, bez marketingowych elementów strony publicznej. Ekrany logowania i odzyskiwania hasła sprawdzaj osobno (logo, kontrast, fokus).

## 2. Układ i proporcje: najczęstsze uwagi właścicieli

- **Szerokość:** treść, nagłówki sekcji i nagłówki artykułów wykorzystują dostępną szerokość kontenera. Zbyt wąskie kolumny tekstu, nagłówki przycięte do części szerokości i różne szerokości sąsiednich sekcji wyglądają na błąd. Szerokość czytania ograniczaj świadomie (np. kolumna obok karty bocznej), a karta boczna kończy się na krawędzi kontenera lub zdjęcia nad nią.
- **Kolejność:** sekcje najważniejsze dla klienta (oferta, kontakt, FAQ) stoją wyżej; długie teksty pod pozycjonowanie umieszczaj pod nimi, w tej samej szerokości kontenera.
- **Pełne rzędy:** liczbę kolumn i liczbę elementów na stronę dobieraj tak, aby rzędy były pełne (np. 6 bloków w 3 kolumnach, 12 kart na stronę przy układzie 3/2/1). Paginację ustawiaj jako wielokrotność liczby kolumn. Ostatni niepełny rząd i puste pola siatki to sygnał do zmiany układu.
- **Ikony w nagłówkach:** ikona stoi w linii tekstu jak pierwszy znak (rozmiar w `em`), a kolejne linie zawijają się pod nią. Nie rezerwuj dla ikony osobnej kolumny ani wiersza, który zostawia pustą przestrzeń.
- **Dekoracje:** subtelne i zgodne z paletą (np. delikatny cień zamiast jaskrawego bloku koloru za zdjęciem). Usuwaj etykiety i elementy, które nic nie wnoszą (np. powtarzana kategoria na każdej karcie). Przesunięte ramki, karty i kolorowe plamy za zdjęciami właściciele często odbierają jako tanie; zdjęcie wyróżnia miękki, warstwowy cień, zaokrąglenie, cienka obwódka dla jasnych zdjęć na jasnym tle i ewentualnie lekkie przybliżenie przy najechaniu.
- **Podpisy zdjęć:** etykiety w rodzaju „Ilustracja poglądowa” to decyzja właściciela. Gdy każe je usunąć, usuń je z widoku, ale ALT i otaczający tekst nadal nie mogą sugerować, że to zdjęcie realizacji firmy; pochodzenie pliku zostaje w manifeście obrazów.
- **Typografia:** bez jednoliterowych słów na końcu wiersza i bez rozdzielania liczby od jednostki (twarda spacja dodawana przy renderowaniu, nie ręcznie w treści), `text-wrap: pretty` w akapitach. Liczby w interfejsie mają poprawną odmianę (np. 1 produkt, 2 produkty, 5 produktów) i pochodzą z danych.
- **Spójność podstron:** podobne strony używają jednego wzorca (np. wspólny baner podstron z okruszkami i H1, ten sam blok FAQ, ta sama karta kontaktu), sparametryzowanego zamiast kopiowanego.
- **Długie listy i FAQ:** pytania rozwijane natywnie (`details/summary`), dane strukturalne generowane z tej samej treści co dotąd; boczne karty w długich artykułach mogą być przyklejone (tylko na szerokich i wysokich oknach).

## 3. Dane z CMS: każdy stan ma wyglądać dobrze

Puste pole w panelu nie oznacza, że element nie wymaga stylu. Właściciel uzupełni dane później, często bez udziału agenta, a strona ma wtedy nadal wyglądać spójnie. Brak danych z kolei nie może zostawiać dziur w układzie.

- **Wszystkie kombinacje:** dla każdego komponentu zasilanego opcjonalnymi danymi (telefon, e-mail, nazwa firmy, adres, mapa, godziny, zdjęcie sekcji, lead, FAQ, galeria, karta boczna) zaprojektuj, ostyluj i obejrzyj stany: brak danych, część danych, komplet. Sprawdź je na bazie testowej, także te, których na produkcji jeszcze nie ma.
- **Wariant z danych, nie z przypadku:** wariant układu wybieraj po stronie serwera na podstawie dostępnych danych i oznaczaj klasą modyfikatora (np. układ dwukolumnowy z panelem danych tylko wtedy, gdy panel ma treść; bez niej sekcja wyśrodkowana, jednokolumnowa). Styl bazowy jest bezpiecznym wariantem domyślnym, a style nowych wariantów są przypięte do ich klas. Dzięki temu niepełne wgranie plików (nowy CSS ze starym widokiem) nie rozbija sekcji.
- **Bez dużych pustych miejsc:** kolumna w połowie pusta, karta z samym nagłówkiem, sekcja bez treści, pusta komórka siatki to błąd do poprawienia. Kolejność rozwiązań: przenieś powiązane dane do pustej kolumny, zmień układ na jednokolumnowy lub wyśrodkowany, uzupełnij rzeczywistą treścią z CMS (np. zdjęcie przypisane do sekcji, karta kontaktu z danymi). Nie wypełniaj miejsca fikcją ani ozdobnikami bez treści. Elementy bez wartości nie renderują się wcale (bez pustych etykiet, ikon, obramowań i linków).
- **Bez duplikatów:** ta sama informacja nie występuje dwa razy w jednym widoku (np. telefon w treści strony i w karcie obok). Zostaw ją w miejscu najważniejszym dla danego stanu, a drugie wystąpienie ukryj klasą stanu, bez zmiany treści zapisanej w bazie.
- **Przełączniki panelu:** wyłączenie funkcji (np. formularza, sekcji) daje kompletny układ. Miejsce wyłączonego elementu przejmuje sensowna alternatywa (np. dane kontaktowe), a etykiety odnośników do niego zmieniają się odpowiednio.
- **Kolejność i łamanie na telefonie:** dane potrzebne do działania (telefon, e-mail) stoją wcześnie; długie wartości (adresy e-mail, ulice) łamią się czytelnie (`overflow-wrap: anywhere`, `text-wrap: balance` dla krótkich bloków), bez wypychania układu.
- **Dane publiczne i techniczne:** pola techniczne (np. adres nadawcy formularza, prywatny odbiorca) nigdy nie trafiają na stronę ani do danych strukturalnych. Panel opisuje przy każdym polu, czy jest publiczne i jakiego formatu oczekuje, a walidacja odrzuca typowe pomyłki (np. adres strony WWW w polu adresu firmy).

## 4. Interakcje i użyteczność

- Korzystaj z semantycznego HTML; przyciski służą do działań, linki do nawigacji, tabele do danych tabelarycznych, `details/summary` lub przyciski z `aria-expanded` do rozwijanych pytań, natywny `<dialog>` do okien modalnych i podglądu zdjęć.
- Pokazuj jednoznaczną akcję główną, przewidywalne działania poboczne i wyraźne ostrzeżenia przed działaniami destrukcyjnymi (z potwierdzeniem, także klawiaturą). Położenie i kolejność przycisków dostosuj do wzorca aplikacji oraz platformy. Przyciski w jednym rzędzie mają równą szerokość po zawinięciu.
- Uwzględniaj: walidację, komunikaty błędów i sukcesu, stany ładowania i wysyłania, stany puste, fokus, nawigację klawiaturą, dotyk oraz zrozumiałą informację zwrotną. Formularze z wysyłką projektuj według `contact-form-delivery`.
- Kontakt na telefonie: główna akcja (np. połączenie, wycena) łatwo dostępna, ale niezasłaniająca treści; linki `tel:` z numerem w formacie międzynarodowym; przycisk z samą ikoną ma nazwę dostępną zawierającą numer lub cel.
- Wiarygodność bez manipulacji: jawny kontakt, opis procesu, jakość wykonania. Bez fikcyjnych opinii, liczników, sztucznej presji czasu i ukrytych kosztów. Liczby pokazywane na stronie wyliczaj z rzeczywistych danych CMS.
- Domyślny cel dostępności: WCAG 2.2 AA, chyba że projekt wymaga inaczej. Sprawdzaj zwłaszcza kontrast (także tekstu na zdjęciach, gradientach i animowanym tle), etykiety, obsługę klawiaturą, widoczność fokusu, rozmiar celów dotykowych i czytelność przy powiększeniu.
- Interfejs działa bez JavaScript w zakresie treści i podstawowych akcji (menu widoczne, formularz wysyłany natywnie, FAQ rozwijane natywnie, zdjęcie galerii jako zwykły link). Animacje respektują `prefers-reduced-motion`.
- Stosuj istniejące i18n; sprawdzaj dłuższe tłumaczenia, pluralizację, brakujące komunikaty i formatowanie regionalne. W tekstach interfejsu nie używaj długich myślników.
- **Wyszukiwarka lub filtr treści** (np. w dokumentach, poradnikach, produktach): wyniki w trakcie pisania (z krótkim opóźnieniem), dopasowanie bez względu na wielkość liter i znaki diakrytyczne, przy językach fleksyjnych lekkie dopasowanie końcówek (krótkie rdzenie tylko od początku słowa, aby nie trafiać w środek wyrazów), podświetlenie `<mark>` w oryginalnym tekście, fragment z kontekstem, liczba wyników z odmianą ogłaszana przez `aria-live`, stan pusty z podpowiedziami (np. przyciski tematów), zapytanie w adresie (`?q=`) do udostępnienia i powrotu, skrót klawiszowy nieaktywny w polach formularzy. Bez JS strona nadal pokazuje pełną listę lub spis treści. Dane indeksu ładuj dopiero przy pierwszej interakcji (`web-performance`).
- **Strona błędu (404):** w tym samym layoucie co strona (nagłówek, stopka), z jasnym H1, jednym zdaniem wyjaśnienia, główną akcją (strona główna) i kontaktem oraz kilkoma odnośnikami do głównych sekcji w pełnych rzędach siatki. Bez szczegółów technicznych i bez automatycznego przekierowania.

## 5. Ruch i dopracowanie („efekt wow”)

„Efekt wow” to przede wszystkim dopracowanie: hierarchia, typografia, rytm odstępów, jakość zdjęć, spójne stany interakcji i płynna nawigacja. Ruch jest dodatkiem i nie może obniżać wyniku wydajności ani dostępności (`web-performance`, sekcja „Ruch a wynik”).

- **Slider lub zmiana tła banera:** tempo i rodzaj przejścia ustala właściciel (zapisz decyzję w dokumentacji); domyślnie spokojnie, z przenikaniem obu warstw bez błysku tła. Zmieniane jest tylko tło; tekst i akcje stoją w miejscu, a kontrast tekstu jest zapewniony na każdym kadrze (np. gradient). Kolejne kadry ładuj leniwie, zatrzymuj zmianę poza ekranem i w ukrytej karcie, przy `prefers-reduced-motion` pokazuj pierwszy kadr bez ruchu.
- **Wejścia sekcji:** krótkie (do ok. 0,6 s), przesunięcie o kilkanaście pikseli i przenikanie, tylko dla bloków w całości poniżej pierwszego ekranu, przygotowane po pierwszym malowaniu. Treść widoczna przy wczytaniu nigdy nie startuje z przezroczystości.
- **Mikrointerakcje:** karty unoszą się lekko (przesunięcie i cień), zdjęcie w karcie przybliża się wewnątrz ramki z `overflow: hidden`, strzałka linku przesuwa się o kilka pikseli. Efekty tylko w `@media (hover: hover)`, a `:focus-visible` daje równoważny sygnał. Cała karta klikalna przez jeden link rozciągnięty pseudoelementem, bez zagnieżdżania linków.
- **Nagłówek:** zmiana tła lub cienia po przewinięciu wykrywana `IntersectionObserver` na elemencie kontrolnym, bez nasłuchu `scroll`; `backdrop-filter` z pełnym kolorem jako zapasem.
- **Skrót połączenia na telefonie** (ikona w nagłówku): nazwa dostępna z numerem, miejsce zarezerwowane w układzie, ukrycie poniżej szerokości, na której nagłówek by się zawinął (sprawdź 320 px).
- **Przejścia między stronami:** View Transitions między dokumentami jako ulepszenie, wyłączone przy `prefers-reduced-motion`.
- Każdy efekt wyłącza się przy `prefers-reduced-motion` i w druku; bez JS treść jest od razu widoczna. Nowe efekty pokazuj właścicielowi na zrzutach lub nagraniu i usuń te, które ocenia jako przesadzone.

## 6. Ikony i obrazy

- **Nie rysuj własnych złożonych SVG, logotypów, ikon ani ilustracji z CSS/figur.** Używaj jednej, odpowiednio licencjonowanej biblioteki ikon (np. Lucide, licencja ISC), osadzanej przez wspólny helper lub komponent. Ikony dekoracyjne mają `aria-hidden="true"`; znaczenie przenosi tekst. Własne proste figury geometryczne, obramowania, linie i maski są dozwolone.
- Fonty tylko z licencją na self-hosting (np. OFL), z plikiem licencji i rozsądnym fallbackiem systemowym.
- Pozyskiwanie, generowanie i optymalizację obrazów rastrowych prowadź według `site-images`. Zdjęcie, które wygląda słabo lub nie pasuje do treści, wymień, zamiast je maskować stylem. Nie przedstawiaj obrazów generowanych jako autentycznych zdjęć ludzi, miejsc, realizacji lub produktów.

## 7. Wydajność frontendu

Pełny proces pomiaru i sprawdzone wzorce opisuje `web-performance`; poniżej minimum przy każdej zmianie UI.

- Mierz przed i po (np. Lighthouse mobile i desktop na lokalnym serwerze zbliżonym do produkcji). Wyniki laboratoryjne opisuj jako laboratoryjne; dane rzeczywistych użytkowników to osobne źródło.
- Typowe działania o dużym efekcie: brak arkuszy blokujących renderowanie przy małych stronach (np. wstawienie zminimalizowanego CSS do `<head>` albo preload), skrypty z `defer`, obraz LCP bez `loading="lazy"` i z wysokim priorytetem, warianty `srcset`, jawne wymiary obrazów, `font-display` z dopasowanym fallbackiem, wersjonowanie zasobów w adresie i długie cache.
- Po każdej zmianie układu sprawdź, który element jest teraz LCP (np. po usunięciu zdjęcia z banera staje się nim zdjęcie pierwszej karty listy). Elementy pierwszego ekranu nie mogą być ładowane leniwie, a `fetchpriority` dostaje tylko jeden kluczowy obraz.
- Obrazy ukryte na danej szerokości (np. zdjęcie kolumny bocznej na telefonie) nie powinny się pobierać.
- Nie optymalizuj kosztem czytelności ani dostępności (np. nie usuwaj fokusu, nie ukrywaj treści przed JS).

## 8. Weryfikacja wizualna: proporcjonalna do zmiany

- Jeżeli środowisko udostępnia przeglądarkę, uruchom interfejs i sprawdź dotkniętą zmianą ścieżkę użytkownika. Dla zmian układu wykonaj bramkę `ui-layout-regression-guard`, w tym stany danych z sekcji 3.
- Zwróć uwagę na wyrównanie, odstępy, puste obszary, duplikaty, nachodzenie elementów, przewijanie poziome, czytelność, brakujące obrazy, focus oraz stany interakcji. Przy zmianach wpływających na ładowanie sprawdź Core Web Vitals, jeśli narzędzia są dostępne.
- Kompatybilność z Chrome, Firefox, Safari i Edge weryfikuj według ryzyka oraz dostępnych narzędzi; nie deklaruj przetestowania przeglądarki, której nie uruchomiono. Nie dodawaj polyfilli bez potrzeby. Nowsze selektory (np. `:has`) stosuj z bezpiecznym zachowaniem bez wsparcia.

## 9. Decyzje projektowe

- Jeśli wybór UX jest nieoczywisty i istotny, korzystaj z istniejących badań, standardów W3C/WCAG, dokumentacji design systemu oraz sprawdzonych analiz NN/g lub Baymard, **gdy źródła są dostępne**. Nie przeszukuj internetu dla każdej drobnej poprawki CSS.
- Odróżniaj wyniki badań od opinii i konwencji; uwzględniaj rynek, język i odbiorców projektu. Nie wymyślaj danych o zachowaniu użytkowników. Profile odbiorców bez badań opisuj jako założenia robocze do weryfikacji.
- Gdy brak mocnych dowodów, wybierz najprostsze rozwiązanie zgodne ze wzorcem projektu i wskaż założenie, zamiast dodawać rozbudowaną alternatywną architekturę.
