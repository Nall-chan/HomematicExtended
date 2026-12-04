<?php

declare(strict_types=1);

include_once __DIR__ . '/HomematicModuleTestCase.php';
require_once __DIR__ . '/../Favorites/module.php';

/**
 * Platzhalter für die Module System Variables und Programs (Variablen mit der CCU-ID als Ident).
 */
class FavoritesTestHolder extends IPSModuleStrict
{
    protected function getTime(): int
    {
        return 0;
    }
}

/**
 * Platzhalter für das Modul Alarm Variable (Eigenschaft AlarmID).
 */
class FavoritesTestAlarm extends IPSModuleStrict
{
    public function Create(): void
    {
        parent::Create();
        $this->RegisterPropertyInteger(\HMExtended\Device\Property::AlarmID, 0);
    }

    protected function getTime(): int
    {
        return 0;
    }
}

class FavoritesTest extends HomematicModuleTestCase
{
    private const Output = "U\t1004\tAdmin\t5700\r\nU\t1611\tAnna\t5700\r\nU\t1004\tAdmin\t5699\r\n" .
        "L\t5700\ttrue\tHeizung\r\n" .
        "E\t5700\t25388\tCHANNEL\tINT0000006:1\ttrue\tDiele Heizgruppe\tHmIP-HEATING\r\n" .
        "E\t5700\t950\tVARDP\t\ttrue\tAnwesenheit\r\n" .
        "E\t5700\t951\tVARDP\t\tfalse\tOhne Instanz\r\n" .
        "L\t30406\ttrue\tHeizung\r\n" .
        "L\t5699\ttrue\tVerschluß\r\n" .
        "E\t5699\t28784\tPROGRAM\t\ttrue\tHaustürklingel\r\n" .
        "E\t5699\t30408\tOBJECT\t\tfalse\t\r\n" .
        "E\t5699\t1253\tALARMDP\t\ttrue\tExt. Alarm Haus\r\n" .
        "E\t5699\t20512\tCHANNEL\tLEQ0000002:1\tfalse\tDisplay\r\n" .
        "L\t202\tfalse\tPC\r\n" .
        "E\t202\t5700\tFAVORITE\t\tfalse\tHeizung\r\n";

    private int $IoId;
    private int $FavoritesId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->IoId = $this->createFakeIo();
        // Die CCU liefert ISO-8859-1.
        FakeHomematicIO::$ScriptResponse = mb_convert_encoding(self::Output, 'ISO-8859-1', 'UTF-8') . '<xml><exec>/x</exec><sessionId></sessionId><httpUserAgent>x</httpUserAgent></xml>';
        $this->FavoritesId = $this->createDevice(HomeMaticFavorites::class, \HMExtended\GUID::Favorites, 'HMFA', $this->IoId);
        IPS_ApplyChanges($this->FavoritesId);
    }

    public function testFavoritesAreKeyedByNameWithUsers(): void
    {
        $Lists = $this->favorites()->GetFavorites();
        // Ohne Benutzer: Systemliste PC und die leere zweite „Heizung“ (30406).
        $this->assertSame(['Heizung', 'Verschluß'], array_keys($Lists));
        $this->assertSame(5700, $Lists['Heizung']['CCUID']);
        $this->assertSame(['Admin', 'Anna'], $Lists['Heizung']['Users']);
        $this->assertSame('Haustürklingel', $Lists['Verschluß']['Entries'][0]['Name']);
    }

    public function testChannelsGetTheInstancesOfTheSameSocket(): void
    {
        $Device = $this->hmDevice('INT0000006:1', $this->IoId);
        // Gleiche Adresse an einem anderen Socket (zweite CCU) gehört nicht dazu.
        $this->hmDevice('INT0000006:1', IPS_CreateInstance(\HMExtended\GUID::HmIO));
        $Entry = $this->favorites()->GetFavoriteList('Heizung')[0];
        $this->assertSame(['Type' => 'Channel', 'CCUID' => 25388, 'Name' => 'Diele Heizgruppe', 'Address' => 'INT0000006:1', 'DeviceType' => 'HmIP-HEATING', 'Operable' => false, 'ObjectIDs' => [$Device]], $Entry);
    }

    public function testChannelFallsBackToInstanceWithDeviceAddress(): void
    {
        // Heizgruppen tragen die Adresse ohne Kanal.
        $Group = $this->hmDevice('INT0000006', $this->IoId);
        $this->assertSame([$Group], $this->favorites()->GetFavoriteList('Heizung')[0]['ObjectIDs']);
        // Eine Instanz mit genau der Adresse des Kanals hat Vorrang.
        $Channel = $this->hmDevice('INT0000006:1', $this->IoId);
        $this->assertSame([$Channel], $this->favorites()->GetFavoriteList('Heizung')[0]['ObjectIDs']);
    }

    public function testSystemVariablesProgramsAndAlarmsGetTheirSymconObjects(): void
    {
        $SystemVariables = $this->createDevice(FavoritesTestHolder::class, \HMExtended\GUID::Systemvariablen, 'FTSV', $this->IoId);
        $Variable = $this->variable($SystemVariables, '950');
        $Programs = $this->createDevice(FavoritesTestHolder::class, \HMExtended\GUID::Programme, 'FTPR', $this->IoId);
        $Program = $this->variable($Programs, '28784');
        $Alarm = $this->createDevice(FavoritesTestAlarm::class, \HMExtended\GUID::Alarmvariable, 'FTAV', $this->IoId);
        IPS_SetProperty($Alarm, \HMExtended\Device\Property::AlarmID, 1253);
        IPS_ApplyChanges($Alarm);

        // Dieselbe Systemvariable in einer zweiten Instanz (z.B. andere Auswahl) und an einem anderen Socket (zweite CCU).
        $Second = $this->createDevice(FavoritesTestHolder::class, \HMExtended\GUID::Systemvariablen, 'FTSV', $this->IoId);
        $SecondVariable = $this->variable($Second, '950');
        $Other = $this->createDevice(FavoritesTestHolder::class, \HMExtended\GUID::Systemvariablen, 'FTSV', IPS_CreateInstance(\HMExtended\GUID::HmIO));
        $this->variable($Other, '950');

        $Lists = $this->favorites()->GetFavorites();
        $this->assertSame([$Variable, $SecondVariable], $Lists['Heizung']['Entries'][1]['ObjectIDs']);
        $this->assertSame([], $Lists['Heizung']['Entries'][2]['ObjectIDs']);
        $this->assertSame([$Program], $Lists['Verschluß']['Entries'][0]['ObjectIDs']);
        $this->assertSame(['Separator', []], [$Lists['Verschluß']['Entries'][1]['Type'], $Lists['Verschluß']['Entries'][1]['ObjectIDs']]);
        $this->assertSame([$Alarm], $Lists['Verschluß']['Entries'][2]['ObjectIDs']);
    }

    public function testUnknownListIsReported(): void
    {
        ob_start();
        $Result = $this->favorites()->GetFavoriteList('Gibt es nicht');
        $this->assertSame('Favorite list Gibt es nicht does not exist.', trim((string) ob_get_clean()));
        $this->assertFalse($Result);
    }

    public function testCreateListChecksNameAndUsers(): void
    {
        $Users = "A\t1004\tAdmin\r\nA\t1611\tAnna\r\n";
        // Name schon vergeben, auch von einer Liste ohne Benutzer (30406 „Heizung“) oder einer Systemliste.
        $this->assertCreateFails('PC', [], 'Favorite list PC already exists.', $Users);
        $this->assertCreateFails('Gibt es', ['Bernd'], 'CCU user Bernd does not exist.', $Users);
        $this->assertCreateFails(' ', [], 'The name of the favorite list must not be empty.', $Users);
        $this->assertSame(0, count(FakeHomematicIO::$Requests), 'Nach einem leeren Namen wird nichts gesendet.');
    }

    public function testCreateListSendsUsersAndReturnsId(): void
    {
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output . "A\t1004\tAdmin\r\nA\t1611\tAnna\r\n"), $this->response("OK\t6012\r\n")];
        $this->assertSame(6012, $this->favorites()->CreateFavoriteList('Licht', []));
        $this->assertStringContainsString('foreach (sU, "1004\t1611")', end(FakeHomematicIO::$Requests)['Content']);
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output . "A\t1004\tAdmin\r\nA\t1611\tAnna\r\n"), $this->response("OK\t6013\r\n")];
        $this->assertSame(6013, $this->favorites()->CreateFavoriteList('Licht', ['Anna']));
        $this->assertStringContainsString('foreach (sU, "1611")', end(FakeHomematicIO::$Requests)['Content']);
    }

    public function testAddAndRemoveCheckTheEntriesOfTheList(): void
    {
        ob_start();
        $Result = $this->favorites()->AddToFavoriteList('Heizung', 950, true);
        $this->assertSame('Object 950 is already in favorite list Heizung.', trim((string) ob_get_clean()));
        $this->assertFalse($Result);
        ob_start();
        $Result = $this->favorites()->RemoveFromFavoriteList('Heizung', 1253);
        $this->assertSame('Object 1253 is not in favorite list Heizung.', trim((string) ob_get_clean()));
        $this->assertFalse($Result);
        ob_start();
        $Result = $this->favorites()->DeleteFavoriteList('PC');
        $this->assertSame('Favorite list PC does not exist.', trim((string) ob_get_clean()));
        $this->assertFalse($Result);
    }

    public function testChangesSendTheScriptForTheListAndEvaluateTheResult(): void
    {
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response("OK\r\n")];
        $this->assertTrue($this->favorites()->AddToFavoriteList('Heizung', 1253, false));
        $this->assertStringContainsString('object oL = dom.GetObject(5700); object oE = dom.GetObject(1253);', end(FakeHomematicIO::$Requests)['Content']);

        // Die Trennzeile 30408 wird gelöscht, andere Einträge nicht.
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response("OK\r\n")];
        $this->assertTrue($this->favorites()->RemoveFromFavoriteList('Verschluß', 30408));
        $this->assertStringContainsString('dom.DeleteObject(30408);', end(FakeHomematicIO::$Requests)['Content']);
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response("OK\r\n")];
        $this->assertTrue($this->favorites()->RemoveFromFavoriteList('Verschluß', 28784));
        $this->assertStringNotContainsString('DeleteObject', end(FakeHomematicIO::$Requests)['Content']);

        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response("OK\t6100\r\n")];
        $this->assertSame(6100, $this->favorites()->AddSeparatorToFavoriteList('Heizung'));

        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response("OK\r\n")];
        $this->assertTrue($this->favorites()->DeleteFavoriteList('Verschluß'));
        $this->assertStringContainsString('dom.DeleteObject(5699);', end(FakeHomematicIO::$Requests)['Content']);
    }

    public function testFailedChangesAreReported(): void
    {
        $Cases = [
            ["INVALID\r\n", fn () => $this->favorites()->AddToFavoriteList('Heizung', 5700, true), 'Object 5700 cannot be an entry of a favorite list.'],
            ["MISSING\r\n", fn () => $this->favorites()->AddToFavoriteList('Heizung', 99999, true), 'Object 99999 does not exist in the CCU.'],
            ["LOCKED\r\n", fn () => $this->favorites()->DeleteFavoriteList('Heizung'), 'Favorite list Heizung cannot be deleted.'],
            // Keine Ausgabe: die ReGa hat das Script nicht ausgeführt (z.B. Syntaxfehler).
            ['', fn () => $this->favorites()->AddSeparatorToFavoriteList('Heizung'), 'The CCU did not change the favorite list.']
        ];
        foreach ($Cases as [$Response, $Call, $Message]) {
            FakeHomematicIO::$ScriptResponses = [$this->response(self::Output), $this->response($Response)];
            ob_start();
            $Result = $Call();
            $this->assertSame($Message, trim((string) ob_get_clean()));
            $this->assertFalse($Result);
        }
    }

    public function testFormListsEveryEntry(): void
    {
        $Form = json_decode($this->favorites()->GetConfigurationForm(), true);
        $Values = array_values(array_filter($Form['actions'], fn (array $Action): bool => ($Action['name'] ?? '') === 'Favorites'))[0]['values'];
        // Je Liste ein Knoten, darunter die Einträge in der Reihenfolge der CCU (der Baum sortiert nach id).
        $this->assertCount(9, $Values);
        $this->assertSame([1, 'Heizung', 'Admin, Anna', true], [$Values[0]['id'], $Values[0]['Name'], $Values[0]['Users'], $Values[0]['expanded']]);
        $this->assertArrayNotHasKey('parent', $Values[0]);
        $this->assertSame([2, 1, 'Diele Heizgruppe', 'Channel', 'Status'], [$Values[1]['id'], $Values[1]['parent'], $Values[1]['Name'], $Values[1]['Type'], $Values[1]['Function']]);
        $this->assertSame([5, 'Verschluß', 'Admin'], [$Values[4]['id'], $Values[4]['Name'], $Values[4]['Users']]);
        $this->assertSame([5, 'Separator', ''], [$Values[6]['parent'], $Values[6]['Type'], $Values[6]['Function']]);
    }

    private function assertCreateFails(string $Name, array $Users, string $Message, string $UserOutput): void
    {
        FakeHomematicIO::$Requests = [];
        FakeHomematicIO::$ScriptResponses = [$this->response(self::Output . $UserOutput)];
        ob_start();
        $Result = $this->favorites()->CreateFavoriteList($Name, $Users);
        $this->assertSame($Message, trim((string) ob_get_clean()));
        $this->assertFalse($Result);
        // Nur gelesen, nichts angelegt.
        $this->assertLessThanOrEqual(1, count(FakeHomematicIO::$Requests));
    }

    /**
     * Antwort der CCU auf ein HM-Script (ISO-8859-1, mit dem XML-Teil).
     */
    private function response(string $Output): string
    {
        return mb_convert_encoding($Output, 'ISO-8859-1', 'UTF-8') . '<xml><exec>/x</exec><sessionId></sessionId><httpUserAgent>x</httpUserAgent></xml>';
    }

    private function favorites(): HomeMaticFavorites
    {
        return IPS\InstanceManager::getInstanceInterface($this->FavoritesId);
    }

    private function hmDevice(string $Address, int $IoId): int
    {
        if (!IPS\ModuleLoader::moduleExists(\HMExtended\GUID::HmDevice)) {
            $this->registerTestModule('FakeHmDevice', \HMExtended\GUID::HmDevice, MODULETYPE_DEVICE, 'FHMD', [
                'parentRequirements' => [\HMExtended\GUID::SendRpcToIO, \HMExtended\GUID::SendScriptToIO],
                'implemented'        => [self::DeviceDataFlow]
            ]);
        }
        $Device = IPS_CreateInstance(\HMExtended\GUID::HmDevice);
        IPS_ConnectInstance($Device, $IoId);
        IPS_SetProperty($Device, \HMExtended\Device\Property::Address, $Address);
        IPS_ApplyChanges($Device);
        return $Device;
    }

    private function variable(int $Parent, string $Ident): int
    {
        $Variable = IPS_CreateVariable(VARIABLETYPE_INTEGER);
        IPS_SetParent($Variable, $Parent);
        IPS_SetIdent($Variable, $Ident);
        return $Variable;
    }
}
