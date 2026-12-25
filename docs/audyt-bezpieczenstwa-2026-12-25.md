# Audyt bezpieczeństwa strony Kubuś Puchatek (CMS), 25 grudnia 2026 r.

Badana wersja: gałąź `claude/logowanie-i-sesje` (`fcb305a`, PR #30), czyli `main` (`711be2b`) z dołączonym limitem
prób logowania. Przegląd kodu wszystkich gałęzi oraz próby na odizolowanej, lokalnej kopii strony (osobny kontener,
własna baza, dane z pakietu instalacyjnego, adres `http://127.0.0.1`). Strony produkcyjnej nie testowano. Ten raport
powstał po wdrożeniu poprawek WEO-03, WEO-04, WEO-05 i WEO-06; opisuje stan po nich.

## 1. W skrócie

Aplikacja jest napisana starannie i odporna na typowe ataki. Powtórny przegląd kodu (linia po linii, część publiczna
i cały panel) oraz próby na kopii nie wykazały sposobu na wstrzyknięcie SQL, wyjście poza katalog plików, wykonanie
własnego skryptu w przeglądarce odwiedzającego ani obejście blokad plików wewnętrznych. W repozytorium i w pełnej
historii wszystkich gałęzi nie ma haseł produkcyjnych ani danych osobowych.

Z 7 ustaleń poprzedniego audytu zamknięto 4 (WEO-03, WEO-04, WEO-05, WEO-06). Otwarte zostają dwa średniej wagi,
oba dotyczą starych bibliotek panelu (Smarty i TinyMCE), osiągalne dopiero po zalogowaniu, oraz jedno informacyjne.

| Waga | Otwarte | Zamknięte | Co to znaczy |
| --- | --- | --- | --- |
| P1 (wysoka) | 0 | 0 | Brak dziury dostępnej bez logowania do panelu. |
| P2 (średnia) | 2 | 1 | Otwarte: stare biblioteki panelu (Smarty, TinyMCE). Zamknięte: limit prób logowania. |
| P3 (niska) | 0 | 3 | Nagłówki, ciasteczko i uśpiony wzorzec SQL zamknięte. |
| Informacyjne | 1 | 0 | Do wiedzy przy utrzymaniu. |

## 2. Zakres i metoda

**Gałęzie.** Pobrano wszystkie gałęzie i pełną historię (123 commity). Kod aplikacji jest na `main` oraz na
`claude/logowanie-i-sesje` (PR #30, limit prób logowania, jeszcze niescalony). Gałąź
`claude/compassionate-keller-c0bcgl` jest martwa. Gałąź `audit/bezpieczenstwo-711be2b-2026-12-23` zawiera poprzedni
raport. Katalogi `szablon/` i `wzorzec/` to nietykalne źródła szablonu uniwersalnego, nieserwowane i zablokowane
w `.htaccess`.

**Metody.**

1. Przegląd kodu części publicznej (`index.php`, `CLASS/`, `templates/kubus/`) i panelu (`admin/`, `CmsAdmin`),
   ze szczególną uwagą na routing, logowanie, reset hasła, CSRF, przesyłanie i serwowanie plików, oczyszczanie
   HTML i SVG, dostęp do bazy, autoryzację i IDOR.
2. Czysta instalacja z `database/instalacja.sql` na lokalnej bazie, dwa syntetyczne konta administratorów.
3. Próby potwierdzające na kopii: nagłówki odpowiedzi i CSP, nazwa i flagi ciasteczka sesji (HTTP i za proxy
   HTTPS), limit prób logowania (`tests/admin-login.cjs`), brak naruszeń CSP w przeglądarce na stronie i w panelu.
4. Skan wersji dołączonych bibliotek względem bazy podatności OSV.
5. Skan całej historii wszystkich gałęzi i odwołań PR pod kątem sekretów i danych osobowych.

**Ograniczenia.** Bez produkcji i bez prawdziwego SMTP, więc dostarczanie poczty (reset hasła) sprawdzono tylko
w kodzie. Wersja serwera bazy na hostingu nieznana.

**Sprostowanie i pełne powtórzenie prób (25 grudnia 2026 r., wersja `cbaf263`).** Pierwsza wersja raportu podawała, że składnia całego kodu
jest czysta, choć sprawdzono wtedy tylko zmienione pliki. Nie wspominała też, że `tests/admin-pages.cjs` kończył się błędem, a
`parent-resources` i `public-email` nie były uruchomione. Wszystko powtórzono na nowej, pełnej kopii, z odczytem kodu wyjścia każdego testu:

| Próba | Wynik |
| --- | --- |
| `php -l`, wszystkie 622 pliki PHP, PHP 8.4.27 | 0 błędów składni; ostrzeżenia o przestarzałym zapisie wyłącznie w Smarty (WEO-01) |
| `security-headers`, `admin-login` (9 z 9 asercji) | zaliczone |
| `admin-staff`, `admin-contact`, `admin-notices`, `admin-routines`, `admin-pages` | zaliczone |
| `parent-resources`, `public-email` | zaliczone |
| PDF z `/materialy-dla-rodzicow/` z nagłówkiem CSP i bez niego | Chromium pokazuje ten sam podgląd |

Test `admin-pages` nie przechodził na poprzedniej kopii, bo brakowało w niej katalogu `uploads/import/images`. Kod nie wymagał zmiany.

## 3. Lista ustaleń

| ID | Waga | Obszar | Ustalenie | Status |
| --- | --- | --- | --- | --- |
| WEO-01 | P2 | Biblioteki | Smarty 3.1.30 z publicznie znanymi lukami | Otwarte |
| WEO-02 | P2 | Biblioteki | TinyMCE 5.10.9 (gałąź bez wsparcia) z lukami XSS | Otwarte |
| WEO-03 | P2 | Logowanie | Brak dławienia liczby prób logowania | Zamknięte (PR #30) |
| WEO-04 | P3 | Nagłówki | Brak nagłówków bezpieczeństwa i CSP | Zamknięte |
| WEO-05 | P3 | Sesja | Ciasteczko sesji bez przedrostka `__Host-` | Zamknięte |
| WEO-06 | P3 | Baza danych | Uśpiony wzorzec sklejania SQL w `DatabaseManager` | Zamknięte |
| WEO-07 | Info | Logowanie | Prosta CAPTCHA i nietestowane dostarczanie poczty | Otwarte (do wiedzy) |

## 4. Ustalenia zamknięte w tej turze

**WEO-03. Limit prób logowania.** Gałąź `claude/logowanie-i-sesje` (PR #30) dodaje `CmsThrottle` z wykładniczym
opóźnieniem (30 s do 900 s), liczeniem prób na konto i na adres, grupowaniem adresów IPv6 po /64 i łagodnym
działaniem, gdy brak tabeli. Potwierdzono próbą: wszystkie 9 asercji `tests/admin-login.cjs` przechodzi (opóźnienie
dla konta istniejącego i nieznanego, brak blokady konta w innym miejscu, limit z jednego adresu, współdzielenie
limitu przy równoległych próbach, czyszczenie po poprawnym haśle, kończenie sesji po zmianie hasła, utrata dostępu
po usunięciu konta). Uwaga: poprawka jest na niescalonej gałęzi, nie w `main`.

**WEO-04. Nagłówki bezpieczeństwa i CSP.** Nowa wspólna klasa `CmsSecurityHeaders` (rdzeń CMS) wysyła na stronie
i w panelu X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Cross-Origin-Opener-Policy i Permissions-Policy.
Strona publiczna dodatkowo wysyła CSP z jednorazowym identyfikatorem (nonce) dla jedynego skryptu wbudowanego,
bez `unsafe-inline` dla skryptów. Panel nie wysyła CSP, aby nie zepsuć edytora treści. Potwierdzono: nagłówki obecne
(curl), 0 naruszeń CSP w Chromium na stronie głównej, `/kontakt` z mapą, galerii, albumie, podstronie z filmem oraz
w panelu z edytorem TinyMCE. Test `tests/security-headers.cjs`.

**WEO-05. Prefiks `__Host-` ciasteczka sesji.** `LegacyRequestGuard::startSession` na HTTPS nazywa ciasteczko sesji
`__Host-weoadmin` (Secure, path=/, bez domeny). Na lokalnym HTTP nazwa pozostaje domyślna. Potwierdzono próbą:
curl po HTTP zwraca `PHPSESSID`, a z nagłówkiem `X-Forwarded-Proto: https` zwraca `__Host-weoadmin` z właściwymi
flagami.

**WEO-06. Uśpiony wzorzec sklejania SQL.** `DatabaseManager` ograniczono do fabryki połączenia PDO. Usunięto
nieużywane w kodzie witryny metody budujące zapytania z nazwy tabeli i warunku. Potwierdzono: brak wywołań tych
metod w kodzie wdrażanym; strony oparte o bazę zwracają 200.

## 5. Ustalenia otwarte

**WEO-01. Smarty 3.1.30 (P2).** Biblioteka ma publicznie znane luki (m.in. RCE i ucieczki z piaskownicy). W tym
projekcie Smarty obsługuje wyłącznie szablony logowania i hasła (stałe, zaufane pliki `.tpl`, bez danych
wejściowych użytkownika w treści szablonu), więc praktyczne ryzyko jest ograniczone. Zalecenie: zaktualizować
do wspieranej wersji Smarty (sprawdzić zgodność z PHP 8.4 i licencję przed zmianą). Priorytet: średni. Status:
otwarte, do decyzji właściciela (zmiana wersji biblioteki to osobne, większe zadanie z własnymi próbami).

**WEO-02. TinyMCE 5.10.9 (P2).** Gałąź 5.x nie ma już wsparcia i ma znane luki XSS. Edytor przetwarza HTML
wpisywany przez zalogowanego administratora, a treść jest dodatkowo oczyszczana po stronie serwera (`cleanHtml`),
i korzysta z niego tylko jedna rola (administrator), więc blast radius jest ograniczony. Zalecenie: zaktualizować
do wspieranej wersji TinyMCE (sprawdzić licencję i migrację wtyczek, zwłaszcza kart z datą). Priorytet: średni.
Status: otwarte, do decyzji właściciela (aktualizacja głównej wersji edytora wymaga ponownego przejścia całego
panelu).

**WEO-07. CAPTCHA i poczta (informacyjne).** Obrazkowa CAPTCHA logowania jest prosta; dostarczania poczty (reset
hasła) nie sprawdzono na prawdziwym SMTP. `admin/LIB/przypomnij-haslo.lib.php` wysyła e-mail przed odpowiedzią, więc
prośba dla istniejącego konta może trwać dłużej niż dla nieznanego (liczbę prób ogranicza limit z jednego adresu).
Do wiedzy przy utrzymaniu.

## 6. Czego nie znaleziono

Brak: wstrzyknięcia SQL (zapytania przygotowane w `CmsContent`, `CmsAuth`, `CmsThrottle`, `CmsAdmin`), XSS (wyjście
escapowane przez `e()`/`$this->e()` lub treść wcześniej oczyszczona przez `cleanHtml`/`cleanSvg`), obejścia CSRF
(token na POST w panelu i przy logowaniu, `hash_equals`), IDOR i braków autoryzacji (akcje panelu sprawdzają
zalogowanie i walidują identyfikatory), wyjścia poza katalog przy serwowaniu plików (ścieżki potwierdzane przez
`realpath`), niebezpiecznego przesyłania plików (obrazy przekodowywane, SVG oczyszczane, dokumenty sprawdzane po
MIME i rozszerzeniu, losowe nazwy, zakaz wykonywania w `uploads/`), obejścia blokad plików wewnętrznych (`.htaccess`
i router deweloperski), sekretów i danych osobowych w historii Git.
