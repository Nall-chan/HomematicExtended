<?php

declare(strict_types=1);

include_once __DIR__ . '/stubs/Validator.php';

class LibraryTest extends TestCaseSymconValidation
{
    public function testValidateLibrary(): void
    {
        $this->validateLibrary(__DIR__ . '/..');
    }
    public function testValidateAlarmVariable(): void
    {
        $this->validateModule(__DIR__ . '/../AlarmVariable');
    }
    public function testValidateClimacontrolRegulator(): void
    {
        $this->validateModule(__DIR__ . '/../ClimacontrolRegulator');
    }
    public function testValidateDisplayStatusAnzeige(): void
    {
        $this->validateModule(__DIR__ . '/../DisplayStatusAnzeige');
    }
    public function testValidateePaperStatusAnzeige(): void
    {
        $this->validateModule(__DIR__ . '/../ePaperStatusAnzeige');
    }
    public function testValidateExtendedConfigurator(): void
    {
        $this->validateModule(__DIR__ . '/../ExtendedConfigurator');
    }
    public function testValidateHeatingGroup(): void
    {
        $this->validateModule(__DIR__ . '/../HeatingGroup');
    }
    public function testValidateHeatingGroupHmIP(): void
    {
        $this->validateModule(__DIR__ . '/../HeatingGroupHmIP');
    }
    public function testValidateHomeMaticScript(): void
    {
        $this->validateModule(__DIR__ . '/../HomeMaticScript');
    }
    public function testValidatePowerMeter(): void
    {
        $this->validateModule(__DIR__ . '/../PowerMeter');
    }
    public function testValidateFavorites(): void
    {
        $this->validateModule(__DIR__ . '/../Favorites');
    }
    public function testValidatePrograms(): void
    {
        $this->validateModule(__DIR__ . '/../Programs');
    }
    public function testValidateRFInterface(): void
    {
        $this->validateModule(__DIR__ . '/../RFInterface');
    }
    public function testValidateRFInterfaceSplitter(): void
    {
        $this->validateModule(__DIR__ . '/../RFInterfaceSplitter');
    }
    public function testValidateSystemVariables(): void
    {
        $this->validateModule(__DIR__ . '/../SystemVariables');
    }
    public function testValidateServiceMessages(): void
    {
        $this->validateModule(__DIR__ . '/../ServiceMessages');
    }
    public function testValidateRadioLevels(): void
    {
        $this->validateModule(__DIR__ . '/../RadioLevels');
    }
    public function testValidateRGBW(): void
    {
        $this->validateModule(__DIR__ . '/../RGBW');
    }

    public function testValidateLED16(): void
    {
        $this->validateModule(__DIR__ . '/../LED16');
    }
    public function testValidateWeeklyProgramHmIP(): void
    {
        $this->validateModule(__DIR__ . '/../WeeklyProgramHmIP');
    }
    public function testValidateWRInterface(): void
    {
        $this->validateModule(__DIR__ . '/../WRInterface');
    }
}
