# Integracja CMS przedszkola

## Ustalenia startowe

10.12.2026 właściciel potwierdził import treści i zdjęć podstron z publicznej witryny https://kubuspuchatek-grodzisk.pl/. Strona główna zachowuje treść z katalogu `szablon/`. Metadane podstron są tworzone z aktualnych tytułów i treści CMS. Ilustracja nawigacyjna może być wygenerowana dla widoków bez zdjęcia. Albumy zachowują zdjęcia ze źródła.

## Migracja

- Inwentaryzacja przeszła po odnośnikach z menu, ofert, archiwów, galerii, listy filmów i podstron. Źródło nie udostępniało mapy witryny. Import obejmuje 1176 podstron dostępnych z tych odnośników, w tym 699 wpisów dla rodziców, 418 albumów, 15 profili kadry, 13 wpisów kroniki i 11 stron filmów. Strona główna pochodzi z szablonu.
- Archiwalne jadłospisy pozostają przy swoich wpisach. Nowy jadłospis startuje bez daty i opisów dań. Kolacja jest domyślnie ukryta. Podwieczorek z szablonu ma własne ustawienia.
- 4955 zdjęć i obrazów zapisano jako WebP. Podstrony dokumentów zachowują trzy pliki źródłowe. Dwa z nich były obrazami mimo rozszerzeń `.php` i `.docx`, więc dostają poprawny typ i rozszerzenie. Filmy odtwarzają się przez osadzenia oryginalnych materiałów YouTube.
- Stare adresy pięciu stron z końcówką `.php` przekierowują kodem 301 na odpowiedniki bez rozszerzenia. Stare odnośniki albumów `/galeria.php?id=…` prowadzą do `/galeria/…`. Zachowano pozostałe poprawne adresy archiwum, a zmienione ścieżki filmów, dokumentów i obrazów mają odpowiedniki. Przekierowania zachowują parametry kampanii.
- CMS korzysta z mechanizmu logowania, panelu, biblioteki mediów, menu i dostępu do danych ze wzorca. Dane i pliki poprzedniego klienta nie trafiły do instalacji. Katalogi źródłowe zachowano w repozytorium i zweryfikowano ich sumy SHA-256 po pracy.

## Obsługa panelu

W „Podstrony → O przedszkolu” pole „Zdjęcie w treści” steruje zdjęciem przy zajęciach. Można wybrać plik z Mediów, wgrać nowy, opisać go tekstem alternatywnym lub usunąć wybór. Zmiana jest widoczna po zapisie. Domyślna ilustracja ma warianty 480 i 900 px. Wybór zapisuje się w `about_activities_image` w tabeli `settings`. Jeśli tekst po edycji nie wydziela osobnej sekcji zajęć, zdjęcie wyświetla się przy pierwszej sekcji opisowej.

Jeśli bezpośrednią stroną nadrzędną jest „Oferta edukacyjna”, edytor udostępnia pole „Ikona na liście ofert” z podglądem. Wariant domyślny wynika z adresu podstrony. Można go przywrócić, wybierając opcję „Domyślna”. Ręczny wybór jest zapisywany jako `offer_icon_<id>` w `settings`. Ikony pochodzą z Lucide 0.468.0 (ISC).

- **Strona główna** zawiera przełączniki dla powitania, skrótów, sekcji o przedszkolu, aktualności, jadłospisu i ważnych informacji. W sekcji **Ważne informacje** można dodać, edytować, pokazać, ukryć i trwale usunąć każdą kartę. Treść przyjmuje podstawowe formatowanie HTML. Karty zapisują się niezależnie od ogólnych ustawień strony głównej. Jeżeli wszystkie karty są ukryte lub usunięte, sekcja znika ze strony publicznej.
- **Jadłospis** pozwala podać zakres dat i wybrać tabelę lub grafikę. Tabelę wypełnia się od poniedziałku do piątku. Każdy posiłek ma osobny przełącznik widoczności i godziny. Pod tabelą można dodać informację o alergenach. Grafikę można wgrać z dysku lub wybrać z biblioteki. Zapis aktywnego formatu zachowuje dane drugiego formatu. Oba warianty otwierają się w oknie dialogowym na stronie głównej. Adres `/jadlospis` pokazuje tę samą treść i działa także bez JavaScript.
- **Ustawienia** to wspólny formularz danych przedszkola. Zastępuje pola kontaktowe w edycji strony głównej. Dane początkowe potwierdzono ponownie 10.12.2026 na stronie [Kontakt](https://kubuspuchatek-grodzisk.pl/kontakt.php).
- **Podstrony** umożliwiają wyszukanie wpisów, edycję treści, zmianę publikacji i edycję SEO. Importowane adresy są stałe. **Menu** i **Media** służą do obsługi odnośników oraz zdjęć.
- Pole „Na stronie” ustawia liczbę podstron na liście. Domyślnie panel wyświetla 25 wyników. Przeglądarka zapamiętuje wybór przez rok. Zmiana limitu zachowuje kategorię i wyszukiwanie, a listę otwiera od pierwszej strony.
- W polu „Sortuj” wybierz kolejność według nazwy (tytułu) lub daty w dowolnym kierunku. „Domyślnie” przywraca poprzedni porządek panelu. Jeśli brakuje daty wpisu, panel sortuje po dniu dodania do CMS i pokazuje go z dopiskiem „Dodano”. Dla materiałów przeniesionych ze starego serwisu może to być dzień importu. Przy jednakowych datach lub tytułach o kolejności decyduje identyfikator. Zmiana sortowania otwiera pierwszą stronę wyników. Filtry i kolejność są zapisane w adresie listy oraz w odnośnikach do edytora. Sortowanie nie wpływa na kolejność na stronie publicznej.
- W „Podstronach” przycisk „Usuń” dotyczy tylko danego wiersza. „Zaznacz stronę” obejmuje dostępne pozycje z bieżącej strony wyników. Aby wybrać wszystkie pasujące podstrony, ustaw najpierw „Wszystkie” w polu „Na stronie”. Zmiana filtrów lub strony wyników rozpoczyna nowe zaznaczenie.
- „Usuń na stałe” usuwa wskazane podstrony, przypisania do grup, statystyki, przekierowania i powiązane wpisy menu oraz aktualizuje ręczny wybór aktualności. Sprawdź osobno odnośniki wpisane w treści. Zdjęcia zostają w Mediach. Niezaznaczone podstrony podrzędne tracą przypisanie do usuniętej strony. Panel chroni stronę główną, główne strony Galerii i aktualności („Dla rodziców”) oraz Plan zajęć. Albumami zarządza się w „Galeriach”.

## Obrazy

- `uploads/import/` zawiera zoptymalizowane kopie publicznych zasobów witryny źródłowej. Powiązania starych URL-i z nowymi zapisano w tabeli `asset_redirects` w pakiecie instalacji SQL.
- `utils/images/klocki.webp`, 800 × 533 px, SHA-256 `31090d5a4f3c9e0d625b5bebe06736899b61bd09109f8270b13a77f585758a8f`. Ilustracja z ImageGen z 10.12.2026. Drewniane klocki, książka i kredki w palecie szablonu. Używana dekoracyjnie z pustym ALT w nagłówkach list bez własnej fotografii.

## Weryfikacja lokalna

- Apache i PHP 8.4 z MariaDB 11.8. Sprawdzono czystą instalację z SQL i SQL.gz, odpowiedzi 200 oraz canonical dla 1176 stron, odpowiedzi 301 ze starych adresów, prawdziwe 404 i blokadę katalogów prywatnych. Po włączeniu indeksacji mapa zawierała 1176 unikatowych adresów.
- Chromium przy szerokościach 320, 360, 390, 720, 768, 1024 i 1440 px. Sprawdzono brak poziomego przewijania na reprezentatywnych podstronach, pustym i wypełnionym jadłospisie oraz w panelu. Porównano zrzuty szablonu i CMS przy 390 i 1440 px. Zweryfikowano menu bez JavaScript, obsługę dotyku oraz fokus po naciśnięciu Escape.
- Potwierdzono logowanie, weryfikację tokenu formularza, publikację podstrony ze zdjęciem, zapis ważnych informacji oraz niezależną widoczność posiłku i godziny. Dane testowe usunięto z lokalnej instalacji po zakończeniu.
- Lighthouse 13.8 w warunkach lokalnych. Strona główna mobilnie uzyskała 100/100, LCP 1,5 s i CLS 0 po wczesnym ustawieniu stanu menu i nadaniu wymiarów ilustracji. Wyjściowy szablon osiągnął 84/100 i CLS 0,323. Próby strony głównej i kontaktu w trybie desktop oraz galerii w trybie mobilnym uzyskały 100/100. Wyniki są pomiarami laboratoryjnymi, bez ruchu produkcyjnego.

Aktualizację jadłospisu sprawdzono w Chromium przy 320, 360, 390, 720, 768, 1024 i 1440 px. Sprawdzono poprzedni zapis „tydzień od poniedziałku”, walidację dat, zachowanie danych po zmianie formatu, wgranie pliku, wybór z biblioteki, przewijanie tabeli, zamknięcie i powrót fokusu oraz przejście na `/jadlospis` bez JavaScript. Porównano zrzuty widoku mobilnego przed zmianą i po zmianie. Oddzielny import potwierdził czystą instalację i powtarzalność migracji kontaktu.


Zarządzanie kartami sprawdzono w Chromium przy szerokościach 320, 360, 390, 720, 768, 1024 i 1440 px. Sprawdzono dodanie, edycję, pokazanie, ukrycie i usunięcie z potwierdzeniem oraz walidację pustej karty. Porównano zrzuty widoku desktopowego i sprawdzono, że po ukryciu kart rzędy wykorzystują dostępną szerokość. Osobna baza testowa pozwoliła sprawdzić również stan bez widocznych kart.


Nagłówek zweryfikowano w Chromium przy 320, 360, 390, 720, 768, 1024 i 1440 px. Sprawdzono przewijanie w dół i w górę, rozwijanie menu na niskim ekranie, obsługę dotykiem i klawiaturą, odnośnik pomijający menu oraz układ bez JavaScript. Porównano zrzuty nagłówka przed zmianą i po niej.


## Ponowny audyt źródła

10.12.2026 ponownie pobrano 1176 stron osiągalnych z menu, list i treści, łącznie ze stroną główną. Jeden dodatkowy wpis odnaleziono po zakodowaniu znaku zapytania obecnego w jego odnośniku. Poprawiona instalacja zawiera 1176 podstron oraz stronę główną z szablonu. Źródłowe `sitemap.xml` i `robots.txt` odpowiadają kodem 404, więc zakres ustalono z publicznych odnośników.

Porównanie treści i multimediów wykazało pominięcia w 12 istniejących rekordach. Wgrano 54 pliki WebP, uzupełniono podpisy albumu, odnośnik do „Dni otwartych” oraz odnośnik do wyznaczania trasy w Mapach Google. Trzy fotografie z albumu miały niedostępne pełne wersje. Użyto miniatur dostępnych u źródła. Archiwalny dokument `/images/newsy/9a5f833db07316ae5719aa5fe5e6b7ec.docx` nadal zwraca 404 u źródła.

Lokalny Apache zwrócił 200 dla wszystkich 1177 stron i 9613 różnych adresów zasobów. Sprawdzono adresy uzupełnionych obrazów, pełne treści wpisów, odnośniki oraz migrację na czystej instalacji. Ponowny import pominął już wykonaną migrację, a test ze zmienioną treścią wejściową pozostawił ją bez zmian.

Pełny import po audycie sprawdzono na MariaDB 10.3.39 i MySQL 8.0.46. Porównanie z aktualizacją ukończonego etapu podstawowego potwierdziło 1177 podstron, 4955 obrazów i 9845 przekierowań plików.

Biblioteka mediów grupuje zdjęcia i pliki dźwiękowe bez zmiany ich adresów. Wydzielono 100 grafik jadłospisów z importu. Najnowsza trafiła do kategorii wybieranej przez panel przy dodaniu jadłospisu, a 99 historycznych do odrębnej kategorii. Publiczne wpisy i przekierowania zachowały odwołania do tych plików.

Trzy szablony tabeli odtwarzają tygodnie 12-16, 19-23 i 26-30 października 2026 z publicznych grafik. Wczytanie szablonu uzupełnia formularz, a publikacja następuje przy zwykłym zapisie.

Edycja kart na stronie głównej korzysta z istniejącego TinyMCE z uproszczonym paskiem. Dodatkowe ikony dostarcza Lucide 0.468.0 (licencja w `utils/vendor/lucide/`). Treść nieedytowanej karty zachowuje oryginalny HTML, również przy zmianie samego układu lub ikony.

W sekcji **Strona główna → Ważne informacje** ustaw kursor w treści karty, wybierz „Wstaw datę”, wskaż dzień i zatwierdź. Na kartce pojawią się dzień miesiąca, polski skrót miesiąca i dzień tygodnia. Kliknij kartkę, aby zmienić albo usunąć datę. Po sprawdzeniu podglądu zapisz kartę. Daty wpisane w zwykłym tekście i okres widoczności pozostają niezależne.

Data wydarzenia jest częścią treści w `home_notices.content`. Nowe kartki zapisują pełną datę w `data-event-date`. Przy zmianie starej kartki bez roku edytor wyświetla jej podgląd i czeka na wybór pełnej daty. TinyMCE używa dołączonej wtyczki `noneditable`, więc każdy element można zaznaczyć w całości. Filtr treści dopuszcza klasy kartki i jej opisu tylko przy zapisie „Ważnych informacji”.

Grupa podstrony jest filtrem organizacyjnym panelu. Strona nadrzędna oraz publiczny adres pozostają niezależnymi ustawieniami.

Statystyki zapisują wyłącznie dzienne sumy odsłon stron CMS, w strefie Europe/Warsaw. Pierwsze otwarcia wliczają się po instalacji tabeli. Licznik nie korzysta z danych użytkownika, cookies ani zewnętrznych usług.

Publiczne podstrony korzystają z pełnej szerokości głównego kontenera. Paginacja zachowuje adres listy i używa dotychczasowego parametru `strona`.

Albumy korzystają z lokalnego PhotoSwipe 5.4.4 (licencja MIT). Widok listy używa istniejących miniatur, a pełne pliki są pobierane przy otwarciu podglądu. Bibliotekę ładuje tylko podstrona ze zdjęciami do powiększenia.

Pomiar rozmiaru obrazów objął 9612 WebP po imporcie. Mediana to 29 205 B, a największy plik ma 338 742 B. Porównano 33 oryginały albumów o wielkości co najmniej 192 KiB. Ponowny zapis testowanych plików przy zachowaniu rozdzielczości nie dał zarazem co najmniej 15% oszczędności i PSNR co najmniej 36 dB. Zachowano pliki i 4657 istniejących miniatur.

Dane rozmiarów dla podglądu znajdują się wewnątrz artykułu, dzięki czemu po artykule zachowany jest odstęp przed listą podstron.

Grafiki jadłospisów otrzymały tytuły z ogłoszeń źródłowych. Aktualizacja zapisuje podpis, gdy pole biblioteki jest puste, więc zachowuje nazwy właściciela.

Zastąpiono osobny filtr grup wspólną nawigacją kategorii. Ręczne przypisanie ma pierwszeństwo przed automatycznym przypisaniem na podstawie położenia podstrony. Nadal nie zmienia adresu ani jej miejsca w menu.

Limit rekordów mediów jest preferencją przeglądarki. Widok wszystkich plików korzysta z leniwego ładowania miniatur, a szczegóły są pobierane dla otwartego pliku. Zaznaczenie masowe wysyła listę identyfikatorów w pojedynczym polu, z pominięciem limitu liczby pól formularza PHP.

Sekcja aktualności na głównej czerpie dane z opublikowanych podstron bezpośrednio pod „Aktualnościami”. Domyślnie pokazuje dwie najnowsze. Tryb ręczny zachowuje zaznaczenia i pomija artykuły po ich ukryciu.

Podgląd edytora korzysta z publicznych stylów, a do wypełnienia przykładu pobiera tekst z bieżącego formularza. Zmiana wariantu w edytorze trafia na stronę po zapisaniu karty.

Podstrona `/przedszkole` porządkuje istniejące akapity według tematów. Jeśli w CMS ustawiono zdjęcie główne, ma ono pierwszeństwo przed ilustracją sali. Wstęp używa krótkiego opisu CMS lub pierwszego zwięzłego akapitu.

Ilustracje poglądowe wygenerowano w ImageGen 10.12.2026 dla `/przedszkole`. Przedstawiają przykładową przestrzeń i przybory do zajęć.

| Plik w `utils/images/przedszkole/` | Wymiary | SHA-256 | Opis i użycie |
|---|---:|---|---|
| `sala-1200.webp` | 1200 × 800 | `fe5f4ad1dba458516216174cb5b67cb972471fc25c7eb41b47366ea6f25c5991` | Ilustracja sali zabaw z książkami i drewnianymi zabawkami, nagłówek |
| `sala-640.webp` | 640 × 427 | `09dfda2da06d30d4c9c5cd997254036331b3c254c828c10f2e2904d071cf4716` | Węższy wariant ilustracji sali |
| `zajecia-900.webp` | 900 × 600 | `e53eadf49be57ea65ec1d0437ae76b0278b2f7b24efdd4268540d524247b9559` | Ilustracja stołu do zajęć z ksylofonem i papierowym kolażem, sekcja zajęć |
| `zajecia-480.webp` | 480 × 320 | `2580ba4383c4727566c5f1e8642c7ee3e48f9d864b2724f1b0d759b60e27ce18` | Węższy wariant ilustracji zajęć |

Podgląd szablonów i publiczny jadłospis renderują tę samą tabelę. Trzy szablony bazują na październikowych grafikach. Tygodniowa macierz używa osobnej kolumny owoców i zachowuje godziny oraz widoczność posiłków. Wczytanie wzoru nie zmienia dat obowiązywania.

Wgrywanie w bibliotece otwiera się przez przycisk w nagłówku lub rozwijany formularz. Filtry i lista są dostępne od razu po wejściu do sekcji.

Oferta na `/oferta-edukacyjna/` pobiera karty z opublikowanych podstron. Zachowuje treść redakcyjną i porządkuje istniejące listy w widoczne sekcje. Zdjęcie ustawione w CMS zastępuje domyślną ilustrację w nagłówku.

Ilustrację Oferty wygenerowano w ImageGen 10.12.2026. Przedstawia stolik z drewnianą układanką, pomocami do liczenia i kredkami, w naturalnym świetle i błękitno-kremowej palecie.

| Plik | Wymiary | SHA-256 |
|---|---:|---|
| `utils/images/oferta/zajecia-1200.webp` | 1200 × 800 | `95f1bd30bc1dd0c7d797ebd7e36a54c5b15a8352d178dc7f21853e0adaac0a8f` |
| `utils/images/oferta/zajecia-640.webp` | 640 × 427 | `207150864aed7c399493763ae525c6253dfbc067d3f0ce4478c1165796f5dfd8` |

Dane w zakładce **Ustawienia** są wspólne dla Kontaktu i stopki. Miejscowość w logo jest pobierana z wiersza zawierającego kod pocztowy. Po zapisie trasa korzysta z adresu placówki, chyba że podano osobny link do mapy. Zdjęcie i dodatkową treść nadal edytuje się w podstronie Kontakt.

W **Ustawieniach** w części „Dane kontaktowe” pole „Godziny otwarcia” przyjmuje do 500 znaków. Kolejne dni i wyjątki można wpisać w oddzielnych wierszach. Dopóki brakuje klucza `opening_hours`, panel i witryna odczytują rozpoznany opis godzin z opublikowanej strony „O przedszkolu”. Gdy opis nie pasuje do importu, pole pozostaje puste. Po zapisie Kontakt i stopka korzystają z ustawienia, również gdy pole wyczyszczono. Opis w „O przedszkolu” nadal edytuje się osobno.

Numer rachunku pochodzi początkowo z importu. Od pierwszego zapisu pierwszeństwo ma `bank_account` w tabeli `settings`, także gdy pole wyczyszczono. Panel sprawdza długość i format polskiego rachunku. Przed zapisem zweryfikuj dane odbiorcy. Przy pierwszym zapisie `contact_sources` zachowuje wzorce z importu i dotychczasowe wartości kontaktowe. Podczas wyświetlania `KubusContactReferences` zastępuje rozpoznane kopie w tekstach, m.in. w RODO i opłatach. Treści zapisane w edytorze, załączone pliki i odrębne adresy nauczycieli pozostają bez zmian.

W **Ustawieniach** w części „Ochrona przed botami” osobno zaznacz „Ukryj adresy e-mail” i „Ukryj numery telefonów”. Do pierwszego zapisu domyślnie działa dotychczasowe maskowanie e-maila (`protect_email`), a oba telefony są jawne (`protect_phone`). Po odznaczeniu danej opcji jej odnośniki są dostępne od razu.

Wpisuj dane w zwykłej kolejności. `CmsContactLinks` odwraca znaki podczas wyświetlania w stopce, w Kontakcie, tekstach strony głównej, kartach ważnych informacji i treści HTML podstron. Ochrona obejmuje odnośniki pocztowe i telefoniczne, e-maile wpisane jako tekst oraz rozpoznane numery placówki. Opis meta pomija chronione dane. Po najechaniu, użyciu Tab lub dotknięciu skrypt odsłania tylko wybraną pozycję i tworzy link `mailto:` lub `tel:`. Drugie dotknięcie otwiera pocztę albo aplikację telefonu. Bez skryptu dane można odczytać po najechaniu lub ustawieniu fokusu. Maskowanie utrudnia proste automatyczne zbieranie danych. Skrypt odwracający znaki lub symulujący interakcję może je odczytać.

Ilustrację Kontaktu wygenerowano w ImageGen 10.12.2026. Przedstawia przykładową szatnię z drewnianą ławką i otwartymi drzwiami, w naturalnym świetle z brzoskwiniowymi akcentami.

| Plik | Wymiary | SHA-256 |
|---|---:|---|
| `utils/images/kontakt/powitanie-1200.webp` | 1200 × 800 | `88b993182d96390b1135a3d0181d6692a6eaab9050587b2d6e3239fa6d9ffaa3` |
| `utils/images/kontakt/powitanie-640.webp` | 640 × 427 | `071eb78870f8440f0bde69967ee3e100570c8fb03eb70a939894ddbb7152d989` |

Na `/kontakt#dojazd` początkowym celem jest aktualny adres kontaktowy lub adres z zapisanego odnośnika do Map Google. Formularz przekazuje wpisane adresy do Map Google i aktualizuje osadzenie. Bez JavaScript otwiera tę samą trasę w pełnym widoku Map Google. Moduł nie wymaga klucza ani zapisu adresu wyjazdu w CMS.

Próba dojazdu z dworca w Grodzisku Mazowieckim wyświetliła trasę samochodową w osadzonej mapie. Sprawdzono szerokości 320, 360, 390, 768, 1024 i 1440 px, powiększenie 200%, obsługę dotykiem, fokus po wyznaczeniu trasy i wysłanie formularza bez JavaScript.

## Poprawki z 11 grudnia 2026

- Zwiększono odstępy bez przewijania w poziomie na szerokościach 320–1920 px.

- Sprawdzono cień przed przewinięciem, po przewinięciu i po powrocie na górę.

- Ujednolicono widoczny podpis logo i jego nazwę dostępną z nagłówkiem.

- Na MariaDB porównano pełny import z aktualizacją starszej bazy, powtórzono import i sprawdzono zachowanie ręcznie zmienionego wpisu.

- Na stronie zajęć plastycznych przywrócono powiązanie podpisów z trzema pierwotnymi fotografiami i sprawdzono nawigację PhotoSwipe.

- Religia korzysta z fotografii źródłowej i widoku dopasowanego do małego ekranu. Sprawdzono przekierowanie 301 do strony kanonicznej i powiększenie zdjęcia.

- Sprawdzono trzy strony i zwykły album galerii. Indywidualna grafika zapisana w CMS ma pierwszeństwo przed ilustracją poglądową.

Ilustracje poglądowe sekcji wygenerowano w ImageGen 11.12.2026 i wyeksportowano w dwóch rozmiarach WebP.

| Plik | Rozmiar | SHA-256 |
| --- | --- | --- |
| `utils/images/sekcje/dla-rodzicow-1200.webp` | 1200 × 800 | `4ab6a58a9a929cec01456b82f11aa7d650c8315489ef220b76680f5ed8e051fe` |
| `utils/images/sekcje/dla-rodzicow-640.webp` | 640 × 427 | `20960da76ed63c04034b896cc84192bb6f225196390fa75cccc6c48a4ae3492c` |
| `utils/images/sekcje/dokumenty-1200.webp` | 1200 × 800 | `b728802d22464b3dc8261b65467da6329cc70758b26f218dc5103500fd120c83` |
| `utils/images/sekcje/dokumenty-640.webp` | 640 × 427 | `6fda7a8bb32bcaf18696f8bb143cc59f5c477f1fbf110c560286c73c2b5520e5` |
| `utils/images/sekcje/galeria-1200.webp` | 1200 × 800 | `f7a81e862784f2386250e2f0e554d96b313d0aef4678bed3c7a33d4becf520a0` |
| `utils/images/sekcje/galeria-640.webp` | 640 × 427 | `add19a4aba2e0fc224482f472fddc985c714dff40f2bb1b1ef8712ec772dcac8` |

Ilustracje poglądowe Kadry pedagogicznej, Kroniki i Orkiestry Kubusia Puchatka wygenerowano 11.12.2026 (OpenAI Images, model `gpt-image-2.5-sunburst`, 1536 × 1024 PNG) i wyeksportowano w dwóch rozmiarach WebP. Przedstawiają przykładowe przedmioty, bez osób, tekstu i logotypów: stół nauczycieli z drewnianymi figurkami, album z rysunkami dzieci oraz kącik muzyczny. Nie są zdjęciami przedszkola.

| Plik | Rozmiar | SHA-256 |
| --- | --- | --- |
| `utils/images/sekcje/kadra-1200.webp` | 1200 × 800 | `9dd419861892303fb7b08ce05846fe81cfcb4a0b6b7095d884896bce4664c65b` |
| `utils/images/sekcje/kadra-640.webp` | 640 × 427 | `59ea42efa27283ecec068ccf296f46bc82cfcc719c96247fefdfbc865819df3b` |
| `utils/images/sekcje/kronika-1200.webp` | 1200 × 800 | `3917cc26a0c0564b833d361d7d3580ef992f95ed3b45046d456099013a5af1f4` |
| `utils/images/sekcje/kronika-640.webp` | 640 × 427 | `5a3aa4b329eef8492cd76c96f90633d2eeb215fd7908d6de0300439fbffa7979` |
| `utils/images/sekcje/orkiestra-1200.webp` | 1200 × 800 | `7dadc9ab0db2f52dda4960ec42d12042cf8970b8335cba27b9ff15a1affaf0c3` |
| `utils/images/sekcje/orkiestra-640.webp` | 640 × 427 | `33586ee1360cb0669a4e76cda1f08f7ecef329abedc952461d8a355e64ec3a70` |

Ilustracje przypisuje mapa `$illustratedSection` w `templates/kubus/layout.php` (dokładny adres strony). W danych startowych Kadra i Kronika korzystają z domyślnych ilustracji. Od 15.12.2026 w Orkiestrze zdjęcie główne z CMS ma pierwszeństwo również wtedy, gdy występuje w treści. Zastępuje to wcześniejszą regułę ukrywania powtórzonego zdjęcia w tym nagłówku. Aby wrócić do ilustracji instrumentów, w polu „Zdjęcie w nagłówku” kliknij „Usuń wybór” i zapisz podstronę. Galeria pozostanie bez zmian.

Od 22.12.2026 zakładka **Kadra** edytuje stronę `/kadra-pedagogiczna/kadra-pedagogiczna/` i jej bezpośrednie podstrony w `pages`. Na prośbę właściciela wycofano równoległą edycję pracowników w „Podstronach”. Profile są dostępne wyłącznie w „Kadrze”, także po wejściu przez dawny adres edycji. Zbiorcza strona kadry pozostaje w „Podstronach”, gdzie można zmieniać jej publikację i metadane. Przycisk **Edytuj zdjęcie i opis** zmienia zdjęcie główne i wprowadzenie. Aby przywrócić ilustrację, wybierz **Usuń wybór** i zapisz. Nowe profile trafiają na koniec listy, a adres istniejącego profilu zostaje zachowany po zmianie nazwiska. Jeśli pole krótkiego opisu jest puste, podczas zapisu panel pobiera do 200 znaków z treści profilu. Własny krótki opis ma pierwszeństwo.

Przeciągnięcie profilu za uchwyt lub użycie strzałki zapisuje kolejność w `pages.queue` dla całej kadry. Panel uwzględnia także ukryte profile. Publiczna lista odczytuje opublikowane wpisy w tej kolejności przed podziałem na strony. Jeśli w innym oknie zmienił się skład lub kolejność zespołu, panel odrzuca nieaktualny zapis i prosi o odświeżenie listy.

Ilustrację nagłówka `/filmy` wygenerowano 15.12.2026 w OpenAI Images (PNG 1536 × 1024). Przedstawia drewnianą kamerę i klaps na stoliku w świetle dziennym, w kolorach drewna i szałwii. ALT „Drewniana kamera na statywie i klaps filmowy na stoliku z kredkami”. Własne zdjęcie główne ustawione w CMS ma pierwszeństwo, o ile nie powtarza obrazu z treści. Aby odtworzyć warianty, przeskaluj oryginał 3:2 do szerokości 1200 i 640 px, usuń metadane i zapisz jako WebP z jakością 83.

| Plik | Rozmiar | SHA-256 |
| --- | --- | --- |
| `utils/images/sekcje/filmy-1200.webp` | 1200 × 800 | `a9bcb51f63a4f72dd0f5724ca04c2bee4e459cc63867cfa03f7dc9104afa7dbc` |
| `utils/images/sekcje/filmy-640.webp` | 640 × 427 | `4f90ac6640c5e6dfb4a7f67f7e1647b1846cb2852ee4e1813de29f14873c03b6` |

Treść Orkiestry Kubusia Puchatka podzielono na cztery części ze śródtytułami. Zachowano dosłownie oba akapity wstępu, zdanie o koncercie w Urzędzie Miasta, kolejność 10 zdjęć i 3 filmów. Usunięto powtórzony tytuł strony i podtytuł „instrumentów nie tylko glinianych”, bo powtarzały nagłówek i pierwsze zdanie. Opisy alternatywne zdjęć napisano po obejrzeniu fotografii. Treść przeszła przez `CmsAdmin::cleanHtml()` bez zmian, więc zapis w panelu jej nie zmieni.

Aktualizacja `database/aktualizacje/20261211-orkiestra.sql` zmienia treść tylko wtedy, gdy jej suma SHA-256 odpowiada stanowi z importu, i zapisuje znacznik `migration_20261211_orkiestra` w `settings`. Na MariaDB sprawdzono pełny import od zera, ponowienie aktualizacji („już wykonana”) oraz bazę z treścią zmienioną w panelu (aktualizacja pominięta, zmiana zachowana).

- Sprawdzono cztery tabele i cztery oryginalne grafiki. Wybór szablonu zachowuje datę wpisaną w formularzu. Zapis grafiki potwierdzono w oknie jadłospisu na stronie głównej.

- Sprawdzono cztery warianty, ikony, tekst formatowany, przewijanie długiego podglądu, zamykanie krzyżykiem i klawiszem Esc oraz powrót fokusu.

- Sprawdzono Media w Chromium przy 320, 360, 390, 768, 1024 i 1440 px, w tym listę, szczegóły i usunięcie kategorii z zachowaniem przypisanego pliku.

- Zakładka Galerie zarządza dotychczasowymi albumami w tabeli `pages`, z zachowaniem ich adresów. Aktualizacja dodaje kategorię systemową w `media_categories` i przypisuje do niej pliki galerii bez istniejącego przypisania w `media_assignments`. Na bazie wzorcowej są to 4 657 plików. Po usunięciu albumu lub zdjęcia z albumu plik jest nadal w bibliotece.

Nowy album można zapisać jako szkic lub opublikować. Zdjęcia wgrywane w albumie i wybierane do niego z biblioteki trafiają do kategorii „Galerie”. Wybór istniejącego pliku zmienia jego kategorię w Mediach. W bazie przechowywana jest jedna kategoria pliku. Usunięcie albumu usuwa też jego aliasy i pozycje menu.

Sprawdzono dotychczasowy album, tworzenie i publikację szkicu, zapis zdjęć, dobór z biblioteki, zmianę rozmiaru listy i usuwanie. Import aktualizacji i pełnego pakietu zweryfikowano w odrębnych bazach MariaDB. Ponowny import zachował kategorię przypisaną ręcznie. Przy potrzebie cofnięcia aktualizacji przywróć kopię bazy do osobnej bazy i przełącz konfigurację po sprawdzeniu jej zawartości.

Po zgłoszeniu z phpMyAdmin odtworzono błąd 1064 przy `FOR UPDATE LIMIT 0, 25`. Przypisania zmiennych przeniesiono do `SET` z podzapytaniami, a blokada wiersza pozostaje w instrukcji zapisu kategorii. Na MariaDB 11.8.9 sprawdzono świeży import GZIP, ponowienie aktualizacji po błędzie i po wcześniejszym utworzeniu kategorii oraz komunikat wyniku z dopisanym `LIMIT`.

Albumy są wyłączone z listy, liczników i wyszukiwania w „Podstronach”. Stary adres edycji albumu w panelu prowadzi do zakładki „Galerie”. Podstronę główną `/galeria` nadal można edytować jako zwykłą podstronę, między innymi w celu aktualizacji nagłówka i metadanych.

Usunięto widoczne etykiety ilustracji w widokach O przedszkolu, Oferta, Kontakt, Dla rodziców, Galeria i Dokumenty. Opisy alternatywne są dostępne w znacznikach obrazów, a pochodzenie grafik opisano w manifeście powyżej.

## Logowanie do panelu 14 grudnia 2026

Pole logowania przyjmuje nazwę użytkownika lub adres e-mail zapisany jako `users.login`. W Chromium sprawdzono logowanie w obu formatach i odrzucenie błędnego hasła na kontach testowych.

## PDF i drukowanie jadłospisu

Panel udostępnia eksport, gdy ostatnio zapisany jadłospis ma format tabeli i zawiera widoczne wpisy. PDF i wydruk korzystają z tych samych danych co publiczna tabela. Wydruk używa poziomego formatu A4 i pomija kontrolki panelu.

Biblioteki PDF są ładowane z serwera witryny po kliknięciu przycisku „Pobierz PDF”. Katalog `admin/utils/vendor/meal-pdf/` zawiera jsPDF 4.2.1 oraz jsPDF-AutoTable 5.0.9 na licencji MIT, a także DejaVu Sans 2.37 i tekst licencji Bitstream Vera. Fonty zachowują zestaw znaków oryginału. Usunięto z nich instrukcje rasteryzacji, żeby zmniejszyć rozmiar plików. W Chromium sprawdzono polskie znaki, zapis PDF, układ wydruku i przejście długiego jadłospisu na kolejne strony.

Opcja „Pokaż owoce w jadłospisie” steruje kolumną „Owoce” po zapisaniu tabeli. Stan zapisuje się obok dziennych wpisów w `weekly_menu`. Starsze tabele mają tę opcję domyślnie włączoną, a pusta kolumna jest pomijana.

## Układ strony głównej 14 grudnia 2026

Jadłospis i trzy skróty tworzą jedną siatkę. Niżej są „Ważne informacje”, a następnie blok o przedszkolu i aktualności na wspólnej szerokości kontenera. Układ dopasowuje się po wyłączeniu sekcji w panelu. Okno jadłospisu ma osobny widok w `templates/kubus/meal-dialog.php`.

Na stronie publicznej próg 2000 px oznacza szerokość okna w pikselach CSS. Powyżej tego progu kontener używa limitu 1920 px, a większy bazowy rozmiar czcionki skaluje elementy wyrażone w `rem`. Sprawdzono stronę główną, O przedszkolu, Ofertę, Kontakt, Jadłospis i jego okno w Chromium przy szerokościach 390–3840 px.

Powyżej tego samego progu miś po prawej zajmuje 94% wysokości nagłówka i zachowuje proporcje ilustracji.

## Materiały dla rodziców

Lista w zakładce „Ramowy rozkład dnia” pozwala przestawiać rozkłady uchwytem lub strzałkami. Kolejność zapisuje się po każdej zmianie w `parent_resource_daily_routine_order`. Nowe pozycje trafiają na koniec. Ukryte rozkłady zachowują miejsce, a strona główna wyświetla przyciski opublikowanych rozkładów według tej kolejności.

W zakładce „Ramowy rozkład dnia” można dodać rozkład z własnym tytułem, podpisem grup, nazwą przycisku i tabelą lub dokumentem. Każdy widoczny rozkład ma własny odnośnik, także w mapie witryny. Główny rozkład zachowuje adres `/ramowy-rozklad-dnia` i można go ukryć. Dodatkowe rozkłady mają stałe adresy pod tym adresem i można je usunąć. Wartości są zapisywane osobno w kluczach `parent_resource_daily-routine-*` w tabeli `settings`. Ukrycie rozkładu zamyka publiczny dostęp do jego dokumentu.

Przyciski planu zajęć i rozkładu dnia na stronie głównej otwierają okna z bieżącymi danymi z CMS. Tabela ma akcje „Pobierz PDF” i „Drukuj”. PDF w trybie dokumentu otwiera się w nowej karcie, a pliki Word i ODT można pobrać. Link „Otwórz pełną stronę” prowadzi do podstrony, na której można przeczytać także opis planu zajęć. Bez JavaScript przycisk na stronie głównej prowadzi bezpośrednio do podstrony.

Pod skrótami strony głównej znajdują się plan zajęć i opublikowane rozkłady dnia. Plan tygodniowy jest częścią istniejącej podstrony w ofercie edukacyjnej. Tabela głównego rozkładu obejmuje część „Kangurki i Sowy” z dostarczonego ODT. Oryginał ODT zawiera również rozkład drugiej grupy wiekowej i jest dostępny w panelu obok oryginału DOCX z planem zajęć. Wydruk i PDF tabeli zajęć mają orientację poziomą, a wydruk i PDF rozkładu dnia pionową.

Obie procedury są dostępne na stronie „O przedszkolu” bezpośrednio pod RODO. Jeśli sekcji RODO brakuje, przyciski pojawiają się po treści. Formularze są w „Podstrony → O przedszkolu → Procedury dla rodziców”. Zmiana miejsca zachowuje zapisane nazwy, ustawienia widoczności i adresy dokumentów.

Panel zapisuje tryb, widoczność, plik, dane tabeli oraz rok planu w kluczach `parent_resource_*` tabeli `settings`. Pliki źródłowe i domyślne tabele są dostarczane z widokami. Dokumenty przesłane w panelu trafiają do `uploads/dokumenty-panelu/`. CMS udostępnia publicznie widoczne procedury i aktualnie wybrany dokument planu lub rozkładu. Kopia zapasowa tej funkcji obejmuje bazę i katalog przesłanych dokumentów.

Na osobnej bazie sprawdzono zapis tabeli i roku, przełączanie formatów, podmianę PDF, przesyłanie DOCX i ODT, odrzucenie pliku o błędnym formacie, widoczność przycisków oraz wydruk i pobranie PDF. Test układu jest w `tests/parent-resources.cjs` i korzysta z Playwright oraz zmiennych `BASE_URL` i `CHROMIUM_PATH`. Uruchamia się go na lokalnej instalacji z początkowymi materiałami.

Opcjonalne pole `button_label` ustala etykietę przycisku. Każda procedura ma osobny formularz. Dla planu i rozkładów pole jest w sekcji „Publikacja”. Pusta wartość przywraca domyślną nazwę, w tym aktualny rok planu. Tytuły stron i wydruków korzystają z nazw dokumentów.

Porównanie z załącznikami potwierdziło 26 zajęć w 20 komórkach dla czterech grup oraz 15 przedziałów czasowych w rozkładzie Kangurków i Sów. W ODT występuje przerwa między 8:00 a 8:30 oraz nakładające się godziny zajęć popołudniowych. Zachowano je zgodnie ze źródłem. Znormalizowano zapis godzin, wielkość liter, oznaczenia grup i zbędny spójnik w opisie zabaw stolikowych.

Plan startowy ma rok szkolny 2026/2027. Wartość zapisana w CMS ma pierwszeństwo. Migracja `20261215-plan-zajec.sql` sprawdza adres, identyfikator i sumę SHA-256 treści podstrony, aktualizuje `pages.content` i zapisuje znacznik w `settings` w jednej transakcji. Ten sam plik można uruchomić przez phpMyAdmin lub klienta MariaDB na wybranej bazie. Aby cofnąć zmianę, odtwórz kopię sprzed importu w osobnej bazie, sprawdź dane i przełącz połączenie.

W „Ramowym rozkładzie dnia” pole „Podpis grup” zapisuje się jako `subtitle` w ustawieniach rozkładu. Starsze wpisy korzystają z podpisu „Grupy Kangurki i Sowy”. Wyczyszczenie pola ukrywa podpis na stronie, na wydruku i w PDF z tabeli.

Pole „Opis nad planem zajęć” korzysta z `pages.content` podstrony `/oferta-edukacyjna/plan-zajec/`. Zmiany opisu i planu zapisują się w jednej transakcji. Przy zapisie samej tabeli edytor pomija niezmieniony opis. Gdy ktoś zmienił opis po otwarciu formularza, panel ostrzega przed nadpisaniem nowszej treści. Opis widnieje nad tabelą lub dokumentem na stronie. PDF i wydruk tabeli nadal zawierają tytuł i plan.

Sumy SHA-256 oryginałów w `templates/kubus/resources/`

| Plik | SHA-256 |
|---|---|
| `procedura-postepowania-z-dzieckiem-przejawiajacym-agresje.pdf` | `c93a912c12fa5686e8a2cdc5ffbe07b74c62d7c065d3643ca82d6db72a74e2bc` |
| `procedura-powypadkowa.pdf` | `be2259af54070cdcb9164348ff0bb4f8045e1006548689f51a1e4a0b3236abd4` |
| `plan-zajec.docx` | `0915e54795448bd3370159b995ec3768090a9254eb8759d421085c1db325447c` |
| `ramowy-rozklad-dnia.odt` | `202fbb1ce33847c24a3ca3e80ec4f2e156b7d56627fcab2e5bfb6b8893449ac0` |

## Karta Dni Otwarte

Migracja `20261222-dni-otwarte.sql` dodaje widoczną kartę do `home_notices` przed pozycją `photographer`. Przesuwa pozycje w tej samej kolejności, zapisuje znacznik w `settings` i pomija zapis, gdy karta już istnieje. Ponowny import zachowuje zmiany oraz usunięcia wykonane w panelu. Aby przywrócić cały stan sprzed importu, odtwórz kopię w osobnej bazie, sprawdź dane i przełącz połączenie.

Panel zapisuje kolejność „Ważnych informacji” w `home_notices.sort_order`. Zapis porównuje aktualny zestaw i kolejność identyfikatorów kart z wersją listy otwartej w panelu. Ukryta karta zachowuje pozycję i wraca na nią po ponownym pokazaniu. Test `tests/admin-notices.cjs` sprawdza przeciąganie, obsługę klawiaturą, wygląd paska informacyjnego i zachowanie szkicu w edytorze.

Migracja `20261222-terminy-waznych-informacji.sql` dodaje do `home_notices` dwie opcjonalne kolumny typu `DATE`, `visible_from` i `visible_to`. Puste daty zostawiają widoczność według ręcznego ustawienia karty. Strona główna sprawdza obie daty włącznie przy każdym renderowaniu, według strefy `Europe/Warsaw` z `bootstrap.php`. Import zachowuje zapisane terminy i stan ręcznego ukrycia. Aby cofnąć całą aktualizację, odtwórz kopię w osobnej bazie, sprawdź wynik i przełącz połączenie.

## Limit prób logowania i sesje 23 grudnia 2026

- `CmsAuth` odpowiada za logowanie i sesje, `CmsThrottle` za liczenie prób w tabeli `login_attempts`. Licznik nie zależy od ciasteczka. Limit dotyczy pary login i adres (5 prób) oraz samego adresu (20 prób). Kolejne przerwy trwają 30, 60, 120, 240, 480 i najwyżej 900 sekund, a po godzinie bez prób licznik zaczyna od nowa.
- Samo konto nie jest blokowane. Właściciel może zalogować się z innego adresu, gdy ktoś obcy zgaduje jego hasło. Tabela przechowuje skróty zamiast adresów i loginów, a wpisy starsze niż doba usuwa kolejna próba logowania.
- Sesja przechowuje skrót hasha hasła i przy każdym żądaniu porównuje go z bazą. Zmiana hasła w panelu, przez link lub ręcznie w phpMyAdmin kończy pozostałe sesje bez dodatkowej kolumny w `users`.
- Gdy hosting pośredniczy w ruchu z adresu prywatnego, adres odwiedzającego pochodzi z ostatniego wpisu `X-Forwarded-For`. W pozostałych przypadkach nagłówek jest pomijany.
- Sprawdzono PHP 8.3 z serwerem deweloperskim i PHP 8.4 z Apache na MySQL 8.4, a zapytania licznika także na MySQL 5.7 i MariaDB 10.3. Reset hasła przetestowano z lokalnie przechwyconą pocztą. Doręczenia poczty i adresów na docelowym hostingu nie sprawdzono.
- `tests/admin-login.cjs` korzysta z Playwright oraz zmiennych `BASE_URL`, `CMS_LOGIN`, `CMS_PASSWORD` i `CMS_SESSION_DIR` (katalog plików sesji testowanego serwera). Dodaje własne konto i usuwa je po zakończeniu. Nie uruchamiaj go równolegle na dwóch serwerach z jedną bazą.
- Cofnięcie: przywróć poprzednie wersje plików. Tabela `login_attempts` może zostać, starszy kod z niej nie korzysta.
