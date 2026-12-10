---
name: seo-content-writing
description: "Pisanie i rozbudowa treści stron usług, oferty, lokalizacji, poradników i FAQ: rzetelne fakty, naturalny język, unikalna intencja każdej strony, źródła merytoryczne, struktura edytowalna w CMS i metadane. Użyj przy tworzeniu lub rozszerzaniu tekstów publikowanych na stronie. Nie używaj do dosłownego przenoszenia treści (to source-content-migration) ani do technicznego SEO (to technical-seo)."
---

# Treści usługowe i poradnikowe

Obowiązują `AGENTS.md` (w tym zakaz wymyślania danych firmy i długich myślników). Branża, ton i układ sekcji wynikają z projektu i `szablon/`; poniższe zasady są niezależne od wyglądu.

## 1. Fakty przed tekstem

- Najpierw zbierz fakty: treści właściciela, stara witryna, dane w CMS, `in-spac.md`, dokumenty. Oddziel fakty od propozycji redakcyjnych. Nie udawaj rozmów z firmą ani doświadczeń, których nie dokumentują źródła.
- Twierdzenia wrażliwe (uprawnienia, normy, gwarancje, terminy, ceny, dostępność całodobowa, czas dojazdu, lokalne biura, liczba klientów) tylko z dowodem; inaczej usuń lub opisz neutralnie, np. co wpływa na termin i koszt.
- Kwestie prawne i techniczne sprawdzaj w źródłach pierwotnych (oficjalne teksty aktów prawnych, instrukcje producentów, strony urzędów). Fora traktuj jako źródło pytań klientów, nie dowodów. Nie kopiuj tekstów konkurencji.
- Każde źródło zapisz w rejestrze (np. `docs/zrodla-<temat>.md` lub JSON): adres, data odczytu, co z niego wykorzystano, czego nie przeniesiono i dlaczego. Ograniczeń dostępu (CAPTCHA, limity wyszukiwarek) nie obchodź; opisz je.

## 2. Jedna strona, jedna intencja

- Każda strona odpowiada na inny problem odbiorcy: usługa, lokalizacja z realną różnicą, poradnik z konkretnym pytaniem. Nie twórz bliźniaczych stron różniących się nazwą miasta (ryzyko stron typu doorway). Brak różnic merytorycznych oznacza jedną stronę zbiorczą.
- Przed pisaniem zapisz krótką mapę: docelowy URL, intencja, główna rodzina zapytań, 2-4 podtematy, kluczowy argument, CTA. Przykładowe frazy traktuj jako hipotezy; bez danych z narzędzi nie podawaj wolumenów, CPC ani pozycji.
- Rozbudowując istniejącą stronę, pracuj w jej rekordzie i adresie. Nie twórz konkurującego URL dla tego samego tematu.

## 3. Struktura strony usługi (dostosuj do ilości realnych danych)

1. Jednoznaczny H1 i 1-2 zdania o wartości dla odbiorcy, CTA prowadzące do działającego kontaktu.
2. Co obejmuje usługa: konkretne czynności, warianty, ograniczenia.
3. Dla kogo i w jakich sytuacjach (np. awaria vs planowane prace, klient prywatny vs firma).
4. Przebieg współpracy: kontakt, ustalenie zakresu, wycena, realizacja, odbiór. Etapów opcjonalnych nie przedstawiaj jako gwarantowanych.
5. Co przygotować przed kontaktem i co wpływa na koszt (bez wymyślonych stawek; tabela czynników jest lepsza niż ogólniki).
6. FAQ: 3-6 pytań wynikających z realnej usługi, odpowiedzi konkretne.
7. 2-4 linki wewnętrzne do powiązanych usług, poradników lub strony zbiorczej; na stronach lokalnych także do strony zasięgu.
8. Końcowe CTA z danymi kontaktowymi z CMS.

Nie wymuszaj wszystkich sekcji, gdy brakuje treści. Orientacyjna długość wynika z tematu (rozbudowane usługi zwykle kilkaset słów, poradniki 400-900); liczba słów i gęstość fraz nie są celem.

### Nowe sekcje strony głównej z dokumentów właściciela

- Gdy zadanie każe „dodać treść” na stronie głównej, buduj ją z faktów, które już są w dokumentach właściciela (instrukcje, katalogi, karty produktów): np. kroki procesu użycia produktu, zastosowania, sposób wyboru wariantu. Każdy krok lub karta prowadzi do strony lub dokumentu, z którego pochodzi informacja.
- Ikony z biblioteki projektu, liczby wyliczane z danych (z poprawną odmianą), bez nowych twierdzeń marketingowych.
- Dokumenty mają daty i wersje: nie promuj danych z dokumentów historycznych (np. starszy katalog z innymi parametrami) jako aktualnych. Przy rozbieżności użyj nowszego źródła, a starsze opisz jako archiwalne lub pomiń i zapisz decyzję.

### Wiele języków

- Nowa lub zmieniona treść trafia jednocześnie do wszystkich wersji językowych projektu, z tymi samymi faktami i strukturą, w plikach danych lub polach CMS, a nie na sztywno w widokach. Tłumaczenia przygotowane przez agenta oznacz w raporcie do sprawdzenia przez właściciela lub native speakera.

## 4. Styl: naturalnie i bez sztucznego marketingu

- Pisz językiem wykonawcy dla klienta: zrozumiałe zdania różnej długości, krótkie akapity, wyjaśnione czynności, realne problemy. Unikaj pustych formuł („kompleksowe rozwiązania”, „najwyższa jakość”, „profesjonalizm i pasja”, „w dzisiejszych czasach”) i nadmiaru wykrzykników.
- Bez upychania fraz: naturalne odmiany i synonimy. Nie obiecuj, że tekst „przejdzie detektory AI”; liczy się przydatność i rzetelność.
- Bez długich myślników (`U+2014`, `U+2013`), także w podpisach obrazów i tematach wiadomości.
- Brak dowodu społecznego zastąp przejrzystością: jawny kontakt, opis procesu, zasady wyceny. Nie dodawaj fikcyjnych opinii, liczników ani presji czasu.
- Na koniec zredaguj całość: powtórzenia, przymiotniki bez treści, spójność terminologii między stronami.

## 5. Format edytowalny w CMS

- Treść zapisuj w polach CMS jako HTML dozwolony przez sanitizer panelu (nagłówki, akapity, listy, tabele, klasy z listy dozwolonych). Jeśli potrzebna jest nowa klasa prezentacyjna, dodaj ją świadomie do listy sanitizera; nie omijaj filtra.
- FAQ zapisuj w treści w formie, którą rozpoznaje generator danych strukturalnych projektu (np. H2 „Najczęstsze pytania”, pytania jako H3, odpowiedzi w akapitach). Usunięcie pytań z treści musi usuwać FAQPage. Nie wklejaj JSON-LD do edytora.
- Uzupełnij pola: `title` (unikalny, opisowy), meta description (zwięzła, naturalna), krótki opis używany w kartach i nagłówkach, obraz z ALT opisującym treść obrazu.
- Zewnętrzne linki do źródeł oznacz zgodnie z polityką projektu (np. `rel="nofollow"`, dla nowej karty `noopener`). Sprawdź, że zapis w panelu nie usuwa tych atrybutów.
- Nowe treści wdrażaj migracją (`cms-db-migration`) z kontrolą, czy strona nie została w międzyczasie edytowana.

## 6. Weryfikacja

- Każda strona: jeden H1, logiczne H2/H3, unikalny `title` i description, działające linki wewnętrzne, obraz bez 404, FAQ zgodne z FAQPage, poprawny canonical.
- Przeczytaj gotowy tekst na stronie (telefon i desktop): długie akapity, tabele, listy, zwijane FAQ.
- W raporcie wymień źródła, pominięte twierdzenia wymagające potwierdzenia właściciela i strony, które warto uzupełnić prawdziwymi materiałami (zdjęcia realizacji, opinie z zewnętrznego profilu).
