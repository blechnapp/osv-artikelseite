<?php

namespace OSVArtikelseite\Containers;

use Plenty\Plugin\ConfigRepository;

class Schalter
{
    public static function an(ConfigRepository $config, string $schluessel): bool
    {
        $wert = $config->get('OSVArtikelseite.' . $schluessel, 'true');
        return !($wert === 'false' || $wert === false || $wert === '0');
    }

    public static function text(ConfigRepository $config, string $schluessel, string $vorgabe): string
    {
        $wert = trim((string)$config->get('OSVArtikelseite.' . $schluessel, ''));
        return $wert !== '' ? $wert : $vorgabe;
    }

    /** Kalendertag aus dem Datumsfeld der Konfiguration als JJJJ-MM-TT; leer = kein Datum. Kein new (Plenty-Build): strtotime/date */
    public static function tag(ConfigRepository $config, string $schluessel): string
    {
        $wert = trim((string)$config->get('OSVArtikelseite.' . $schluessel, ''));
        if ($wert === '') {
            return '';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $wert)) {
            return $wert;
        }
        $zeit = strtotime($wert);
        return $zeit ? date('Y-m-d', $zeit) : '';
    }

    /**
     * Lieferzusage „Kommt vor Weihnachten an“ (Kay 14.12.2026): Kasten unter der Verfügbarkeit, nur bei „Sofort versandfertig“,
     * bis zum Bestellschluss (Kalendertag im Browser, wegen Seitencache), nur für die genannten Lieferländer (1 = Deutschland).
     * Dieselben Werte stehen im Plugin OSV Badges für die Zeile auf den Kacheln.
     */
    public static function wx(ConfigRepository $config): array
    {
        $bis = self::tag($config, 'wxBis');
        $laender = [];
        foreach (explode(',', (string)$config->get('OSVArtikelseite.wxLaender', '1')) as $teil) {
            $id = (int)trim($teil);
            if ($id > 0 && !in_array($id, $laender, true)) {
                $laender[] = $id;
            }
        }
        $wert = $config->get('OSVArtikelseite.wxAktiv', 'false');
        $an = !($wert === 'false' || $wert === false || $wert === '0' || $wert === '' || $wert === null);
        $uhr = trim((string)$config->get('OSVArtikelseite.wxUhr', ''));
        if (!preg_match('/^\d{1,2}:\d{2}$/', $uhr)) {
            $uhr = '';
        }
        return [
            'an' => $an && $bis !== '',
            'bis' => $bis,
            'uhr' => $uhr,
            't' => self::text($config, 'wxTitel', 'Kommt vor Weihnachten an'),
            'z' => self::text($config, 'wxZeile', 'Noch {tage}, Bestellung bis {datum}, Lieferung innerhalb Deutschlands'),
            'zh' => self::text($config, 'wxZeileHeute', 'Nur noch heute{uhr}, Bestellung bis {datum}, Lieferung innerhalb Deutschlands'),
            'l' => $laender,
        ];
    }

    public static function zahl(ConfigRepository $config, string $schluessel, int $vorgabe): int
    {
        $wert = (int)$config->get('OSVArtikelseite.' . $schluessel, (string)$vorgabe);
        return $wert > 0 ? $wert : $vorgabe;
    }
}
