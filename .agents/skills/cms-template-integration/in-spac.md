# Indywidualna specyfikacja projektu CMS

> Szablon do uzupełnienia. Ten plik w katalogu `cms-template-integration` jest wzorem.
> Dla każdego projektu umieść wypełnioną kopię w jego katalogu głównym jako `in-spac.md`, obok `szablon/` i `wzorzec/`.
> Można również uzupełnić kopię w `.agents/skills/cms-template-integration/in-spac.md`, jeśli skill jest zainstalowany lokalnie tylko w danym projekcie.
> W globalnym katalogu skilla nie zapisuj danych jednego projektu, które mogłyby przeniknąć do innych.
> Podpowiedzi w nawiasach są przykładami; usuń je lub zastąp konkretami. Puste pole oznacza brak ustaleń.

## 1. Projekt

- Nazwa / domena docelowa / domena testowa: 
- Cel biznesowy (np. telefon, formularz, zapytanie o wycenę): 
- Cel techniczny (co ma obsługiwać CMS): 
- Zakres stron / widoków: 
- Czego nie zmieniać: 
- Hosting (FTP czy SSH, wersja PHP, Apache/LiteSpeed, phpMyAdmin): 
- Stan indeksacji po wdrożeniu (od razu `index` czy `noindex` do akceptacji właściciela): 

## 2. Źródła

### Pytanie startowe

Wypełnienie tych trzech pól zastępuje pytanie, które agent zadaje na początku prac (zob. `AGENTS.md`).

- **1.** Strona, z której importować treść (adres albo „brak”): 
- **1a.** Importować metadane: `title`, description, słowa kluczowe, H1, Open Graph, znane daty (tak / nie): 
- **1b.** Wygenerować na świeżo zdjęcia na podstawie istniejącej galerii (tak / nie, czyli użyć oryginałów): 

### Mapa źródeł

| Priorytet | Źródło | Czego szukać | Wykorzystanie |
| --- | --- | --- | --- |
| 1 | `szablon/` (wszystkie HTML, CSS, JS, obrazy) | Układ, rodzaje sekcji, komponenty, typografia | Wzorzec wyglądu i struktury treści; nie źródło faktów |
| 1 | (stara witryna: adres główny i wszystkie podstrony) | Treść, metadane, menu, stopka, obrazy, adresy | Migracja treści według `source-content-migration` |
| 1 | (dokumenty właściciela: PDF, DOCX, arkusze) | Teksty do wdrożenia dosłownie lub do redakcji | Określ: dosłownie / do redakcji |
| 2 | `wzorzec/structure.md` i kod `wzorzec/` | Moduły, tabele, trasy, panel | Mapa integracji, potwierdzana w kodzie |
| 2 | opcjonalnie `stopka/` | Dolna stopka, logo, dokładny link weo.pl | Zgodnie ze skillem |
| 3 | (strona referencyjna innej firmy) | Wyłącznie układ informacji i konwersji | Nie kopiować tekstów, zdjęć ani deklaracji |

- Prawa do materiałów (zdjęcia, teksty) i ograniczenia ich użycia: 
- Źródła niedostępne lub do potwierdzenia: 

## 3. Potwierdzone dane firmy

Wpisz wyłącznie dane potwierdzone przez właściciela lub widoczne w jego źródłach. Brak wpisu oznacza puste pole w CMS, nie wartość z makiety.

- Nazwa firmy i forma wyświetlania: 
- Telefon (lub decyzja: celowo pusty): 
- E-mail kontaktowy publiczny (na stronie) i, jeśli inny, prywatny odbiorca formularzy: 
- Adres siedziby / obszar działania: 
- Godziny pracy, gwarancje, uprawnienia, certyfikaty (tylko z dowodem): 
- Profil z prawdziwymi opiniami (np. wizytówka Google): 

## 4. Nawigacja i adresy

- Menu główne i podmenu w wymaganej kolejności: 
- Strony zbiorcze i ich dzieci (np. oferta i usługi, poradniki i artykuły): 
- Polityka starych adresów (zachować jako 200 / 301 do równoważnej strony / scalić z kotwicą): 
- Proponowane nowe adresy (do zatwierdzenia na podstawie routingu): 
- Strony lokalne / miast (tylko z realną, odrębną treścią; inaczej jedna strona zbiorcza): 

## 5. Wygląd

- Kolory, typografia, odstępy, styl: 
- Odstępstwa od `szablon/` i powody: 
- Kolejność sekcji strony głównej (jeśli inna niż w szablonie): 
- Zakres stylizacji panelu administracyjnego: 
- Zdjęcia: rzeczywiste / ilustracje generowane / mieszane; zasady podpisów: 
- Brakujące grafiki do przygotowania: 

## 6. Treści i redakcja

- Teksty do przeniesienia dosłownie (bez poprawek): 
- Teksty do napisania lub rozbudowy (strony, orientacyjny zakres): 
- Ton i odbiorcy (np. klient indywidualny z pilną awarią, firma planująca prace): 
- Źródła merytoryczne do sprawdzenia (przepisy, instrukcje producentów): 
- Twierdzenia zakazane bez dowodu: 
- FAQ: gdzie i ile pytań: 

## 7. SEO i SEM

- Główne tematy i frazy do weryfikacji (nie są potwierdzonymi danymi o popularności): 
- Dostęp do Search Console / Planera słów kluczowych: 
- Typ schema.org dla firmy (np. `Organization`, a po potwierdzeniu adresu typ lokalny): 
- Strony docelowe kampanii płatnych: 
- Linki zewnętrzne do źródeł (np. `rel="nofollow"`): 

## 8. CMS i baza danych

- Ważne moduły i widoki: 
- Źródło menu i zasady jego wyświetlania: 
- Nowe pola lub sekcje wymagające edycji w panelu: 
- Dane poprzedniego projektu do usunięcia z kopii bazy (np. obce strony, wydarzenia, FAQ, media): 
- Wyjątki od opisu w `wzorzec/structure.md` (wymagają potwierdzenia w kodzie): 
- Aktualny eksport bazy z hostingu (gdzie leży, z jakiej daty): 

## 9. Formularze i poczta

- Formularze (kontakt, wycena, zgłoszenie wieloetapowe): 
- Pola i walidacja: 
- Transport (domyślnie `mail()` hostingu bez hasła skrzynki; SMTP tylko na wyraźne żądanie): 
- Hosting i dostęp do jego panelu (czy można założyć skrzynkę lub alias nadawcy w domenie strony): 
- Adres nadawcy formularza (techniczny, niewidoczny na stronie): 
- Stan formularza na start (włączony / wyłączony do czasu konfiguracji poczty): 
- Ochrona (CAPTCHA obrazkowa z panelu, limit prób, inne): 

## 10. Stopka

- Wykorzystanie `stopka/` i ewentualna górna część footera: 
- Logo i jego docelowa ścieżka: 
- Wyjątkowe wymagania kolorystyczne: 
- Inne wymagania (nie zmieniają reguły: oryginalny link weo.pl tylko na stronie głównej): 

## 11. Techniczne i odbiór

- Wymagania SEO, dostępności i wydajności (np. docelowy wynik Lighthouse, WCAG 2.2 AA): 
- Wersja Lighthouse z raportu PageSpeed, według której oceniany jest wynik (jeśli znana): 
- Ustawienia hostingu w głównym `.htaccess`, których nie wolno nadpisać (np. linia wybierająca wersję PHP): 
- Zachowanie hostingu przy zablokowanych adresach i `/.well-known/` (własna strona, przekierowanie, nieznane): 
- Ruch i animacje (tempo slidera i przejść, wejścia sekcji, decyzja o podpisach ilustracji): 
- Dodatkowe ograniczenia / zależności: 
- Strony i scenariusze do sprawdzenia: 
- Dokumenty do przygotowania w `docs/` (np. rejestr źródeł, mapa URL, mapa fraz, checklista panelu): 
- Kryteria akceptacji: 

## Zasady używania

- Obowiązuje przy zadaniu integracji CMS (po potwierdzeniu `szablon/`, `wzorzec/` oraz `wzorzec/structure.md`) oraz przy budowie strony bez CMS z `materialy-bez-cms/` (skill `php-site-without-cms`); w tym drugim trybie pola dotyczące CMS, panelu i bazy są pomijane.
- Puste pola to brak ustaleń, nie polecenie tworzenia nowych treści lub zmian.
- Nie zamieszczaj haseł, tokenów, kluczy API ani danych wrażliwych.
- Nie nadpisuje zasad ochrony katalogów źródłowych ani zabezpieczeń z `SKILL.md` i `AGENTS.md`.
