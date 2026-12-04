<?php

declare(strict_types=1);
/**
 * @addtogroup HomeMaticExtended
 * @{
 *
 * @package       HomematicExtended
 * @file          HMUriDecode.php
 * @author        Michael Tröger <nall4chan@gmail.com>
 * @copyright     2015-2026 Michael Tröger
 * @license       Custom Non-Commercial Share-Alike License (see LICENSE)
 * @version       4.17
 */

/**
 * Entscheidet, ob Texte mit Umlauten per `UriDecode()` an die CCU gehen (\HMExtended\SystemVariables::$UriDecode).
 *
 * Voraussetzungen in der Klasse:
 * - Buffer-Eigenschaft `UriDecodeSupport` (int, in Create() und ApplyChanges() mit -1 initialisieren).
 * - Methode `RunScriptQuiet(string $Script): string|false`, die ein HM-Script ohne Meldungen an den Aufrufer sendet.
 */
trait HMUriDecode
{
    /**
     * Legt fest, ob die folgenden Scripte Texte mit Umlauten per `UriDecode()` senden (\HMExtended\SystemVariables::$UriDecode).
     * Nur vor Symcon 10.0 (\HMExtended\SystemVariables::UriDecodeBeforeVersion) und nur wenn einer der Texte Zeichen außerhalb
     * von ASCII enthält, wird die CCU einmal je Laufzeit der Instanz gefragt, ob sie `UriDecode()` kennt. Ohne Antwort oder ohne
     * `UriDecode()` werden die Texte wie bisher gesendet (Umlaute dann verfälscht).
     *
     * @param string ...$Texts Die Texte, die das nächste Script an die CCU schreibt.
     */
    protected function PrepareUriDecode(string ...$Texts): void
    {
        \HMExtended\SystemVariables::$UriDecode = false;
        if (version_compare(IPS_GetKernelVersion(), \HMExtended\SystemVariables::UriDecodeBeforeVersion, '>=')) {
            return;
        }
        if (!\HMExtended\SystemVariables::NeedsUriDecode(...$Texts)) {
            return;
        }
        if ($this->UriDecodeSupport == -1) {
            $Output = $this->RunScriptQuiet(\HMExtended\SystemVariables::UriDecodeTestScript);
            if ($Output === false) {
                return;
            }
            $this->UriDecodeSupport = \HMExtended\SystemVariables::ParseUriDecodeTest($Output) ? 1 : 0;
            $this->SendDebug('UriDecode', $this->UriDecodeSupport == 1 ? 'supported' : 'not supported', 0);
        }
        \HMExtended\SystemVariables::$UriDecode = ($this->UriDecodeSupport == 1);
    }
}

/* @} */
