---
name: web-performance
description: "Wydajność stron i wynik PageSpeed/Lighthouse: pomiar w warunkach zbliżonych do hostingu, LCP, CLS, TBT, CSS krytyczny z nonce CSP, fonty i podzbiory, obrazy z kadrami dla telefonu, cache, przygotowanie nawigacji, ruch bez kosztu wydajności oraz raport przed/po. Użyj, gdy zadanie dotyczy PageSpeed, Core Web Vitals, „efektu wow” bez utraty wyniku lub regresji wydajności po zmianie treści czy zdjęć. Nie używaj do zmian czysto backendowych bez wpływu na ładowanie strony."
---

# Wydajność i PageSpeed

Obowiązują `AGENTS.md`, `ui-ux-quality` (wygląd, dostępność), `ui-layout-regression-guard` (regresje układu), `site-images` (pochodzenie i jakość obrazów) i `technical-seo` (manifesty, statusy). Ten skill opisuje proces i sprawdzone wzorce, nie wygląd. Cel: najlepszy wynik bez poświęcania treści, dostępności, bezpieczeństwa ani decyzji właściciela.

## 1. Pomiar przed zmianą

- Zmierz stan wyjściowy **na kilku typach stron** (główna, podstrona z dużym zdjęciem, lista, kontakt) w każdym języku, mobile i desktop. Zapisz wyniki, LCP, CLS, TBT, Speed Index i element LCP.
- Mierz na serwerze zbliżonym do hostingu: rzeczywisty `.htaccess` i **kompresja gzip/brotli**. Wbudowany serwer PHP nie kompresuje odpowiedzi, więc zawyża koszt HTML (szczególnie z CSS w dokumencie) i daje mylący obraz.
- PageSpeed Insights bywa o jedną lub dwie wersje Lighthouse za najnowszym wydaniem, a audyty (zwłaszcza nowe kategorie) różnią się między wersjami. Gdy zgłoszenie pochodzi z PageSpeed, odtwórz je wersją z raportu i sprawdź też najnowszą. Kod audytu i walidatora jest w pakiecie npm `lighthouse`, co pozwala ustalić dokładne wymagania.
- Wyniki laboratoryjne wahają się o kilka punktów: uruchamiaj co najmniej dwa przebiegi, porównuj w tych samych warunkach i opisuj je jako laboratoryjne. Nie obiecuj wyniku PageSpeed na produkcji bez pomiaru na domenie.
- Czytaj rozbicie LCP (TTFB, opóźnienie pobrania, pobieranie, opóźnienie renderowania). Lighthouse w trybie symulacji liczy w grafie pesymistycznym wszystkie żądania rozpoczęte przed LCP, także leniwe obrazy, które Chrome pobiera z wyprzedzeniem (około 1250 px pod oknem). Lekkość obrazów tuż pod pierwszym ekranem też wpływa na LCP.

## 2. CSS i krytyczna ścieżka

- Przy małych i średnich stronach wstaw zminimalizowany CSS do `<style nonce="…">` w `<head>`; usuwa to arkusze blokujące renderowanie. CSP rozszerz o ten sam nonce w `style-src`, bez `'unsafe-inline'`. Minifikację wykonuj przy renderowaniu (komentarze, białe znaki) i przelicz względne `url(...)` na publiczne, wersjonowane ścieżki. Brak jednego arkusza ma zostawić działającą stronę i wpis w logu, a nie błąd 500.
- Arkusze potrzebne tylko w rzadkich warunkach (np. bardzo szerokie ekrany) zostaw zewnętrzne z atrybutem `media`, aby nie blokowały pozostałych.
- **Skutek uboczny:** strona maluje się teraz przed wykonaniem skryptu `defer`. Stany układu zależne od JavaScript (zwinięte menu mobilne, widoczne narzędzia JS, przyciski pokazywane tylko z JS) ustawiaj małym skryptem inline w `<head>` (z nonce), który oznacza `html` przed pierwszym malowaniem. Jeśli główny skrypt nie wykona się do zdarzenia `load`, skrypt w `<head>` zdejmuje oznaczenie i przywraca wersję bez JS. Bez tego powstaje CLS.
- Testy integracyjne sprawdzają: jeden `<style>` z nonce zgodnym z CSP, brak blokujących arkuszy poza warunkowymi, brak atrybutów `style` w HTML (CSP je blokuje), brak komentarzy w HTML.

## 3. Fonty

- Self-hosting WOFF2 z licencją. Podziel font na podzbiory pisma (np. łaciński z rozszerzeniem dla języków środkowoeuropejskich, cyrylica) i opisz je `unicode-range`. Strona w jednym języku pobiera wtedy jeden mały plik.
- Fonty zmienne przytnij do faktycznie używanych grubości (sprawdź obliczone `font-weight` wszystkich elementów w przeglądarce) i zbuduj podzbiory skryptem z oryginału trzymanego poza WWW. Skrypt ma sprawdzać obecność znaków potrzebnych w treści.
- Preloaduj tylko podzbiór potrzebny dla języka strony, z tą samą wersją adresu co w `@font-face`.
- Dodaj metrycznie dopasowany font zastępczy (`size-adjust`, `ascent-override`, `descent-override`, `line-gap-override` wyliczone z metryk fontu) i `font-display: swap`, aby podmiana fontu nie przesuwała treści.

## 4. Obrazy

- Kadr dla telefonu, gdy proporcje wyświetlania różnią się od zdjęcia: pionowy kadr tła banera, szeroki kadr miniatur listy wyświetlanych w innej proporcji. Podawaj je przez `<picture><source media>` (art direction), a nie przez pobieranie panoramy i przycinanie `object-fit`.
- `sizes` musi odpowiadać szerokości faktycznie renderowanej. Dla `object-fit: cover` przy stałej wysokości szerokość obrazu to wysokość razy proporcje, a nie `100vw`. Sprawdź, który wariant wybiera przeglądarka przy DPR 1,75, 2 i 3 (`currentSrc`).
- Jakość zależy od roli: tło pod ciemnym gradientem może mieć niższą jakość i ograniczoną szerokość (np. do 900 px na telefonie), zdjęcie produktu i jego faktury wymagają wyższej. Porównaj warianty wizualnie w powiększeniu, zanim obniżysz jakość. AVIF rozważ tylko po porównaniu faktur; może wygładzać drobne faktury (tkaniny, siatki, roślinność).
- Jeden obraz na stronę z `fetchpriority="high"` (LCP), pozostałe `loading="lazy"`; jawne `width` i `height`. Kolejne kadry slidera trzymaj w `<template>` i ładuj dopiero przed pokazaniem.
- Usuwaj nieużywane warianty i aktualizuj listy plików wdrożenia. Gdy właściciel podmienia zdjęcia na cięższe, zmierz regresję i zaproponuj techniczne kodowanie tych samych zdjęć, bez zmiany ich wyboru.

## 5. JavaScript

- Skrypty z `defer`, bez bibliotek, gdy wystarczy kilka funkcji. Na starcie tylko to, co zmienia pierwszy ekran.
- Prace dekoracyjne (wejścia sekcji, podświetlanie spisu treści) uruchamiaj po pierwszym malowaniu i w bezczynności (`PerformanceObserver` dla `first-contentful-paint`, potem `requestIdleCallback` z zapasowym `setTimeout`).
- Unikaj wymuszonego układu przy starcie (`getBoundingClientRect`, `offsetHeight` zaraz po zmianie DOM). Stan widoczności czytaj z `IntersectionObserver`.
- Duże dane dla funkcji interaktywnych (np. indeks wyszukiwarki) ładuj dynamicznym `import()` dopiero przy pierwszej interakcji (najechanie, fokus, wpisanie).

## 6. Serwer, cache i nawigacja

- Wersjonuj zasoby w adresie (skrót zawartości, np. `?v=`) i ustaw dla katalogu zasobów `Cache-Control: public, max-age=31536000, immutable` (np. osobny `.htaccess` w katalogu zasobów). Zasoby bez wersji w adresie nie powinny trafiać pod ten nagłówek. HTML pozostaje `no-cache`.
- Kompresja tekstu na serwerze; `Strict-Transport-Security` tylko w odpowiedziach HTTPS i tylko wtedy, gdy domena już wymusza HTTPS (bez `includeSubDomains` i `preload` bez decyzji właściciela).
- Natychmiastowa nawigacja: Speculation Rules (`prerender`, `eagerness: moderate`) z nonce, z wykluczeniem PDF, plików do pobrania i linków otwieranych w nowej karcie. Płynne przejścia między stronami: `@view-transition { navigation: auto; }` wewnątrz `@media (prefers-reduced-motion: no-preference)`, nagłówek z własną `view-transition-name`. Obie funkcje są ulepszeniem; brak wsparcia nie może psuć nawigacji.
- Ikony SVG wstawiane inline minimalizuj i nie powtarzaj w każdym wystąpieniu komentarza licencji (licencja zostaje w plikach biblioteki).

## 7. Ruch a wynik

- Animuj tylko `transform`, `translate`, `opacity` i `clip-path`; element LCP nie może startować z `opacity: 0` ani `clip-path` zasłaniającym.
- **Nie używaj animacji sterowanych przewijaniem (`animation-timeline: view()`) do pojawiania się treści.** Bloki na krawędzi okna są w chwili audytu półprzezroczyste, co daje błędy kontrastu w axe i Lighthouse. Wejścia sekcji przygotowuj skryptem po pierwszym malowaniu i tylko dla bloków w całości poniżej okna; po wejściu usuwaj klasy, aby wróciły przejścia hover komponentu. Bez JS, przy `prefers-reduced-motion` i w druku treść jest widoczna od razu.
- Animacje nieskończone (np. powolne przybliżanie tła) zatrzymuj, gdy element jest poza ekranem lub karta jest ukryta.

## 8. Weryfikacja i raport

- Po każdej zmianie: Lighthouse mobile i desktop na tych samych stronach co przed zmianą (co najmniej dwa przebiegi), sprawdzenie elementu LCP, `currentSrc` obrazów, braku nowych błędów konsoli i CSP, axe na stronach ze zmienionym ruchem.
- Raport: tabela przed/po (wyniki, LCP, CLS), przyczyny poprawy, co zostało (np. koszt pierwszego układu długiej strony), czego nie mierzono (produkcja, Safari, Firefox). Regresje spowodowane treścią lub zdjęciami właściciela zgłaszaj z liczbami i propozycją, bez cofania jego wyborów.
