<?php

declare(strict_types=1);

require_once __DIR__ . '/../libs/HMTypes.php';
require_once __DIR__ . '/../libs/HMSystemVariables.php';
require_once __DIR__ . '/../libs/HMFavorites.php';

use HMExtended\Favorites;
use PHPUnit\Framework\TestCase;

/**
 * Prüft das HM-Script und den Parser für die Favoritenlisten der CCU.
 * Die Ausgabe stammt von einer CCU (RaspberryMatic, 2026-12-01), Seriennummern und Benutzernamen sind verfremdet.
 */
class FavoritesScriptTest extends TestCase
{
    private const ListOutput = "U\t1004\tAdmin\t1439\r\nU\t1004\tAdmin\t5700\r\nU\t1004\tAdmin\t5699\r\n" .
        "U\t1611\tAnna\t5700\r\nU\t1611\tAnna\t5699\r\nU\t1611\tAnna\t1439\r\n" .
        "U\t2486\tBernd\t5699\r\n" .
        "L\t5700\ttrue\tHeizung\r\n" .
        "E\t5700\t25388\tCHANNEL\tINT0000006:1\ttrue\tDiele Heizgruppe INT0000006:1\r\n" .
        "E\t5700\t26013\tCHANNEL\tINT0000007:1\tfalse\tTim Heizgruppe INT0000007:1\r\n" .
        "E\t5700\t950\tVARDP\t\ttrue\tAnwesenheit\r\n" .
        "L\t30406\ttrue\tHeizung\r\n" .
        "L\t1439\ttrue\tLicht\r\n" .
        "E\t1439\t5549\tCHANNEL\tIEQ0000001:1\tfalse\tGardrobe Licht\tHM-LC-Sw4-DR\r\n" .
        "E\t1439\t5555\tCHANNEL\tIEQ0000001:2\tfalse\tKellertreppe Licht\tHM-LC-Sw4-DR\r\n" .
        "L\t202\tfalse\tPC\r\n" .
        "E\t202\t1439\tFAVORITE\t\tfalse\tLicht\r\n" .
        "E\t202\t5699\tFAVORITE\t\tfalse\tVerschluß\r\n" .
        "E\t202\t5700\tFAVORITE\t\tfalse\tHeizung\r\n" .
        "L\t203\tfalse\tPDA\r\n" .
        "L\t5699\ttrue\tVerschluß\r\n" .
        "E\t5699\t28784\tPROGRAM\t\ttrue\tHaustürklingel\t\r\n" .
        "E\t5699\t30408\tOBJECT\t\tfalse\t\r\n" .
        "E\t5699\t1253\tALARMDP\t\ttrue\tExt. Alarm Haus\r\n" .
        "E\t5699\t20512\tCHANNEL\tLEQ0000002:1\tfalse\tHM-Dis-WM55 LEQ0000002:1\r\n" .
        "L\t204\tfalse\tZentrale\r\n";

    public function testParseListReadsListsEntriesAndUsers(): void
    {
        $Lists = Favorites::ParseList(self::ListOutput);
        $this->assertSame([5700, 30406, 1439, 202, 203, 5699, 204], array_keys($Lists));
        $this->assertSame([
            'Name'    => 'Licht',
            'Visible' => true,
            'Users'   => [1004 => 'Admin', 1611 => 'Anna'],
            'Entries' => [
                ['ID' => 5549, 'Type' => 'CHANNEL', 'Address' => 'IEQ0000001:1', 'StatusOnly' => false, 'Name' => 'Gardrobe Licht', 'DeviceType' => 'HM-LC-Sw4-DR'],
                ['ID' => 5555, 'Type' => 'CHANNEL', 'Address' => 'IEQ0000001:2', 'StatusOnly' => false, 'Name' => 'Kellertreppe Licht', 'DeviceType' => 'HM-LC-Sw4-DR']
            ]
        ], $Lists[1439]);
        $this->assertSame([1004 => 'Admin', 1611 => 'Anna', 2486 => 'Bernd'], $Lists[5699]['Users']);
        $this->assertFalse($Lists[202]['Visible']);
        $this->assertSame([], $Lists[30406]['Users']);
    }

    public function testBuildReturnsOnlyListsWithUsersKeyedByName(): void
    {
        $Lists = Favorites::Build(Favorites::ParseList(self::ListOutput));
        // Ohne Benutzer: die Systemlisten PC, PDA, Zentrale und 30406 (heißt ebenfalls „Heizung“, leer).
        // Solche Listen zeigt die WebUI nicht an, kein Benutzer kann sie bearbeiten (live 2026-12-01).
        $this->assertSame(['Heizung', 'Licht', 'Verschluß'], array_keys($Lists));
        $this->assertSame(5700, $Lists['Heizung']['CCUID']);
        $this->assertSame(['Admin', 'Anna'], $Lists['Heizung']['Users']);
        $this->assertSame(['Admin', 'Anna', 'Bernd'], $Lists['Verschluß']['Users']);
    }

    public function testListWithSameNameButWithoutUsersDoesNotReplaceTheList(): void
    {
        $Lists = Favorites::Build(Favorites::ParseList("L\t20\ttrue\tDoppelt\r\nE\t20\t21\tCHANNEL\tX:1\tfalse\tKanal\r\nL\t30\ttrue\tDoppelt\r\nU\t1\tAdmin\t20\r\n"));
        $this->assertSame(['Doppelt'], array_keys($Lists));
        $this->assertSame(20, $Lists['Doppelt']['CCUID']);
    }

    public function testBuildMapsEntryTypesAndFunction(): void
    {
        $Entries = Favorites::Build(Favorites::ParseList(self::ListOutput))['Verschluß']['Entries'];
        $this->assertSame([Favorites::TypeProgram, Favorites::TypeSeparator, Favorites::TypeAlarmVariable, Favorites::TypeChannel], array_column($Entries, 'Type'));
        $this->assertSame([false, true, false, true], array_column($Entries, 'Operable'));
        $this->assertSame(['type' => 'Channel', 'CCUID' => 20512], ['type' => $Entries[3]['Type'], 'CCUID' => $Entries[3]['CCUID']]);
        $this->assertSame('LEQ0000002:1', $Entries[3]['Address']);
        $Heating = Favorites::Build(Favorites::ParseList(self::ListOutput))['Heizung']['Entries'];
        $this->assertSame(Favorites::TypeSystemVariable, $Heating[2]['Type']);
        $this->assertSame([false, true, false], array_column($Heating, 'Operable'));
    }

    public function testBuildReturnsDeviceTypeOfChannels(): void
    {
        $Lists = Favorites::Build(Favorites::ParseList(self::ListOutput));
        $this->assertSame(['HM-LC-Sw4-DR', 'HM-LC-Sw4-DR'], array_column($Lists['Licht']['Entries'], 'DeviceType'));
        // Programm mit leerem Typ, ältere Ausgabe ohne Spalte: leer.
        $this->assertSame(['', '', '', ''], array_column($Lists['Verschluß']['Entries'], 'DeviceType'));
    }

    public function testUnknownTypeIsPassedThrough(): void
    {
        $Lists = Favorites::Build(Favorites::ParseList("U\t1\tA\t7\r\nL\t7\ttrue\tX\r\nE\t7\t9\tFOO\t\tfalse\tUnbekannt\r\n"));
        $this->assertSame(['FOO', ''], [$Lists['X']['Entries'][0]['Type'], $Lists['X']['Entries'][0]['Address']]);
    }

    public function testParseListUnescapesAndIgnoresBrokenRows(): void
    {
        $Lists = Favorites::ParseList("L\t1\ttrue\t100%25 Licht%09EG\r\nE\t1\t2\tCHANNEL\r\nE\t9\t3\tCHANNEL\tX:1\tfalse\tohne Liste\r\nU\t5\r\nkaputt\r\n\r\n");
        $this->assertSame([1 => ['Name' => "100% Licht\tEG", 'Visible' => true, 'Users' => [], 'Entries' => []]], $Lists);
    }

    public function testListScriptUsesFavoritesAndNoBackslashLiteral(): void
    {
        $Script = Favorites::ListScript();
        $this->assertStringContainsString('dom.GetObject(ID_FAVORITES).EnumIDs()', $Script);
        $this->assertStringContainsString('oD = dom.GetObject(oE.Device());', $Script);
        $this->assertStringContainsString('sT = oD.HssType();', $Script);
        $this->assertStringContainsString('oL.Name().StartsWith("_USER")', $Script);
        $this->assertStringContainsString('oL.Name().Substr(5, 20).ToInteger()', $Script);
        $this->assertStringContainsString('oL.FavControlIDs().EnumIDs()', $Script);
        // Die ReGa der eQ-3-Firmware verwirft ein Script mit dem Literal "\\" komplett (Forum #814 ff.).
        $this->assertStringNotContainsString('\\\\', $Script);
    }

    public function testUsersScriptCanBeAppendedToListScript(): void
    {
        $Script = Favorites::UsersScript();
        $this->assertStringContainsString('dom.GetObject(ID_USERS).EnumEnabledVisibleIDs()', $Script);
        // Eigene Variablennamen, das Script wird an ListScript() angehängt.
        preg_match_all('/(?:string|object) (\w+)/', Favorites::ListScript(), $ListVariables);
        preg_match_all('/(?:string|object) (\w+)/', $Script, $UserVariables);
        $this->assertSame([], array_intersect($ListVariables[1], $UserVariables[1]));
        $this->assertSame([1004 => 'Admin', 1611 => "Anna\tB"], Favorites::ParseUsers("L\t1\ttrue\tX\r\nA\t1004\tAdmin\r\nA\t1611\tAnna%09B\r\nA\t5\r\n"));
    }

    public function testCreateScriptAddsListToFavoritesPcAndUsers(): void
    {
        $Script = Favorites::CreateScript('Licht "EG"', [1004, 1611]);
        $this->assertStringContainsString('oL = dom.CreateObject(OT_FAVORITE, "Licht \"EG\"");', $Script);
        $this->assertStringContainsString('oL.EnumType(etFavorite);', $Script);
        $this->assertStringContainsString('oF.Add(oL.ID());', $Script);
        $this->assertStringContainsString('oS = dom.GetObject(202);', $Script);
        $this->assertStringContainsString('foreach (sU, "1004\t1611")', $Script);
        $this->assertStringContainsString('oU = oF.Get("_USER" # sU);', $Script);
        $this->assertStringContainsString('oU = dom.CreateObject(OT_FAVORITE, "_USER" # sU);', $Script);
        $this->assertStringContainsString('oU.Add(oL.ID());', $Script);
        $this->assertStringContainsString('WriteLine("OK\t" # oL.ID());', $Script);
    }

    public function testCreateScriptSendsUmlautsWithUriDecode(): void
    {
        \HMExtended\SystemVariables::$UriDecode = true;
        try {
            $this->assertStringContainsString('dom.CreateObject(OT_FAVORITE, "Verschlu%DF".UriDecode())', Favorites::CreateScript('Verschluß', [1]));
        } finally {
            \HMExtended\SystemVariables::$UriDecode = false;
        }
    }

    public function testAddScriptChecksTypeAndResult(): void
    {
        $Script = Favorites::AddScript(1439, 5549, true);
        $this->assertStringContainsString('object oL = dom.GetObject(1439); object oE = dom.GetObject(5549);', $Script);
        $this->assertStringContainsString('"\tCHANNEL\tVARDP\tALARMDP\tPROGRAM\t".Find("\t" # oE.TypeName() # "\t") >= 0', $Script);
        $this->assertStringContainsString('oL.Add(oE.ID());', $Script);
        $this->assertStringNotContainsString('FavControlIDs', $Script);
        $this->assertStringContainsString('("\t" # oL.EnumIDs() # "\t").Find("\t5549\t") >= 0) { WriteLine("OK"); }', $Script);
        $this->assertStringContainsString('WriteLine("INVALID")', $Script);
        $this->assertStringContainsString('WriteLine("MISSING")', $Script);
        // Funktion Status
        $this->assertStringContainsString('oL.FavControlIDs().Add(oE.ID());', Favorites::AddScript(1439, 5549, false));
    }

    public function testAddSeparatorScriptCreatesObjectOnlyForExistingList(): void
    {
        $Script = Favorites::AddSeparatorScript(1439);
        $this->assertMatchesRegularExpression('/if \(oL\) \{\R oT = dom\.CreateObject\(OT_OBJECT\);/', $Script);
        $this->assertStringContainsString('oL.Add(oT.ID()); WriteLine("OK\t" # oT.ID());', $Script);
    }

    public function testRemoveScriptDeletesOnlySeparators(): void
    {
        $Script = Favorites::RemoveScript(5699, 28784, false);
        $this->assertStringContainsString('oL.Remove(28784);', $Script);
        $this->assertStringContainsString('oL.FavControlIDs().Remove(28784);', $Script);
        $this->assertStringNotContainsString('DeleteObject', $Script);
        $this->assertStringContainsString('("\t" # oL.EnumIDs() # "\t").Find("\t28784\t") < 0) { WriteLine("OK"); }', $Script);
        $this->assertStringContainsString('if ((oE.TypeName() == "OBJECT") && (oE.Name() == "")) { dom.DeleteObject(30408); }', Favorites::RemoveScript(5699, 30408, true));
    }

    public function testDeleteScriptRemovesListFromAllContainersAndDeletesSeparators(): void
    {
        $Script = Favorites::DeleteScript(5699);
        $this->assertStringContainsString('if (oL.Unerasable()) { WriteLine("LOCKED"); }', $Script);
        $this->assertStringContainsString('if (sC.ToInteger() != 5699) { oC = dom.GetObject(sC); if (oC) { oC.Remove(5699); } }', $Script);
        $this->assertStringContainsString('oF.Remove(5699);', $Script);
        $this->assertStringContainsString('dom.DeleteObject(5699);', $Script);
        $this->assertStringContainsString('foreach (sE, sS) { dom.DeleteObject(sE.ToInteger()); }', $Script);
        $this->assertStringContainsString('if (!dom.GetObject(5699)) { WriteLine("OK"); }', $Script);
    }

    public function testChangeScriptsHaveNoBackslashLiteral(): void
    {
        foreach ([Favorites::UsersScript(), Favorites::CreateScript('Licht', [1]), Favorites::AddScript(1, 2, false), Favorites::AddSeparatorScript(1),
            Favorites::RemoveScript(1, 2, true), Favorites::DeleteScript(1)] as $Script) {
            $this->assertStringNotContainsString('\\\\', $Script);
        }
    }

    public function testParseResult(): void
    {
        $this->assertSame(['Result' => 'OK', 'ID' => 6012], Favorites::ParseResult("OK\t6012\r\n"));
        $this->assertSame(['Result' => 'MISSING', 'ID' => 0], Favorites::ParseResult("MISSING\r\n"));
        $this->assertSame(['Result' => '', 'ID' => 0], Favorites::ParseResult(''));
    }
}
