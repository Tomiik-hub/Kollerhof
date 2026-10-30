# Kollerhof — pátá revize

Aktivní projekt: C:/Users/thomi/Desktop/kollerhof
Náhled: http://localhost:8000/index.php
Pracovní kopie: C:/Users/thomi/Documents/ChatGPT/Hotel web
Záloha před touto revizí: _revision-4 v pracovní kopii.

## Vzhled

- Zelená #102C23 zůstává identitou v hlavičce, patičce a vybraných částech webu. Doplňují ji charcoal #242B29, kámen #E6E0D2, slonová kost #F1EEE5, teplé dřevo #6D5545 a zlato #C7A365.
- Úvodní fotografie a texty jsou zachované. Velký prostorový erb u fotografií je odstraněný, stejně jako jeho opakování v restauraci. Malé logo v hlavičce zůstává. Na těchto stránkách se již nenačítá Three.js.
- Úvodní text má charcoal pozadí, restaurace na homepage teplé dřevo, oblíbené tři fotografie kamenný podklad. Patička zůstává zelená.
- Restaurace zachovává přijaté rozložení, ale má kamenné podklady, hnědý blok o původu zvěřiny a charcoal provozní pás.
- Rezervace má tmavý rám a světlý kamenný formulář s kontrastními poli, srozumitelnými stavy a tmavým odesílacím tlačítkem. Oba formuláře a ochranná pole zůstávají funkčně stejné.
- Ubytování má charcoal informační pás a světlejší závěrečnou výzvu.

## Pohyb

- Fotografie úvodního příběhu se prolínají přes opacity a jemný transform. Žádná animovaná maska, ořezávání či rozmazávání přes celou scénu. Nadpis a tlačítko mají oddělený nástup.
- Geometrie se měří při změně velikosti, načtení nebo změně rozměrů dokumentu, ne při každém posunu. Lenis a fotografické scény sdílejí jeden okamžik aktualizace přes khOnScroll. Lenis má kratší odezvu; mobil používá nativní posun.
- Velké fotografie příběhu se načítají a dekódují před vstupem do sekce. Neviditelné texty a tlačítka jsou inert a nejsou v pořadí klávesového fokusu, včetně počátečního vykreslení mimo viewport.
- Hlavička nepoužívá drahý backdrop blur nad pohybujícími se fotografiemi. Její stav se přepíná jen při překročení prahu.
- Při omezeném pohybu a na nízkém displeji má homepage běžné tři navazující sekce. Žádná pozastavovací tlačítka ani ukazatel průběhu scrollování.

## Galerie, akce a okolí

- Galerie je fotografická plocha přes celý viewport. Šest snímků se prolíná při běžném posunu dokumentu; poté následuje kompaktní mozaika. Není zde postranní panel ani pruh miniatur. Nad fotografií jsou popisek, šipky, drobný výběr snímku a volba ovládání.
- Ruční režim zkrátí galerii na jednu obrazovku a zachová vybraný snímek. Při omezeném pohybu je výchozí, všechny přechody jsou vypnuté. Obrázky alba mají dohromady přibližně 1,37 MB a jsou připravené předem.
- Akce mají čtyři fotografie skutečného hotelu: nejprve rustikální salónek, dále restauraci, svatební tabuli a společné stolování. Video je z obsahu odstraněné. Ruční šipky, automatické střídání i statický reduced-motion režim zůstávají.
- Průvodce okolím nadále obsahuje 69 cílů v Česku a Bavorsku do 100 km autem. Hledání a kategorie jsou přímo viditelné, čtyři podrobné volby a doplňkové přepínače jsou v panelu „Upřesnit výlet“. Po zavření panel ukazuje počet aktivních voleb.
- Mobil má kategorie ve dvou vodorovně posuvných řadách. Karty a výsledky respektují šířku telefonu. Celá karta otevírá detail.
- Fotografické panorama Ostrého zůstává prostorově pohyblivé; nejde o zaměřený model terénu ani 360° snímek.
- Nové texty jsou přeložené v CZ/DE/EN/RU.

## Ověření

- Syntaxe všech změněných PHP a JavaScript souborů.
- Desktop 1440 × 900: úvod bez velkého erbu, průchod scénami vpřed i zpět, nové barevné členění restaurace a rezervace, fotografie akcí, celoplošná galerie a zachování snímku při změně ovládání.
- Mobil 390 × 844 a 360 × 800: kontrola přehlednosti průvodce, otevírání podrobných voleb, počtu aktivních filtrů a celoplošné galerie v němčině; další průchod formulářem a úvodem.
- 17 regresních kontrol průvodce: 69 míst, kombinované filtry, reset, URL, detail a klávesnice. Kontrola automatického i ručního střídání fotografií akcí a omezeného pohybu.
- Rezervace: 4 jazyky, všechny popisky propojené s poli, oba POST cíle, ochranná pole, 4 předvyplnění pokojů a 5 odkazů z akcí. Žádný formulář nebyl odeslán.
- Galerie / akce / okolí: bez chybějících nových překladů ve všech čtyřech jazycích.

## Zdroje

Skutečné hotelové fotografie: img/highres/README.md a source-manifest.json. Výletní podklady a výpočty vzdáleností: img/okoli/GUIDE-SOURCES.md a guide-routing-evidence.json. Původní identita hotelu: img/brand/SOURCE.md. Licence obrazových podkladů jsou zachované. Nepoužité svatební video a jeho zdrojový záznam zůstávají v assets/video, na stránce se nenačítají.

Pohyb a práce s velkou fotografií byly znovu vizuálně porovnány s https://white-desert.com/; druhá reference https://www.casangelina.com/. Nejsou převzaté jejich fotografie ani zdrojový kód.
