[![SDK](https://img.shields.io/badge/Symcon-PHPModul-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
[![Module Version](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FNall-chan%2FHomematicExtended%2Frefs%2Fheads%2Fmaster%2Flibrary.json&query=%24.version&label=Modul%20Version&color=blue)](https://community.symcon.de/t/modul-homematic-extended-systemvariablen-programme-powermeter-u-v-m/38340)
[![Symcon Version](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FNall-chan%2FHomematicExtended%2Frefs%2Fheads%2Fmaster%2Flibrary.json&query=%24.compatibility.version&suffix=%3E&label=Symcon%20Version&color=green)](https://www.symcon.de/de/service/dokumentation/installation/migrationen/v81-v90-q1-2026/)  
[![License](https://img.shields.io/badge/License-Custom--NC--SA-green.svg)](#7-lizenz)
[![Check Style](https://github.com/Nall-chan/HomematicExtended/workflows/Check%20Style/badge.svg)](https://github.com/Nall-chan/HomematicExtended/actions)
[![Run Tests](https://github.com/Nall-chan/HomematicExtended/workflows/Run%20Tests/badge.svg)](https://github.com/Nall-chan/HomematicExtended/actions)  
[![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](#6-spenden)
[![Wunschliste](https://img.shields.io/badge/Wunschliste-Amazon-ff69fb.svg)](#6-spenden)

# Symcon-Modul: HomeMaticExtended <!-- omit in toc -->  

Erweitert IPS um die native Unterstützung von:  

* Systemvariablen der CCU
* Alarmvariablen der CCU
* Servicemeldungen der CCU (alle Schnittstellen) als Kachel
* Funkpegel (RSSI) aller Funkgeräte als Kachel
* Programmen auf der CCU
* Favoritenlisten der CCU lesen, anlegen, ändern und löschen
* Summenzähler aller Typen von Verbrauchsmessern
* Display Status-Anzeige (Dis-WM55)
* ePaper Status-Anzeige (Dis-EP-WM55)
* Heizungsgeräte: Heizkörperthermostat, Heizgruppen und Wandthermostat mit Wochenplan und weiteren Parametern
* HomeMaticScript
* Status der Funk-Interfaces
* Status des Wired-Interface
* Konfigurator zum Anlegen der Instanzen

## Inhaltsverzeichnis  <!-- omit in toc -->  

- [1. Funktionsumfang](#1-funktionsumfang)
  - [HomeMatic Systemvariablen:](#homematic-systemvariablen)
  - [HomeMatic Alarmvariable:](#homematic-alarmvariable)
  - [HomeMatic Servicemeldungen:](#homematic-servicemeldungen)
  - [HomeMatic Funkpegel:](#homematic-funkpegel)
  - [HomeMatic Powermeter:](#homematic-powermeter)
  - [HomeMatic Weather:](#homematic-weather)
  - [HomeMatic Programme:](#homematic-programme)
  - [HomeMatic Favoriten:](#homematic-favoriten)
  - [HomeMatic RemoteScript Interface:](#homematic-remotescript-interface)
  - [HomeMatic Dis-WM55:](#homematic-dis-wm55)
  - [HomeMatic Dis-EP-WM55:](#homematic-dis-ep-wm55)
  - [HomeMatic Heizungsgeräte:](#homematic-heizungsgeräte)
  - [HomeMatic LED16:](#homematic-led16)
  - [HomeMatic RGBW:](#homematic-rgbw)
  - [HomeMatic IP Weekly Program:](#homematic-ip-weekly-program)
  - [Aktionen für Homematic-Geräte:](#aktionen-für-homematic-geräte)
  - [HomeMatic Extended Konfigurator:](#homematic-extended-konfigurator)
  - [HomeMatic RF-Interface Splitter:](#homematic-rf-interface-splitter)
  - [HomeMatic RF-Interface:](#homematic-rf-interface)
  - [HomeMatic WR-Interface:](#homematic-wr-interface)
- [2. Voraussetzungen](#2-voraussetzungen)
- [3. Software-Installation](#3-software-installation)
- [4. Einrichten der Instanzen in IP-Symcon](#4-einrichten-der-instanzen-in-ip-symcon)
- [5. Anhang](#5-anhang)
  - [1. GUID der Module](#1-guid-der-module)
  - [2. Changelog](#2-changelog)
- [6. Spenden](#6-spenden)
- [7. Lizenz](#7-lizenz)

## 1. Funktionsumfang

### [HomeMatic Systemvariablen:](SystemVariables/)  

   Die in einer Liste gewählten Systemvariablen der CCU als bedienbare Statusvariablen.  
   Ein vom Modul angelegtes CCU-Programm meldet jede Aktualisierung sofort über eine Taste der virtuellen Fernbedienung, gelesen wird mit einer Anfrage für alle Systemvariablen.  

### [HomeMatic Alarmvariable:](AlarmVariable/)  

   Eine Alarmvariable der CCU mit Zustand, erstem und letztem Alarm und dem Auslöser. Der Alarm kann aus Symcon quittiert werden.  

### [HomeMatic Servicemeldungen:](ServiceMessages/)  

   Die Servicemeldungen der CCU von BidCos-RF, HmIP und Wired als Kachel mit Filter nach Art (Erreichbarkeit, Batterie, Sabotage, Konfiguration) und Suche. Bestätigen einzelner oder aller Meldungen, PHP-Befehle für Skripte.  
   Ein vom Modul angelegtes CCU-Programm meldet jede Änderung über eine Taste der virtuellen Fernbedienung.  

### [HomeMatic Funkpegel:](RadioLevels/)  

   Die Funkpegel aller Funkgeräte in beide Richtungen als Kachel mit Bewertung, Filter nach Schnittstelle und Gateway, Sortierung und Suche. Zeigt bei BidCos-RF das zugeordnete und alle weiteren Gateways, die ein Gerät hören, Roaming sowie den Duty Cycle der Funkmodule.  

### [HomeMatic Powermeter:](PowerMeter/)  

   Abfragen des Summenzählers der Geräte mit Leistungsmessung aus der CCU.  

### [HomeMatic Weather:](Weather/)  

   Werte der HmIP-Wetterstationen (HmIP-SWO-B, -PL, -PR) sowie Summe, heute und gestern von Sonnenscheindauer und Regenmenge aus den Systemvariablen der CCU.  

### [HomeMatic Programme:](Programs/)  

   Abfragen der auf der CCU vorhandenen HM-Programme.  
   Ausführen der HM-Programme auf der CCU.  
   Standard Actionhandler für die Bedienung der HM-Programme aus dem IPS-Webfront.  

### [HomeMatic Favoriten:](Favorites/)  

   Die Favoritenlisten der CCU mit allen Einträgen (Kanäle, Systemvariablen, Alarmvariablen, Programme) und den zugehörigen Symcon-Instanzen als PHP-Befehl, z.B. um eine Gruppe von Aktoren gemeinsam zu schalten. Listen lassen sich per PHP-Befehl auch anlegen, füllen und löschen.  

### [HomeMatic RemoteScript Interface:](HomeMaticScript)  

   Native Schnittstelle zur CCU, um HomeMatic-Scripte durch die CCU ausführen zu lassen.  
   Direkte Rückmeldung der Ausführung durch einen Antwortstring im JSON-Format.  

### [HomeMatic Dis-WM55:](DisplayStatusAnzeige/)

   Dynamische Textanzeige auf dem Display-Wandtaster mit Statusdisplay.  
   Unterstützt mehrseite Anzeigen und das durchblättern per Tastendruck.  
   Ausführen von benutzerspezifischen Aktionen, auch in Abhängigkeit der angezeigten Seite.  

### [HomeMatic Dis-EP-WM55:](ePaperStatusAnzeige/)  

   Hier handelt es sich um eine Instanz, welche die Verwendung des ePaper Statusdisplays im 55er-Rahmen vereinfachen soll.  
   Über spezielle PHP-Befehle ist es möglich das Display anzusteuern.  

### HomeMatic Heizungsgeräte:

   Erweiterte Bedienung der Heizungsgeräte der CCU:

* [HomeMatic Heating Device](HeatingDevice/) (Heizkörperthermostat `HM-CC-RT-DN`)
* [HomeMatic Heating Group](HeatingGroup/) (Heizgruppe `HM-CC-VG-1`)
* [HomeMatic IP Heating Group](HeatingGroupHmIP/) (Heizgruppe `HmIP-HEATING`)
* [HomeMatic Climate Control Regulator](ClimacontrolRegulator/) (Wandthermostat `HM-CC-TC`)

   Die Zeitprofile werden als Wochenplan in IPS dargestellt und können dort bearbeitet und zum Gerät übertragen werden.
   Party-/Urlaubsmodus, der Modus der Soll-Temperatur, die Entkalkung und weitere Parameter der Geräte stehen als Variablen zur Verfügung.
   Welche Variablen angelegt werden, lässt sich in der Konfiguration der Instanz einstellen.

### [HomeMatic LED16:](LED16/)  

   LED-Anzeige HM-OU-LED16 mit allen Kanälen in einer Instanz: LED-Status, Tastendrücke und Wartungswerte als Statusvariablen, alle 16 LEDs in einem Telegramm setzen.  

### [HomeMatic RGBW:](RGBW/)  

   Funk-RGBW-Controller HM-LC-RGBW-WM mit allen drei Kanälen in einer Instanz: Helligkeit, Farbe und Programme als Statusvariablen (Licht-Kachel mit Status, Helligkeit und Farbwähler), Rampenzeit und Einschaltdauer, Weißabgleich.  

### [HomeMatic IP Weekly Program:](WeeklyProgramHmIP/)  

   Wochenprogramm (Schaltzeitpunkte) der HomeMatic IP Aktoren lesen, anzeigen und bearbeiten, mit eigener Kachel für die Kachel-Visualisierung.  

### [Aktionen für Homematic-Geräte:](actions.md)  

   Aktionen für Datenpunkte, die nur geschrieben werden können (z.B. Einschalten mit Einschaltdauer, Dimmen mit Rampenzeit, Rollladen anhalten).  

### [HomeMatic Extended Konfigurator:](ExtendedConfigurator/)

   Legt die Instanzen der Geräte dieser Library an (Powermeter, Wetterstationen, Displays, Heizungsgeräte, Systemvariablen, Alarmvariablen, Servicemeldungen, Funkpegel, Favoriten, Programme, RemoteScript und WR-Interface).
   Bereits angelegte Instanzen werden erkannt. Instanzen, zu denen kein Gerät auf der CCU gefunden wird, werden mit einem Hinweis angezeigt.

### [HomeMatic RF-Interface Splitter:](RFInterfaceSplitter/)

   Auslesen der Informationen zu jedem Funk-Interface der CCU.

### [HomeMatic RF-Interface:](RFInterface/)  

   Bereitstellen der Informationen zu den Funk-Interfaces innerhalb von IPS.

### [HomeMatic WR-Interface:](WRInterface/)  

   Bereitstellen der Informationen zu dem Wired-Interface innerhalb von IPS.

## 2. Voraussetzungen

   Funktionsfähige CCU1, CCU2 oder CCU3, welche schon mit einem HomeMatic Socket in IPS eingerichtet ist.  
   In der CCU muß die Firewall entsprechend eingerichtet sein, das IPS auf die 'Remote HomeMatic-Script API' der CCU zugreifen kann.  

    Einstellungen -> Systemsteuerung -> Firewall konfigurieren

   Bei 'Remote HomeMatic-Script API' muß entweder 'Vollzugriff' oder 'Eingeschränkt' eingestellt sein.
   Bei 'Eingeschränkt' ist dann unter 'IP-Adressen für eingeschränkten Zugriff' euer LAN / IPS-PC einzugeben.  
   (z.B. 192.168.178.0/24 => /24 ist die Subnet-Maske für das Netzwerk. Bei 255.255.255.0 ist das 24 bei 255.255.0.0. ist es 16.  
   Oder es kann direkt eine einzelne Adresse eingetragen werden. z.B. 192.168.0.2  

![CCUFirewall.png](imgs/CCUFirewall.png)  

## 3. Software-Installation

   Über den 'Module-Store' in Symcon das Modul 'HomematicExtended' hinzufügen.  

## 4. Einrichten der Instanzen in IP-Symcon

  Ist direkt in der Dokumentation der jeweiligen Module beschrieben.  
  Die Module der Geräte sind im Dialog 'Instanz hinzufügen' unter dem Hersteller 'HomeMatic' zu finden.  

![Instanzen](imgs/HMExtendedInstanzen.png)  

## 5. Anhang

### 1. GUID der Module

|                Modul                |     Typ      |                  GUID                  |
| :---------------------------------: | :----------: | :------------------------------------: |
|      HomeMatic Systemvariablen      |    Device    | {AF50C42B-7183-4992-B04A-FAFB07BB1B90} |
|       HomeMatic Alarmvariable       |    Device    | {72A9F016-A988-430D-B678-E787CC106449} |
|     HomeMatic Servicemeldungen      |    Device    | {5368AD8F-6874-4A42-B7E8-0F906E6F945A} |
|         HomeMatic Funkpegel         |    Device    | {9F93D21E-D308-4824-9052-764B04EBB7AB} |
|        HomeMatic Powermeter         |    Device    | {400F9193-FE79-4086-8D76-958BF9C1B357} |
|     HomeMatic IP Weekly Program     |    Device    | {9B7A7ED0-D77F-4F5B-B747-68B75B55686A} |
|           HomeMatic LED16           |    Device    | {3F6C1D8E-2B54-4A0F-9C7E-5D8A1B6E4F32} |
|           HomeMatic RGBW            |    Device    | {B9AB52A2-96AE-499E-A5A6-7A1E316FC90D} |
|          HomeMatic Weather          |    Device    | {0877F1DB-2277-4B74-BCD9-E10D81015C31} |
|         HomeMatic Programme         |    Device    | {A5010577-C443-4A85-ABF2-3F2D6CDD2465} |
|         HomeMatic Favoriten         |    Device    | {46B08568-F8FC-4899-9C63-1CBEC6748590} |
|  HomeMatic RemoteScript Interface   |    Device    | {246EDB89-70BC-403B-A1FA-3B3B1B540401} |
|         HomeMatic Dis-WM55          |    Device    | {271BCAB1-0658-46D9-A164-985AEB641B48} |
|        HomeMatic Dis-EP-WM55        |    Device    | {E64ED916-FA6C-45B2-B8E3-EDC3191BC4C0} |
|   HomeMatic RF-Interface Splitter   |   Splitter   | {6EE35B5B-9DD9-4B23-89F6-37589134852F} |
|       HomeMatic RF-Interface        |    Device    | {36549B96-FA11-4651-8662-F310EEEC5C7D} |
|       HomeMatic WR-Interface        |    Device    | {01C66202-7E94-49C4-8D8F-6A75CE944E87} |
|      HomeMatic Heating Device       |    Device    | {E2674369-5272-44FE-905A-DCBF0E5126C6} |
|       HomeMatic Heating Group       |    Device    | {F179857C-DF5A-2CED-F553-CDB4D42815ED} |
|     HomeMatic IP Heating Group      |    Device    | {05CD9BAE-5A3B-E10B-79D6-48CB45A02C6A} |
| HomeMatic Climate Control Regulator |    Device    | {AA29D32D-A00D-EC8F-4987-5EB071F77011} |
|   HomeMatic Extended Configurator   | Configurator | {7B8F83C6-E3BC-AC8C-3FFC-D81CAC96D93B} |

### 2. Changelog

**Version 4.22:**

**Änderungen**

* Interne Verbesserungen.  

**Version 4.21:**

> [!IMPORTANT]
> Vorhandene Instanzen des Moduls Servicemeldungen zeigen die Alarmmeldungen erst, wenn im Konfigurationsformular `Auch die Alarmmeldungen der CCU anzeigen` gesetzt und danach das CCU-Programm über die Schaltfläche aktualisiert wird. Neu angelegte Instanzen zeigen sie von Anfang an.

**Neue Funktionen und Aktionen**

* [HomeMatic Servicemeldungen](ServiceMessages/): Die Kachel und `HM_GetServiceMessages` enthalten auf Wunsch auch die anstehenden Alarmmeldungen der CCU als eigene Art `Alarm` (eigene Alarmvariablen und interne Alarme wie `WatchDog: …`). Alarmmeldungen lassen sich einzeln bestätigen, `Alle bestätigen` lässt sie stehen.  

**Version 4.20:**

> [!IMPORTANT]
> Wer mit einer älteren Version der Library unter OpenCCU 3.89.16.20261223 oder neuer ein CCU-Programm angelegt hat (Systemvariablen, Alarmvariable, Servicemeldungen), muss es nach dem Update über die Schaltfläche im Konfigurationsformular der Instanz noch einmal anlegen. Programme, die vor dem Update der CCU angelegt wurden, sind nicht betroffen.

**Fehlerbehebungen**

* Systemvariablen, Alarmvariable, Servicemeldungen: Unter OpenCCU 3.89.16.20261223 (ReGaHss R1.00.0388.0289) neu angelegte CCU-Programme haben die Taste nie gedrückt, die Werte kamen deshalb nicht mehr automatisch in Symcon an. Die Firmware übernimmt die Bedingung „bei Aktualisierung auslösen“ nur noch, wenn sie nach der Systemvariable gesetzt wird.  

**Version 4.19:**

**Fehlerbehebungen**

* HomeMatic IP Wochenprogramm: Im dunklen Design der Kachel-Visualisierung war der Hintergrund der Kachel fast schwarz. Er hat jetzt dieselbe Farbe wie die übrigen Kacheln.  

**Version 4.18:**

**Geändertes Verhalten**

* HomeMatic Servicemeldungen und HomeMatic Funkpegel: In der Kachel steht die Suche immer oben rechts neben den Filtern. Bisher rutschte sie in eine eigene Zeile, wenn die Filter zu breit waren. Passen die Filter der Servicemeldungen nicht nebeneinander, brechen sie um, statt seitlich zu scrollen.  
* HomeMatic Servicemeldungen und HomeMatic Funkpegel: Zustände haben in der Kachel eigene Farben. Guter Empfang und verbundene Gateways sind grün statt in der Akzentfarbe, Warnungen gelb.  
* HomeMatic IP Wochenprogramm: Die Kachel ist neu aufgebaut. Ab der breiten Kachel stehen links die nächste Schaltung und der Modus der Kanäle, rechts die Wochenübersicht und die Liste der Schaltzeitpunkte. Die Wochenübersicht erscheint schon ab einer Größe von 560 × 300 Pixel.  
* HomeMatic IP Wochenprogramm: Den Modus (Automatisch/Manuell) stellt die Kachel je Kanal als Schalter dar. Die kleine Kachel (1x1) zeigt nur die nächste Schaltung, die Kachel 3x2 die Liste und darunter den Modus.  
* HomeMatic IP Wochenprogramm und Heizungsmodule: Der heutige Tag ist im Wochenplan der Kachel hervorgehoben. Alle Farben der Kacheln folgen dem Design der Visualisierung.  
* Heizungsmodule: Betriebsart, Boost, Fensterzustand und der Zustand des Heizungsaktors haben in der Kachel die Farbe aus der Darstellung der jeweiligen Variable (eigene Darstellung vor der Standard-Darstellung). Ohne Farbe in der Darstellung gilt die Akzentfarbe, bei offenem Fenster Gelb. Dadurch ist z.B. `Automatik` jetzt grün und ein eingeschalteter Boost nicht mehr rot.  

**Version 4.17:**

**Neue Funktionen**

* [HomeMatic Favoriten](Favorites/): Favoritenlisten der CCU anlegen (`HM_CreateFavoriteList`), Einträge und Trennzeilen hinzufügen (`HM_AddToFavoriteList`, `HM_AddSeparatorToFavoriteList`), Einträge entfernen (`HM_RemoveFromFavoriteList`) und Listen löschen (`HM_DeleteFavoriteList`).  

**Version 4.16:**

**Neue Funktionen**

* [HomeMatic Favoriten](Favorites/): Kanäle liefern zusätzlich den Gerätetyp (`DeviceType`, z.B. `HmIP-BBL`), das Formular zeigt ihn in der Spalte „Gerätetyp“.  

**Version 4.15:**

**Neue Funktionen**

* Neues Modul [HomeMatic Favoriten](Favorites/): liefert die Favoritenlisten der CCU mit allen Einträgen und den zugehörigen Symcon-Instanzen (`HM_GetFavorites`, `HM_GetFavoriteList`). Der HomeMatic Extended Configurator bietet es zum Anlegen an.

**Geändertes Verhalten**

* Alle Module: Die Modulnamen sind englisch, die deutschen Namen kommen aus der Übersetzung. Der HomeMatic Extended Configurator zeigt die Modulnamen in der Sprache der Konsole.

**Version 4.14:**

**Fehlerbehebungen**

* HomeMatic Systemvariablen, HomeMatic Alarmvariable, HomeMatic Servicemeldungen, HomeMatic Funkpegel und HomeMatic Extended Configurator: Auf CCUs mit der Original-Firmware von eQ-3 (ReGa `R1.00.0388.0217`) lief seit Version 3.80 kein HM-Script dieser Module. Die CCU verwarf jedes Script mit einem Syntaxfehler, ohne Fehlermeldung. Alle Systemvariablen standen dadurch auf „fehlt“, Servicemeldungen und Funkpegel blieben leer, und der Konfigurator zeigte keine Systemvariablen und Alarme.

**Version 4.13:**

**Geändertes Verhalten**

* HomeMatic Powermeter, HomeMatic Weather, HomeMatic Systemvariablen, HomeMatic Alarmvariable und HomeMatic Servicemeldungen: Das Lesen nach einem Ereignis läuft über einen einmaligen Timer statt über den Intervall-Timer der Instanz. Ohne aktiven Homematic Socket wird dabei nicht gelesen und nichts gemeldet; das Lesen folgt, sobald der Socket aktiv ist.

**Fehlerbehebungen**

* HomeMatic Powermeter, HomeMatic Weather, HomeMatic Systemvariablen, HomeMatic Alarmvariable und HomeMatic Servicemeldungen: Nach einem Neustart von Symcon erschien im Log die Warnung „Keine aktive Parent Instanz!“, wenn Ereignisse der CCU eintrafen, bevor Symcon vollständig gestartet war (Forum #805).
* HomeMatic Heizungsmodule (HM-CC-TC, HM-CC-RT-DN, HM-CC-VG-1, HmIP-Heizgruppe): Nach einem Neustart von Symcon wurden Werte und Wochenplan nicht gelesen. Die Kachel zeigte deshalb keinen Wochenplan, bis die Instanz geändert wurde (Forum #810).

**Version 4.12:**

**Neue Funktionen und Aktionen**

* HomeMatic IP Weekly Program: `HM_SetWeeklyProgramModes` stellt genau die Kanäle einer Bitmaske auf manuell und alle übrigen Schaltkanäle auf Automatik. Wahlweise schalten die Kanäle, die in die Automatik wechseln, sofort auf den Zustand laut Programm. Gesendet wird nur an Kanäle, deren Modus sich ändert (Forum #802).

**Version 4.11:**

**Fehlerbehebungen**

* HomeMatic IP Weekly Program: `HM_SetWeeklyProgramMode`, der Klick auf den Modus in der Kachel und die Aktion „Wochenprogramm-Modus einstellen“ wirkten nur auf den ersten Schaltkanal (Forum #799). Die Kanäle zählen jetzt wie in der CCU ein Bit je Kanal. Auch der angezeigte Modus (Kachel, `HM_ReadWeeklyProgramModes`) war für den zweiten und alle weiteren Kanäle falsch.

**Version 4.10:**

**Neue Module**

* [HomeMatic Servicemeldungen](ServiceMessages/): Die Servicemeldungen der CCU aller Schnittstellen (auch HmIP und Wired) als Kachel, mit Filter nach Art, Suche und Bestätigen. Ein CCU-Programm meldet Änderungen sofort über eine Taste der virtuellen Fernbedienung, das Modul legt es per Schaltfläche an.
* [HomeMatic Funkpegel](RadioLevels/): Die Funkpegel aller BidCos-RF- und HmIP-Geräte in beide Richtungen als Kachel, mit Bewertung, Filter nach Schnittstelle und Gateway, Sortierung, Roaming, nicht mehr eingerichteten Gateways und Duty Cycle der Funkmodule.

**Neue Funktionen und Aktionen**

* HomeMatic Servicemeldungen: `HM_GetServiceMessages`, `HM_ConfirmServiceMessage`, `HM_ConfirmAllServiceMessages`, `HM_CreateCCUProgram`, `HM_DeleteCCUProgram`.
* HomeMatic Funkpegel: `HM_GetRSSIValues`.

**Geändertes Verhalten**

* HomeMatic Extended Konfigurator: Neue Zeilen für HomeMatic Servicemeldungen und HomeMatic Funkpegel.
* HomeMatic Systemvariablen, HomeMatic Alarmvariable und HomeMatic Servicemeldungen: Die Taste der virtuellen Fernbedienung erhält hinter dem Namen des Programms in Klammern den Namen des Symcon-Systems (oberstes Objekt im Objektbaum), z.B. `Symcon Alarmvariable 13262 (Haus)`. So lässt sich die Taste in der CCU zuordnen, wenn mehrere Symcon-Systeme an einer CCU hängen. Vorhandene Tasten erhalten den Namen mit `CCU-Programm anlegen oder aktualisieren`, von Hand vergebene Namen bleiben unverändert.

**Fehlerbehebungen**

* Kachel von HomeMatic IP Weekly Program: In kleinen und schmalen Kacheln (z.B. 1 × 1 oder 1 × 4) überlagerte der Text die Überschrift und war abgeschnitten. Die Kachel zeigt dort jetzt nur die Anzahl der Schaltzeitpunkte und die nächste Schaltung, zeilenweise und ohne Knöpfe.

**Version 4.03:**

* Heizungskachel: Neue Eigenschaft `Fenster- oder Türkontakt für die Kachel (optional)` bei HomeMatic IP Heating Group, HomeMatic Heating Group und HomeMatic Heating Device. Die Kachel zeigt den Zustand eines eigenen Fenster- oder Türkontakts (Boolean oder Integer, z.B. Reed-Kontakt) als `Geschlossen`, `Gekippt` oder `Offen`, ohne dass das Gerät auf die Fenster-offen-Temperatur absenkt. Profile mit der Endung `.Reversed` und `~Window.HM` (gekippt) werden berücksichtigt.
* Heizungskachel: `Zustand des Heizungsaktors für die Kachel` berücksichtigt Profile mit der Endung `.Reversed` (z.B. `~Switch.Reversed`) und zeigt dann den umgekehrten Zustand.
* Heizungskachel und Weekly Program HmIP: Bugfix: Nach dem Maximieren der Kachel schließt ein einziges „Zurück“ im Browser die Kachel wieder. Bisher lud das erste „Zurück“ nur die Kachel neu, und der Titel der Visualisierung überlagerte den Inhalt.
* Heizungskachel: Bugfix: Die rechte Spalte der großen Kachel springt nach einer Bedienung oder Zustandsänderung nicht mehr nach oben.
* Alle Module: Lehnt die CCU eine Anfrage ab (z.B. „Fehler bei putParamset“), steht ihre Meldung jetzt im Debug der Instanz.
* Weekly Program HmIP: Jalousieaktor HmIP-BBL von einem Nutzer getestet (README).
* Weekly Program HmIP: Gelöschte Schaltzeitpunkte enthalten nur noch die Felder des Gerätes mit deren Standardwert. Bisher lehnte die CCU z.B. beim HmIP-BBL das Leeren des Programms ab („Invalid parameter or value“).

**Version 4.02:**

* Alle Gerätemodule: Liefert die CCU für einen Datenpunkt einen Text statt einer Zahl (z.B. Powermeter an einem Kanal der HmIP-ESI ohne Sensor), behält die Variable ihren letzten Wert. Bisher erschien die Warnung „Cannot auto-convert value for parameter Value (stod)“.
* Heizungsmodule, HomeMatic LED16, HomeMatic RGBW und weitere Module mit festen Texten je Wert: Die Darstellung (z.B. „Aus“/„An“ bei der Solltemperatur) setzt jetzt alle Felder der Intervalle. Bisher meldete die Visualisierung bei der Solltemperatur „Invalid Configuration: type 'Null' is not a subtype of type 'num'“.
* Heizungskachel und Kachel von HomeMatic IP Weekly Program: Die Beschriftung wechselte zwischen Deutsch und Englisch, wenn die Sprache des Browsers von der Sprache des Symcon-Servers abwich (z.B. nach einer Größenänderung Deutsch, nach dem nächsten Wert wieder Englisch). Die Kacheln übersetzen jetzt immer in der Sprache der Visualisierung.
* Heizungskachel: Die kleinste Kachel zeigt unter der Solltemperatur auch die Ist-Temperatur.
* Heizungskachel: Die Anzeige der Betriebsart oben links entfällt, weil Umschalter, Boost-Schalter und Fensterzustand sie schon zeigen. Sie erscheint nur noch für Party/Urlaub, wenn der Umschalter dafür keinen Knopf hat.
* HomeMatic Systemvariablen, Heizungsmodule, HomeMatic LED16 und HomeMatic RGBW: Vor Symcon 10.0 erscheinen beim Laden der Library (z.B. bei jeder Installation oder Aktualisierung eines Moduls) keine Warnungen `Override of native function "HM_WriteValue…" is not implemented` mehr. Die Funktionen ohne `2` werden erst ab Symcon 10.0 angeboten, bis dahin gelten wie bisher `HM_WriteValueBoolean2` usw.
* HomeMatic Systemvariablen und HomeMatic Alarmvariable: Die Beschreibung des CCU-Programms nennt neben der Instanz-ID auch den Namen des Symcon-Systems (oberstes Objekt im Objektbaum). So lässt sich erkennen, zu welchem System ein Programm gehört, wenn mehrere Symcon-Systeme an einer CCU hängen. Vorhandene Programme erhalten den Text mit `CCU-Programm anlegen oder aktualisieren`.
* HomeMatic Systemvariablen und HomeMatic Alarmvariable: Umlaute und andere Sonderzeichen kommen richtig in der CCU an (Programmname und -beschreibung, Name der Taste, Schreiben von Zeichenketten-Systemvariablen). Bisher standen sie dort verfälscht (z.B. `Ã„` statt `Ä`). Das gilt vor Symcon 10.0, dort liegt der Fehler im Homematic Socket von Symcon. Kennt die CCU die dafür nötige HM-Script-Funktion `UriDecode()` nicht, wird wie bisher gesendet.
* Heizungskachel: Neue Eigenschaft `Zustand des Heizungsaktors für die Kachel (optional)` bei HomeMatic IP Heating Group, HomeMatic Heating Group und HomeMatic Heating Device. Mit einer gewählten Boolean-Variable (z.B. `STATE` des Schaltaktors eines HmIP-BWTH) zeigt die Kachel `Heizt` / `Heizt nicht` statt der Ventilöffnung. Die Heizgruppe der CCU liefert diesen Zustand nicht.
* HomeMatic RemoteScript Interface, HomeMatic Programme, Powermeter, Weather und Dis-WM55: Enthielt die Ausgabe eines HM-Scripts ein `&`, schlug die Auswertung mit einem Fehler fehl.

**Version 4.01:**

* HomeMatic IP Weekly Program: Ein leeres Programm (alle Schaltzeitpunkte gelöscht, auch in der Kachel) führte nach dem Schreiben zu einem Fehler. Die CCU hatte das Programm trotzdem geleert.
* HomeMatic IP Weekly Program: Die Zielkanäle des Gerätes werden einmalig von der CCU gelesen. Kachel und `HM_ReadWeeklyProgramModes` zeigen jetzt alle Zielkanäle, auch ohne Symcon-Instanz für jeden Kanal (bisher nur die Kanäle mit Instanz). Kanäle ohne Instanz erscheinen als `Kanal <Nummer>`.
* HomeMatic IP Weekly Program: Am Dimmaktor HmIP-BDT getestet (`DIMMER_WEEK_PROFILE` mit Rampenzeit, Dauer und Astro-Zeit).
* HomeMatic IP Weekly Program: Die Dokumentation von `HM_WriteWeeklyProgram` stellt klar, dass jeder Aufruf das gesamte Programm ersetzt und alle Schaltzeitpunkte in einem Aufruf übergeben werden. Neue Beispiele für zwei Schaltzeitpunkte (ein/aus) und für das Erweitern eines vorhandenen Programms per `HM_ReadWeeklyProgram`.
* HomeMatic Systemvariablen: Neue Schaltfläche `Systemvariablen neu laden` im Formular. Sie liest die Liste der Systemvariablen erneut von der CCU, z.B. nach dem Anlegen einer neuen Systemvariable.

**Version 4.00:**

* HomeMatic IP Heating Group, HomeMatic Heating Group und HomeMatic Heating Device: Eigene Kachel für die Kachel-Visualisierung im Design der Thermostat- und Licht-Darstellung von Symcon. Wählrad für die Solltemperatur, Umschalter Automatik / Manuell / Party, Boost, Anzeige von Ventil und Fenster. Ab einer größeren Kachel zeigt sie den Wochenplan, maximiert mit Schnellwahl, Party-Formular und dem Bearbeiten des Wochenplans. Abgewählte Statusvariablen blendet die Kachel aus. Die Instanz zeigt in der Kachel-Visualisierung standardmäßig diese Kachel. Die Liste der Statusvariablen lässt sich im Kacheldialog über das Tabellen-Symbol wieder einblenden.
* HomeMatic IP Heating Group: Neue optionale Statusvariablen `Setze auf Komfort Temperatur` und `Setze auf Absenktemperatur` (Bereich „Regelung“, standardmäßig aus). Sie setzen die Solltemperatur auf die Komfort- bzw. Absenktemperatur, im Kühlbetrieb auf die Werte für Kühlen.
* Heizungskachel: Die Schnellwahl zeigt Komfort und Absenkung nur, wenn die Statusvariablen `Setze auf …` aktiv sind, und löst bei HM-CC-RT-DN und HM-CC-VG-1 deren Funktionen aus. `Fenster offen` schaltet bei HomeMatic IP den Fensterzustand. Die Temperaturen kommen auch bei abgewählter Temperatur-Variable aus den Parametern des Gerätes. Bei HomeMatic IP schaltet ein Chip zwischen Heizen und Kühlen um, die Schnellwahl folgt der Betriebsart.
* Heizungskachel: Grenzen, Schrittweite und „Aus“/„An“ am Wählrad folgen der Darstellung der Statusvariable (eine eigene Darstellung des Nutzers hat Vorrang). Beim HM-CC-VG-1 erscheinen 5 und 30 °C nicht mehr als „Aus“ und „An“.
* Heizungskachel: Elemente, deren Statusvariable keine Aktion hat oder deren Standardaktion der Nutzer deaktiviert hat, erscheinen abgedunkelt. Die Listenansicht der Instanz bleibt über den Kacheldialog erreichbar.
* HomeMatic IP Heating Group, HomeMatic Heating Group, HomeMatic Heating Device und HomeMatic Climate Control Regulator: Die Eigenschaft `Zeitplan` heißt jetzt `Wochenprogramm als Ereignis anlegen` und bezieht sich nur auf das Ereignis (Wochenplan) und die Variablen zum Speichern. Sie ist bei neuen Instanzen standardmäßig aus, bestehende Instanzen behalten ihre Einstellung. Die Kachel zeigt und bearbeitet den Wochenplan unabhängig davon.
* Heizungskachel: Wählrad, Wochenplan und Legende nutzen den Farbverlauf der Darstellung der Solltemperatur (Standard: Akzentfarbe, Temperatur: Verlauf der Symcon-Temperaturdarstellung, Eigener Verlauf: Farben des Nutzers). Die Farben der Aktionen im Wochenplan-Ereignis folgen demselben Verlauf (bisher ein Farbkreis). Der Chip für Heizen/Kühlen (HomeMatic IP) trägt die Farbe des Maximums bzw. des Minimums dieses Verlaufs.
* HomeMatic Extended Konfigurator: Der Hinweis auf nicht aktivierte Protokolle im Homematic Socket hat je Protokoll einen Haken `Nicht mehr anzeigen`. Die Schaltfläche `Ausgeblendete Hinweise wieder anzeigen` macht die Wahl rückgängig.
* HomeMatic Extended Konfigurator: Die Geräteliste (`listDevices`) wird je Protokoll nur noch einmal abgefragt. Liefert ein Protokoll keine auswertbare Antwort (z.B. aktivierte Gruppen ohne Geräte), bleibt die Liste dafür leer und es erscheint keine Fehlermeldung mehr.

**Version 3.91:**

* HomeMatic Heating Device (HM-CC-RT-DN) und HomeMatic Heating Group (HM-CC-VG-1): Neue optionale Statusvariablen `Ventilöffnung`, `Batteriespannung`, `Störung` und `Boost Restlaufzeit` (Bereich „Status“, standardmäßig aus; die virtuelle Heizgruppe liefert diese Werte nicht).
* HomeMatic Heating Device und Heating Group: Urlaub/Party Zeiten und Solltemperatur werden ohne laufende Party nur in den Statusvariablen gemerkt und nicht mehr einzeln an die CCU gesendet. Beim Starten der Party (Modus Urlaub/Party) werden beide Zeiten und die Party-Solltemperatur in einem Aufruf übertragen; bisher wurde dabei die aktuelle Solltemperatur verwendet. In einer laufenden Party wirken die Variablen direkt.
* HomeMatic IP Heating Group: Dasselbe für Urlaub/Party: Zeiten und Solltemperatur werden gemerkt, der Start der Party sendet Modus, Solltemperatur, Start und Ende in einem Aufruf. `Urlaub/Party Solltemperatur` wird nicht mehr als Solltemperatur an die CCU gesendet, solange keine Party läuft.
* HomeMatic IP Heating Group: `Ventilöffnung` und `Ventilanpassung` sind nicht mehr bedienbar (die CCU übernimmt die Werte nicht). Bestehende Variablen werden schreibgeschützt.
* Formulare der Heizungsmodule: Optionale Statusvariablen mit höchstens zwei Schaltern je Zeile.
* HomeMatic Programme: Eine Liste im Aktionsbereich bestimmt, zu welchen CCU-Programmen eine Statusvariable angelegt wird. Das Abwählen löscht die Variable. Bestehende Instanzen behalten per Migration alle vorhandenen Variablen (alle angehakt), eine neue Instanz legt erst nach der Auswahl Variablen an.

**Version 3.90:**

* [HomeMatic RGBW](RGBW/): Funk-RGBW-Controller HM-LC-RGBW-WM mit den Kanälen Helligkeit, Farbe und Automatik in einer Instanz (Helligkeit, Farbton, Programme, Status und Farbwähler für die Licht-Kachel, Vorgaben für Rampenzeit und Einschaltdauer, `HM_SetLevel`, `HM_SetColor`, Weißabgleich per `HM_ReadWhiteBalance`, `HM_SetWhiteBalance` und Aktion). Der Extended Konfigurator listet die Geräte.  
* [HomeMatic LED16](LED16/): LED-Anzeige HM-OU-LED16 mit allen 16 Kanälen und dem Wartungskanal in einer Instanz (LED-Status, Tastendrücke, Wartungswerte als Statusvariablen, `HM_SetAllLEDs`). Der Extended Konfigurator listet die Geräte. Bisher nur an einer HM-OU-LED16 getestet.  
* [HomeMatic IP Weekly Program](WeeklyProgramHmIP/): Wochenprogramm (Schaltzeitpunkte) der HomeMatic IP Aktoren lesen, anzeigen und bearbeiten. Die Kachel-Visualisierung zeigt Wochenübersicht und Liste, den Modus der Schaltkanäle (manuell/automatisch) und erlaubt das Bearbeiten (in der Instanz abschaltbar). Bisher nur an einem HmIP-Schaltaktor getestet, Dimmer, Rollläden, Universal-Licht und Servo werden nach der Beschreibung des Gerätes bedient, aber nicht getestet. Der Extended Konfigurator erkennt die Kanäle `*_WEEK_PROFILE`.
* HomeMatic IP Weekly Program: `HM_ReadWeeklyProgram`, `HM_WriteWeeklyProgram`, `HM_ReadWeeklyProgramModes`, `HM_SetWeeklyProgramMode`.
* HomeMatic Systemvariablen: Die veralteten Funktionen `HM_SystemVariablesTimer` und `HM_AlarmReceipt` dieses Moduls wurden entfernt. `HM_ReadSystemVariables` bzw. `HM_AlarmReceipt` des Moduls HomeMatic Alarmvariable ersetzen sie.
* [Aktionen für Homematic-Geräte](actions.md)): Einschalten mit Einschaltdauer, Dimmen mit Einschaltdauer und/oder Rampenzeit, Dimmen stoppen, Rollladen und Fensterantriebe anhalten, Fenster mit Geschwindigkeit fahren, Türschloss öffnen, Wert mit virtueller Taste senden, Wochenprogramm-Modus einstellen, Text und Symbole auf dem Display einer Fernbedienung mit Display (HM-RC-19) anzeigen, alle 16 LEDs einer HM-OU-LED16 setzen sowie für HomeMatic IP: Einschalten mit Dauer, Dimmen mit Rampe und Dauer, Rollladen anhalten, Alarm der Sirene, Garagentor, Türschloss, Bewegungs- und Präsenzmelder zurücksetzen. Die Aktionen werden nur bei passenden Instanzen angeboten.
* HomeMatic Weather: Die Statusvariablen der Datenpunkte erhalten sprechende, übersetzte Namen (z.B. `Windgeschwindigkeit` statt `WIND_SPEED`). Bestehende Variablen behalten ihren Namen.
* Die Aktion „Setze den Aktor auf den vorherigen Wert“ wird nur noch bei Dimmern angeboten, bisher bei jedem Gerät mit schaltbarer Variable.

**Version 3.82:**  

> [!IMPORTANT]
> **Heizungsmodule, Powermeter, Weather, Programme, RF-Interface und WR-Interface:** Die Statusvariablen nutzen Darstellungen statt Variablenprofilen. Die Variablen und ihre Archivdaten bleiben erhalten, eigene Darstellungen und Profile des Nutzers bleiben unverändert.
>
> - Die Profile der Library (`Heating.Control.…`, `Heating.…`, `Temperature.Room.…`, `Execute.HM` usw.) werden gelöscht, sobald keine Variable sie mehr nutzt. Wer sie für eigene Variablen verwendet, behält sie.
> - Die Umstellung erfolgt beim nächsten Lesen der Werte von der CCU. Variablen nicht erreichbarer Geräte behalten bis dahin ihr Profil.
>
> **HomeMatic Systemvariablen:** `HM_WriteValueBoolean2`, `HM_WriteValueInteger2`, `HM_WriteValueFloat2` und `HM_WriteValueString2` erzeugen keine Warnung mehr im Log.

**Neue Statusvariablen**

* HomeMatic Climate Control Regulator (HM-CC-TC): `Temperatur` (Ist-Temperatur) und `Feuchtigkeit` aus Kanal 1 des Gerätes. Damit zeigt die Kachel-Visualisierung die Instanz als Thermostat-Kachel.  

**Geändertes Verhalten**

* Heizungsmodule: Die Soll-Temperatur ist ein Schieberegler mit Verwendung `Temperatur`. Minimum und Maximum kommen von der CCU und passen zum jeweiligen Gerät (z.B. HM-CC-TC 6 bis 30 °C mit `Ventil geschlossen` und `Ventil offen`, HM-CC-RT-DN und HmIP 4,5 °C = `Aus` bis 30,5 °C = `An`, HM-CC-VG-1 5 bis 30 °C). Die Anzahl der wählbaren Wochenprofile entspricht den Profilen des Geräts.  
* Heizungsmodule: Werte ohne Bedienung (z.B. Ventilzustand, Fenster, Betriebsart) werden als Wertanzeige dargestellt, bedienbare als Schieberegler, Aufzählung oder Schalter.  
* HomeMatic Weather: Alle Werte erhalten einheitliche Darstellungen mit Symbol und Einheit.  
* HomeMatic WR-Interface: Der Duty Cycle wird in % angezeigt.  

**Fehlerbehebungen**

* HomeMatic Powermeter: Hatte das Gerät einzelne Werte noch nie gesendet (z.B. HM-ES-TX-WM im Strommodus die Gas-Werte), schlug das Übernehmen mit `Fehler bei getParamset` fehl und die Statusvariablen wurden nicht gepflegt. Die Werte werden jetzt einzeln gelesen.  
* HomeMatic Powermeter, Heizungsmodule, Programme und Weather: Nach einem Fehler beim Erstellen der Instanz (z.B. CCU beim Neuladen nicht erreichbar) blieb der Status auf `wird erstellt` (101), auch nach erfolgreichem Übernehmen.  
* HomeMatic WR-Interface, RF-Interface Splitter, Systemvariablen und Alarmvariable: Beim Start von Symcon meldeten sie `Keine aktive Parent Instanz!`, wenn der Homematic Socket noch nicht verbunden war. Gelesen wird jetzt erst, wenn der Socket aktiv ist.  
* Heizungsmodule, Wochenplan: Die Zeiten werden beim Speichern auf das Raster des Gerätes gerundet (HM-CC-TC 10 Minuten, sonst 5 Minuten), bisher schnitt die CCU ab und der Wochenplan in Symcon zeigte andere Zeiten. Mehr Schaltpunkte an einem Tag, als das Gerät kennt (HM-CC-TC 24, sonst 13), werden mit einer Meldung abgelehnt statt mit einem Fehler der CCU. HM-CC-TC: Temperaturen im Wochenplan erst ab 6 °C.  
* HomeMatic Heating Group HmIP: `Zeitplan speichern in Profil` bot die Profile 1 bis 6 an, die Heizgruppe kann aber nur die Profile 1 bis 3 umschalten. Die Auswahl übernimmt jetzt die Anzahl von `Aktives Zeitprofil`.  

**Version 3.81:**  

**Behobene falsche Werte in Statusvariablen**

* HomeMatic Heating Device (HM-CC-RT-DN) und HomeMatic Heating Group (HM-CC-VG-1): Der Entkalkungstag war um einen Tag verschoben (Anzeige und Schreiben).  
* HomeMatic IP Heating Group: Der Ventilzustand `Fährt in Startposition` wurde als `nicht installiert` angezeigt. Eine nie gesetzte Urlaub/Party-Zeit wurde als 01.01.2000 angezeigt.  

**Fehlerbehebungen**

* HomeMatic Climate Control Regulator (HM-CC-TC): Abgewählte Urlaub/Party-Variablen wurden nicht entfernt und blieben bedienbar. Das Ende von Urlaub/Party wurde mit falschem Datentyp für die Tage gesendet.  
* HomeMatic Heating Device und HomeMatic Heating Group: Meldungen der CCU zu Urlaub/Party erzeugten Warnungen im Log, wenn die zugehörige Statusvariable fehlte.  
* HomeMatic Powermeter: Datenpunkte, bei denen die CCU einzelne Angaben (Einheit, Typ, Bedienbarkeit) nicht mitliefert (z.B. beim HmIP-BSM), führten beim Übernehmen zu einem Fehler. Ein Ereignis der CCU, das unmittelbar nach einem Update der Library eintraf, erzeugte einen PHP-Fehler im Log.  

**Version 3.80:**  

> [!IMPORTANT]
> **HomeMatic Systemvariablen** wurde neu aufgebaut, vorhandene Instanzen werden beim Update übernommen (Details in der [README](SystemVariables/#umstellung-von-version-378-und-älter)):
>
> - Statt der Auslöser-Variable wird die Taste der virtuellen Fernbedienung eingestellt, die Systemvariablen werden in einer Liste gewählt. Vorhandene Statusvariablen sind dort angehakt.
> - Das CCU-Programm einmal über die Schaltfläche `CCU-Programm anlegen oder aktualisieren` anlegen. Ein Programm nach der bisherigen Anleitung meldet nicht jede Änderung.
> - Alarmvariablen werden nicht mehr aktualisiert, sie werden mit dem Konfigurator als Instanzen des neuen Moduls **HomeMatic Alarmvariable** angelegt. Das Alarm-Script entfällt. Die alten Alarmvariablen können danach über eine Schaltfläche gelöscht werden.
> - Die Profile `HM.SysVar…` werden durch Darstellungen ersetzt und gelöscht.
> - `HM_WriteValueBoolean2`, `HM_WriteValueInteger2`, `HM_WriteValueFloat2`, `HM_WriteValueString2`, `HM_SystemVariablesTimer` und `HM_AlarmReceipt` der Systemvariablen sind veraltet und werden mit Version 3.90 entfernt.
>
> **Alle Module:** Fehler bei der Kommunikation mit der CCU werden jetzt auch beim Übernehmen der Konfiguration und beim Start gemeldet (z.B. Powermeter mit nicht erreichbarem Gerät). Bisher wurden sie dort unterdrückt.

**Neue Module**

* [HomeMatic Alarmvariable](AlarmVariable/): eine Alarmvariable der CCU mit Zustand, erstem und letztem Alarm, Auslöser und Quittieren.  

**Neue Funktionen und Aktionen**

* HomeMatic Systemvariablen: `HM_CreateCCUProgram`, `HM_DeleteCCUProgram`.  
* HomeMatic Alarmvariable: `HM_ReadAlarm`, `HM_AlarmReceipt`, `HM_CreateCCUProgram`, `HM_DeleteCCUProgram`.  

**Neue Statusvariablen**

* HomeMatic Alarmvariable: `STATE`, `FIRST_TIME`, `LAST_TIME`, `TRIGGER_CHANNEL`, `TRIGGER_ROOM`, `TRIGGER_DATAPOINT`.  

**Geändertes Verhalten**

* HomeMatic Systemvariablen: Nur die gewählten Systemvariablen werden angelegt, auch versteckte stehen zur Auswahl. Gelesen wird mit einer Anfrage an die CCU statt einer je Systemvariable, die CCU liefert nur seit dem letzten Lesen aktualisierte Werte. Abgewählte Statusvariablen werden nur über die Schaltfläche gelöscht.  
* HomeMatic Systemvariablen: Darstellung Aufzählung mit den Beschriftungen der CCU für Logikwerte und Wertelisten, Werteingabe mit Einheit für Zahlen und Texte.  
* HomeMatic Systemvariablen und Alarmvariable: Die Auswahl der Taste zeigt, ob und wo eine Taste schon verwendet wird. Eine Taste, die Bedingung eines CCU-Programms oder direkt verknüpft ist, wird abgelehnt. Eine Taste mit Werksnamen erhält den Namen des Programms und beim Löschen ihren Werksnamen zurück.  
* HomeMatic Extended Konfigurator: Listet die Instanzen der Systemvariablen und je Alarmvariable der CCU eine Zeile. Fehler beim Lesen der CCU erscheinen als Hinweis im Formular.  

**Fehlerbehebungen**

* Alle Module: Bei Bedienaktionen konnten intern unterdrückte Warnungen (z.B. `Object with ident … could not be found`) als Fehlermeldung im Frontend erscheinen.  

**Version 3.78:**  

* [HomeMatic Weather](Weather/): Werte der HmIP-Wetterstationen HmIP-SWO-B, -PL und -PR sowie Sonnenscheindauer und Regenmenge (Summe, heute, gestern) aus den Systemvariablen der CCU.  
* HomeMatic Extended Konfigurator: Listet jetzt auch die HmIP-Geräte für den Powermeter (z.B. HmIP-PSM, HmIP-ESI) und die HmIP-Wetterstationen.  
* HomeMatic Extended Konfigurator: Ein geschlossenes Wired-Interface im Homematic Socket wird nicht mehr als Hinweis gemeldet, da die Library keine Wired-Geräte unterstützt.  
* HomeMatic Powermeter: Die Summenzähler (`*_TOTAL`) konnten um eine Meldung hinterherhängen, wenn sie gelesen wurden, bevor das Programm der CCU sie aktualisiert hatte.  
* HomeMatic WR-Interface: Neue Instanzen fragen das WR-Interface alle 60 Sekunden ab (bisher abgeschaltet), vorhandene Instanzen behalten ihr Intervall. Ohne verbundenen Homematic Socket läuft kein Abruf und es entstehen keine Fehlermeldungen.  

**Version 3.77:**  

* HomeMatic Powermeter: Neue Statusvariable `ENERGY_COUNTER_FEED_IN_TOTAL` (kWh) für den Einspeisezähler der HmIP-PSMCO und ELV-SH-PSMCI.  

**Version 3.76:**  

* HomeMatic Powermeter: Der HmIP-ESI im Gasmodus wird erkannt (das Gerät liefert `GAS_VOLUME`, aber kein `ENERGY_COUNTER`). Der Summenzähler der CCU zählt dann m³ und erscheint als `GAS_VOLUME_TOTAL` (m³). Bisher wurde er als `ENERGY_COUNTER_TOTAL` durch 1000 geteilt und in kWh angezeigt. Eine bereits vorhandene Variable `ENERGY_COUNTER_TOTAL` wird beim ESI im Gasmodus nicht mehr aktualisiert und kann gelöscht werden.  
* HomeMatic Powermeter: Die Statusvariablen `ENERGY_COUNTER_TOTAL`, `IEC_ENERGY_COUNTER_TOTAL`, `GAS_ENERGY_COUNTER_TOTAL` und `GAS_VOLUME_TOTAL` werden nur noch angelegt, wenn die CCU die Systemvariable des Summenzählers liefert und der Wert nicht 0 ist. Bereits vorhandene Variablen bleiben erhalten und werden weiter aktualisiert. Ein Ereignis von `GAS_VOLUME` aktualisiert den Summenzähler.  

**Version 3.75:**  

> [!IMPORTANT]
> * Mindestens IP-Symcon 9.0 erforderlich.
> * Das Modul `HomeMatic Paraset Interface` wurde entfernt. Vorhandene Instanzen sind nach dem Update ohne Funktion.
> * Das Modul `HomeMatic RF-Interface Konfigurator` wurde entfernt. Die RF-Interfaces (Gateways) legt der `HomeMatic Extended Konfigurator` an. Eine vorhandene Instanz des RF-Interface Konfigurators muss gelöscht werden, die Instanzen `HomeMatic RF-Interface` und `HomeMatic RF-Interface Splitter` bleiben erhalten.
> * `HomeMatic Dis-WM55`: Die Eigenschaften `PageUpID`, `PageDownID`, `ActionUpID` und `ActionDownID` entfallen. Stattdessen wird die Adresse des Displays mit Kanal eingetragen (z.B. `NEQ1234567:1`), an diese Adresse wird immer ausgegeben. Bestehende Instanzen werden beim Update übernommen, Auslöser von anderen Geräten stehen danach in den Experteneinstellungen.
> * `HomeMatic Dis-WM55`: Die Taste 'Seite hoch' blättert jetzt zurück und 'Seite runter' weiter (bisher war die Richtung vertauscht).

**Neue Funktionen und Aktionen**
* Konfigurator: Kann jetzt auch die Displays `HM-Dis-WM55` und `HM-Dis-EP-WM55`, die Instanz `HomeMatic RemoteScript` sowie die RF-Interfaces (Gateways) der CCU anlegen. Für ein RF-Interface wird die Kette aus RF-Interface, RF-Interface Splitter und Homematic Socket erzeugt, jedes Gateway erhält eine eigene Zeile. Auch Gateways, die gerade offline sind, werden mit Name, Typ und IP-Adresse angezeigt.
* HomeMatic Dis-WM55: Experteneinstellungen für zusätzliche Auslöser von Variablen anderer Homematic Geräte.
* HomeMatic Dis-WM55: Neue Schaltfläche `Display-Script wiederherstellen` legt das Display-Script neu an, wenn es gelöscht wurde. Die Schaltfläche ist erst aktiv, wenn das Script fehlt.

**Geändertes Verhalten**
* HomeMatic RF-Interface Splitter: Neue Instanzen haben das Intervall 60 Sekunden (bisher 0, also aus). Bestehende Instanzen behalten ihr Intervall.
* Konfigurator: Instanzen, zu denen kein Gerät auf der CCU gefunden wurde oder die keine Adresse besitzen (Migration), werden mit einem Hinweis angezeigt. Sind Protokolle im Homematic Socket nicht aktiviert, werden diese in einer Meldung mit Schaltfläche zum Homematic Socket aufgelistet.
* HomeMatic Dis-WM55: Die Tasten werden direkt über den Datenfluss des Homematic Sockets empfangen. Dem Display-Script wird nie die Seite 0 übergeben, die gewählte Seite bleibt bei Änderungen der Konfiguration erhalten. Lehnt die CCU eine Übertragung ab (das Display ist nach einem Tastendruck nur kurz empfangsbereit), wird sofort einmal wiederholt. Neuer Status, wenn die Adresse keinen Kanal enthält.
* HomeMatic Dis-EP-WM55: Die Adresse mit dem Kanal 3 wird geprüft (neue Status), die Zeile der Befehle `HM_WriteValueDisplayLine` und `HM_WriteValueDisplayLineEx` wird auf 1-3 geprüft.
* HomeMatic Powermeter: Adresse und Protokoll werden aus der bisherigen Variable übernommen. Die Variablen für Strom, Spannung und Frequenz erhalten wieder Profile mit Einheit.
* Konfigurationsformulare: Adressen und Zahlenwerte (Timeout, Intervall, Anzahl der Seiten) können nur noch mit gültigen Werten eingegeben werden.
* Fehlermeldungen bei der Bedienung von Variablen werden im Frontend angezeigt (z.B. 'Party ist in der Konfiguration deaktiviert').

**Fehlerbehebungen**
* Heizgruppen und HM-CC-TC: Die Fehlermeldung `Wochenplan-Aktions-ID muss größer als 0 sein` ist behoben. Fehler beim Zuordnen von Variablen der Parameter behoben.
* Powermeter: Der Summenzähler wurde bei Ereignissen nicht aktualisiert. Unbekannte Datenpunkte oder Einheiten führen nicht mehr zu Fehlern.
* HomeMatic RF-Interface: Die Variable `CONNECTED` blieb auf dem alten Wert, wenn das Funk-Interface offline war und von der CCU nicht mehr gemeldet wurde. Ist ein Interface nicht mehr erreichbar, wird `CONNECTED` jetzt auf `false` gesetzt.  
* Heizgruppen (`HM-CC-VG-1`, `HmIP-HEATING`): Zeiten wurden bei exakt 30 Minuten auf die volle Stunde abgerundet (z.B. 09:30 auf 09:00 bei Party Start/Ende und Entkalkung).  
* HomeMatic Programme: Programme mit ungültiger ID werden nicht mehr an die CCU gesendet. Startet die CCU ein Programm nicht, wird eine Fehlermeldung ausgegeben.  
* HomeMatic WR-Interface: Falsche Fehlermeldung, wenn das Wired-Interface im Homematic Socket deaktiviert ist.
* Heizungsgeräte: Antworten der CCU mit dem Zeichen `°` (ISO-8859-1) führten dazu, dass die Statusvariablen nicht angelegt wurden.
* Fehlende Übersetzungen ergänzt.

**Version 3.74:**  
* Konfiguration der festen Temperaturen lässt beim Bearbeiten keine ungültigen oder doppelten Werte mehr zu.  
* Übersteigt die Summe der festen Temperaturen mit denen aus den Geräten ausgelesenen Temperaturen die Anzahl von 31, so wird eine Warnung in das Log geschrieben und die Anzahl auf 31 begrenzt (maximale Anzahl der Aktionen von einem Wochenplan).  

**Version 3.73:**  
* Neue Eigenschaft in der Konfiguration der Heizgruppen und der HM-CC-TC Instanzen, um feste Temperaturen als Auswahl für den Wochenplan einzustellen.  
  
**Version 3.71:**  
* Neue Eigenschaft in der Konfiguration der Heizgruppen und der HM-CC-TC Instanzen, um das Verhalten des Modus bei manueller Bedienung der Soll-Temperatur einzustellen.  
* Fehlermeldungen wenn Aktives Zeitprofil in der Konfiguration abgeschaltet und Zeitplan eingeschaltet war.  
* Zeitplan schaltet sofort um, wenn sich aktive Zeitprofil ändert.   
* HeatingDevice (Heizkörperthermostat) HM-CC-RT-DN ergänzt.  
* Fehlerhafte Umlaute in CCU Programmen und Systemvariablen behoben.  
* Fehler bei Profilen verhinderte das neu anlegen der Instanz `Homematic Programme`.  
* Homematic Script Instanz liefert jetzt ein Array anstatt JSON als Rückgabewert.  
* Homematic Script Instanz liefert im Index `['Output']` des Rückgabewertes alle Write/WriteLine Scriptausgaben.  

**Version 3.70:**  

* Zeitprofile der Heizgruppen und des HM-CC-TC werden als Wochenplan in IPS dargestellt und können dort bearbeitet werden.  

**Version 3.60:**  

**Profile vor dem Update löschen:**  
* Heating.Control.Profile.HmIP
* Heating.Control.SetPoint.Mode.HM
  
Anpassungen für die ClimacontrolRegulator:
* Prüfung der maximalen Anzahl von Tagen für den Party/Urlaub Modus war defekt.  
* Veränderungen der Solltemperatur setzen den Modus auf Manuell.  
  
Anpassungen für die HeatingGroupHmIP:
* Modus Solltemperatur ist nicht mehr optional.  
* Veränderungen der Solltemperatur während des Modus Automatik setzen den Modus auf Manuell.  
* Veränderungen der Solltemperatur während des Modus Party/Urlaub sind möglich.  
* Alle Party/Urlaub Einstellungen als eine Konfig-Einstellung zusammengefasst.  
* Sind die Start und Endwerte von Party/Urlaub nicht gesetzt, wird initial die aktuelle Zeit übernommen.  

HeatingGroup:
* Instanz funktional hinzugefügt.  
 
**Version 3.50:**  

* Neu: HomeMatic Paraset Interface Instanz zum lesen und schreiben von Parametern von Geräten.  
* Neu: HM-Script wird intern über Symcon übertragen.  

**Version 3.20:**  

* Neu: Symcon-Aktionen (Actions) für Homematic-Instanzen.  

**Version 3.12:**  

* Fix: Fehlermeldung bei Senden an Dis-EP-WM55.  
* Fix: Dokumentation für Dis-EP-WM55 korrigiert.  

**Version 3.11:**  

* Fix: IntervalBox durch NumberSpinner ersetzt.  
* Fix: Diverse Schreibfehler.  

**Version 3.10:**  

* Neu: Konfigurator für RF-Interfaces  
* Fix: HMScript Fehler im Log der CCU bei Verwendung der Systemvariablen-Instanz.  

**Version 3.00:**  

* Neu: Release für IPS 5.1 und den Module-Store

**Version 2.80:**  

* Neu: Referenzen werden in Symcon registriert.  
* Fix: IPS_SetProperty und IPS_Applychanges auf sich selbst entfernt.  

**Version 2.65:**  

* Fix: Keine Verbindung mehr bei CCU1 und CCU2.  

**Version 2.61:**  

* Fix: memory exhausted error.  
* Fix: Fehler bei der Verarbeitung von AlarmVariablen bei der CCU3.  
* Neu: SSL und Authentifizierung wird für CCU3 unterstützt (sofern in IPS verfügbar!).  

**Version 2.60:**  

* Neu: Modul intern überarbeitet.  
* Neu: Diverse Anpassungen für IPS 5.0 und neuer.  
* Fix: HmScript Fehler im Log der CCU bei Verwendung der PowerMeter-Instanz.  
* Fix: Fehlermeldung bei AlarmScriptID in der Instanz Systemvariablen.  

**Version 2.50:**  

* Fix: Für PHP 7.3

**Version 2.44:**  

* Fix: ~String-Profil entfernt  

**Version 2.43:**  

* Fix: Für IPS 5.0  

**Version 2.42:**  

* Fix: RF-Splitter hat beim anlegen von RF-Interface Instanzen der CCU1 Fehler gemeldet.  
* Fix: Icon ON/OFF vertauscht in der Display-Statusanzeige.  

**Version 2.40:**  

* Neu: Übersetzungen für IPS 4.3  
* Neu: Doku überarbeitet  
* Fix: Systemvariablen vom Typ Float konnten falsch übertragen werden.  

**Version 2.35:**  

* Fix: Dis-EP-WM55 hat nur Icons von 0-3 angenommen.  

**Version 2.31:**  

* Fix: Fehlerbehandlung verbessert.  

**Version 2.30:**  

* Fix: Fehlerbehandlung verbessert.  
* Fix: Eventuelle XML-Fehler durch die CCU versucht abzufangen.  

**Version 2.22:**  

* Fix: HomeMatic Remote-Script Instanzen belegten unnötig PHP-Slots.  
* Fix: Fehlermeldung im HomeMatic Systemvariablen durch eine falsche Fehlermeldung wurde ein eigentlicher Fehler überdeckt.  

**Version 2.20:**  

* Neu: Dis-EP-WM55 Ermöglicht es per PHP die Anzeige zu beschreiben.
* Neu: Doku für HomeMatic WR-Interface ergänzt.

**Version 2.10:**  

* Neu: HomeMatic WR-Interface zeigt den Status des Wired-Interfaces der CCU an.  
* Neu: Alle 'CONNECTED' Statusvariablen der CCU-Interfaces werden immer aktualisiert um Ausfälle besser detektieren zu können.  
* Fix: Instanzen haben nicht erkannt wenn sich der Parent geändert hat.  
* Fix: Timer erzeugen keine Fehlermeldungen mehr.  

**Version 2.07:**  

* Fix: Summenzähler für Powermeter hat bei GAS falsche Werte geliefert.  
* Fix: Dis-WM55 ohne Funktion.  
* Fix: Dis-WM55 hat immer das Display-Script überschrieben.  
* Neu: Mehr Debug-Ausgaben bei Dis-WM55.  

**Version 2.06:**  

* Fix: Doku geändert (Final).  
* Fix: GUID für Empfang vom RF-Interface Splitter.  
* Fix: Trigger für Powermeter und Systemvariablen waren unter Umständen falsch.  
* Fix: HM-Systemvariablen vom Typ String wurden falsch dargestellt, wenn Umlaute enthalten waren.  

**Version 2.05:**  

* Fix: Unter Umständen konnte die Adresse der CCU nicht aus dem HomeMatic-Socket ermitteln werden.  

**Version 2.04:**  

* Fix: RFInstance-Splitter hat fehler gemeldet beim Anlegen von Instanzen, wenn keine vorhanden waren.  

**Version 2.03:**  

* Fix: Doku geändert (Teil1).

**Version 2.02:**  

* Fix: Powermeter-Instanz kann jetzt auch mit allen Varianten von HM-ES-TX-WM umgehen.  
* Fix: Powermeter-Instanz unterstützt jetzt auch HMIP-PSM und ähnliche HMIP-'Mess-Steckdosen'  

**Version 2.01:**  

* Neu: RF-Interface-Splitter zum auslesen der RF-Interfaces aus der CCU.  
* Neu: RF-Interface zum darstellen der Werte eines RF-Interfaces der CCU.  

**Version 2.0:**  

**Version 1.5:**  

**Version 1.3:**  

**Version 1.1:**  

## 6. Spenden  
  
  Schenkungen als Unterstützung für den Autor werden hier akzeptiert:  

[![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](https://paypal.me/Nall4chan)  

[![Wunschliste](https://img.shields.io/badge/Wunschliste-Amazon-ff69fb.svg)](https://www.amazon.de/hz/wishlist/ls/YU4AI9AQT9F?ref_=wl_share)

## 7. Lizenz

[Custom NC-SA](LICENSE)  
