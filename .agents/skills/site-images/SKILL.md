---
name: site-images
description: "Dobór, generowanie, rekonstrukcja, optymalizacja i podmiana obrazów witryny: spójny brief stylu, manifest pochodzenia, formaty WebP/AVIF, miniatury i warianty responsywne, ALT i podpisy, powiązania w CMS oraz weryfikacja wizualna. Użyj przy uzupełnianiu brakujących zdjęć, wymianie galerii lub ilustracji. Nie używaj do ikon interfejsu ani logotypów."
---

# Obrazy witryny

Obowiązują `AGENTS.md` i zasady obrazów z `ui-ux-quality`. Styl obrazów wynika z bieżącego `szablon/` i branży projektu, nie z poprzednich wdrożeń.

## 1. Galeria ze strony źródłowej: decyzja z pytania startowego

Jeśli projekt ma stronę źródłową z galerią, sprawdź odpowiedź na pkt 1b pytania startowego z `AGENTS.md` (zadanie, `in-spac.md` lub „Ustalenia startowe” w `docs/integracja.md`). Bez zapisanej odpowiedzi zadaj pytanie raz i ją zapisz; do tego czasu nie generuj zdjęć galerii.

- **1b = tak (zdjęcia na świeżo):** każde zdjęcie istniejącej galerii obejrzyj i wygeneruj jako nowy plik o tym samym temacie i podobnym kadrze, bez znaków wodnych, logotypów i napisów, w spójnym stylu serii (sekcja 3). Zachowaj powiązanie nowy plik → oryginał (ścieżka, SHA-256) w manifeście, ALT i kolejność w galerii. Stare adresy obrazów mogą przekierowywać 301 do nowych plików. Gdy środowisko nie ma generatora, zgłoś to, tymczasowo użyj zoptymalizowanych oryginałów i oznacz zadanie jako niewykonane.
- **1b = nie (oryginały):** użyj oryginalnych plików w granicach praw właściciela, tylko zoptymalizowanych (format, wymiary, miniatury, warianty responsywne), bez zmiany ich treści.

## 2. Kolejność źródeł pozostałych obrazów

1. Rzeczywiste zdjęcia właściciela i materiały dostarczone w projekcie.
2. Zdjęcia ze starej witryny właściciela (w granicach jego praw), z zachowaniem powiązania z oryginałem.
3. Legalne zasoby z licencją pozwalającą na użycie komercyjne (np. CC0 lub domena publiczna z serwisu, który podaje autora i licencję). Licencję sprawdź na stronie źródłowej w dniu pobrania i zapisz w manifeście: autora, nazwę i adres licencji, stronę źródłową, adres pobrania, datę sprawdzenia, SHA-256 i dane aparatu z EXIF (jeśli są; pomagają odróżnić zdjęcie od renderu). Licencja na zdjęcie nie daje praw do widocznych znaków towarowych ani wizerunku osób: wybieraj ujęcia bez rozpoznawalnych twarzy, logotypów i tablic rejestracyjnych.
4. Ilustracje generowane, **tylko gdy środowisko faktycznie udostępnia generator**. Bez niego opisz brak (temat, kadr, proporcje, miejsce użycia) i nie deklaruj wygenerowania.

**Zakres:** zmieniaj tylko obrazy wskazane w zadaniu (np. kadry slidera). Skrypt, który przetwarza cały katalog, ogranicz do tych plików; przed commitem sprawdź w `git status`, że inne obrazy (np. zdjęcia sekcji, obraz udostępniania w mediach społecznościowych) są bez zmian, a przypadkowo zmienione przywróć.

Nie przedstawiaj ilustracji generowanych jako zdjęć realizacji, zespołu lub produktów firmy i nie dodawaj ich do galerii rzeczywistych prac bez wyraźnej dyspozycji właściciela. Nie rysuj logotypów, złożonych ikon ani ilustracji ręcznie w SVG/CSS.

## 3. Brief i spójność

- Przed generowaniem zapisz wspólny brief serii: światło, paleta zgodna z szablonem, realizm materiałów, perspektywa, brak tekstu, logotypów i znaków wodnych, brak rozpoznawalnych osób i marek.
- Każda strona lub temat dostaje odrębny kadr; nie powtarzaj tego samego obrazu na wielu stronach usług. Dla dużych zbiorów (np. setki artykułów) przypisuj ilustracje do ograniczonej liczby tematów, jawnie i powtarzalnie.
- Sprawdź merytoryczną poprawność obrazu dla branży (właściwe elementy, bezpieczne zachowanie ludzi, realistyczne proporcje). Wadliwe kadry poprawiaj kolejną iteracją i zapisuj historię zmian.
- Realizm: obraz generowany ma wyglądać jak naturalne zdjęcie z aparatu (światło dzienne, głębia ostrości, drobne niedoskonałości, zwyczajne otoczenie), a nie jak gładki render. Geometria i skala produktu muszą zgadzać się z dokumentami (wymiary, liczba elementów, sposób użycia).
- Obraz nie może zawężać ani zmieniać faktów z treści: gdy oferta ma kilka wariantów (kolorów, rozmiarów, zastosowań), zdjęcie jednego wariantu nie może sugerować, że jest jedynym, a tekst obok nie powinien opisywać szczegółów widocznych tylko na ilustracji.
- Rekonstrukcja starych zdjęć (np. usunięcie znaków wodnych, poprawa jakości): zachowaj temat i powiązanie każdego obrazu z oryginałem.

## 4. Pliki i formaty

- Format docelowy WebP (lub AVIF, gdy serwer i CMS go obsługują), rozsądna jakość, metadane usunięte. Przykładowe rozmiary: główny obraz 1200x800 lub zgodnie z proporcjami w szablonie, miniatura około połowy szerokości.
- Warianty responsywne (np. 480/768/1080 px) generuj skryptem projektu do osobnego podkatalogu i podawaj przez `srcset`/`sizes`, zachowując ścieżkę oryginału w bazie, aby nie wymagać migracji SQL. Opisz, jak odtworzyć warianty po podmianie pliku przez FTP.
- Zawsze jawne `width` i `height` (lub `aspect-ratio`), `loading="lazy"` poza obrazem LCP, który ładuje się od razu. Obrazy ukryte na danej szerokości nie powinny się pobierać.
- Banery i nagłówki szerokie wymagają osobnego, panoramicznego kadru, zamiast przycinania obrazu 3:2 do wąskiego pasa. Na telefonie odwrotnie: pionowy kadr tła banera i osobne kadry miniatur wyświetlanych w innej proporcji, podawane przez `<picture>` (`web-performance`, sekcja „Obrazy”).
- Jakość i maksymalna szerokość zależą od roli obrazu (tło pod gradientem może być lżejsze niż zdjęcie produktu). Każdą obniżkę jakości porównaj wizualnie w powiększeniu, szczególnie faktury.
- Obraz udostępniania (Open Graph) przygotuj osobno (np. 1200x630) i wersjonuj w adresie, aby serwisy społecznościowe pobrały nowy plik po zmianie.
- Nieużywane warianty usuwaj z repozytorium i z listy plików wdrożenia; w instrukcji FTP wymień pliki do skasowania na serwerze.
- Surowe pliki generatora i oryginały trzymaj poza pakietem WWW (np. `.local/`).

## 5. Manifest pochodzenia

Dla każdego nowego lub zmienionego obrazu zapisz w manifeście (np. `migrations/generated-images.json`): ścieżkę pliku i miniatury, wymiary, SHA-256, źródło (oryginał właściciela, licencja, generator), opis lub prompt, temat, ALT, docelowe rekordy CMS i datę. Manifest służy do audytu i ponownego odtworzenia, nie jest publiczny.

## 6. CMS i treść

- Obrazy rejestruj w istniejącej bibliotece mediów i polach rekordów (obraz, ALT, podpis). ALT opisuje treść obrazu w kontekście strony; dekoracyjne mają pusty ALT.
- Podpisy na stronie opisują temat ujęcia, bez technicznych dopisków („wygenerowano”, nazwy plików, etykiety partii), chyba że właściciel chce jawnego oznaczenia ilustracji poglądowych. Usunięcie takiego oznaczenia na życzenie właściciela nie zmienia zasady: ALT i tekst obok nie przedstawiają ilustracji jako zdjęcia realizacji lub produktu firmy, a pochodzenie zostaje w manifeście.
- Zdjęcie powtórzone obok karty lub linku z tym samym tekstem ma pusty ALT (unika powielonej nazwy dostępnej, którą zgłaszają audyty dostępności).
- Podmiana masowa przez migrację (`cms-db-migration`): zachowaj obrazy wybrane wcześniej przez właściciela, edytowane albumy i opisy; ponowienie nic nie zmienia. Stare pliki usuwaj fizycznie dopiero po zastąpieniu wszystkich powiązań i potwierdzeniu, a w instrukcji FTP przypomnij, że wgranie nowych plików nie kasuje starych na serwerze.
- Stare adresy obrazów (np. z poprzedniej witryny) mogą przekierowywać 301 do nowych plików, tylko gdy plik docelowy istnieje.

## 7. Weryfikacja

- Każdy obraz zwraca 200 z właściwym typem MIME i daje się zdekodować; brak 404 w konsoli.
- Weryfikacja **wizualna**, nie tylko istnienie plików: obejrzyj obrazy w miejscu użycia na telefonie i desktopie, w tym kadrowanie (`object-position`) i czytelność podpisów na obrazie.
- Wpływ na wydajność: rozmiary przesyłanych plików i LCP zmierzone, gdy narzędzia są dostępne.
- Raport: liczba i przeznaczenie obrazów, źródła, co wygenerowano, co wymaga zastąpienia prawdziwymi zdjęciami właściciela.
