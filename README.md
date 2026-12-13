# Impressum / Imprint (local_imprint) #

Zeigt auf allen Moodle-Seiten ein kompaktes Impressum mit Links zum vollständigen Impressum und zur
Datenschutzerklärung sowie Angaben zu Herausgeber, presserechtlich verantwortlicher Person und
Datenschutzbeauftragter bzw. Datenschutzbeauftragtem.

*English summary below.*

## Voraussetzungen ##

* Moodle 4.5 bis einschließlich 5.3
* Keine weiteren Abhängigkeiten. Funktioniert mit Boost, Classic und davon abgeleiteten Themes.

## Einstellungen ##

*Website-Administration > Plugins > Lokale Plugins > Impressum*

| Tab | Inhalt |
|---|---|
| **Übersicht** | Hinweis zur Kontrolle durch die bzw. den Datenschutzbeauftragten, Schieberegler „Impressum anzeigen“ (Standard: an), Status der Pflichtfelder, Vorschau |
| **Inhalt** | Herausgeber, Verantwortlich im Sinne des Presserechts, Datenschutzbeauftragte\*r, Link zum vollständigen Impressum, Link zur Datenschutzerklärung – jeweils mit Ausfüllhilfe, die bereits während der Eingabe prüft |
| **Darstellung** | Position (fixiert am Seitenende / integriert in den Inhaltsbereich), Sichtbarkeit (immer / aus-/einklappbar / automatisch beim Überfahren; empfohlen: immer), Seitentypen ohne Impressum, zusätzliches CSS |
| **Einstellungen** | Links in neuem Tab öffnen, Land für die Adressprüfung (DE/AT/CH/andere) |

### Ausfüllhilfe – wichtiger Hinweis ###

Die Prüfung der Inhaltsfelder arbeitet mit einfachen Regeln (z. B. Erkennung von Postleitzahl, Straße und
Hausnummer, Postfach, Platzhaltertexten, E-Mail-Syntax, unverschlüsselten oder internen Adressen).
Die Hinweise bewerten keine rechtlichen Anforderungen, sondern bitten nur darum, bestimmte Punkte zu prüfen;
welche Angaben erforderlich sind, hängt vom jeweiligen Betreiber ab.
**Sie ist ausschließlich eine Ausfüllhilfe und stellt in keiner Weise eine juristische Einschätzung dar
oder ersetzt diese.** Das Impressum sollte von der bzw. dem Datenschutzbeauftragten kontrolliert werden.

### Darstellung anpassen ###

Am einfachsten über CSS-Variablen im Feld „Zusätzliches CSS“:

```css
.local-imprint {
    --local-imprint-bg: #f8f9fa;
    --local-imprint-color: #495057;
    --local-imprint-label-color: #1d2125;
    --local-imprint-link-color: #0f6cbf;
    --local-imprint-border-color: #dee2e6;
    --local-imprint-font-size: 0.8125rem;
    --local-imprint-max-width: 1400px;
    --local-imprint-z-index: 990;
}
```

Die Bezeichnungen der Links („Impressum“, „Datenschutz“) und der Angaben lassen sich über die
Sprachanpassung von Moodle ändern (Komponente `local_imprint`, Schlüssel `link2_text`, `link1_text`,
`publisher_text`, `vidsp_text`, `dpo_text`).

## Übersetzungen ##

Das Plugin enthält – wie für das Moodle-Plugin-Verzeichnis vorgesehen – nur die englischen Texte.
Übersetzungen werden über AMOS (https://lang.moodle.org) gepflegt und mit den Sprachpaketen verteilt.
Die deutsche Übersetzung wird dort eingereicht. Bis sie im deutschen Sprachpaket enthalten ist, kann die
Datei `local_imprint.php` der deutschen Übersetzung nach `{moodledata}/lang/de_local/local_imprint.php`
kopiert werden (anschließend Caches leeren).

## Upgrade von Version 1.x ##

* Alle Inhalte bleiben erhalten; „Anzeigen: Ja/Nein“ wird zum Schieberegler.
* Die bisherigen CSS-Felder (Desktop und Mobil) werden durch ein responsives Layout ersetzt. Wurden sie
  angepasst, steht der bisherige Inhalt als deaktivierter Kommentar im neuen Feld „Zusätzliches CSS“,
  damit nichts verloren geht und nichts das neue Layout stört.
* Neu ausgeblendet wird das Impressum zusätzlich im sicheren Modus (`secure`, z. B. Test im Safe Exam
  Browser). Das lässt sich im Tab „Einstellungen“ ändern.

## Installation ##

1. ZIP-Datei unter *Website-Administration > Plugins > Plugin installieren* hochladen, oder
2. den Ordner `imprint` nach `{moodle}/local/imprint` kopieren (ab Moodle 5.1:
   `{moodle}/public/local/imprint`) und *Website-Administration > Mitteilungen* aufrufen bzw.
   `php admin/cli/upgrade.php` ausführen.

## Entwicklung ##

* Die JavaScript-Module liegen in `amd/src`, die gebauten Dateien in `amd/build`
  (`npx grunt amd --root=local/imprint`).
* PHPUnit-Tests: `tests/local/validator_test.php` (Ausfüllhilfe), `tests/output/imprint_test.php`
  (Ausgabe), `tests/external/validate_test.php` (Web-Service).
* Code-Prüfung: Moodle Code checker (`moodle` und `moodle-extra`), ESLint und Stylelint über `grunt`.

---

## English summary ##

Shows a compact imprint on all Moodle pages with links to the full imprint and the privacy policy plus
publisher, person responsible according to press law and data protection officer. Settings are organised in
the tabs *Overview* (on/off switch, completeness status, preview), *Content* (fields with a live plausibility
check – a filling aid only, not a legal review), *Appearance* (fixed at the bottom or inside the content
area; always visible, collapsible or shown on hover; excluded page layouts; additional CSS) and *Settings*
(new tab, country for the address check). Supports Moodle 4.5 up to and including 5.3.
Only English strings are shipped; translations are maintained in AMOS.

## License ##

2023-26 Andreas Koch

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE.  See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <https://www.gnu.org/licenses/>.
