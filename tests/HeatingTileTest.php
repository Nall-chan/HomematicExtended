<?php

declare(strict_types=1);

include_once __DIR__ . '/HeatingTestCase.php';
require_once __DIR__ . '/../HeatingGroupHmIP/module.php';
require_once __DIR__ . '/../HeatingGroup/module.php';

/**
 * Testklasse: Die Stubs können keine Ereignisse (Wochenplan) anlegen. Der Wochenplan ist beim Einrichten abgeschaltet
 * (kein Ereignis), danach ist er für die Kachel eingeschaltet.
 */
class TileHeatingGroupHmIP extends HomeMaticIPHeatingGroup
{
    // Die Stubs können keine Ereignisse anlegen: „Wochenprogramm als Ereignis anlegen“ ist immer aus, die Kachel braucht die Eigenschaft nicht.
    public function ColorOf(float $Temperature): int
    {
        return $this->GetTemperatureColor($Temperature);
    }

    public static function Slots(array $Days, int $Plan): array|string
    {
        return static::SlotsToParams($Days, $Plan);
    }

    public function Messages(): array
    {
        return $this->GetMessageList();
    }

    protected function ReadPropertyBoolean(string $Name): bool
    {
        return ($Name == \HMExtended\Device\Property::Schedule) ? false : parent::ReadPropertyBoolean($Name);
    }
}

class TileHeatingGroup extends HomeMaticHeatingGroup
{
    protected function ReadPropertyBoolean(string $Name): bool
    {
        return ($Name == \HMExtended\Device\Property::Schedule) ? false : parent::ReadPropertyBoolean($Name);
    }
}

/**
 * Kachel der Heizungsmodule: Rollen und Werte, abgewählte Statusvariablen und das Schreiben des Wochenplans.
 */
class HeatingTileTest extends HeatingTestCase
{
    private const Address = '3014F711A0001F5A4993F31C';

    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testTileRolesAndValuesOfHmIPGroup(): void
    {
        $this->hmipDevice();
        $Config = $this->tileConfig();
        $this->assertSame('SET_POINT_TEMPERATURE', $Config['roles']['set']);
        $this->assertSame('SET_POINT_MODE', $Config['roles']['mode']);
        $this->assertSame('BOOST_MODE', $Config['roles']['boost']);
        $this->assertEqualsWithDelta(21.0, $Config['values']['set'], 0.001);
        $this->assertEqualsWithDelta(19.1, $Config['values']['actual'], 0.001);
        // LEVEL ist ein Anteil, BOOST_TIME in Sekunden
        $this->assertEqualsWithDelta(25.0, $Config['values']['valve'], 0.001);
        $this->assertEqualsWithDelta(5.0, $Config['values']['boostRemain'], 0.001);
        $this->assertTrue($Config['values']['boost']);
        $this->assertNull($Config['boostMode']);
        // HmIP: Komfort und Absenkung über die Aktionsvariablen der Instanz
        $this->assertTrue($Config['presetModes']);
        $this->assertSame('COMFORT_MODE', $Config['roles']['comfortMode']);
        // Mit Fensterzustand schaltet „Fenster offen“ den Zustand
        $this->assertTrue($Config['presetWindow']);
        $this->assertContains('set', $Config['actions']);
        $this->assertContains('mode', $Config['actions']);
        $this->assertNotContains('actual', $Config['actions']);
        $this->assertEqualsWithDelta(4.5, $Config['limits']['min'], 0.001);
    }

    public function testDisabledStatusVariablesAreMissingInTheTile(): void
    {
        $this->hmipDevice(['PARTY', 'LEVEL']);
        $Config = $this->tileConfig();
        foreach (['partyStart', 'partyEnd', 'partyTemp', 'valve'] as $Role) {
            $this->assertArrayNotHasKey($Role, $Config['roles'], $Role);
            $this->assertArrayNotHasKey($Role, $Config['values'], $Role);
        }
        $this->assertArrayHasKey('set', $Config['roles']);
    }

    public function testStateColorsComeFromThePresentationOfTheVariable(): void
    {
        $this->hmipDevice();
        $Colors = $this->tileConfig()['colors'];
        // Betriebsart: Aufzählung mit einer Farbe je Option
        $this->assertArrayHasKey('mode', $Colors);
        foreach ($Colors['mode'] as [$Min, $Max, $Color]) {
            $this->assertSame($Min, $Max);
            $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/', $Color);
        }
        // Ohne Farbe in der Darstellung fehlt die Rolle, die Kachel nimmt dann ihre eigene Farbe
        $this->assertArrayNotHasKey('boost', $Colors);
        // Vom Nutzer gewählter Heizungsaktor mit eigener Darstellung: Farbe des aktuellen Zustands
        $HeaterId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        SetValueBoolean($HeaterId, true);
        IPS_SetVariableCustomPresentation($HeaterId, [
            'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
            'OPTIONS'      => json_encode([
                ['Value' => false, 'Caption' => 'Off', 'ColorActive' => false, 'ColorValue' => -1],
                ['Value' => true, 'Caption' => 'On', 'ColorActive' => true, 'ColorValue' => 0xFF8800]
            ])
        ]);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $HeaterId);
        IPS_ApplyChanges($this->DeviceId);
        $Colors = $this->tileConfig()['colors'];
        $this->assertContains([1, 1, '#ff8800'], $Colors['heater']);
        SetValueBoolean($HeaterId, false);
        $this->device()->MessageSink(time(), $HeaterId, VM_UPDATE, [false, true, true]);
        $this->assertArrayNotHasKey('heater', $this->tileConfig()['colors']);
    }

    public function testHeaterStateVariableIsShownInTheTile(): void
    {
        $this->hmipDevice();
        $this->assertArrayNotHasKey('heater', $this->tileConfig()['roles']);
        // Boolean-Variable einer fremden Instanz (z.B. STATE des Schaltaktors eines HmIP-BWTH), vom Nutzer gewählt
        $HeaterId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        SetValueBoolean($HeaterId, true);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $HeaterId);
        IPS_ApplyChanges($this->DeviceId);
        $Config = $this->tileConfig();
        $this->assertArrayHasKey('heater', $Config['roles']);
        $this->assertTrue($Config['values']['heater']);
        $this->assertNotContains('heater', $Config['actions'], 'only displayed, not operated');
        // Die Ventilöffnung bleibt in den Daten, die Kachel zeigt den Zustand des Aktors an ihrer Stelle
        $this->assertArrayHasKey('valve', $Config['roles']);
        $this->assertContains($HeaterId, $this->device()->GetReferenceList());
        $this->assertContains(VM_UPDATE, $this->device()->Messages()[$HeaterId] ?? []);
        // Eine Aktualisierung der Variable geht an die Kachel
        SetValueBoolean($HeaterId, false);
        $this->device()->MessageSink(time(), $HeaterId, VM_UPDATE, [false, true, true]);
        $this->assertFalse($this->tileConfig()['values']['heater']);
    }

    public function testHeaterStateWithReversedProfileIsInverted(): void
    {
        $this->hmipDevice();
        $HeaterId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        IPS_SetVariableCustomPresentation($HeaterId, ['PRESENTATION' => VARIABLE_PRESENTATION_LEGACY, 'PROFILE' => '~Switch.Reversed']);
        SetValueBoolean($HeaterId, false);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $HeaterId);
        IPS_ApplyChanges($this->DeviceId);
        $this->assertTrue($this->tileConfig()['values']['heater']);
    }

    public function testWindowStateVariableIsShownInTheTile(): void
    {
        $this->hmipDevice();
        $this->assertArrayNotHasKey('windowSensor', $this->tileConfig()['roles']);
        $WindowId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        SetValueBoolean($WindowId, true);
        $HeaterId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::WindowState, $WindowId);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $HeaterId);
        IPS_ApplyChanges($this->DeviceId);
        $Config = $this->tileConfig();
        $this->assertSame(2, $Config['values']['windowSensor']);
        $this->assertNotContains('windowSensor', $Config['actions'], 'only displayed, not operated');
        // Beide gewählten Variablen sind referenziert und melden Aktualisierungen
        $this->assertEqualsCanonicalizing([$HeaterId, $WindowId], $this->device()->GetReferenceList());
        $this->assertContains(VM_UPDATE, $this->device()->Messages()[$WindowId] ?? []);
        SetValueBoolean($WindowId, false);
        $this->device()->MessageSink(time(), $WindowId, VM_UPDATE, [false, true, true]);
        $this->assertSame(0, $this->tileConfig()['values']['windowSensor']);
        // Abwählen löst nur diese Variable
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::WindowState, 1);
        IPS_ApplyChanges($this->DeviceId);
        $this->assertSame([$HeaterId], $this->device()->GetReferenceList());
        $this->assertArrayNotHasKey($WindowId, $this->device()->Messages());
    }

    /**
     * Zustand des Fensterkontakts nach Variablentyp und Darstellung.
     */
    public static function windowStateProvider(): array
    {
        $Legacy = fn (string $Profile) => ['PRESENTATION' => VARIABLE_PRESENTATION_LEGACY, 'PROFILE' => $Profile];
        $Template = ['PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION, 'TEMPLATE' => '{A51A0A4B-97CC-4699-BFB6-5EF4B47B6664}'];
        return [
            'bool open'                => [VARIABLETYPE_BOOLEAN, [], true, 2],
            'bool closed'              => [VARIABLETYPE_BOOLEAN, [], false, 0],
            '~Window open'             => [VARIABLETYPE_BOOLEAN, $Legacy('~Window'), true, 2],
            '~Window.Reversed open'    => [VARIABLETYPE_BOOLEAN, $Legacy('~Window.Reversed'), false, 2],
            '~Window.Reversed closed'  => [VARIABLETYPE_BOOLEAN, $Legacy('~Window.Reversed'), true, 0],
            '~Door.Reversed open'      => [VARIABLETYPE_BOOLEAN, $Legacy('~Door.Reversed'), false, 2],
            'template window open'     => [VARIABLETYPE_BOOLEAN, $Template, true, 2],
            'integer closed'           => [VARIABLETYPE_INTEGER, [], 0, 0],
            'integer open (SWDO)'      => [VARIABLETYPE_INTEGER, [], 1, 2],
            '~Window.HM closed'        => [VARIABLETYPE_INTEGER, $Legacy('~Window.HM'), 0, 0],
            '~Window.HM tilted'        => [VARIABLETYPE_INTEGER, $Legacy('~Window.HM'), 1, 1],
            '~Window.HM open'          => [VARIABLETYPE_INTEGER, $Legacy('~Window.HM'), 2, 2],
        ];
    }

    /**
     * @dataProvider windowStateProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('windowStateProvider')]
    public function testWindowStateFollowsThePresentation(int $Type, array $Presentation, bool|int $Value, int $Expected): void
    {
        $this->hmipDevice();
        $WindowId = IPS_CreateVariable($Type);
        if (count($Presentation)) {
            IPS_SetVariableCustomPresentation($WindowId, $Presentation);
        }
        SetValue($WindowId, $Value);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::WindowState, $WindowId);
        IPS_ApplyChanges($this->DeviceId);
        $this->assertSame($Expected, $this->tileConfig()['values']['windowSensor']);
    }

    public function testHeaterStateIgnoresOtherVariableTypesAndReleasesTheOldVariable(): void
    {
        $this->hmipDevice();
        $HeaterId = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $HeaterId);
        IPS_ApplyChanges($this->DeviceId);
        // Keine Boolean-Variable: keine Rolle, Referenz und Nachricht der bisherigen Variable werden gelöst
        $IntegerId = IPS_CreateVariable(VARIABLETYPE_INTEGER);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::HeaterState, $IntegerId);
        IPS_ApplyChanges($this->DeviceId);
        $this->assertArrayNotHasKey('heater', $this->tileConfig()['roles']);
        $this->assertSame([], $this->device()->GetReferenceList());
        $this->assertArrayNotHasKey($HeaterId, $this->device()->Messages());
        $this->assertArrayNotHasKey($IntegerId, $this->device()->Messages());
    }

    public function testTileGetsTheActiveWeekSchedule(): void
    {
        $this->hmipDevice();
        $Schedule = $this->tileConfig()['schedule'];
        $this->assertSame(1, $Schedule['plan']);
        $this->assertSame(6, $Schedule['plans']);
        $this->assertSame(13, $Schedule['slots']);
        $this->assertCount(7, $Schedule['days']);
        $this->assertEqualsWithDelta([[420, 17.0], [1320, 21.0], [1440, 17.0]], $Schedule['days'][0], 0.001);
    }

    public function testTileShowsTheWeekScheduleWithoutEventProperty(): void
    {
        $this->hmipDevice();
        $this->assertNotNull($this->tileConfig()['schedule']);
    }

    public function testHeatingGroupWithoutTileRolesHasNoTile(): void
    {
        $this->assertSame([], (new ReflectionClassConstant(HMHeatingDevice::class, 'TileRoles'))->getValue());
    }

    public function testBoostIsAModeValueForTheHeatingGroup(): void
    {
        $this->IoId = $this->createFakeIo();
        FakeHomematicIO::$RpcResponses = [
            'getParamsetDescription:VALUES' => $this->description(['CONTROL_MODE' => 'INTEGER', 'SET_TEMPERATURE' => 'FLOAT', 'ACTUAL_TEMPERATURE' => 'FLOAT', 'ACTUAL_HUMIDITY' => 'INTEGER', 'COMFORT_MODE' => 'ACTION', 'LOWERING_MODE' => 'ACTION']),
            'getParamset:VALUES'            => ['CONTROL_MODE' => 3, 'SET_TEMPERATURE' => 30.5, 'ACTUAL_TEMPERATURE' => 19.0, 'ACTUAL_HUMIDITY' => 55],
            'getParamsetDescription:MASTER' => $this->description(['WEEK_PROGRAM_POINTER' => 'INTEGER', 'DECALCIFICATION_TIME' => 'INTEGER', 'DECALCIFICATION_WEEKDAY' => 'INTEGER']),
            'getParamset:MASTER'            => array_merge(['WEEK_PROGRAM_POINTER' => 0, 'DECALCIFICATION_TIME' => 1320, 'DECALCIFICATION_WEEKDAY' => 6, 'TEMPERATURE_COMFORT' => 21.5, 'TEMPERATURE_LOWERING' => 17.0, 'TEMPERATUREFALL_WINDOW_OPEN' => 12.0], $this->schedule('P%3$d_ENDTIME_%2$s_%1$d', 'P%3$d_TEMPERATURE_%2$s_%1$d', 3, 13))
        ];
        $this->DeviceId = $this->createDevice(TileHeatingGroup::class, \HMExtended\GUID::HeatingGroup, 'HMHG', $this->IoId);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::Address, 'INT0000001');
        IPS_ApplyChanges($this->DeviceId);
        $Config = $this->tileConfig();
        $this->assertSame(3, $Config['boostMode']);
        $this->assertSame('CONTROL_MODE', $Config['roles']['mode']);
        $this->assertSame(3, $Config['values']['mode']);
        $this->assertSame(55, $Config['values']['humidity']);
        $this->assertArrayNotHasKey('boost', $Config['roles']);
        // Komfort und Absenkung laufen über eigene Datenpunkte, Fenster-offen-Temperatur über die Solltemperatur
        $this->assertSame('COMFORT_MODE', $Config['roles']['comfortMode']);
        $this->assertSame('LOWERING_MODE', $Config['roles']['loweringMode']);
        $this->assertSame('TEMPERATUREFALL_WINDOW_OPEN', (new ReflectionClassConstant(HomeMaticHeatingGroup::class, 'TileRoles'))->getValue()['windowTemp']);
        $this->assertContains('comfortMode', $Config['actions']);
        $this->assertTrue($Config['presetModes']);
        $this->assertFalse($Config['presetWindow']);
        // Die Temperaturvariablen sind standardmäßig abgewählt, die Schnellwahl kennt die Werte trotzdem aus dem Paramset MASTER
        $this->assertArrayNotHasKey('comfort', $Config['roles']);
        $this->assertEqualsWithDelta(21.5, $Config['temps']['comfort'], 0.001);
        $this->assertEqualsWithDelta(17.0, $Config['temps']['lowering'], 0.001);
    }

    //################# Wochenplan schreiben

    public function testSlotsAreConvertedToParameters(): void
    {
        $Days = array_fill(0, 7, [[423, 17.2], [1320, 21.0], [1440, 17.0]]);
        $Result = TileHeatingGroupHmIP::Slots($Days, 2);
        $this->assertIsArray($Result);
        [$Params, $Schedule] = $Result;
        // Endzeiten im Raster von 5 Minuten, Temperaturen auf 0,5 °C, der letzte Eintrag gilt bis 24:00
        $this->assertSame(425, $Params['P2_ENDTIME_MONDAY_1']);
        $this->assertEqualsWithDelta(17.0, $Params['P2_TEMPERATURE_MONDAY_1'], 0.001);
        $this->assertSame(1320, $Params['P2_ENDTIME_SUNDAY_2']);
        $this->assertSame(1440, $Params['P2_ENDTIME_SUNDAY_3']);
        $this->assertCount(7 * 3 * 2, $Params);
        // Zeitprofil je Wochentag-Bit (Montag = 1, Sonntag = 64)
        $this->assertSame([1, 2, 4, 8, 16, 32, 64], array_keys($Schedule));
        $this->assertEqualsWithDelta(21.0, $Schedule[64][2]['Temp'], 0.001);
    }

    public function testLastSlotOfADayAlwaysEndsAtMidnight(): void
    {
        $Days = array_fill(0, 7, [[600, 20.0]]);
        [$Params] = TileHeatingGroupHmIP::Slots($Days, 1);
        $this->assertSame(1440, $Params['P1_ENDTIME_FRIDAY_1']);
    }

    /**
     * Jeder Text, den die Kachel mit T('…') ausgibt, und jede Beschriftung der Schnellwahl muss in TileTexts stehen,
     * sonst bleibt er in der Kachel englisch.
     */
    public function testComfortAndLoweringSetTheSetPointTemperatureOfTheActiveMode(): void
    {
        $this->hmipDevice();
        $this->assertSame('', $this->action('COMFORT_MODE', 0));
        $this->assertSame(['3014F711A0001F5A4993F31C:1', 'SET_POINT_TEMPERATURE', 21.5], end(FakeHomematicIO::$Requests)['Data']);
        // Im Kühlbetrieb gelten die Temperaturen für Kühlen
        $this->device()->ReceiveData(json_encode(['VariableName' => 'HEATING_COOLING', 'VariableValue' => 1]));
        FakeHomematicIO::$Requests = [];
        $this->assertSame('', $this->action('LOWERING_MODE', 0));
        $Data = end(FakeHomematicIO::$Requests)['Data'];
        $this->assertSame('SET_POINT_TEMPERATURE', $Data[1]);
        $this->assertEqualsWithDelta(26.0, $Data[2], 0.001);
        $Config = $this->tileConfig();
        $this->assertEqualsWithDelta(24.0, $Config['temps']['comfortCooling'], 0.001);
        $this->assertSame('HEATING_COOLING', $Config['roles']['cooling']);
    }

    public function testPresentationOfTheSetPointDefinesLimitsAndSpecialValues(): void
    {
        $this->hmipDevice();
        $Limits = $this->tileConfig()['limits'];
        $this->assertEqualsWithDelta(4.5, $Limits['min'], 0.001);
        $this->assertEqualsWithDelta(30.5, $Limits['max'], 0.001);
        $this->assertSame(['Off', 'On'], array_column($Limits['special'], 'text'));
        // Eine eigene Darstellung des Nutzers hat Vorrang
        IPS_SetVariableCustomPresentation($this->variable('SET_POINT_TEMPERATURE'), ['MIN' => 10, 'MAX' => 25, 'STEP_SIZE' => 1, 'INTERVALS_ACTIVE' => false, 'PRESENTATION' => '{6B9CAEEC-5958-C223-30F7-BD36569FC57A}']);
        $Limits = $this->tileConfig()['limits'];
        $this->assertEqualsWithDelta(10.0, $Limits['min'], 0.001);
        $this->assertEqualsWithDelta(25.0, $Limits['max'], 0.001);
        $this->assertEqualsWithDelta(1.0, $Limits['step'], 0.001);
        $this->assertSame([], $Limits['special']);
    }

    public function testGradientFollowsThePresentationOfTheSetPoint(): void
    {
        $this->hmipDevice();
        $Variable = $this->variable('SET_POINT_TEMPERATURE');
        // Darstellung der Library: Verlauf der Temperatur-Darstellung (Material-Farben, an der Symcon-Kachel abgetastet)
        $Gradient = $this->tileConfig()['limits']['gradient'];
        $this->assertCount(4, $Gradient);
        $this->assertSame(0x03A9F4, $Gradient[0][1]);
        $this->assertSame(0xF44336, $Gradient[3][1]);
        // Standard: Akzentfarbe der Visualisierung (kein Verlauf)
        IPS_SetVariableCustomPresentation($Variable, ['MIN' => 4.5, 'MAX' => 30.5, 'GRADIENT_TYPE' => 0, 'PRESENTATION' => '{6B9CAEEC-5958-C223-30F7-BD36569FC57A}']);
        $this->assertSame([], $this->tileConfig()['limits']['gradient']);
        // Eigener Verlauf des Nutzers, Positionen aus Minimum und Maximum
        IPS_SetVariableCustomPresentation($Variable, ['MIN' => 10, 'MAX' => 30, 'GRADIENT_TYPE' => 3, 'CUSTOM_GRADIENT' => json_encode([['Value' => 30, 'Color' => 0x0000FF], ['Value' => 10, 'Color' => 0xFF0000], ['Value' => 20, 'Color' => 0x00FF00]]), 'PRESENTATION' => '{6B9CAEEC-5958-C223-30F7-BD36569FC57A}']);
        $this->assertEquals([[0, 0xFF0000], [0.5, 0x00FF00], [1, 0x0000FF]], $this->tileConfig()['limits']['gradient']);
    }

    public function testScheduleEventColorsUseTheSameGradient(): void
    {
        $this->hmipDevice();
        $Device = $this->device();
        $this->assertSame(0x03A9F4, $Device->ColorOf(4.5));
        $this->assertSame(0xF44336, $Device->ColorOf(30.5));
        $this->assertSame(0x2196F3, $Device->ColorOf(4.5 + 26 / 3));
        // Zwischen den Stützstellen wird linear gemischt, außerhalb des Bereichs gilt der Rand
        $this->assertSame(0xF44336, $Device->ColorOf(40.0));
        $this->assertSame(0x03A9F4, $Device->ColorOf(-5.0));
    }

    public function testAllTextsOfTheTileScriptAreTranslatable(): void
    {
        $Texts = (new ReflectionClass(HMHeatingDevice::class))->getReflectionConstant('TileTexts')->getValue();
        $Script = (string) file_get_contents(__DIR__ . '/../libs/tile/heating.js');
        preg_match_all("/\\bT\\('([^']+)'\\)/", $Script, $Used);
        preg_match_all("/\\['\\w+', '([^']+)'\\]/", $Script, $Presets);
        $Missing = array_diff(array_unique(array_merge($Used[1], $Presets[1])), $Texts);
        $this->assertSame([], array_values($Missing));
    }

    /**
     * Die Texte der Kachel müssen in der locale.json jedes Heizungsmoduls übersetzt sein.
     */
    /**
     * color-scheme darf nur an Eingabefeldern stehen: An der ganzen Seite macht es den Hintergrund der Kachel im dunklen Design
     * deckend, die Farbe der Karte scheint dann nicht mehr durch.
     */
    public function testColorSchemeIsOnlySetForInputFields(): void
    {
        $Root = dirname(__DIR__);
        $Files = array_merge(glob($Root . '/libs/tile/*.{css,js,html}', GLOB_BRACE), glob($Root . '/*/*.{css,js,html}', GLOB_BRACE), glob($Root . '/*/assets/*.{css,js}', GLOB_BRACE));
        $this->assertContains($Root . '/WeeklyProgramHmIP/assets/core.js', $Files);
        foreach ($Files as $File) {
            $Source = (string) file_get_contents($File);
            $this->assertStringNotContainsString('colorScheme', $Source, $File);
            preg_match_all('/^([^{}\n]*)\{[^}]*color-scheme\s*:/m', $Source, $Matches);
            foreach ($Matches[1] as $Selector) {
                $this->assertMatchesRegularExpression('/^\s*(input|select)(,\s*(input|select))*\s*$/', $Selector, $File);
            }
        }
    }

    public function testTileTextsAreTranslatedInEveryHeatingModule(): void
    {
        $Texts = (new ReflectionClass(HMHeatingDevice::class))->getReflectionConstant('TileTexts')->getValue();
        foreach (['HeatingGroupHmIP', 'HeatingGroup', 'HeatingDevice', 'ClimacontrolRegulator'] as $Module) {
            $Locale = json_decode((string) file_get_contents(__DIR__ . '/../' . $Module . '/locale.json'), true)['translations']['de'];
            $this->assertSame([], array_values(array_diff($Texts, array_keys($Locale))), $Module);
        }
    }

    public static function invalidDaysProvider(): array
    {
        $Valid = [[600, 17.0], [1440, 21.0]];
        return [
            'six days'          => [array_fill(0, 6, $Valid), 'Invalid weekly program.'],
            'empty day'         => [array_merge(array_fill(0, 6, $Valid), [[]]), 'Invalid weekly program.'],
            'text instead time' => [array_merge(array_fill(0, 6, $Valid), [[['x', 17.0], [1440, 17.0]]]), 'Invalid weekly program.'],
            'too many slots'    => [array_merge(array_fill(0, 6, $Valid), [array_map(fn ($i) => [$i * 60, 17.0], range(1, 14))]), 'A day of the schedule has more than %d switching points.'],
            'not ascending'     => [array_merge(array_fill(0, 6, $Valid), [[[900, 17.0], [600, 17.0], [1440, 17.0]]]), 'The end times of a day must be in ascending order.'],
            'same rounded time' => [array_merge(array_fill(0, 6, $Valid), [[[601, 17.0], [602, 17.0], [1440, 17.0]]]), 'The end times of a day must be in ascending order.'],
            'too cold'          => [array_merge(array_fill(0, 6, $Valid), [[[600, 3.0], [1440, 17.0]]]), 'The temperature of a switching point is out of range.'],
            'too warm'          => [array_merge(array_fill(0, 6, $Valid), [[[600, 17.0], [1440, 31.0]]]), 'The temperature of a switching point is out of range.']
        ];
    }

    #[PHPUnit\Framework\Attributes\DataProvider('invalidDaysProvider')]
    public function testInvalidSlotsAreRejected(array $Days, string $Error): void
    {
        $this->assertSame($Error, TileHeatingGroupHmIP::Slots($Days, 1));
    }

    public function testTileSavesTheWeekScheduleInOneCall(): void
    {
        $this->hmipDevice();
        $Days = array_fill(0, 7, [[390, 17.0], [1380, 21.5], [1440, 17.0]]);
        $this->assertSame('', $this->action('TileSave', json_encode(['days' => $Days])));
        $Params = $this->lastPut('MASTER');
        $this->assertCount(1, $this->requests('putParamset', 'MASTER'));
        $this->assertSame(390, $Params['P1_ENDTIME_MONDAY_1']);
        $this->assertEqualsWithDelta(21.5, $Params['P1_TEMPERATURE_SATURDAY_2'], 0.001);
        // Das gemerkte Zeitprofil und die Kachel haben den neuen Stand
        $Schedule = $this->tileConfig()['schedule'];
        $this->assertEqualsWithDelta([[390, 17.0], [1380, 21.5], [1440, 17.0]], $Schedule['days'][6], 0.001);
    }

    public function testTileSaveWithInvalidDataSendsNothing(): void
    {
        $this->hmipDevice();
        $Days = array_fill(0, 7, [[900, 17.0], [600, 21.0], [1440, 17.0]]);
        // Fehler gehen an die Kachel, nicht an den Aufrufer
        $this->assertSame('', $this->action('TileSave', json_encode(['days' => $Days])));
        $this->assertCount(0, $this->requests('putParamset'));
        $Schedule = $this->tileConfig()['schedule'];
        $this->assertEqualsWithDelta([[420, 17.0], [1320, 21.0], [1440, 17.0]], $Schedule['days'][0], 0.001);
    }

    public function testTileReloadNeedsNoValueChange(): void
    {
        $this->hmipDevice();
        $this->assertSame('', $this->action('TileReload', ''));
        $this->assertCount(0, $this->requests('setValue'));
    }

    /**
     * HmIP-Heizgruppe mit den Werten der Kachel. Wochenplan: Profil 1, an jedem Tag 17 °C bis 07:00, 21 °C bis 22:00, danach 17 °C.
     */
    private function hmipDevice(array $DisabledProperties = []): void
    {
        $this->IoId = $this->createFakeIo();
        $Schedule = $this->schedule('P%3$d_ENDTIME_%2$s_%1$d', 'P%3$d_TEMPERATURE_%2$s_%1$d', 6, 13);
        foreach (self::WeekDays as $Day) {
            foreach ([1 => [420, 17.0], 2 => [1320, 21.0], 3 => [1440, 17.0]] as $Slot => [$Time, $Temp]) {
                $Schedule[sprintf('P1_ENDTIME_%s_%d', $Day, $Slot)] = $Time;
                $Schedule[sprintf('P1_TEMPERATURE_%s_%d', $Day, $Slot)] = $Temp;
            }
        }
        FakeHomematicIO::$RpcResponses = [
            'getParamsetDescription:VALUES' => $this->description([
                'HEATING_COOLING'             => 'ENUM',
                'ACTIVE_PROFILE'              => 'INTEGER',
                'ACTUAL_TEMPERATURE'          => 'FLOAT',
                'BOOST_MODE'                  => 'BOOL',
                'BOOST_TIME'                  => 'INTEGER',
                'HUMIDITY'                    => 'INTEGER',
                'LEVEL'                       => 'FLOAT',
                'SET_POINT_MODE'              => 'INTEGER',
                'CONTROL_MODE'                => 'INTEGER',
                'SET_POINT_TEMPERATURE'       => 'FLOAT',
                'PARTY_SET_POINT_TEMPERATURE' => 'FLOAT',
                'PARTY_TIME_START'            => 'STRING',
                'PARTY_TIME_END'              => 'STRING'
            ]),
            'getParamset:VALUES' => [
                'HEATING_COOLING'             => 0,
                'ACTIVE_PROFILE'              => 1,
                'ACTUAL_TEMPERATURE'          => 19.1,
                'BOOST_MODE'                  => true,
                'BOOST_TIME'                  => 300,
                'HUMIDITY'                    => 60,
                'LEVEL'                       => 0.25,
                'SET_POINT_MODE'              => 0,
                'CONTROL_MODE'                => 0,
                'SET_POINT_TEMPERATURE'       => 21.0,
                'PARTY_SET_POINT_TEMPERATURE' => 17.0,
                'PARTY_TIME_START'            => '2026_03_05 09:30',
                'PARTY_TIME_END'              => '2026_03_05 17:30'
            ],
            'getParamsetDescription:MASTER' => $this->description(['DECALCIFICATION_TIME' => 'INTEGER']),
            'getParamset:MASTER'            => array_merge(['DECALCIFICATION_TIME' => 5, 'TEMPERATURE_COMFORT' => 21.5, 'TEMPERATURE_LOWERING' => 17.5, 'TEMPERATURE_COMFORT_COOLING' => 24.0, 'TEMPERATURE_LOWERING_COOLING' => 26.0], $Schedule)
        ];
        $this->DeviceId = $this->createDevice(TileHeatingGroupHmIP::class, \HMExtended\GUID::HeatingGroupHmIP, 'HMHI', $this->IoId);
        IPS_SetProperty($this->DeviceId, \HMExtended\Device\Property::Address, self::Address);
        IPS_SetProperty($this->DeviceId, 'enable_BOOST_TIME', true);
        IPS_SetProperty($this->DeviceId, 'enable_COMFORT_MODE', true);
        IPS_SetProperty($this->DeviceId, 'enable_LOWERING_MODE', true);
        IPS_SetProperty($this->DeviceId, 'enable_HEATING_COOLING', true);
        foreach ($DisabledProperties as $Property) {
            IPS_SetProperty($this->DeviceId, 'enable_' . $Property, false);
        }
        IPS_ApplyChanges($this->DeviceId);
        FakeHomematicIO::$Requests = [];
    }

    private function tileConfig(): array
    {
        $Html = $this->device()->GetVisualizationTile();
        $this->assertStringNotContainsString('/*CONFIG*/', $Html);
        $this->assertStringNotContainsString('/*CORE*/', $Html);
        $this->assertStringNotContainsString('/*STYLE*/', $Html);
        $this->assertSame(1, preg_match('/window\.HT_CONFIG = (\{.*\});<\/script>/', $Html, $Matches));
        return json_decode($Matches[1], true);
    }
}
