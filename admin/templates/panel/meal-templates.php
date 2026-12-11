<?php

// Menus transcribed from the published October 2026 graphics in the news archive.
// Each row holds breakfast, lunch and afternoon snack in that order.
$allergens = "Alergeny i ich oznaczenie numeryczne: 1. Zboża zawierające gluten. 2. Skorupiaki i produkty pochodne. 3. Jaja i produkty pochodne. 4. Ryby i produkty pochodne. 5. Orzeszki ziemne (arachidowe). 6. Soja i produkty pochodne. 7. Mleko i produkty pochodne. 8. Orzechy. 9. Seler i produkty pochodne. 10. Gorczyca i produkty pochodne. 11. Nasiona sezamu i produkty pochodne. 12. Dwutlenek siarki. 13. Łubin. 14. Mięczaki. Zgodnie z informacjami od producentów użyte produkty gotowe (np. kakao, herbata, dżem, keczup, koncentrat pomidorowy, produkty z mięsa, pieczywo wieloziarniste, płatki kukurydziane, wafle ryżowe) mogą zawierać śladowe ilości alergenów: glutenu, mleka łącznie z laktozą, jaj, soi, orzechów, selera i gorczycy, sezamu, orzechów ziemnych.";

$weeks = [
    'Tydzień z naleśnikami (26-30.10.2026)' => [
        ['Pieczywo pszenne z masłem, serem Gouda i pomidorem. Herbata owocowa. (1, 3, 7)', 'Barszcz biały z ziemniakami. Naleśniki z twarożkiem i dżemem. Kompot. (1, 3, 7, 9)', 'Bułeczka maślana z kruszonką. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, szynką i papryką. Herbata owocowa. (1, 3, 7)', 'Zupa krem z dyni z grzankami. Sznycel drobiowy z ziemniakami i surówką z kapusty pekińskiej. Kompot. (1, 3, 7, 9)', 'Kisiel truskawkowy. Biszkopty. (1, 3, 7)'],
        ['Płatki czekoladowe na mleku. Tosty w jajku z keczupem. Herbata owocowa. (1, 3, 7)', 'Barszcz czerwony z ziemniakami. Gulasz z kaszą jęczmienną i ogórkiem kiszonym. Kompot. (1, 3, 7, 9)', 'Galaretka agrestowa. Paluszki kukurydziane. (1, 3, 7)'],
        ['Pieczywo pszenne z masłem, serem białym i miodem. Herbata owocowa. (1, 3, 7)', 'Krupnik. Makaron z sosem pomidorowym i soczewicą. Kompot. (1, 3, 7, 9)', 'Sok marchewkowo-pomarańczowy. Wafle ryżowe. (1, 3, 7)'],
        ['Pieczywo pszenne z masłem, jajkiem na twardo i szczypiorkiem. Herbata owocowa. (1, 3, 7, 9)', 'Zupa fasolowa. Kotlet rybny z ziemniakami i surówką z kapusty kiszonej. Kompot. (1, 3, 4, 7, 9, 14)', 'Deser waniliowo-czekoladowy. Herbatniki petitki. (1, 3, 7)'],
    ],
    'Tydzień z kluseczkami z dyni (19-23.10.2026)' => [
        ['Pieczywo pszenne z masłem, kiełbasą krakowską i ogórkiem. Herbata owocowa. (1, 3, 7)', 'Kapuśniak. Makaron z serem i jogurtem. Kompot. (1, 3, 7, 9)', 'Chatka z masłem. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, pasztetem i pomidorem. Herbata owocowa. (1, 3, 7)', 'Rosół z makaronem. Kotlet schabowy z ziemniakami i marchewką z groszkiem. Kompot. (1, 3, 7, 9)', 'Galaretka pomarańczowa. Wafle ryżowe. (1, 3, 7)'],
        ['Kakao. Pieczywo mieszane z masłem, serem Gouda i rzodkiewką. Herbata owocowa. (1, 3, 7)', 'Zupa pomidorowa z ryżem. Karkówka pieczona z ziemniakami i surówką z białej kapusty. Kompot. (1, 3, 7, 9)', 'Ciasto piaskowe. Woda z miętą. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, szynką i papryką. Herbata owocowa. (1, 3, 7)', 'Zupa zacierkowa. Kluseczki z dyni, surówka z marchewki. Kompot. (1, 3, 7, 9)', 'Sok marchewkowo-truskawkowy. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo pszenne z masłem, pastą rybną i szczypiorkiem. Herbata owocowa. (1, 3, 4, 7, 9, 14)', 'Zupa grochowa. Ryż z truskawkami i jogurtem. Kompot. (1, 3, 7, 9)', 'Deser orzechowo-czekoladowy. Paluszki kukurydziane. (1, 3, 7)'],
    ],
    'Tydzień z plackami z jabłkami (12-16.10.2026)' => [
        ['Pieczywo pszenne z masłem, jajecznica ze szczypiorkiem. Herbata owocowa. (1, 3, 7)', 'Zupa krem z dyni z grzankami. Ryż z jabłkami prażonymi i jogurtem. Kompot. (1, 3, 7, 9)', 'Bułeczka maślana. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, szynką drobiową i pomidorem. Herbata owocowa. (1, 3, 7)', 'Zupa koperkowa z kaszą manną. Pieczone udko z kurczaka z ziemniakami i buraczkami. Kompot. (1, 3, 7, 9)', 'Sok marchewkowo-pomarańczowy. Herbatniki petitki. (1, 3, 7)'],
        ['Płatki owsiane na mleku. Tosty z serem i keczupem. Herbata owocowa. (1, 3, 7)', 'Zupa pomidorowa z makaronem. Bitki w sosie własnym z kaszą jęczmienną i pieczonymi warzywami. Kompot. (1, 3, 7, 9)', 'Deser waniliowy. Biszkopty. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, serem białym i miodem. Herbata owocowa. (1, 3, 7)', 'Zupa kalafiorowa z ziemniakami. Placki z jabłkami. Kompot. (1, 3, 7, 9)', 'Ciasto czekoladowe. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo pszenne z masłem, jajkiem na twardo i szczypiorkiem. Herbata owocowa. (1, 3, 7, 9)', 'Zupa z soczewicą. Paluszki rybne z ziemniakami i surówką z kapusty kiszonej. Kompot. (1, 3, 4, 7, 9, 14)', 'Galaretka pomarańczowa. Wafle ryżowe. (1, 3, 7)'],
    ],
    'Tydzień z pierogami (5-9.10.2026)' => [
        ['Pieczywo mieszane z masłem, kiełbasą żywiecką i papryką. Herbata owocowa. (1, 3, 7)', 'Krupnik. Naleśniki z serem i dżemem. Kompot. (1, 3, 7, 9)', 'Chatka z masłem. Woda z cytryną. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, serem żółtym i pomidorem. Herbata owocowa. (1, 3, 7)', 'Zupa kalafiorowa. Kotlet pożarski z ziemniakami i kapustą zasmażaną. Kompot. (1, 3, 7, 9)', 'Sok marchewkowy. Biszkopty. (1, 3, 7)'],
        ['Pieczywo mieszane z masłem, szynką drobiową i rzodkiewką. Herbata owocowa. (1, 3, 7)', 'Zupa zacierkowa. Gulasz z kaszą jęczmienną i ogórkiem kiszonym. Kompot. (1, 3, 7, 9)', 'Deser waniliowy. Wafle ryżowe. (1, 3, 7)'],
        ['Płatki kukurydziane na mleku. Pieczywo mieszane z masłem i twarożkiem ze szczypiorkiem. Herbata owocowa. (1, 3, 7)', 'Zupa neapolitańska z ziemniakami. Pierogi z kapustą i mięsem. Kompot. (1, 3, 7, 9)', 'Galaretka owoce leśne. Biszkopty. (1, 3, 7)'],
        ['Pieczywo pszenne z masłem, pastą rybną ze szczypiorkiem. Herbata owocowa. (1, 3, 4, 7, 9, 14)', 'Zupa ogórkowa. Makaron penne z sosem pomidorowym. Kompot. (1, 3, 7, 9)', 'Ciasto piaskowe. Woda z cytryną. (1, 3, 7)'],
    ],
];

$sourceImages = [
    'Tydzień z naleśnikami (26-30.10.2026)' => 'fbf67fc95c7ef6d25481faa13ad420b6',
    'Tydzień z kluseczkami z dyni (19-23.10.2026)' => 'a9564946d67dd5cf3943ccf2f60dbb4a',
    'Tydzień z plackami z jabłkami (12-16.10.2026)' => '19d17f329a0df2585cca349187e1d7af',
    'Tydzień z pierogami (5-9.10.2026)' => '04468b5230cec0819fbc67267e44aa95',
];
$weeks = array_slice($weeks, 0, 10, true);
$images = array_map(static fn(string $file): string => '/uploads/import/images/newsy/' . $file . '.webp', array_intersect_key($sourceImages, $weeks));

return ['allergens' => $allergens, 'weeks' => $weeks, 'images' => $images];
