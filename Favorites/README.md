[![SDK](https://img.shields.io/badge/Symcon-PHPModul-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
[![Module Version](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FNall-chan%2FHomematicExtended%2Frefs%2Fheads%2Fmaster%2Flibrary.json&query=%24.version&label=Modul%20Version&color=blue)](https://community.symcon.de/t/modul-homematic-extended-systemvariablen-programme-powermeter-u-v-m/38340)
[![Symcon Version](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FNall-chan%2FHomematicExtended%2Frefs%2Fheads%2Fmaster%2Flibrary.json&query=%24.compatibility.version&suffix=%3E&label=Symcon%20Version&color=green)](https://www.symcon.de/de/service/dokumentation/installation/migrationen/v81-v90-q1-2026/)  
[![License](https://img.shields.io/badge/License-Custom--NC--SA-green.svg)](#10-lizenz)
[![Check Style](https://github.com/Nall-chan/HomematicExtended/workflows/Check%20Style/badge.svg)](https://github.com/Nall-chan/HomematicExtended/actions)
[![Run Tests](https://github.com/Nall-chan/HomematicExtended/workflows/Run%20Tests/badge.svg)](https://github.com/Nall-chan/HomematicExtended/actions)  
[![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](../README.md#6-spenden)
[![Wunschliste](https://img.shields.io/badge/Wunschliste-Amazon-ff69fb.svg)](../README.md#6-spenden)

# HomeMatic Favoriten  <!-- omit in toc -->

   Liefert die Favoritenlisten der CCU mit allen Einträgen und den zugehörigen Symcon-Instanzen und -Variablen, z.B. um eine Gruppe von Aktoren gemeinsam zu schalten. Listen lassen sich auch anlegen, füllen und löschen.  

## Dokumentation <!-- omit in toc -->

**Inhaltsverzeichnis**

- [1. Funktionsumfang](#1-funktionsumfang)
- [2. Voraussetzungen](#2-voraussetzungen)
- [3. Software-Installation](#3-software-installation)
- [4. Einrichten der Instanzen in IP-Symcon](#4-einrichten-der-instanzen-in-ip-symcon)
- [5. Statusvariablen](#5-statusvariablen)
- [6. Visualisierung](#6-visualisierung)
- [7. PHP-Befehlsreferenz](#7-php-befehlsreferenz)
- [8. Aktionen](#8-aktionen)
- [9. Anhang](#9-anhang)
  - [1. Changelog](#1-changelog)
  - [2. Spenden](#2-spenden)
- [10. Lizenz](#10-lizenz)

## 1. Funktionsumfang

- Alle Favoritenlisten der CCU, die mindestens ein CCU-Benutzer verwendet, mit Namen, Benutzern und den Einträgen in der Reihenfolge der CCU.  
- Einträge: Kanäle, Systemvariablen, Alarmvariablen, Programme und Trennzeilen.  
- Zu jedem Eintrag die eingestellte Funktion der WebUI (`Bedienung` oder `Status`).  
- Zu jedem Eintrag die passenden Symcon-Instanzen und, wo vorhanden, die Statusvariable.  
- Favoritenlisten anlegen, Einträge und Trennzeilen hinzufügen und entfernen, Listen löschen (per PHP-Befehl, wie in der WebUI der CCU).  
- Die Instanz legt keine Statusvariablen an. Gelesen wird bei jedem Aufruf direkt von der CCU.  

## 2. Voraussetzungen

- IP-Symcon ab Version 9.0  
- Ein Homematic Socket (`HomeMatic Socket`), an dem die CCU angebunden ist  
- Die Firewall der CCU erlaubt den Zugriff auf die `Remote HomeMatic-Script API` (siehe [Haupt-README](../README.md#2-voraussetzungen))  

## 3. Software-Installation

Dieses Modul ist Bestandteil der [HomeMaticExtended-Library](../).  

## 4. Einrichten der Instanzen in IP-Symcon

> [!TIP]
> Die Instanz wird am einfachsten über den [HomeMatic Extended Konfigurator](../ExtendedConfigurator/) angelegt.

   Unter Instanz hinzufügen ist das Modul `HomeMatic Favoriten` unter dem Hersteller `HomeMatic` zu finden. Als übergeordnete Instanz wird der Homematic Socket der CCU gewählt. Eine Instanz je CCU genügt. Weitere Einstellungen sind nicht nötig.  

   Der Aktionsbereich der Instanzkonfiguration zeigt die Favoriten als Baum: je Liste ein Knoten mit den CCU-Benutzern, darunter die Einträge in der Reihenfolge der CCU mit Art, Adresse, Funktion und den zugehörigen Symcon-Objekten. Ein Klick auf einen Eintrag öffnet ein Fenster mit seinen Symcon-Objekten; nach Auswahl eines Objektes springt `Objekt öffnen` direkt dorthin. Die Schaltfläche `CCU auslesen` liest den Baum neu.  

![Konfiguration](imgs/config.png)  

![Symcon-Objekte eines Eintrags](imgs/popup.png)  

## 5. Statusvariablen

   Diese Instanz hat keine Statusvariablen.  

## 6. Visualisierung

   Die Instanz hat keine Darstellung in der Kachel Visualisierung und im WebFront.  

## 7. PHP-Befehlsreferenz

```php
array|false HM_GetFavorites(integer $InstanzID);
```

   Liest alle Favoritenlisten der CCU. Der Schlüssel ist der Name der Liste (in der CCU eindeutig). Je Liste:  

- `CCUID` (integer): ID der Liste in der CCU.  
- `Users` (array): Namen der CCU-Benutzer, die die Liste verwenden.  
- `Entries` (array): Einträge in der Reihenfolge der CCU.  

> [!NOTE]
> Eine Liste, die keinem CCU-Benutzer freigegeben ist, zeigt die WebUI der CCU nicht an und niemand kann sie bearbeiten. Solche Listen und die internen Systemlisten der CCU liefert das Modul nicht.

   Felder je Eintrag:  

| Feld          | Typ     | Beschreibung                                                                                                                       |
| :------------ | :------ | :--------------------------------------------------------------------------------------------------------------------------------- |
| `Type`        | string  | `Channel`, `SystemVariable`, `AlarmVariable`, `Program`, `Separator` (Trennzeile)                                                  |
| `CCUID`       | integer | ID des Objektes in der CCU                                                                                                        |
| `Name`        | string  | Name in der CCU (bei Trennzeilen leer)                                                                                             |
| `Address`     | string  | Adresse des Kanals, z.B. `ABC0000001:1`, sonst leer                                                                                |
| `DeviceType`  | string  | Typ des Gerätes, zu dem der Kanal gehört, wie in der CCU, z.B. `HmIP-BBL`, sonst leer                                              |
| `Operable`    | boolean | `true` = Funktion `Bedienung`, `false` = `Status`                                                                                  |
| `ObjectIDs`   | array   | Zugehörige Symcon-Objekte am selben Homematic Socket, leer wenn es keine gibt (siehe unten)                                         |

   Inhalt von `ObjectIDs` je Art:  

| `Type`           | Symcon-Objekte                                                                                                                                                       |
| :--------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `Channel`        | Instanzen mit der Adresse des Kanals (Homematic-Geräte von Symcon und Gerätemodule dieser Library). Gibt es keine, die Instanzen mit der Adresse des Gerätes ohne Kanal (z.B. Heizgruppen). |
| `SystemVariable` | Statusvariablen dieser Systemvariable aus allen Instanzen `HomeMatic Systemvariablen`                                                                                |
| `Program`        | Statusvariablen dieses Programms aus allen Instanzen `HomeMatic Programme` (ein `RequestAction` darauf startet das Programm)                                          |
| `AlarmVariable`  | Instanzen `HomeMatic Alarmvariable` für diese Alarmvariable                                                                                                          |
| `Separator`      | immer leer                                                                                                                                                           |

   Bei einem Fehler (z.B. CCU nicht erreichbar) wird eine Meldung ausgegeben und `false` zurückgegeben.  

```php
array|false HM_GetFavoriteList(integer $InstanzID, string $Name);
```

   Liefert nur die Einträge (`Entries`) der Liste `$Name`. Der Name muss genau so geschrieben sein wie in der CCU. Gibt es die Liste nicht, wird eine Meldung ausgegeben und `false` zurückgegeben.  

```php
// Namen aller Kanäle der Liste "Licht" ausgeben
foreach (HM_GetFavoriteList(12345, "Licht") as $Entry) {
    if ($Entry["Type"] == "Channel") {
        echo $Entry["Name"] . " (" . $Entry["DeviceType"] . ", " . $Entry["Address"] . ")" . PHP_EOL;
    }
}

// Alle Kanäle der Liste "Licht" ausschalten, die in Symcon eine Variable STATE haben
foreach (HM_GetFavoriteList(12345, "Licht") as $Entry) {
    if ($Entry["Type"] != "Channel") {
        continue;
    }
    foreach ($Entry["ObjectIDs"] as $InstanceID) {
        $VariableID = @IPS_GetObjectIDByIdent("STATE", $InstanceID);
        if ($VariableID !== false) {
            RequestAction($VariableID, false);
        }
    }
}
```

   Die folgenden Befehle ändern die Favoriten in der CCU, wie die WebUI der CCU (`Einstellungen` → `Favoriten`). Listen werden über ihren Namen angegeben, Einträge über ihre CCU-ID (Feld `CCUID` aus `HM_GetFavoriteList`, bei Systemvariablen, Programmen und Alarmvariablen auch der Ident der Statusvariable bzw. die Eigenschaft der Instanz). Bei einem Fehler (z.B. Liste oder Objekt nicht vorhanden) wird eine Meldung ausgegeben und `false` zurückgegeben.  

```php
integer|false HM_CreateFavoriteList(integer $InstanzID, string $Name, array $Users);
```

   Legt die Favoritenliste `$Name` an und gibt ihre CCU-ID zurück. Der Name darf in der CCU noch nicht vergeben sein. `$Users` enthält die Namen der CCU-Benutzer, die die Liste verwenden (wie im Feld `Users` von `HM_GetFavorites`); ein leeres Array ordnet die Liste allen CCU-Benutzern zu.  

```php
boolean HM_AddToFavoriteList(integer $InstanzID, string $Name, integer $CCUID, boolean $Operable);
```

   Hängt einen Kanal, eine Systemvariable, eine Alarmvariable oder ein Programm ans Ende der Liste `$Name`. `$Operable` legt die Funktion fest: `true` = `Bedienung`, `false` = `Status`.  

```php
integer|false HM_AddSeparatorToFavoriteList(integer $InstanzID, string $Name);
```

   Hängt eine Trennzeile ans Ende der Liste `$Name` und gibt ihre CCU-ID zurück.  

```php
boolean HM_RemoveFromFavoriteList(integer $InstanzID, string $Name, integer $CCUID);
```

   Entfernt den Eintrag `$CCUID` aus der Liste `$Name`. Kanäle, Variablen und Programme bleiben in der CCU erhalten, Trennzeilen werden gelöscht.  

```php
boolean HM_DeleteFavoriteList(integer $InstanzID, string $Name);
```

> [!WARNING]
> Löscht die Liste `$Name` samt ihren Trennzeilen aus der CCU. Das lässt sich nicht rückgängig machen. Kanäle, Variablen und Programme der Einträge bleiben erhalten.

```php
// Liste "Licht EG" für alle CCU-Benutzer anlegen und zwei Kanäle hinzufügen
HM_CreateFavoriteList(12345, "Licht EG", []);
HM_AddToFavoriteList(12345, "Licht EG", 5549, true);
HM_AddSeparatorToFavoriteList(12345, "Licht EG");
HM_AddToFavoriteList(12345, "Licht EG", 5555, false);
```

## 8. Aktionen

**Grundsätzlich können alle bedienbaren Statusvariablen als Ziel einer [`Aktion`](https://www.symcon.de/service/dokumentation/konzepte/automationen/ablaufplaene/aktionen/) mit `Auf Wert schalten` angesteuert werden, so dass hier keine speziellen Aktionen benutzt werden müssen.**  

   Diese Instanz hat keine Statusvariablen und keine eigenen Aktionen. Die PHP-Befehle lassen sich über die Aktion `PHP-Code ausführen` nutzen.  

## 9. Anhang

### 1. Changelog

Der vollständige Changelog der Library steht in der [Haupt-README](../README.md#2-changelog).  

**Version 4.17:**

- Favoritenlisten anlegen, füllen, ändern und löschen.  

**Version 4.16:**

- Kanäle liefern den Gerätetyp (`DeviceType`).  

**Version 4.15:**

- Neues Modul.  

### 2. Spenden

Schenkungen als Unterstützung für den Autor werden hier akzeptiert:

  [![PayPal.Me](https://img.shields.io/badge/PayPal-Me-lightblue.svg)](https://paypal.me/Nall4chan)

  [![Wunschliste](https://img.shields.io/badge/Wunschliste-Amazon-ff69fb.svg)](https://www.amazon.de/hz/wishlist/ls/YU4AI9AQT9F?ref_=wl_share)

## 10. Lizenz

[Custom NC-SA](../LICENSE)
