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
 * @version       4.17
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
     *
     * Ändern wie die WebUI der CCU (OCCU `WebUI/www/rega/esp/favorites.fn`: AddList, SaveFavoriteList, AddToList, AddSeparator,
     * RemoveFromList, AddToStatus, RemoveList), aber direkt an der Liste statt an einer Arbeitskopie. Die Scripte melden das Ergebnis
     * in der ersten Zeile (Result…), denn die ReGa meldet einen Syntaxfehler nicht, sie liefert dann nur keine Ausgabe.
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
         * Systemliste „PC“: Die WebUI hängt jede neue Liste dort an (`NewFavoriteList`).
         */
        public const SystemListPC = 202;

        /**
         * Ergebnis der Scripte zum Ändern (erste Spalte der Ausgabe). Keine Ausgabe = Script nicht ausgeführt.
         */
        public const ResultOk = 'OK';
        /** Liste oder Objekt gibt es in der CCU nicht. */
        public const ResultMissing = 'MISSING';
        /** Das Objekt kann kein Eintrag einer Liste sein (nur Kanäle, Systemvariablen, Alarmvariablen und Programme). */
        public const ResultInvalid = 'INVALID';
        /** Die Liste ist in der CCU als nicht löschbar markiert. */
        public const ResultLocked = 'LOCKED';

        /**
         * Typen der ReGa, die die WebUI als Eintrag anbietet (Trennzeilen legt AddSeparatorScript() an).
         */
        private const AddableTypeNames = ['CHANNEL', 'VARDP', 'ALARMDP', 'PROGRAM'];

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
         * HM-Script, das die aktiven, sichtbaren CCU-Benutzer ausgibt: `A <Benutzer-ID> <Benutzername>`.
         * Lässt sich an ListScript() anhängen (eigene Variablennamen).
         */
        public static function UsersScript(): string
        {
            return
                'string sAcc; object oAcc;' . PHP_EOL .
                'foreach (sAcc, dom.GetObject(ID_USERS).EnumEnabledVisibleIDs()) {' . PHP_EOL .
                ' oAcc = dom.GetObject(sAcc);' . PHP_EOL .
                ' if (oAcc) { WriteLine("A\t" # sAcc # "\t" # ' . SystemVariables::Escape('oAcc.Name()') . '); }' . PHP_EOL .
                '}' . PHP_EOL;
        }

        /**
         * Zerlegt die Ausgabe von UsersScript().
         *
         * @return string[] Benutzer-ID => Benutzername
         */
        public static function ParseUsers(string $Output): array
        {
            $Result = [];
            foreach (preg_split('/\r\n|\n/', $Output) as $Line) {
                $Row = explode("\t", $Line);
                if (($Row[0] === 'A') && (count($Row) >= 3)) {
                    $Result[(int) $Row[1]] = SystemVariables::Unescape($Row[2]);
                }
            }
            return $Result;
        }

        /**
         * HM-Script, das eine Liste anlegt, an die Systemliste „PC“ hängt und den Benutzern zuordnet (Container `_USER<ID>` legt es
         * bei Bedarf an wie die WebUI). Ausgabe: `OK <Listen-ID>`.
         * Den Namen prüft das Modul vorher auf Eindeutigkeit, die ReGa prüft ihn nicht.
         *
         * @param string $Name Name der Liste.
         * @param int[] $UserIds IDs der CCU-Benutzer.
         */
        public static function CreateScript(string $Name, array $UserIds): string
        {
            return
                'object oF = dom.GetObject(ID_FAVORITES); object oL; object oU; object oS; string sU;' . PHP_EOL .
                'if (oF) {' . PHP_EOL .
                ' oL = dom.CreateObject(OT_FAVORITE, ' . SystemVariables::TextLiteral($Name) . ');' . PHP_EOL .
                ' if (oL) {' . PHP_EOL .
                '  oL.EnumType(etFavorite);' . PHP_EOL .
                '  oF.Add(oL.ID());' . PHP_EOL .
                '  oS = dom.GetObject(' . self::SystemListPC . ');' . PHP_EOL .
                '  if (oS) { oS.Add(oL.ID()); }' . PHP_EOL .
                '  foreach (sU, "' . implode('\t', array_map('intval', $UserIds)) . '") {' . PHP_EOL .
                '   oU = oF.Get("' . self::UserPrefix . '" # sU);' . PHP_EOL .
                '   if (!oU) {' . PHP_EOL .
                '    oU = dom.CreateObject(OT_FAVORITE, "' . self::UserPrefix . '" # sU);' . PHP_EOL .
                '    if (oU) { oU.EnumType(etFavorite); oU.Visible(false); oF.Add(oU.ID()); }' . PHP_EOL .
                '   }' . PHP_EOL .
                '   if (oU) { oU.Add(oL.ID()); }' . PHP_EOL .
                '  }' . PHP_EOL .
                '  WriteLine("' . self::ResultOk . '\t" # oL.ID());' . PHP_EOL .
                ' }' . PHP_EOL .
                '}' . PHP_EOL;
        }

        /**
         * HM-Script, das ein Objekt (Kanal, Systemvariable, Alarmvariable, Programm) ans Ende einer Liste anhängt.
         * Ausgabe: `OK`, `MISSING` oder `INVALID`. Erfolg heißt: das Objekt steht danach in der Liste.
         *
         * @param int $ListId CCU-ID der Liste.
         * @param int $Id CCU-ID des Objektes.
         * @param bool $Operable true = Funktion `Bedienung`, false = `Status` (FavControlIDs).
         */
        public static function AddScript(int $ListId, int $Id, bool $Operable): string
        {
            return
                'object oL = dom.GetObject(' . $ListId . '); object oE = dom.GetObject(' . $Id . ');' . PHP_EOL .
                'if (oL && oE) {' . PHP_EOL .
                ' if ("\t' . implode('\t', self::AddableTypeNames) . '\t".Find("\t" # oE.TypeName() # "\t") >= 0) {' . PHP_EOL .
                '  oL.Add(oE.ID());' . PHP_EOL .
                ($Operable ? '' : '  oL.FavControlIDs().Add(oE.ID());' . PHP_EOL) .
                '  if (("\t" # oL.EnumIDs() # "\t").Find("\t' . $Id . '\t") >= 0) { WriteLine("' . self::ResultOk . '"); }' . PHP_EOL .
                ' } else { WriteLine("' . self::ResultInvalid . '"); }' . PHP_EOL .
                '} else { WriteLine("' . self::ResultMissing . '"); }' . PHP_EOL;
        }

        /**
         * HM-Script, das eine Trennzeile (Objekt ohne Namen) ans Ende einer Liste anhängt. Ausgabe: `OK <ID der Trennzeile>` oder `MISSING`.
         *
         * @param int $ListId CCU-ID der Liste.
         */
        public static function AddSeparatorScript(int $ListId): string
        {
            return
                'object oL = dom.GetObject(' . $ListId . '); object oT;' . PHP_EOL .
                'if (oL) {' . PHP_EOL .
                ' oT = dom.CreateObject(OT_OBJECT);' . PHP_EOL .
                ' if (oT) { oL.Add(oT.ID()); WriteLine("' . self::ResultOk . '\t" # oT.ID()); }' . PHP_EOL .
                '} else { WriteLine("' . self::ResultMissing . '"); }' . PHP_EOL;
        }

        /**
         * HM-Script, das einen Eintrag aus einer Liste entfernt. Eine Trennzeile wird danach gelöscht (wie die WebUI), andere Objekte
         * bleiben in der CCU. Ausgabe: `OK` oder `MISSING`. Erfolg heißt: das Objekt steht danach nicht mehr in der Liste.
         *
         * @param int $ListId CCU-ID der Liste.
         * @param int $Id CCU-ID des Eintrags.
         * @param bool $Separator true, wenn der Eintrag laut ListScript() eine Trennzeile ist (nur dann wird gelöscht).
         */
        public static function RemoveScript(int $ListId, int $Id, bool $Separator): string
        {
            return
                'object oL = dom.GetObject(' . $ListId . '); object oE = dom.GetObject(' . $Id . ');' . PHP_EOL .
                'if (oL && oE) {' . PHP_EOL .
                ' oL.Remove(' . $Id . ');' . PHP_EOL .
                ' oL.FavControlIDs().Remove(' . $Id . ');' . PHP_EOL .
                ($Separator ? ' if ((oE.TypeName() == "OBJECT") && (oE.Name() == "")) { dom.DeleteObject(' . $Id . '); }' . PHP_EOL : '') .
                ' if (("\t" # oL.EnumIDs() # "\t").Find("\t' . $Id . '\t") < 0) { WriteLine("' . self::ResultOk . '"); }' . PHP_EOL .
                '} else { WriteLine("' . self::ResultMissing . '"); }' . PHP_EOL;
        }

        /**
         * HM-Script, das eine Liste löscht: aus allen Benutzer-Containern und Systemlisten entfernen, aus ID_FAVORITES entfernen,
         * löschen, danach ihre Trennzeilen löschen. Nicht löschbare Listen (`Unerasable()`) bleiben.
         * Ausgabe: `OK`, `MISSING` oder `LOCKED`.
         *
         * @param int $ListId CCU-ID der Liste.
         */
        public static function DeleteScript(int $ListId): string
        {
            return
                'object oF = dom.GetObject(ID_FAVORITES); object oL = dom.GetObject(' . $ListId . '); object oC; object oE; string sC; string sE; string sS = "";' . PHP_EOL .
                'if (oF && oL) {' . PHP_EOL .
                ' if (oL.Unerasable()) { WriteLine("' . self::ResultLocked . '"); } else {' . PHP_EOL .
                '  foreach (sE, oL.EnumIDs()) {' . PHP_EOL .
                '   oE = dom.GetObject(sE);' . PHP_EOL .
                '   if (oE) { if ((oE.TypeName() == "OBJECT") && (oE.Name() == "")) { if (sS == "") { sS = sE; } else { sS = sS # "\t" # sE; } } }' . PHP_EOL .
                '  }' . PHP_EOL .
                '  foreach (sC, oF.EnumIDs()) {' . PHP_EOL .
                '   if (sC.ToInteger() != ' . $ListId . ') { oC = dom.GetObject(sC); if (oC) { oC.Remove(' . $ListId . '); } }' . PHP_EOL .
                '  }' . PHP_EOL .
                '  oF.Remove(' . $ListId . ');' . PHP_EOL .
                '  dom.DeleteObject(' . $ListId . ');' . PHP_EOL .
                '  foreach (sE, sS) { dom.DeleteObject(sE.ToInteger()); }' . PHP_EOL .
                '  if (!dom.GetObject(' . $ListId . ')) { WriteLine("' . self::ResultOk . '"); }' . PHP_EOL .
                ' }' . PHP_EOL .
                '} else { WriteLine("' . self::ResultMissing . '"); }' . PHP_EOL;
        }

        /**
         * Zerlegt die Ausgabe eines Scripts zum Ändern.
         *
         * @return array ['Result' => string (leer = keine Ausgabe), 'ID' => int (0 = keine)]
         */
        public static function ParseResult(string $Output): array
        {
            $Row = explode("\t", trim(preg_split('/\r\n|\n/', trim($Output))[0]));
            return ['Result' => $Row[0], 'ID' => (int) ($Row[1] ?? 0)];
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
