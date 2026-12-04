<?php

declare(strict_types=1);
/**
 * @addtogroup HomeMaticExtended
 * @{
 *
 * @package       HomematicExtended
 * @file          HMFavorites.php
 * @author        Michael Tröger <nall4chan@gmail.com>
 * @copyright     2015-2026 Michael Tröger
 * @license       Custom Non-Commercial Share-Alike License (see LICENSE)
 * @version       4.16
 */

namespace HMExtended
{
    /**
     * Liest die Favoritenlisten der CCU per HM-Script und zerlegt die Ausgabe (ohne Abhängigkeit zu Symcon).
     *
     * Aufbau in der ReGa (live geprüft an einer RaspberryMatic, 2026-12-01):
     * - `dom.GetObject(ID_FAVORITES)` ist eine Aufzählung von Objekten des Typs `FAVORITE`.
     * - Je CCU-Benutzer gibt es einen Container `_USER<Benutzer-ID>`; seine Einträge sind die Listen, die der Benutzer sieht.
     *   Der Benutzer selbst ist `dom.GetObject(<Benutzer-ID>)` (Typ `USER`).
     * - Alle übrigen `FAVORITE`-Objekte sind Listen. Die Systemlisten „PC“, „PDA“ und „Zentrale“ sind unsichtbar (`Visible()` false),
     *   „PC“ verweist auf alle Listen der WebUI, auch auf solche ohne Benutzer. Eine Liste ohne Benutzer bleibt in der ReGa erhalten,
     *   die WebUI zeigt sie aber nicht mehr an, kein Benutzer kann sie bearbeiten. Build() gibt deshalb nur Listen mit Benutzern aus
     *   (damit auch keine Systemlisten). Namen hält die WebUI eindeutig (sie hängt eine Nummer an, z.B. „Liste 1“); eine zweite
     *   Liste gleichen Namens kam live nur ohne Benutzer vor.
     * - Einträge: Kanäle (`CHANNEL`, mit Adresse), Systemvariablen (`VARDP`), Alarmvariablen (`ALARMDP`), Programme (`PROGRAM`),
     *   Trennzeilen (`OBJECT` ohne Namen), Verweise auf Listen (`FAVORITE`, nur in den Systemlisten). Datenpunkte bietet die WebUI nicht an.
     * - `FavControlIDs()` enthält die Einträge, deren Funktion in der WebUI auf „Status“ steht (nur Anzeige); alle übrigen
     *   stehen auf „Bedienung“ (live abgeglichen mit der WebUI, 2026-12-01).
     *
     * Ausgabe des Scripts, Spalten mit Tabulator getrennt, Texte mit SystemVariables::Escape() maskiert:
     * - `L <Listen-ID> <sichtbar true/false> <Name>`
     * - `E <Listen-ID> <Eintrag-ID> <Typ> <Adresse> <nur Status true/false> <Name>` (Adresse nur bei Kanälen)
     * - `U <Benutzer-ID> <Benutzername> <Listen-ID>`
     */
    class Favorites
    {
        /**
         * Präfix der Container je CCU-Benutzer.
         */
        public const UserPrefix = '_USER';

        /**
         * Arten der Einträge in der Rückgabe von Build().
         */
        public const TypeChannel = 'Channel';
        public const TypeSystemVariable = 'SystemVariable';
        public const TypeAlarmVariable = 'AlarmVariable';
        public const TypeProgram = 'Program';
        public const TypeList = 'List';
        public const TypeSeparator = 'Separator';

        /**
         * Typen der ReGa => Art des Eintrags.
         */
        private const TypeNames = [
            'CHANNEL'  => self::TypeChannel,
            'VARDP'    => self::TypeSystemVariable,
            'ALARMDP'  => self::TypeAlarmVariable,
            'PROGRAM'  => self::TypeProgram,
            'FAVORITE' => self::TypeList
        ];

        /**
         * HM-Script, das alle Favoritenlisten samt Einträgen und Benutzern ausgibt.
         */
        public static function ListScript(): string
        {
            return
                'string sL; string sE; string sC; string sA; string sT; object oL; object oE; object oU; object oD;' . PHP_EOL .
                'foreach (sL, dom.GetObject(ID_FAVORITES).EnumIDs()) {' . PHP_EOL .
                ' oL = dom.GetObject(sL);' . PHP_EOL .
                ' if (oL) {' . PHP_EOL .
                '  if (oL.Name().StartsWith("' . self::UserPrefix . '")) {' . PHP_EOL .
                '   oU = dom.GetObject(oL.Name().Substr(' . strlen(self::UserPrefix) . ', 20).ToInteger());' . PHP_EOL .
                '   if (oU) { foreach (sE, oL.EnumIDs()) { WriteLine("U\t" # oU.ID() # "\t" # ' . SystemVariables::Escape('oU.Name()') . ' # "\t" # sE); } }' . PHP_EOL .
                '  } else {' . PHP_EOL .
                '   WriteLine("L\t" # sL # "\t" # oL.Visible() # "\t" # ' . SystemVariables::Escape('oL.Name()') . ');' . PHP_EOL .
                '   sC = "\t" # oL.FavControlIDs().EnumIDs() # "\t";' . PHP_EOL .
                '   foreach (sE, oL.EnumIDs()) {' . PHP_EOL .
                '    oE = dom.GetObject(sE);' . PHP_EOL .
                '    if (oE) {' . PHP_EOL .
                '     sA = ""; sT = "";' . PHP_EOL .
                '     if (oE.TypeName() == "CHANNEL") {' . PHP_EOL .
                '      sA = oE.Address();' . PHP_EOL .
                '      oD = dom.GetObject(oE.Device());' . PHP_EOL .
                '      if (oD) { sT = oD.HssType(); }' . PHP_EOL .
                '     }' . PHP_EOL .
                '     WriteLine("E\t" # sL # "\t" # sE # "\t" # oE.TypeName() # "\t" # sA # "\t" # (sC.Find("\t" # sE # "\t") >= 0) # "\t" # ' . SystemVariables::Escape('oE.Name()') . ' # "\t" # sT);' . PHP_EOL .
                '    }' . PHP_EOL .
                '   }' . PHP_EOL .
                '  }' . PHP_EOL .
                ' }' . PHP_EOL .
                '}' . PHP_EOL;
        }

        /**
         * Zerlegt die Ausgabe von ListScript().
         *
         * @return array[] Listen-ID => ['Name' => string, 'Visible' => bool, 'Users' => [Benutzer-ID => Name],
         *                 'Entries' => [['ID' => int, 'Type' => string, 'Address' => string, 'StatusOnly' => bool, 'Name' => string, 'DeviceType' => string]]]
         */
        public static function ParseList(string $Output): array
        {
            $Result = [];
            $Users = [];
            foreach (preg_split('/\r\n|\n/', $Output) as $Line) {
                $Row = explode("\t", $Line);
                switch ($Row[0]) {
                    case 'L':
                        if (count($Row) >= 4) {
                            $Result[(int) $Row[1]] = ['Name' => SystemVariables::Unescape($Row[3]), 'Visible' => ($Row[2] === 'true'), 'Users' => [], 'Entries' => []];
                        }
                        break;
                    case 'E':
                        if ((count($Row) >= 7) && isset($Result[(int) $Row[1]])) {
                            $Result[(int) $Row[1]]['Entries'][] = [
                                'ID'         => (int) $Row[2],
                                'Type'       => $Row[3],
                                'Address'    => $Row[4],
                                'StatusOnly' => ($Row[5] === 'true'),
                                'Name'       => SystemVariables::Unescape($Row[6]),
                                'DeviceType' => $Row[7] ?? ''
                            ];
                        }
                        break;
                    case 'U':
                        if (count($Row) >= 4) {
                            $Users[] = $Row;
                        }
                        break;
                }
            }
            // Benutzer erst am Ende zuordnen, die Container können vor den Listen kommen.
            foreach ($Users as [, $UserId, $UserName, $ListId]) {
                if (isset($Result[(int) $ListId])) {
                    $Result[(int) $ListId]['Users'][(int) $UserId] = SystemVariables::Unescape($UserName);
                }
            }
            return $Result;
        }

        /**
         * Baut aus ParseList() die Rückgabe der Instanz-Funktionen: Listen nach Namen, Einträge in der Reihenfolge der CCU.
         * Nur Listen mit mindestens einem CCU-Benutzer (siehe Klassenbeschreibung).
         *
         * @return array[] Name => ['CCUID' => int, 'Users' => string[], 'Entries' => [['Type', 'CCUID', 'Name', 'Address', 'DeviceType',
         *                 'Operable']]]; `ObjectIDs` ergänzt das Modul.
         */
        public static function Build(array $Lists): array
        {
            $Result = [];
            foreach ($Lists as $ListId => $List) {
                if (count($List['Users']) == 0) {
                    continue;
                }
                $Entries = [];
                foreach ($List['Entries'] as $Entry) {
                    $Entries[] = [
                        'Type'       => self::EntryType($Entry['Type'], $Entry['Name']),
                        'CCUID'      => $Entry['ID'],
                        'Name'       => $Entry['Name'],
                        'Address'    => $Entry['Address'],
                        'DeviceType' => $Entry['DeviceType'],
                        'Operable'   => !$Entry['StatusOnly']
                    ];
                }
                $Result[$List['Name']] = ['CCUID' => $ListId, 'Users' => array_values($List['Users']), 'Entries' => $Entries];
            }
            return $Result;
        }

        /**
         * Art eines Eintrags; unbekannte Typen der ReGa bleiben unverändert.
         */
        public static function EntryType(string $TypeName, string $Name): string
        {
            if (($TypeName === 'OBJECT') && ($Name === '')) {
                return self::TypeSeparator;
            }
            return self::TypeNames[$TypeName] ?? $TypeName;
        }

    }
}

/* @} */
