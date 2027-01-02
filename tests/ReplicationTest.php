<?php

declare(strict_types=1);

include_once __DIR__ . '/HeatingTestCase.php';
require_once __DIR__ . '/../DisplayStatusAnzeige/module.php';
require_once __DIR__ . '/../HeatingGroup/module.php';

/**
 * Zustand der Replikation. Die Test-Stubs kennen diese Funktionen nicht.
 */
class HMReplicationState
{
    public static bool $Standby = false;
}

if (!function_exists('IPS_IsReplicationActive')) {
    function IPS_IsReplicationActive(): bool
    {
        return HMReplicationState::$Standby;
    }
    function IPS_GetReplicationMode(): int
    {
        return 1;
    }
    function IPS_IsReplicationFailoverActive(): bool
    {
        return false;
    }
}

/**
 * Im StandBy einer Replikation kommen Skript und Wochenplan vom Master, eigene Objekte mit gleichem Ident stören den Abgleich.
 */
class ReplicationTest extends HeatingTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->IoId = $this->createFakeIo();
    }

    protected function tearDown(): void
    {
        HMReplicationState::$Standby = false;
        parent::tearDown();
    }

    public function testDisplayScript(): void
    {
        HMReplicationState::$Standby = true;
        $Slave = $this->createDevice(HomeMaticDisWM55::class, \HMExtended\GUID::Dis_WM55, 'HMDIS', $this->IoId);
        $this->assertFalse(@IPS_GetObjectIDByIdent('DisplayScript', $Slave));
        $this->assertSame(0, IPS_GetProperty($Slave, 'ScriptID'));

        HMReplicationState::$Standby = false;
        $Master = IPS_CreateInstance(\HMExtended\GUID::Dis_WM55);
        $Script = @IPS_GetObjectIDByIdent('DisplayScript', $Master);
        $this->assertNotFalse($Script);
        $this->assertSame($Script, IPS_GetProperty($Master, 'ScriptID'));
    }

    /** Die Stubs können keine Ereignisse anlegen: Ohne StandBy scheitert IPS_CreateEvent, im StandBy wird es nicht aufgerufen. */
    public function testWeekPlan(): void
    {
        $Id = $this->createDevice(HomeMaticHeatingGroup::class, \HMExtended\GUID::HeatingGroup, 'HMHG', $this->IoId);
        IPS_SetProperty($Id, \HMExtended\Device\Property::Schedule, true);
        HMReplicationState::$Standby = true;
        @IPS_ApplyChanges($Id);
        $this->assertFalse(@IPS_GetObjectIDByIdent('WEEK_PROFIL', $Id));

        HMReplicationState::$Standby = false;
        $this->expectException(Throwable::class);
        @IPS_ApplyChanges($Id);
    }
}
