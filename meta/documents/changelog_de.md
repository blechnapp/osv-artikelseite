# Änderungen

## 0.4.3 (14.12.2026)
- Vorlagen heißen jetzt Kopf.twig und Skript.twig: Set 83 lieferte nach dem Build von 0.4.2 die Vorlagen weiter aus dem Plenty-Cache (bekannt aus OSV Badges 0.9.4/0.9.7). Keine inhaltliche Änderung.

## 0.4.2 (14.12.2026)
- Lieferzusage ohne Seitensprung (Messung 14.12.2026 in Set 83: CLS 0,03 am Handy, Live 0): bei „Sofort versandfertig“ ist der Platz unter der Verfügbarkeit von Anfang an reserviert (html.osva-wx-an aus einem Kopf-Skript, Verfügbarkeit kommt vom Server), der Kasten hat feste Höhe (72 px Rechner, 76 px Handy, die Zeile bricht in der Kaufbox um) und rückt hinein.

## 0.4.1 (14.12.2026)
- Lieferzusage: neues Feld „Uhrzeit am letzten Tag“ (Kay 14.12.2026: 23.12. bis 8 Uhr). Mit „08:00“ verschwindet der Kasten am Bestellschluss ab 8 Uhr (Uhr des Kunden), vorher steht „Nur noch heute bis 8 Uhr, …“ (Platzhalter {uhr} in der Zeile am letzten Tag, leer wenn keine Uhrzeit gesetzt).

## 0.4.0 (14.12.2026)
- Lieferzusage „Kommt vor Weihnachten an“ (Kay/Lisa 12.–14.12.2026, Variante 3a): dunkelblauer Kasten mit goldenem Geschenk direkt unter „Sofort versandfertig“, Überschrift und Zeile „Noch 7 Tage, Bestellung bis Montag, 21.12., Lieferung innerhalb Deutschlands“ (Tage zählen von selbst herunter, am letzten Tag „Nur noch heute“). Nur bei Verfügbarkeit „Sofort versandfertig“ (wechselt mit der Ausführung), nur bis zum Bestellschluss aus der Konfiguration, nur für die eingestellten Lieferländer (vorbelegt 1 = Deutschland; Lieferland aus den Seitendaten, nach Anmeldung die Lieferadresse). Neues Menü „Lieferzusage“: an/aus, Bestellschluss, Überschrift, Zeile, Zeile am letzten Tag, Lieferländer. Dieselben Werte gehören in OSV Badges 0.10.0 (Zeile auf den Kacheln). Vorbelegt aus, bis Kay das Datum setzt.

## 0.3.19 (11.12.2026)
- Freigabe der Zeile unter dem Namen zusätzlich im Kopf-Container (eigenes kleines Skript, 1,5 s). Im Live-Set 72 kam am 11.12. das neue CSS an, das Artikelseiten-Skript blieb aber alt, die Zeile war auf allen Artikelseiten unsichtbar.

## 0.3.18 (11.12.2026)
- Sicherheitsnetz zu 0.3.17: Die Zeile unter dem Namen wird spätestens nach 1,5 s freigegeben, auch wenn das Skript vorher abbricht. Sie kann damit nie dauerhaft fehlen.

## 0.3.17 (11.12.2026)
- Zeile unter dem Namen ist beim Laden unsichtbar, bis das Skript entschieden hat; bei Bögen blitzte sonst kurz „Höhe: 43 cm“ auf, bevor „Breite 42 cm · Höhe 43 cm“ kam (Kay, Set 83). Platz bleibt reserviert, nichts springt.

## 0.3.16 (11.12.2026)
- Bögen: unter dem Namen steht „Breite 42 cm · Höhe 21 cm“ statt „Höhe: 21 cm“ (Werte aus den Eigenschaften 245 und 246, wechseln mit der Ausführung). Gilt nur für Artikel in den Kategorien aus der neuen Einstellung „Kategorien … Breite · Höhe“ (vorbelegt 217 Schwibbogen, 203 Beleuchtung Ostern); alle anderen Artikel unverändert. Kay 11.12.2026.

## 0.3.15 (30.11.2026)
- Handy: Liefertermin steht direkt unter der Verfügbarkeit („Vorbestellung“). Seit 0.3.0 rutschte die Zeile ans Ende der Kaufbox in den MwSt-Hinweis. Ohne Liefertermin bleibt die Zeile 0 px hoch, Rechner und Tablet unverändert.

## 0.3.14 (11.11.2026)
- Handy: Kaufleiste verschwindet, solange die Warenkorbvorschau offen ist. Sie lag seit 0.3.9 über den Knöpfen „Warenkorb“ und „Kasse“ der Vorschau (Tipp auf das Warenkorb-Symbol oben), man kam von dort nicht zur Kasse.

## 0.3.13 (04.11.2026)
- Handy: Kaufleiste unten legte nichts in den Korb, wenn der Warenkorb-Knopf noch nicht im Bild war (Ceres baut ihn erst dann auf, lazy-hydrate). Leiste lässt ihn jetzt erst aufbauen und klickt dann.
- Sprung zu den Ersatzteilen misst die ganze Höhe des festen Kopfs (am Handy ragt die Symbolzeile über #page-header hinaus).
- Trustami auf der Artikelseite unsichtbar, bis es unter dem Warenkorb steht (schwebte 2–3 s über dem Namen).

## 0.3.12 (04.11.2026)
- „Ersatzteile zu diesem Artikel ›“ springt so weit, dass die Überschrift „Ersatzteile“ unter dem festen Shop-Kopf sichtbar ist (Kay, iPhone).

## 0.3.11 (04.11.2026)
- Ersatzteile aus Eigenschaft 310 (Items-Tool) als eigene Reihe unter den Empfehlungen, nur bestellbare, bis zu 24. Rechner 4 sichtbar mit Pfeilen, Handy Wischzeile. Im Datenblock Zeile „Ersatzteile zu diesem Artikel ›“.
- Alte Ceres-Liste „Ersatzteile“ nur noch sichtbar, solange der Artikel kein 310 hat.

## 0.3.10 (04.11.2026)
- Ceres-Liste „Ersatzteile“ bleibt sichtbar. Ausgeblendet werden nur noch die alten Listen Zubehör und Empfehlungen (an 443 waren seit 0.3.0 drei Ersatzteile verdeckt).

## 0.3.9 (03.11.2026)
- Handy (Kay 03.11., iPhone 13 Pro): Wischzeilen (Empfehlungen, Ausführungen) ohne mask-image – Safari wischte damit unzuverlässig, teils kein Zurück. Ausblendung jetzt als Fläche darüber (fängt keine Berührung ab), Einrasten weich (proximity), overscroll-behavior contain.
- MwSt-/Versandhinweis als Fließtext mit Symbol links; unter den Empfehlungen zerfiel er am Handy in drei Spalten.

## 0.3.8 (03.11.2026)
- Chat und Trustami fest in der Seite statt schwebend: Block unter „In den Warenkorb“ mit Knopf „Fragen zum Artikel? Chat öffnen ›“ (öffnet Tawk, Blase sonst ausgeblendet) und daneben das Trustami-Siegel. Damit kein Hereinspringen der Chat-Blase über den Warenkorb mehr.
- Handy: Bild-Platzhalter vor Vue 362 statt 369 px (CLS mit iPhone-Kennung 0,073 → 0,007–0,021).

## 0.3.7 (03.11.2026)
- iPhone: `overflow-x: hidden` am body entfernt. Safari scrollte damit vermutlich den body statt der Seite, Ceres blendete den Kopf nach dem Hochscrollen nicht mehr ein (Kay 03.11. live, Ursache angenommen).

## 0.3.6 (03.11.2026)
- iPhone (Safari): Kopf verlor nach dem Scrollen Logo und Symbole, weil `overflow-x: clip` am festen Kopf ihn auf 38 px Höhe abschnitt. Regel entfernt (Seite ist dadurch wie vor 0.3.0 am Handy minimal breiter, eigenes Thema).
- Chat-Blase wird beim Laden sofort über die Kaufleiste gehoben (60 s lang alle 250 ms geprüft), statt kurz über „In den Warenkorb“ zu liegen.

## 0.3.5 (03.11.2026)
- Artikeldaten: Artikelnummer und EAN in derselben Schriftgröße, -farbe und -stärke wie Hersteller, Maße und Gewicht.

## 0.3.4 (03.11.2026)
- Tablet: Seite springt beim Laden nicht mehr (CLS 820 px 0,158 → 0,044, 1024 px 0,18 → 0,042). Ursachen: alte Ceres-Liste „Passendes Zubehör“ verschwand erst nach Vue (jetzt per Klasse am <html> von Anfang an aus), und die eigene Zubehörliste schob die Kaufbox nach dem Abruf nach unten (Platz wird vorab nach Anzahl reserviert).

## 0.3.3 (03.11.2026)
- Handy (Meldung Alex 03.11.): Chat-Blase (Tawk) rückt über die Kaufleiste, verdeckt „In den Warenkorb“ nicht mehr. Tawk setzt die Lage inline mit !important, deshalb direkt am iframe.
- Handy: Ausführungen nicht mehr auf 4 eingeklappt, die Wischzeile zeigt alle; Knopf „Alle N zeigen ›“ klappt alle Kacheln als Raster auf, „Weniger anzeigen“ zurück. Rechner/Tablet unverändert („Alle N Ausführungen zeigen“).

## 0.3.2 (03.11.2026)
- Abmessungen & Gewicht als Tabelle wie „Weitere Details“: Artikel, Originalverpackung, Versandverpackung (L × B × H), Gewicht Artikel, Gewicht inkl. Versandverpackung; „x“ → „×“, Dezimalkomma. Die Ceres-Absätze bleiben unsichtbar als Datenquelle, die Tabelle folgt dem Wechsel der Ausführung.

## 0.3.1 (03.11.2026)
- MwSt-/Versandhinweis in der Kaufbox und unter den Empfehlungen einheitlich grau mit Info-Symbol, „Versandkosten“-Link dezent unterstrichen.
- Artikeldaten: neue Zeile Gewicht (Eigenschaft 85) mit Symbol.
- Abstand Klappkarten → „Unsere Empfehlungen“ 28 px statt 86 px; Sterne im Bewertungskopf direkt neben der Anzahl.

## 0.3.0 (03.11.2026)
- Handy: Kopf kompakter (Logo 46 px), Seite nicht mehr breiter als der Bildschirm; Kaufbox ohne Karte in der Reihenfolge Name, Höhe, Sterne, Preis, Lieferung, Ausführungen, Warenkorb.
- Handy: Ausführungen als Wischzeile mit „N Ausführungen ›“ und Ausblendung am Rand; Herz oben rechts im Bild (nutzt die Ceres-Wunschliste); Kaufleiste unten mit Bild, Preis und „In den Warenkorb“ (löst den Ceres-Knopf aus), Siegel/Captcha rücken darüber; Empfehlungen mit Punkten und Ausblendung als Wischhinweis.
- Rechner und Handy: Höhe direkt unter Name und Ausführung; Hersteller, Maße (L × B × H aus 244/245/246), Artikelnummer und EAN als Zeilen mit Symbolen statt Box.
- Hauptbild: Rahmen mit runden Ecken schneidet das Bild ab; am Rechner quadratisch nach Spaltenbreite statt 70 % der Fensterhöhe.
- Bewertungskopf: Sterne in Schriftgröße auf einer Linie; Beschreibung ohne leere Absätze/Zeilenumbrüche am Anfang.
- Platz für Ausführungen und Spar-Hinweis vorab reserviert, neue Teile erst nach Vue-Übernahme: Handy-CLS 0.

## 0.2.10 (30.10.2026)
- Ausführungen: Klick auf eine sichtbare Kachel lässt die übrigen stehen (vorher blitzte die 5. Kachel beim Klick auf die 4. kurz weg). Sichtbare Kacheln werden per eigenem Stil-Block festgelegt, nicht per Klasse an den Kacheln.
- Klappkarten: nur die Beschreibung offen; Weitere Details, Abmessungen & Gewicht, Bewertungen zugeklappt. Im Kopf „Bewertungen“ Sterne und Anzahl. Klick auf die Bewertungszahl in der Kaufbox klappt die Bewertungen auf und scrollt hin.
- Abstand Kartentitel → Text 10 px; Artikelnummer-Box 20 px über „Sie sparen“.
- „Versandkostenfrei ab 69 €“ als leicht hervorgehobener grüner Hinweis.

## 0.2.9 (30.10.2026)
- Empfehlungen: Preis mit Sternchen, Warenkorb-Knopf (Ceres add-to-basket wie beim Zubehör), „Zum Artikel ›“; ganze Karte bleibt anklickbar. Getestet: legt in den Warenkorb (201, Ceres-Dialog), Rechner und Handy.
- Zubehör: Preis mit Sternchen.
- Artikelnummer und EAN als kleine Box unter der Höhe.
- Beschreibung: leerer Anfangs-Absatz ausgeblendet (Abstand Titel → Text 18 px statt rund 70 px).
- Wunschliste direkt über „Versandkostenfrei“ (4 px statt 27 px); PayPal-Ratenhinweis rückt dahinter.

## 0.2.8 (30.10.2026)
- Rechner: Lücke zwischen Bild und Kaufbox 42 px statt 82 px, Bild und Box je 20 px breiter.
- Bildpfeile als runde weiße Knöpfe mit dunkelblauem Pfeil, 12 px vom Bildrand, mit der Maus dunkelblau; am Handy 36 px.

## 0.2.7 (28.10.2026)
- Handy: Springen beim Laden behoben (CLS 0,084 → 0,002, gemessen an a-966, a-1067, a-205). Ceres reserviert für den leeren Bildbereich per ::before 70vh (591 px); jetzt genau die gezeigten 369 px. Bild und Vorschaubild-Zeile haben ihre Höhe schon vor dem Aufbau des Karussells.

## 0.2.6 (28.10.2026)
- Zittern beim Scrollen an der Ursache behoben: Die Kaufbox hatte 6 px Außenabstand oben, der beim Mitlaufen anders zählte; Ceres sprang deshalb bei jedem Scrollschritt zwischen fest und normal und die ganze Seite vibrierte. Abstände jetzt als Innenabstand des Elternteils; Ceres lässt die Box wieder normal mitlaufen. Der Abfang aus 0.2.5 ist zurückgenommen. Gemessen: Seite scrollt gleichmäßig, ein einziger Wechsel auf „läuft mit“.

## 0.2.5 (28.10.2026)
- Zittern der Kaufbox beim Scrollen behoben: Ceres ließ die (bildschirmhohe) Box per Skript mitlaufen und sprang zwischen fest und normal. Mitlaufen der Box aus, Ceres-Platzhalter auf null; das Bild links läuft weiter mit.
- Knopftext der Ausführungen wird nur bei Änderung geschrieben.

## 0.2.4 (28.10.2026)
- Rechner wie im Entwurf: Inhalt auf 1.320 px mit Rand, warmer Seitengrund (#faf7f2), Abstand zwischen Bild und Kaufbox, Bild mit leichtem Schatten, Abschnitte mit Schatten. Bildpfeile bleiben wie bei Ceres.

## 0.2.3 (28.10.2026)
- Klappkarten werden 20 s lang gehalten: baut Ceres den Reiter-Baustein neu auf, stellt das Skript sie wieder her (ohne doppelte Überschriften). Geprüft an a-966, a-1067, a-205, Rechner und Handy.

## 0.2.2 (28.10.2026)
- Klappkarten auch bei Artikeln, deren Reiter Ceres erst nach über 5 s aufbaut (a-205, a-1067): Nachfassen alle 0,4 s bis fertig, höchstens 16 s.

## 0.2.1 (28.10.2026)
- Klappkarten auch, wenn Ceres die Reiter erst nach dem Skript aufbaut (nachfassen wie bei den Namen).

## 0.2.0 (28.10.2026)
- Aufbau wie im Entwurf (`artikelseite_20261028/vorschau.html`), schaltbar über „Aufbau wie im Entwurf“:
  - Kaufbox als Karte; Marke, Titel mit Ausführung, Bewertung, Preis mit UVP, Lieferbarkeit, Ausführungen, Warenkorb, Zubehör, Versandhinweis, Artikelnummer in dieser Reihenfolge (nur CSS-Reihenfolge, kein Umbau im DOM).
  - Ausführungen erst eine Reihe (Rechner 5, Handy 4), gewählte immer in der ersten Reihe, Knopf „Alle n Ausführungen zeigen“.
  - Reiter werden Klappkarten über die volle Breite; leere Bereiche entfallen; Rechner offen außer Pflichtangaben, Handy nur Beschreibung offen.
  - Handy: Hauptbild 300 px statt 70vh (Shop-CSS), Vorschaubilder als Wischzeile. Rechner: Bild läuft beim Scrollen mit.
  - Warenkorb-Knopf dunkelblau, leere Ceres-Bausteine ohne Abstand.

## 0.1.3 (28.10.2026)
- 302/303 kommen jetzt aus den Ceres-Daten der Artikelseite (variationProperties, wie OSVCustomMeta 288/289), beim Wechsel aus dem Ereignis onVariationChanged. Die Listen-Suche der Route lieferte die Eigenschaften nicht.
- Route `?t=` liefert nur noch Kacheldaten, nur für fehlende Varianten.
- Ceres-Listen werden je Ausführung aus- bzw. wieder eingeblendet.

## 0.1.2 (28.10.2026)
- Namen unter den Ausführungen auch beim ersten Laden (Ceres baut die Kacheln erst nach dem Skript auf, kurzes Nachfassen).
- Anleitung: 302/303 brauchen Mandant, Herkunft „Mandant (Shop)“ und Anzeige „Artikeleinzelseite“ wie 288–290, sonst liefert Ceres sie nicht.

## 0.1.1 (28.10.2026)
- Bereitstellen schlug fehl: `method_exists` ist in Plenty-Plugins nicht erlaubt. Ersetzt durch direkten Aufruf mit Fehlerabfang.

## 0.1.0 (28.10.2026)
- Zubehör aus Eigenschaft 302 als kompakte Liste unter dem Warenkorb-Knopf, je Zeile mit dem Ceres-Warenkorb-Baustein.
- Empfehlungen aus Eigenschaft 303 als Kachelreihe (Rechner 4 nebeneinander, Handy Wischzeile), `*` vor der ID zeigt „Oft zusammen gekauft“.
- Nur bestellbare Varianten mit Preis, höchstens 4 je Liste (einstellbar). Beim Wechsel der Ausführung tauschen beide Listen mit.
- Ceres-Artikellisten der Artikelseite weichen nur, wenn der Artikel eigene Werte hat.
- Namen unter den Ausführungs-Kacheln, Vorschaubilder links (Rechner), Brotkrumen folgen der Ausführung.
- GA4: `view_item_list` und `select_item` je Liste über den dataLayer.
- Route `/rest/osv-artikelseite/listen?ids=…` (zwei Suchabfragen, nur lesend, Zwischenspeicher einstellbar).
