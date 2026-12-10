---
name: contact-form-delivery
description: "Formularze kontaktowe, zapytania o wycenę i wieloetapowe zgłoszenia z wysyłką e-mail na hostingu współdzielonym: przełącznik formularza w CMS, nadawca istniejący na koncie hostingu, walidacja po stronie serwera, CSRF, CAPTCHA, limity prób, PRG, stany wysyłania, dostępność, transport mail() lub SMTP, bezpieczna diagnostyka i testy bez wysyłki na zewnątrz. Nie używaj do formularzy panelu admina bez publicznej wysyłki."
---

# Formularze i doręczanie wiadomości

Obowiązują `AGENTS.md` oraz `ui-ux-quality` dla warstwy interfejsu. Najpierw sprawdź, co CMS już ma (klasa kontaktu, CAPTCHA panelu, PHPMailer, limity); rozszerzaj istniejące mechanizmy zamiast pisać drugi system.

## 1. Konfiguracja i dane

- Odbiorca i nadawca wiadomości są **ustawieniami w CMS** (z walidacją adresu), nie wartościami w kodzie ani polami formularza. Publiczny POST nigdy nie wybiera odbiorcy ani nadawcy.
- Rozdziel w panelu pola o różnej roli i opisz je przy polu:
  - **e-mail kontaktowy** (publiczny): pokazywany na stronie i w danych strukturalnych, zwykle także odbiorca formularza;
  - **adres nadawcy formularza** (techniczny): nigdy niepokazywany na stronie ani w JSON-LD;
  - opcjonalnie inny, prywatny odbiorca: również niepublikowany.
- Adres klienta trafia wyłącznie do `Reply-To`.
- Dopóki odbiorca nie jest ustawiony, formularz nie przyjmuje wysyłki i pokazuje alternatywny kontakt (np. telefon), zamiast pozornego sukcesu. Nie wpisuj wymyślonego adresu.
- Domyślny transport: `mail()` hostingu, **bez loginu i hasła skrzynki**. SMTP (STARTTLS lub SMTPS z weryfikacją certyfikatu) tylko po jawnym przełączeniu w konfiguracji, z danymi w prywatnym `env.php`. Brak automatycznego przełączania transportu po błędzie.
- **Nadawca a hosting:** wiele hostingów przyjmuje wiadomości z `mail()` tylko od adresu istniejącego na koncie (skrzynka lub alias w domenie strony); inny nadawca kończy się błędem wysyłki na produkcji, choć lokalnie wszystko działa. Dlatego:
  - nadawcą jest adres w domenie strony, założony na hostingu jako skrzynka lub alias (alias nie ma hasła i może przekierowywać na e-mail kontaktowy);
  - ustawiaj go jako nagłówek `From`, a jako nadawcę koperty (`-f`) wtedy, gdy wymaga tego hosting; przy pustym polu zachowanie domyślne (np. `From` równy odbiorcy, bez `-f`) opisz w dokumentacji;
  - panel odrzuca jako nadawcę adresy darmowej poczty (Gmail, WP, Onet, Interia i podobne), bo nie przejdą SPF/DMARC;
  - wymagania konkretnego hostingu (wymóg skrzynki lub aliasu, SPF, DKIM) sprawdzaj w jego oficjalnej dokumentacji i opisuj krok po kroku w instrukcji.
- **Przełącznik formularza w CMS:** formularz ma przełącznik „włączony / wyłączony”. Włączenie wymaga poprawnego e-maila kontaktowego i adresu nadawcy. Gdy właściciel nie ma jeszcze dostępu do hostingu (nie może założyć aliasu), formularz startuje jako wyłączony. Wyłączony formularz:
  - znika ze strony, a jego miejsce zajmuje karta z kompletem danych kontaktowych (telefon, e-mail, firma i adres z mapą), zgodnie z `ui-ux-quality` (sekcja „Dane z CMS”), bez pustej kolumny i bez dublowania tych samych danych obok;
  - nie tworzy sesji ani CAPTCHA, a POST na adres formularza dostaje `405` bez wysyłki;
  - odnośniki do formularza w innych miejscach zmieniają etykietę (np. na „Dane kontaktowe”).
- W panelu przy polu nadawcy umieść krótką instrukcję z przykładem w bieżącej domenie (np. `formularz@<domena>`), aby właściciel wiedział, jaki adres założyć, żeby wiadomości dochodziły.
- Wiadomości nie zapisuj w bazie ani w logach, chyba że projekt jawnie tego wymaga i ma podstawę prawną. Katalog prywatny na limity prób (np. `.local/`) musi być zapisywalny na serwerze; zapisz to w instrukcji.

## 2. Bezpieczeństwo po stronie serwera

- Walidacja wszystkich pól na serwerze (typy, długości, dozwolone wartości z listy, odrzucanie tablic i znaków nowej linii w nagłówkach). Wieloetapowy kreator składa wiadomość wyłącznie z dozwolonych odpowiedzi.
- Token CSRF jednorazowy, obracany po wysyłce; ochrona przed ponownym odtworzeniem żądania.
- CAPTCHA: wykorzystaj istniejący generator z panelu, ale z **osobnym kluczem sesji dla każdego formularza** (logowanie, kontakt, kreator), kod jednorazowy z krótkim czasem ważności, odświeżanie obrazka działające także bez JavaScript, nagłówek `Cache-Control: no-store`.
- Limit prób na adres IP z `REMOTE_ADDR` (nie ufaj nagłówkom przekazanym przez klienta), przechowywany jako skrót IP w prywatnym katalogu z blokadą pliku, wspólny dla wielu sesji.
- Po wysyłce wzorzec PRG (`303 See Other`). Błąd transportu nie może pokazać sukcesu; dane użytkownika pozostają w formularzu po błędzie.
- Diagnostyka: w logu zapisuj stały prefiks projektu i kategorię błędu (konfiguracja, format adresu, uwierzytelnienie, TLS, DNS/połączenie, odrzucenie nadawcy/odbiorcy/treści, nieudane przekazanie do `mail()`) oraz zwalidowany kod SMTP, aby właściciel mógł wyszukać wpis w logu domeny. Nigdy haseł, loginów, adresów, treści wiadomości ani surowych odpowiedzi serwera.

## 3. Interfejs

- Dostępne etykiety, komunikaty błędów przy polach, `autocomplete`, typy pól (`tel`, `email`), zachowanie po Enter.
- Po poprawnej walidacji w przeglądarce: widoczny stan wysyłania (tekst i wskaźnik), zmieniona etykieta przycisku, blokada ponownej wysyłki i innych akcji formularza, `aria-busy` na przycisku oraz osobny `role="status"` z komunikatem. Zachowaj nazwany przycisk w danych POST. Błędy walidacji nie włączają wskaźnika. Zdarzenie `pageshow` przywraca stan po powrocie z historii; `prefers-reduced-motion` wyłącza animację.
- Bez JavaScript formularz działa natywnym POST, a etapy kreatora są widoczne naraz.
- Po sukcesie karta potwierdzenia; „Wyślij kolejne” wykonuje pełne żądanie GET bieżącej strony (nowy CSRF i CAPTCHA), a nie tylko przejście do kotwicy.
- Pływające paski akcji (np. telefon na mobile) ukrywaj, gdy formularz jest widoczny, żeby nie zasłaniały pól.
- Obrazkowa CAPTCHA wyklucza część użytkowników: zapewnij widoczną alternatywę kontaktu i odnotuj ograniczenie w `docs/TECHNICAL_DEBT.md`.

## 4. Diagnostyka na hostingu bez dostępu do logów

- Jeśli właściciel nie ma dostępu do logów, przygotuj **tymczasowy** plik testu poczty dostępny wyłącznie po zalogowaniu do CMS: pokazuje dostępność `mail()` i biblioteki pocztowej, wybrany transport i stan adresów w CMS; wysyłka tylko przez POST z własnym CSRF, limitem prób i PRG; raport bez danych dostępowych; `noindex`, brak cache. Samo otwarcie nie wysyła wiadomości.
- W instrukcji opisz użycie i obowiązkowe usunięcie pliku po diagnozie.
- Instrukcje konkretnego hostingu (serwer SMTP, port, wymagany nadawca) sprawdzaj w jego oficjalnej dokumentacji i opisuj bez sekretów.

## 5. Testy

- Na osobnym lokalnym serwerze z **przechwytywaniem `mail()`** (atrapa sendmail zapisująca do prywatnego katalogu). Nigdy nie wysyłaj wiadomości na zewnętrzne skrzynki.
- Scenariusze: poprawna wysyłka i nagłówki (odbiorca z CMS, `Reply-To`, `From`, koperta `-f` gdy ustawiona), błędny i wygasły kod, CSRF, ponowienie żądania, limit prób po zmianie sesji, dane tablicowe i nagłówki w polach, błąd transportu z zachowaniem danych, brak JS, Enter, odświeżenie CAPTCHA, stan wysyłania i „wyślij kolejne”, izolacja CAPTCHA od logowania panelu, szerokości od 320 px.
- Konfiguracja i przełącznik: formularz włączony i wyłączony (POST `405` bez wysyłki, brak sesji), odmowa włączenia bez e-maila lub nadawcy, odrzucenie darmowej poczty jako nadawcy, adres techniczny niewidoczny w HTML i JSON-LD.
- Układ danych kontaktowych w stanach: sam telefon, telefon z e-mailem, komplet z adresem; formularz włączony i wyłączony (bez pustej kolumny, bez duplikatów, właściwa kolejność na telefonie).
- W raporcie zaznacz, że przyjęcie wiadomości przez transport nie oznacza doręczenia; rzeczywisty odbiór sprawdza właściciel na hostingu.

## 6. Dokumentacja

- `docs/instalacja-ftp.md`: gdzie w CMS ustawić e-mail kontaktowy i nadawcę, jak założyć skrzynkę lub alias nadawcy u danego hostingu, SPF/DKIM, kiedy włączyć przełącznik formularza, kiedy i jak włączyć SMTP w `env.php`, jak wysłać próbną wiadomość (sprawdzić także folder spam) i jaki wpis szukać w logu przy błędzie.
- `docs/TECHNICAL_DEBT.md`: status doręczalności, ograniczenia CAPTCHA, tymczasowe pliki diagnostyczne do usunięcia.
