<?php

declare(strict_types=1);
/**
 * @addtogroup HomeMaticExtended
 * @{
 *
 * @file          module.php
 *
 * @author        Michael Tröger <nall4chan@gmail.com>
 * @copyright     2015-2026 Michael Tröger
 * @license       Custom Non-Commercial Share-Alike License (see LICENSE)
 *
 * @version       4.17
 */
require_once __DIR__ . '/../libs/HMBase.php';  // HMBase Klasse
require_once __DIR__ . '/../libs/HMSystemVariables.php';  // Escape/Unescape der Texte im HM-Script
require_once __DIR__ . '/../libs/HMFavorites.php';  // Script und Parser der Favoriten
require_once __DIR__ . '/../libs/HMDeviceInstances.php';  // Gerätemodule dieser Library
require_once __DIR__ . '/../libs/HMUriDecode.php';  // Listennamen mit Umlauten per UriDecode()

/**
 * HomeMaticFavorites ist die Klasse für das Symcon-Modul 'HomeMatic Favorites' (deutsch: 'HomeMatic Favoriten').
 * Liefert die Favoritenlisten der CCU samt Einträgen und den zugehörigen Symcon-Instanzen und -Variablen, legt Listen an,
 * ändert und löscht sie.
 * Statusvariablen gibt es nicht; gelesen wird bei jedem Aufruf (kein Zwischenspeicher, Favoriten ändern sich selten).
 * Erweitert HMBase.
 *
 * @property int $UriDecodeSupport Kennt die CCU `UriDecode()`? -1 = noch nicht geprüft, 0 = nein, 1 = ja (für Namen mit Umlauten).
 */
class HomeMaticFavorites extends HMBase
{
    use HMDeviceInstances;
    use HMUriDecode;

    protected const SummaryShowsHost = true;

    /**
     * Platzhalter der Adresse (die Instanz gehört zu keinem Gerät; Address/Protocol braucht der Homematic-Konfigurator von Symcon).
     */
    private const AddressPlaceholder = 'XXX9999997';
    /**
     * Aktionen des Formulars: Baum neu lesen, Popup mit den Symcon-Objekten eines Eintrags öffnen, Objekt im Popup wählen.
     */
    private const ActionReload = 'Reload';
    private const ActionShowObjects = 'ShowObjects';
    private const ActionSelectObject = 'SelectObject';
    /**
     * Namen der Elemente im Formular.
     */
    private const FormList = 'Favorites';
    private const FormObjectsPopup = 'ObjectsPopup';
    private const FormObjectsList = 'ObjectsList';
    private const FormOpenObject = 'OpenObject';

    /**
     * Interne Funktion des SDK.
     */
    public function Create(): void
    {
        parent::Create();
        $this->RegisterHMPropertys(self::AddressPlaceholder);
        $this->UriDecodeSupport = -1;
    }

    /**
     * Interne Funktion des SDK.
     */
    public function ApplyChanges(): void
    {
        parent::ApplyChanges();
        $this->UriDecodeSupport = -1;
        // Ohne ausdrücklichen Status bliebe die Instanz nach einem Fehler beim Erstellen (z.B. beim Neuladen) in 101 (wird erstellt).
        $this->SetStatus(IS_ACTIVE);
    }

    /**
     * Interne Funktion des SDK.
     * Das Modul empfängt keine Events.
     */
    public function ReceiveData(string $JSONString): string
    {
        return '';
    }

    /**
     * Interne Funktion des SDK.
     * Die Liste im Aktionsbereich zeigt alle Favoriten; Fehler beim Öffnen des Formulars nur im Debug.
     */
    public function GetConfigurationForm(): string
    {
        $Form = json_decode(file_get_contents(__DIR__ . '/form.json'), true);
        if ($this->GetStatus() == IS_CREATING) {
            return json_encode($Form);
        }
        $Values = [];
        if ($this->HasActiveParent()) {
            ob_start();
            $Values = $this->FormValues();
            $Errors = trim((string) ob_get_clean());
            if ($Errors !== '') {
                $this->SendDebug('Error', $Errors, 0);
            }
        }
        foreach ($Form['actions'] as &$Action) {
            if (($Action['name'] ?? '') === self::FormList) {
                $Action['values'] = $Values;
            }
        }
        return json_encode($Form);
    }

    //################# PUBLIC

    /**
     * IPS-Instanz-Funktion 'HM_GetFavorites'.
     * Liest alle Favoritenlisten der CCU.
     *
     * @return array|false Name der Liste => ['CCUID' => int, 'Users' => string[], 'Entries' => array[]], siehe README.
     *                     Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function GetFavorites(): array|false
    {
        return $this->ReadFavorites();
    }

    /**
     * IPS-Instanz-Funktion 'HM_GetFavoriteList'.
     * Liest die Einträge einer Favoritenliste der CCU.
     *
     * @param string $Name Name der Liste (in der CCU eindeutig).
     *
     * @return array|false Einträge in der Reihenfolge der CCU, siehe README. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function GetFavoriteList(string $Name): array|false
    {
        $Lists = $this->ReadFavorites();
        if ($Lists === false) {
            return false;
        }
        if (!isset($Lists[$Name])) {
            echo sprintf($this->Translate('Favorite list %s does not exist.'), $Name) . PHP_EOL;
            return false;
        }
        return $Lists[$Name]['Entries'];
    }

    /**
     * IPS-Instanz-Funktion 'HM_CreateFavoriteList'.
     * Legt eine Favoritenliste in der CCU an (wie die WebUI, auch in der Systemliste „PC“).
     *
     * @param string $Name Name der neuen Liste, in der CCU noch nicht vergeben.
     * @param array $Users Namen der CCU-Benutzer, die die Liste verwenden; leer = alle CCU-Benutzer.
     *
     * @return int|false CCU-ID der neuen Liste. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function CreateFavoriteList(string $Name, array $Users): int|false
    {
        if (trim($Name) === '') {
            echo $this->Translate('The name of the favorite list must not be empty.') . PHP_EOL;
            return false;
        }
        $Output = $this->RunFavoritesScript(\HMExtended\Favorites::ListScript() . \HMExtended\Favorites::UsersScript());
        if ($Output === false) {
            return false;
        }
        // Auch Listen ohne Benutzer und die Systemlisten belegen ihren Namen.
        foreach (\HMExtended\Favorites::ParseList($Output) as $List) {
            if ($List['Name'] === $Name) {
                echo sprintf($this->Translate('Favorite list %s already exists.'), $Name) . PHP_EOL;
                return false;
            }
        }
        $CcuUsers = \HMExtended\Favorites::ParseUsers($Output);
        $UserIds = (count($Users) == 0) ? array_keys($CcuUsers) : [];
        foreach ($Users as $User) {
            $UserId = array_search((string) $User, $CcuUsers, true);
            if ($UserId === false) {
                echo sprintf($this->Translate('CCU user %s does not exist.'), (string) $User) . PHP_EOL;
                return false;
            }
            $UserIds[] = $UserId;
        }
        if (count($UserIds) == 0) {
            echo $this->Translate('The CCU has no users.') . PHP_EOL;
            return false;
        }
        $this->PrepareUriDecode($Name);
        $Result = $this->RunChangeScript(\HMExtended\Favorites::CreateScript($Name, array_values(array_unique($UserIds))), $Name, 0);
        return ($Result === false) ? false : $Result['ID'];
    }

    /**
     * IPS-Instanz-Funktion 'HM_AddToFavoriteList'.
     * Hängt einen Kanal, eine Systemvariable, eine Alarmvariable oder ein Programm ans Ende einer Favoritenliste.
     *
     * @param string $Name Name der Liste.
     * @param int $CCUID CCU-ID des Objektes.
     * @param bool $Operable true = Funktion `Bedienung`, false = `Status`.
     *
     * @return bool true bei Erfolg. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function AddToFavoriteList(string $Name, int $CCUID, bool $Operable): bool
    {
        $List = $this->FindList($Name);
        if ($List === false) {
            return false;
        }
        if (in_array($CCUID, array_column($List['Entries'], 'CCUID'), true)) {
            echo sprintf($this->Translate('Object %d is already in favorite list %s.'), $CCUID, $Name) . PHP_EOL;
            return false;
        }
        return $this->RunChangeScript(\HMExtended\Favorites::AddScript($List['CCUID'], $CCUID, $Operable), $Name, $CCUID) !== false;
    }

    /**
     * IPS-Instanz-Funktion 'HM_AddSeparatorToFavoriteList'.
     * Hängt eine Trennzeile ans Ende einer Favoritenliste.
     *
     * @param string $Name Name der Liste.
     *
     * @return int|false CCU-ID der Trennzeile. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function AddSeparatorToFavoriteList(string $Name): int|false
    {
        $List = $this->FindList($Name);
        if ($List === false) {
            return false;
        }
        $Result = $this->RunChangeScript(\HMExtended\Favorites::AddSeparatorScript($List['CCUID']), $Name, 0);
        return ($Result === false) ? false : $Result['ID'];
    }

    /**
     * IPS-Instanz-Funktion 'HM_RemoveFromFavoriteList'.
     * Entfernt einen Eintrag aus einer Favoritenliste. Das Objekt selbst bleibt in der CCU, nur Trennzeilen werden gelöscht.
     *
     * @param string $Name Name der Liste.
     * @param int $CCUID CCU-ID des Eintrags (siehe HM_GetFavoriteList).
     *
     * @return bool true bei Erfolg. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function RemoveFromFavoriteList(string $Name, int $CCUID): bool
    {
        $List = $this->FindList($Name);
        if ($List === false) {
            return false;
        }
        $Index = array_search($CCUID, array_column($List['Entries'], 'CCUID'), true);
        if ($Index === false) {
            echo sprintf($this->Translate('Object %d is not in favorite list %s.'), $CCUID, $Name) . PHP_EOL;
            return false;
        }
        $Separator = $List['Entries'][$Index]['Type'] === \HMExtended\Favorites::TypeSeparator;
        return $this->RunChangeScript(\HMExtended\Favorites::RemoveScript($List['CCUID'], $CCUID, $Separator), $Name, $CCUID) !== false;
    }

    /**
     * IPS-Instanz-Funktion 'HM_DeleteFavoriteList'.
     * Löscht eine Favoritenliste samt ihren Trennzeilen aus der CCU (nicht rückgängig zu machen). Kanäle, Variablen und Programme
     * der Einträge bleiben erhalten.
     *
     * @param string $Name Name der Liste.
     *
     * @return bool true bei Erfolg. Bei einem Fehler false (die Meldung erhält der Aufrufer).
     */
    public function DeleteFavoriteList(string $Name): bool
    {
        $List = $this->FindList($Name);
        if ($List === false) {
            return false;
        }
        return $this->RunChangeScript(\HMExtended\Favorites::DeleteScript($List['CCUID']), $Name, 0) !== false;
    }

    //################# protected

    /**
     * Sendet ein HM-Script ohne Meldungen an den Aufrufer (Test auf `UriDecode()`); Fehler nur im Debug.
     *
     * @return string|false Die Ausgabe, bei einem Fehler false.
     */
    protected function RunScriptQuiet(string $Script): string|false
    {
        ob_start();
        $Output = $this->RunFavoritesScript($Script);
        $Errors = trim((string) ob_get_clean());
        if ($Errors !== '') {
            $this->SendDebug('Error', $Errors, 0);
        }
        return $Output;
    }

    /**
     * Wird ausgeführt wenn der Kernel hochgefahren wurde.
     */
    protected function KernelReady(): void
    {
        parent::KernelReady();
        $this->ApplyChanges();
    }

    /**
     * Aktionen des Formulars.
     */
    protected function ProcessRequestAction(string $Ident, mixed $Value, bool &$done = false): void
    {
        parent::ProcessRequestAction($Ident, $Value, $done);
        if ($done) {
            return;
        }
        switch ($Ident) {
            case self::ActionReload:
                $done = true;
                $this->UpdateFormField(self::FormList, 'values', json_encode($this->FormValues()));
                return;
            case self::ActionShowObjects:
                $done = true;
                $this->ShowObjects((string) $Value);
                return;
            case self::ActionSelectObject:
                $done = true;
                $this->SelectObject((int) $Value);
                return;
        }
    }

    //################# PRIVATE

    /**
     * Liest die Favoriten von der CCU und ergänzt die Symcon-Instanzen und -Variablen.
     *
     * @return array|false Siehe GetFavorites().
     */
    private function ReadFavorites(): array|false
    {
        if (!$this->HasActiveParent()) {
            echo $this->Translate('Instance has no active parent instance!') . PHP_EOL;
            return false;
        }
        $Output = $this->RunFavoritesScript(\HMExtended\Favorites::ListScript());
        if ($Output === false) {
            return false;
        }
        return $this->AddSymconObjects(\HMExtended\Favorites::Build(\HMExtended\Favorites::ParseList($Output)));
    }

    /**
     * Sendet ein HM-Script und liefert dessen Ausgabe (ohne das XML der CCU). Fehler werden per echo gemeldet.
     *
     * @return string|false Die Ausgabe, bei einem Fehler false.
     */
    private function RunFavoritesScript(string $Script): string|false
    {
        if (!$this->HasActiveParent()) {
            echo $this->Translate('Instance has no active parent instance!') . PHP_EOL;
            return false;
        }
        $Result = $this->LoadHMScript($Script);
        if ($Result === false) {
            return false;
        }
        $Output = \HMExtended\ScriptParser::SplitOutput($Result)[0];
        $this->SendDebug('Output', $Output, 0);
        return $Output;
    }

    /**
     * Liest die Favoriten und liefert die Liste `$Name` (nur Listen mit Benutzern, wie HM_GetFavorites).
     *
     * @return array|false ['CCUID' => int, 'Users' => string[], 'Entries' => array[]]; fehlt die Liste, Meldung und false.
     */
    private function FindList(string $Name): array|false
    {
        $Output = $this->RunFavoritesScript(\HMExtended\Favorites::ListScript());
        if ($Output === false) {
            return false;
        }
        $Lists = \HMExtended\Favorites::Build(\HMExtended\Favorites::ParseList($Output));
        if (!isset($Lists[$Name])) {
            echo sprintf($this->Translate('Favorite list %s does not exist.'), $Name) . PHP_EOL;
            return false;
        }
        return $Lists[$Name];
    }

    /**
     * Sendet ein Script zum Ändern der Favoriten und wertet dessen Ergebnis aus. Jedes andere Ergebnis als `OK` wird gemeldet.
     *
     * @param string $Script Das HM-Script (Favorites::…Script()).
     * @param string $Name Name der Liste (für Meldungen).
     * @param int $CCUID CCU-ID des Objektes (für Meldungen, 0 = keines).
     *
     * @return array|false Favorites::ParseResult() bei Erfolg, sonst false.
     */
    private function RunChangeScript(string $Script, string $Name, int $CCUID): array|false
    {
        $Output = $this->RunFavoritesScript($Script);
        if ($Output === false) {
            return false;
        }
        $Result = \HMExtended\Favorites::ParseResult($Output);
        switch ($Result['Result']) {
            case \HMExtended\Favorites::ResultOk:
                return $Result;
            case \HMExtended\Favorites::ResultMissing:
                echo (($CCUID == 0)
                    ? sprintf($this->Translate('Favorite list %s does not exist.'), $Name)
                    : sprintf($this->Translate('Object %d does not exist in the CCU.'), $CCUID)) . PHP_EOL;
                return false;
            case \HMExtended\Favorites::ResultInvalid:
                echo sprintf($this->Translate('Object %d cannot be an entry of a favorite list.'), $CCUID) . PHP_EOL;
                return false;
            case \HMExtended\Favorites::ResultLocked:
                echo sprintf($this->Translate('Favorite list %s cannot be deleted.'), $Name) . PHP_EOL;
                return false;
        }
        echo $this->Translate('The CCU did not change the favorite list.') . PHP_EOL;
        return false;
    }

    /**
     * Ergänzt jeden Eintrag um `ObjectIDs`, die zugehörigen Symcon-Objekte (leer = keine).
     * Berücksichtigt werden nur Instanzen am selben Homematic Socket.
     * - Kanal: Instanzen; Homematic-Geräte von Symcon und Gerätemodule dieser Library mit der Adresse des Kanals, ohne solche Instanz
     *   die mit der Adresse des Gerätes ohne Kanal (z.B. Heizgruppen).
     * - Systemvariable, Programm: Variablen, deren Ident die CCU-ID ist, aus allen Instanzen „System Variables“ bzw. „Programs“.
     * - Alarmvariable: Instanzen „Alarm Variable“ für diese Alarmvariable.
     */
    private function AddSymconObjects(array $Lists): array
    {
        $ParentId = IPS_GetInstance($this->InstanceID)['ConnectionID'];
        $SameParent = fn (int $InstanceId): bool => IPS_GetInstance($InstanceId)['ConnectionID'] == $ParentId;
        $ByAddress = [];
        foreach (array_merge(self::$DeviceModuleIds, [\HMExtended\GUID::HmDevice]) as $ModuleId) {
            foreach (array_filter(IPS_GetInstanceListByModuleID($ModuleId), $SameParent) as $InstanceId) {
                $Address = (string) @IPS_GetProperty($InstanceId, \HMExtended\Device\Property::Address);
                if ($Address !== '') {
                    $ByAddress[$Address][] = $InstanceId;
                }
            }
        }
        $Holders = [
            \HMExtended\Favorites::TypeSystemVariable => array_values(array_filter(IPS_GetInstanceListByModuleID(\HMExtended\GUID::Systemvariablen), $SameParent)),
            \HMExtended\Favorites::TypeProgram        => array_values(array_filter(IPS_GetInstanceListByModuleID(\HMExtended\GUID::Programme), $SameParent))
        ];
        $Alarms = [];
        foreach (array_filter(IPS_GetInstanceListByModuleID(\HMExtended\GUID::Alarmvariable), $SameParent) as $InstanceId) {
            $Alarms[(int) @IPS_GetProperty($InstanceId, \HMExtended\Device\Property::AlarmID)][] = $InstanceId;
        }
        foreach ($Lists as &$List) {
            foreach ($List['Entries'] as &$Entry) {
                $ObjectIds = [];
                switch ($Entry['Type']) {
                    case \HMExtended\Favorites::TypeChannel:
                        // Module mit Geräteadresse ohne Kanal (z.B. Heizgruppen) gehören zu allen Kanälen des Gerätes.
                        $ObjectIds = $ByAddress[$Entry['Address']] ?? $ByAddress[explode(':', $Entry['Address'])[0]] ?? [];
                        break;
                    case \HMExtended\Favorites::TypeSystemVariable:
                    case \HMExtended\Favorites::TypeProgram:
                        foreach ($Holders[$Entry['Type']] as $InstanceId) {
                            $ChildId = @IPS_GetObjectIDByIdent((string) $Entry['CCUID'], $InstanceId);
                            if (($ChildId !== false) && IPS_VariableExists($ChildId)) {
                                $ObjectIds[] = $ChildId;
                            }
                        }
                        break;
                    case \HMExtended\Favorites::TypeAlarmVariable:
                        $ObjectIds = $Alarms[$Entry['CCUID']] ?? [];
                        break;
                }
                $Entry['ObjectIDs'] = $ObjectIds;
            }
        }
        return $Lists;
    }

    /**
     * Zeilen des Baums im Formular: je Favoritenliste ein Knoten mit den Benutzern, darunter die Einträge.
     * Der Baum sortiert nach `id`, die fortlaufenden IDs erhalten die Reihenfolge der CCU.
     *
     * @return array[]
     */
    private function FormValues(): array
    {
        $Lists = $this->ReadFavorites();
        if ($Lists === false) {
            return [];
        }
        $Values = [];
        $Id = 0;
        foreach ($Lists as $ListName => $List) {
            $ListId = ++$Id;
            $Values[] = [
                'id'       => $ListId,
                'Name'     => $ListName,
                'Users'    => implode(', ', $List['Users']),
                'Type'     => '',
                'Address'  => '',
                'Device'   => '',
                'Function' => '',
                'Objects'  => '',
                'IDs'      => '[]',
                'expanded' => true
            ];
            foreach ($List['Entries'] as $Entry) {
                $Values[] = [
                    'id'       => ++$Id,
                    'parent'   => $ListId,
                    'Name'     => $Entry['Name'],
                    'Users'    => '',
                    'Type'     => $this->Translate($Entry['Type']),
                    'Address'  => $Entry['Address'],
                    'Device'   => $Entry['DeviceType'],
                    'Function' => ($Entry['Type'] === \HMExtended\Favorites::TypeSeparator) ? '' : $this->Translate($Entry['Operable'] ? 'Operation' : 'Status'),
                    'Objects'  => implode(', ', array_map('IPS_GetName', $Entry['ObjectIDs'])),
                    'IDs'      => json_encode($Entry['ObjectIDs'])
                ];
            }
        }
        return $Values;
    }
    /**
     * Klick auf einen Eintrag im Baum: Öffnet das Popup mit seinen Symcon-Objekten. Ohne Objekte passiert nichts.
     * Bei genau einem Objekt ist es gleich gewählt.
     *
     * @param string $IDs Objekt-IDs des Eintrags als JSON (verborgene Spalte des Baums).
     */
    private function ShowObjects(string $IDs): void
    {
        $ObjectIds = array_values(array_filter(array_map('intval', (array) (json_decode($IDs, true) ?? [])), 'IPS_ObjectExists'));
        if (count($ObjectIds) == 0) {
            return;
        }
        $Values = [];
        foreach ($ObjectIds as $ObjectId) {
            $Values[] = [
                'ObjectID' => $ObjectId,
                'Name'     => IPS_GetName($ObjectId),
                'Kind'     => $this->Translate(IPS_InstanceExists($ObjectId) ? 'Instance' : 'Variable'),
                'Location' => IPS_GetLocation($ObjectId)
            ];
        }
        $this->UpdateFormField(self::FormObjectsList, 'values', json_encode($Values));
        $this->SelectObject((count($ObjectIds) == 1) ? $ObjectIds[0] : 0);
        $this->UpdateFormField(self::FormObjectsPopup, 'visible', true);
    }

    /**
     * Auswahl im Popup: Belegt die Schaltfläche zum Öffnen des Objektes (0 = keine Auswahl, Schaltfläche gesperrt).
     */
    private function SelectObject(int $ObjectId): void
    {
        $Valid = ($ObjectId > 0) && IPS_ObjectExists($ObjectId);
        $this->UpdateFormField(self::FormOpenObject, 'objectID', $Valid ? $ObjectId : 0);
        $this->UpdateFormField(self::FormOpenObject, 'enabled', $Valid);
    }
}

/* @} */
