# Průvodce okolím Hotelu Kollerhof — zdroje a metodika

Ověřeno 29. 9. 2026. 69 míst a programů (původních 46, odebrán jeden vzdálený cíl, přidáno 24).

## Dojezd autem

Výchozí bod Hotel Kollerhof, Hamry 29: 13.1598564 E, 49.2296561 N. Veřejné kontakty hotelu: https://hotelkollerhof.com/kontakt/ . Souřadnice cílů byly vyhledány přes Photon (mapová data OpenStreetMap), porovnány podle názvu, obce a charakteru místa a přepočteny službou OSRM v automobilovém profilu. Použit byl Table service s jedním zdrojem, annotations=distance,duration. Vzdálenost je délka silniční trasy, ne vzdušná vzdálenost. Nejde o fyzické měření hotelem ani záruku aktuální průjezdnosti.

Na webu se vzdálenost zaokrouhluje **nahoru na násobek 5 km** a označuje slovem „cca“. Ve filtrech se používá stejná zaokrouhlená hodnota. Limit 100 km byl uplatněn na nezaokrouhlenou hodnotu. Maximum ve zveřejněném výběru: Pullman City 96,391 km, zobrazeno cca 100 km.

U hor a jezer jde o dojezd k uvedenému nástupnímu místu, nikoli k vrcholu či hladině. U výletů přímo z Hamrů je 0 km autem a „Start v Hamrech“, nikoli tvrzení, že cíl je u hotelu. Souřadnice jsou výzkumné orientační body; mapový odkaz na stránce používá vyhledání pojmenovaného cíle a nevydává je za přesné parkovací místo. Jezerní slať: vstupní bod geokodéru leží u slati, silniční router jej přichytí na veřejnou přístupovou silnici o 340 m dále; jde o orientační dojezd k okolí oficiálně popsaného nástupního parkoviště. Na webu není souřadnicová navigace do slati.

Nepřidáno / vyřazeno:
- Plešné jezero a Plechý — dojezd k Nové Peci 116,226 km; původní záznam odstraněn. Existují další nástupní varianty, které zde nejsou prezentovány.
- Bayern-Park Reisbach — 123,414 km; nepřidán.
- Pohádková chalupa Mlázovy — bez dostatečného ověření současného provozu, nepřidána.

Dokumentace OSRM: https://project-osrm.org/docs/v5.24.0/api/#table-service . Mapové podklady © OpenStreetMap: https://www.openstreetmap.org/copyright . Záznam veřejných souřadnic, URL dotazů, přichycení k silnici a nezaokrouhlených vzdáleností je v `guide-routing-evidence.json`. Uživatelům se zobrazují pouze orientační zaokrouhlené dojezdy.

## Pěší délka, počasí a doprava

Pěší délky jsou z konkrétních tras publikovaných správou NP, obcí nebo provozovatelem, včetně vysvětlení startu a směru. Nejde o domyšlené univerzální vzdálenosti pro dané místo. U měst, bazénů a volitelných sportovních programů je délka `null`, aby nebyla zaměněna za nulu. Filtr rozlišuje číselné trasy, areály, trasy dle volby a sportovní program. U muzeí „bez pěšího výletu“ neznamená nulovou vzdálenost chůze od parkování.

Počasí je redakční klasifikace podle doloženého charakteru programu: indoor (vnitřní program), mixed (část programu uvnitř), outdoor (venku). Nejde o slib otevření při extrémním počasí. „Auto doporučeno“ netvrdí, že neexistuje veřejná doprava. Vlakové cíle počítají s pěším přístupem k Hamry–Hojsova Stráž, případnými přestupy a dalším přístupem na místě. Není slíbena konkrétní frekvence spojů.

## Zachycené provozní změny

- Srní: novější zpráva NP potvrzuje znovuotevření většiny vlčí lávky od 17. 7. 2026; zastaralé upozornění z letního letáku bylo nahrazeno. https://www.npsumava.cz/lavka-ve-vybehu-vlku-opet-pristupna/
- Laka: upozornění na práce Gsenget 1.9.–25.10.2026; zvolená 14km trasa Železná Ruda–Laka–Nová Hůrka není vydávána za okruh.
- AquaFit: zveřejněná údržba 28.9.–2.10.2026, plánované otevření 3. 10.; v popisu uvedeno ověření aktuálního stavu.
- Churpfalzpark, bobové dráhy a lyžařské areály: sezónní provoz, samostatné výškové/věkové či povětrnostní podmínky; aktuální otevírací doby se nekopírují jako trvalá data.

## Primární zdroje jednotlivých míst

Všechny následující externí adresy při poslední kontrole odpověděly HTTP 200 (včetně legitimních přesměrování). Staré nefunkční PDF adresy a neplatný certifikát subdomény c4.churpfalzpark byly nahrazeny aktuálními stránkami. Lokální hotelové odkazy vedou na existující stránky.

| Místo | Silniční odhad / nástup | Pěší údaj | Zdroje |
|---|---|---|---|
| Černé jezero | cca 15 km; Špičácké sedlo | 8 km · okruh přes Černé a Čertovo jezero | https://www.npsumava.cz/vylet/ledovcova-jezera-cerne-a-certovo/ |
| Čertovo jezero | cca 15 km; Špičácké sedlo | 8 km · okruh přes obě jezera | https://www.npsumava.cz/vylet/ledovcova-jezera-cerne-a-certovo/ |
| Bílá Strž | bez jízdy autem; Hamry u hotelu | Délka podle zvolené cesty z Hamrů | https://www.sumavanet.cz/ki/ha/tur_spt.asp |
| Nýrská přehrada | bez jízdy autem; Hamry u hotelu | Procházka z Hamrů dle zvolené trasy | https://www.sumavanet.cz/nyrsko/fr.asp?burl=&id=1233&pt=TURE&tab=snet |
| Prášilské jezero | cca 35 km; Prášily | 17,5 km · okruh s Poledníkem z Prášil | https://www.npsumava.cz/vylet/k-prasilskemu-jezeru-a-na-polednik/ |
| Jezero Laka | cca 15 km; Železná Ruda | 14 km · Železná Ruda–Laka–Nová Hůrka | https://www.npsumava.cz/vylet/k-jezeru-laka-ze-zelezne-rudy/ |
| Jezerní slať | cca 65 km; Parkoviště Jezerní slať | 0,5 km · přístupová trasa uváděná NP | https://www.npsumava.cz/vylet/jezerni-slat/ |
| Chalupská slať | cca 75 km; Parkoviště Svinná Lada | 1 km · trasa ke slati uváděná NP | https://www.npsumava.cz/vylet/chalupska-slat/ |
| Ostrý (Osser) | bez jízdy autem; Hamry u hotelu | 12 km · naučná stezka tam i zpět, přístup navíc | https://www.sumavanet.cz/nyrsko/fr.asp?burl=&id=12028&pt=TURE&tab=snet |
| Pancíř | cca 15 km; Hofmanky, přístup k lanovce | Délka podle trasy a využití lanovky | https://www.zeleznaruda.cz/itcruda/ |
| Špičák – lanovka a rozhledna | cca 15 km; Špičák, dolní stanice lanovky | Délka podle trasy a využití lanovky | https://sumava.spicak.cz/cz/sekce/rozhledna-spicak-166/ |
| Prenet | bez jízdy autem; Hamry u hotelu | 15 km · okruh z Hamrů přes Prenet | https://www.sumavanet.cz/ki/ha/tur_spt.asp |
| Hojsova Stráž | cca 10 km; Hojsova Stráž | Procházka podle vlastního programu | https://www.zelezna-ruda.cz/zeleznaruda/ |
| Modrava | cca 55 km; Modrava | Délka podle zvolené turistické trasy | https://www.sumavanet.cz/modrava/ |
| Kvilda | cca 70 km; Kvilda | Délka podle zvolené turistické trasy | https://www.npsumava.cz/navstivte-sumavu/navstevnicka-centra/informacni-stredisko-kvilda/ |
| Rozhledna Poledník | cca 35 km; Prášily | 17,5 km · okruh přes Prášilské jezero | https://www.npsumava.cz/vylet/k-prasilskemu-jezeru-a-na-polednik/ |
| Ski & Bike Špičák | cca 15 km; Špičák, dolní stanice lanovky | Sportovní areál; nejde o pěší trasu | https://www.spicak.cz/ |
| Cyklotrasy kolem Hamrů | bez jízdy autem; Přímo od hotelu | Cyklovýlet; délka podle zvoleného okruhu | https://www.sumavanet.cz/ki/ha/tur_spt.asp |
| Lyžování Železná Ruda | cca 15 km; Železná Ruda | Lyžařské areály; nejde o pěší trasu | https://www.zeleznaruda.cz/itcruda/ |
| Velký Javor (Großer Arber) | cca 30 km; Großer Arber, dolní stanice lanovky | Délka podle trasy a využití lanovky | https://www.arber.de/ |
| Běžkařské trasy v okolí | cca 10 km; Hojsova Stráž, nástup na trasy | Běžkařské trasy; nejde o pěší výlet | https://www.zeleznaruda.cz/itcruda/ |
| Návštěvnické centrum Kvilda | cca 65 km; Návštěvnické centrum Kvilda | 3 km · návštěvní trasa areálem | https://www.npsumava.cz/vylet/navstevnicke-centrum-kvilda/ |
| Návštěvnické centrum Srní | cca 50 km; Návštěvnické centrum Srní | Rozsah návštěvy podle otevřených částí | https://www.npsumava.cz/navstivte-sumavu/navstevnicka-centra/nc-srni/<br>https://www.npsumava.cz/lavka-ve-vybehu-vlku-opet-pristupna/ |
| Osserbad Lam | cca 35 km; Osserbad, Lam | Návštěva areálu bez pěšího výletu | https://www.bayerischer-wald.org/regionen/lamer-winkel/freizeit/wasserspass/osserbad |
| Baumwipfelpfad Bayerischer Wald | cca 65 km; Neuschönau, vstup na stezku | 1,3 km · stezka v korunách stromů | https://treetop-walks.com/bayerischer-wald/baumwipfelpfad/<br>https://www.bayerischer-wald.de/attraktion/baumwipfelpfad-10226628b0 |
| Haus zur Wildnis (NP Falkenstein) | cca 30 km; Ludwigsthal, návštěvnické centrum | Expozice a volitelná procházka areálem | https://www.nationalpark-bayerischer-wald.bayern.de/english/visitor/facilities/npc_falkenstein/index.htm |
| Localbahnmuseum Bayerisch Eisenstein | cca 20 km; Bayerisch Eisenstein, muzeum | Návštěva muzea bez pěšího výletu | https://blv-online.eu/museum_home/ |
| Klatovské katakomby | cca 30 km; Klatovy, historické centrum | Návštěva expozice bez pěšího výletu | https://www.klatovy.cz/klatovy/fr.asp?id=74&tab=klatovy |
| Waldmuseum Zwiesel | cca 35 km; Waldmuseum, Zwiesel | Návštěva muzea bez pěšího výletu | https://www.waldmuseum-zwiesel.de/ |
| Restaurace v Kollerhofu | bez jízdy autem; Přímo v hotelu | Bez pěšího výletu | restaurace.php |
| Sauna v Kollerhofu | bez jízdy autem; Přímo v hotelu | Bez pěšího výletu | sauna.php |
| Železná Ruda | cca 15 km; Železná Ruda | Procházka podle vlastního programu | https://www.zelezna-ruda.cz/itcruda/ |
| Nýrsko | cca 15 km; Nýrsko, centrum | Procházka podle vlastního programu | https://www.sumavanet.cz/nyrsko/ |
| Klatovy | cca 30 km; Klatovy, centrum | Procházka podle vlastního programu | https://www.klatovy.cz/klatovy/ |
| Hrad Velhartice | cca 35 km; Velhartice, u hradu | Prohlídka hradu a přístup od parkování | https://www.hrad-velhartice.cz/cs |
| Hrad Kašperk | cca 55 km; České Domky, parkoviště Kašperk | 3 km · od parkoviště k hradu a zpět | https://www.kasperk.cz/pro-navstevniky |
| Hrad Rabí | cca 60 km; Rabí, centrum pod hradem | Prohlídka hradu a přístup z náměstí | https://www.hrad-rabi.cz/cs |
| Vodní hrad Švihov | cca 40 km; Švihov, u vodního hradu | Prohlídka hradu a přístup od parkování | https://www.hrad-svihov.cz/cs |
| Hrad a zámek Klenová | cca 25 km; Klenová, u hradu a zámku | Prohlídka areálu podle vlastního programu | https://www.gkk.cz/cs/pro-navstevniky/hrad-a-zamek/ |
| Sušice | cca 50 km; Sušice, centrum | Procházka podle vlastního programu | https://www.mestosusice.cz/ |
| Domažlice | cca 40 km; Domažlice, centrum | Procházka podle vlastního programu | https://www.domazlice.eu/ |
| Bayerisch Eisenstein | cca 20 km; Bayerisch Eisenstein, centrum | Procházka podle vlastního programu | https://www.bayerisch-eisenstein.de/ |
| Velké Javorské jezero (Großer Arbersee) | cca 30 km; Großer Arbersee, parkování u jezera | Okruh kolem jezera; dle zvolené cesty | https://www.bayerischer-wald.de/attraktion/grosser-arbersee-f15649a83e |
| Zwiesel | cca 35 km; Zwiesel, centrum | Procházka podle vlastního programu | https://www.zwiesel.de/kunst-und-kultur/glas-stadt/glasmuseen.html |
| Lam | cca 30 km; Lam, centrum | Procházka podle vlastního programu | https://www.bayerischer-wald.org/regionen/lamer-winkel/lam |
| Centrum vodní zábavy Kdyně | cca 30 km; Kdyně, Dělnická 724 | Návštěva areálu bez pěšího výletu | https://www.bazen-kdyne.cz/ |
| Krytý bazén Klatovy | cca 35 km; Klatovy, krytý plavecký areál | Návštěva areálu bez pěšího výletu | https://tsklatovy.cz/ |
| Bazén Sušice | cca 50 km; Sušice, Volšovská 444 | Návštěva areálu bez pěšího výletu | https://www.sportoviste-susice.cz/ |
| Aquacentrum Domažlice | cca 40 km; Domažlice, Palackého 230 | Návštěva areálu bez pěšího výletu | https://www.sportoviste-domazlice.cz/aquacentrum/ |
| AQACUR Bad Kötzting | cca 50 km; Bad Kötzting, Bgm.-Seidl-Platz 1 | Návštěva areálu bez pěšího výletu | https://www.aqacur.de/ |
| elypso Deggendorf | cca 80 km; Deggendorf, Sandnerhofweg 4–6 | Návštěva areálu bez pěšího výletu | https://www.elypso.de/ |
| AquaFit Waldmünchen | cca 65 km; Waldmünchen, AquaFit | Návštěva areálu bez pěšího výletu | https://erlebnisbad-aquafit.de/ |
| Zwieseler Erholungsbad ZEB | cca 35 km; Zwiesel, Badstraße 4 | Návštěva areálu bez pěšího výletu | https://www.erholungsbad-zwiesel.de/ |
| Silberbergbad Bodenmais | cca 40 km; Bodenmais, Finkenweg 21 | Návštěva areálu bez pěšího výletu | https://www.bodenmais.de/silberbergbad |
| Churpfalzpark Loifling | cca 65 km; Loifling, Churpfalzweg 6 | Návštěva areálu bez pěšího výletu | https://www.churpfalzpark.de/parkkarte.html |
| Rodel- und Freizeitparadies St. Englmar | cca 75 km; Sankt Englmar, Grün 30 | Návštěva areálu bez pěšího výletu | https://sommerrodeln.de/ |
| Waldwipfelweg Sankt Englmar | cca 75 km; Maibrunn 9a, Sankt Englmar | 2 km · naučná trasa; další pohyb v areálu navíc | https://www.waldwipfelweg.de/ |
| Silberberg Bodenmais | cca 40 km; Bodenmais, Barbarastraße 1 | Návštěva areálu bez pěšího výletu | https://www.bodenmais.de/silberberg |
| Bayerwald-Tierpark Lohberg | cca 35 km; Lohberg, vstup do zooparku | Návštěva areálu bez pěšího výletu | https://www.bayerwald-tierpark.de/ |
| Weinfurtner DAS GLASDORF | cca 45 km; Arnbruck, Glasdorf | Návštěva areálu bez pěšího výletu | https://www.weinfurtner.de/ |
| Drachenhöhle Furth im Wald | cca 40 km; Furth im Wald, Drachenhöhle | Návštěva areálu bez pěšího výletu | https://www.bayerischer-wald.org/bayerischer-wald-ganz-oben/erleben/drachenland/further-drache/drachenhoehle |
| Freizeitzentrum Hohenbogen | cca 35 km; Neukirchen beim Heiligen Blut, Liftstraße 2 | Návštěva areálu bez pěšího výletu | https://hohenbogen.de/rodeln-im-sommer-ein-riesenspass/ |
| Pullman City Eging am See | cca 100 km; Eging am See, Ruberting 30 | Návštěva areálu bez pěšího výletu | https://www.pullmancity.de/ |
| OFFPARK Sušice | cca 50 km; Sušice, Na Fufernách | Návštěva areálu bez pěšího výletu | https://www.offpark.cz/lanovy-park-susice/ |
| Pavilon skla PASK Klatovy | cca 30 km; Klatovy, Pavilon skla PASK | Návštěva areálu bez pěšího výletu | https://www.pask-klatovy.cz/lotz/onas.asp |
| Environmentální centrum Železná Ruda | cca 15 km; Železná Ruda, budova infocentra | Návštěva areálu bez pěšího výletu | https://www.zeleznaruda.cz/itcruda/ |
| NaturparkWelten Bayerisch Eisenstein | cca 20 km; Bayerisch Eisenstein, hraniční nádraží | Návštěva areálu bez pěšího výletu | https://www.naturparkwelten.de/ |
| Povydří z Antýglu | cca 50 km; Antýgl, nástup na stezku | 7 km · Antýgl–Čeňkova Pila, jedním směrem | https://www.npsumava.cz/vylet/povydri/ |
| Naučná stezka Úhlavským luhem | bez jízdy autem; Hamry u hotelu | 4 km · naučná stezka, přístup od hotelu navíc | https://www.sumavanet.cz/ki/ha/tur_spt.asp |

## Fotografie

Zdroje a licence konkrétních snímků Černého jezera, Ostrého a Bílé Strže jsou v `README.md` a přímo na stránce. Ostatní místa nemají nahodilé zástupné fotografie.
