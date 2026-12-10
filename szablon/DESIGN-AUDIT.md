# Audyt i system projektu V7

## Kierunek
Minimalistyczna, spokojna strona przedszkola dla rodziców. Jedna dominująca ilustracja zamiast kolejnych dekoracji; rozpoznawalne cztery kolory z istniejącego logo. Szybki dostęp do informacji, oferty, kontaktu i jadłospisu. Bez zmiany tożsamości graficznej i bez dopisywania nieznanych danych.

## Wybrane skille i źródła
Przeczytano publiczne instrukcje, checklisty i opinie; zastosowano ich reguły ręcznie w kodzie i testach. Nie instalowano ani nie uruchamiano zdalnych skryptów skillów.

| Skill | Zastosowanie |
|---|---|
| [Anthropic Frontend Design](https://github.com/anthropics/skills/blob/main/skills/frontend-design/SKILL.md) | Rozpoznawalna ilustracja, świadoma hierarchia, konsekwentna kolorystyka, ograniczenie dekoracji. |
| [UI UX Pro Max – quick reference](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill/blob/main/src/ui-ux-pro-max/templates/base/quick-reference.md) | Semantyczne tokeny, czytelna typografia, kontrast, obszary dotykowe, klawiatura i skalowanie tekstu. |
| [Impeccable – polish](https://github.com/pbakaus/impeccable/blob/main/skill/reference/polish.md) | Ujednolicenie skali tekstu, odstępów, narożników, stanów interakcji i testy na wielu szerokościach. |
| [Vercel Web Design Guidelines](https://github.com/vercel-labs/agent-skills/blob/main/skills/web-design-guidelines/references/command.md) | Semantyka, focus, natywne kontrolki, linki, preferencje ruchu. |
| [WCAG 2.2](https://www.w3.org/TR/wcag/) | Kryteria dostępności jako cel; nie deklaruje się pełnej zgodności na podstawie ograniczonych testów. |

Porównania i doświadczenia społeczności:
- [Reddit – porównanie frontendowych skillów](https://www.reddit.com/r/ClaudeCode/comments/1y9d1lc/there_are_at_least_5_stop_making_my_frontend_look/)
- [Reddit – dyskusja o domyślnych projektach frontend-design](https://www.reddit.com/r/ClaudeAI/comments/1v1v713/any_good_claude_frontenddesign_skills/)
- [AgentCraft – porównanie 8 skillów na dwóch briefach](https://agentcraft.dev/en/blog/claude-design-skills-tested/)
- [Rams – porównanie projektów](https://www.rams.ai/guides/claude-design-skills)

Wyszukiwanie publicznych dyskusji Discord nie zwróciło wartościowych wyników dotyczących tych skillów. Nie przypisujemy im niezweryfikowanych opinii. Testy porównawcze i Reddit są sygnałami praktycznymi, a nie dowodem uniwersalnej przewagi jednego skilla.

## Tokeny
- Tekst: #202b25, drugorzędny #4b5a50; tło #fffefa; żółty #ffca20, pastelowe kafle; zielony #376d29, jasny #e8f4d8.
- H1: 34–60 px (32 px na bardzo wąskim ekranie), H2: 26–32 px, treść 17 px; wielkości w rem i clamp zamiast skali grafiki.
- Odstępy: 4, 8, 12, 16, 20, 24, 32, 40, 48, 64 px przy domyślnej czcionce przeglądarki.
- Kontener maksymalnie 82 rem; odstępy na krawędziach 16–48 px. Menu zwijane przy 72 rem; hero przechodzi w układ pionowy przy 52 rem; kafle w jedną kolumnę przy 36 rem.
- Ilustracje z V6 zachowane w oryginalnych plikach. Brak przewijanej paralaksy i automatycznych animacji jako celowe uproszczenie.

## QA
Zrzuty i raport JSON w `_zrodla/qa-v7/`. Wersja z osadzonymi lokalnymi zasobami była renderowana w Chromium, ponieważ bezpośrednia nawigacja do plików lokalnych jest blokowana. Testy nie zastępują ręcznego audytu WCAG, testów Safari/Firefox ani testu wydajności na serwerze. W projekcie pozostały brakujące treści i niezweryfikowane dane kontaktowe. Historyczny plan JSON oraz historyczne zrzuty nie są źródłem do ponownego wygenerowania aktualnego CSS.
