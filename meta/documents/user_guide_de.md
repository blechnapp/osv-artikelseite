# OSV Artikelseite

Gestaltet die Artikelseite (Einzelansicht) des Ceres-Shops. Jeder Teil ist in der Plugin-Konfiguration einzeln schaltbar.

## Einrichtung
1. Plugin im Plugin-Set installieren und bereitstellen.
2. Container verknüpfen:
   - „OSV Artikelseite Kopf“ → `Ceres::Template.Style`
   - „OSV Artikelseite“ → `Ceres::Script.AfterScriptsLoaded`
3. Eigenschaften 302 (Zubehör) und 303 (Empfehlungen) einstellen wie 288–290: Mandant, Herkunft „Mandant (Shop)“ und Anzeige „Artikeleinzelseite“. Sonst liefert Ceres die Werte nicht. Sichtbar werden sie dadurch nicht (geprüft an 288–290).

## Daten
- 302: bis zu 6 Varianten-IDs, kommagetrennt. Gezeigt werden höchstens 4 bestellbare.
- 303: bis zu 6 Varianten-IDs, `*` vor der ID = oft zusammen gekauft. Gezeigt werden höchstens 4 bestellbare.
- Gepflegt werden die Werte vom Items-Tool. 304 bis 306 („Zubehör für“) liest das Plugin nicht.

## Teile
- Aufbau wie im Entwurf (Kaufbox als Karte, Klappkarten, Handy-Bild)
- Zubehör und Empfehlungen
- Namen unter den Ausführungen
- Vorschaubilder links (Rechner)
- Brotkrumen folgen der gewählten Ausführung

- Lieferzusage „Kommt vor Weihnachten an“ (ab 0.4.0)

## Lieferzusage „Kommt vor Weihnachten an“ (ab 0.4.0)
Konfiguration, Menü „Lieferzusage“: **anzeigen** an/aus, **Bestellschluss** (einschließlich, Kalendertag), **Uhrzeit am letzten Tag** (HH:MM, z. B. 08:00, leer = ganzer Tag; Uhr des Kunden; `{uhr}` in der Zeile am letzten Tag wird zu „ bis 8 Uhr“), **Überschrift**, **Zeile** mit `{tage}` („7 Tage“, „1 Tag“) und `{datum}` (Wochentag und Tag, z. B. „Montag, 21.12.“), **Zeile am letzten Tag**, **Lieferland-IDs** (vorbelegt 1 = Deutschland, leer = alle). Der Kasten steht direkt unter der Verfügbarkeit, nur bei „Sofort versandfertig“ (prüft bei jedem Wechsel der Ausführung), und verschwindet nach dem Bestellschluss von selbst (Kalendertag im Browser, auch bei zwischengespeicherten Seiten). Lieferland aus den Seitendaten des Shops (ohne Anmeldung Deutschland, nach Anmeldung die Lieferadresse); bei anderem Land kein Kasten. Dieselben Werte (Bestellschluss, Länder) im Plugin OSV Badges eintragen, dort steht die Zeile auf den Kacheln. Prüfen im Browser: `OSVArtikelseiteWeihnachten.aktiv()`, `.tage()`, `.lieferland()` in der Konsole.

Kein MutationObserver, kein Vue.component, kein Eingriff in den Ceres-Speicher.
