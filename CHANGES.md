# Changelog #

## 2.0.0 (2026-12-13) ##

### Kompatibilität ###
* Unterstützt Moodle 4.5 bis einschließlich 5.3 (`$plugin->supported = [405, 503]`), getestet mit 4.5 und 5.3.
* Verwendet die namespaced Kernklassen (`core\url`, `core\output\html_writer`, `core\context\system` …).
* Code checker (`moodle` und `moodle-extra`, für Moodle 4.5 und 5.3), ESLint und Stylelint ohne Fehler und Warnungen.
* AMOS-konform: nur englische Sprachdatei im Plugin, reine Datendatei ohne Verkettungen, keine zusammengesetzten oder dynamisch gebildeten Textschlüssel. Die deutsche Übersetzung wird über AMOS bereitgestellt.
* Nutzt ausschließlich die Hook-API (Footer und Seitenkopf), keine veralteten Callbacks.
* Theme-unabhängig: funktioniert mit Bootstrap 4 (Moodle 4.x) und Bootstrap 5 (Moodle 5.x).
* Upgrade-Schritt übernimmt alle Einstellungen aus 1.x.

### Einstellungen ###
* Neu gegliedert in die Tabs „Übersicht“, „Inhalt“, „Darstellung“ und „Einstellungen“; der aktive Tab bleibt nach dem Speichern erhalten.
* Übersicht: ganz oben der Hinweis zur Kontrolle durch die bzw. den Datenschutzbeauftragten, darunter Schieberegler zum Ein-/Ausblenden, Status der Pflichtfelder mit Sprung zum jeweiligen Feld und Vorschau.
* Inhalt: Ausfüllhilfe mit syntaktischer und semantischer Plausibilitätsprüfung, live während der Eingabe (Web-Service `local_imprint_validate`).
* Darstellung: Position und Sichtbarkeit als Auswahlkarten (empfohlen: „Immer anzeigen“), Seitentypen ohne Impressum, nur noch ein CSS-Feld (mit Syntaxprüfung), Anpassung über CSS-Variablen.
* Einstellungen: Links in neuem Tab öffnen, Land für die Adressprüfung.
* Die Hinweise der Ausfüllhilfe nennen keine Rechtsvorschriften und bewerten keine rechtlichen Anforderungen; sie bitten nur um Prüfung.

### Darstellung ###
* Neues, responsives Layout; Links und Angaben sind semantisch ausgezeichnet (Region, Definitionsliste).
* Fixierte Leiste verdeckt nichts mehr: Die Seite erhält passenden Abstand, Moodle-Schaltflächen (Hilfe, Kommunikation) rücken nach oben, Seitenleisten enden oberhalb, Moodles eigene „Sticky Footer“ haben Vorrang.
* Auf Smartphones wird die Variante „Immer anzeigen“ platzsparend am Seitenende gezeigt.
* Aus-/einklappbar (Zustand wird im Browser gemerkt) und automatisches Einblenden bei Mausberührung oder Tastaturfokus; auf Touch-Geräten per Antippen. Die Links zu Impressum und Datenschutz bleiben immer sichtbar.
* E-Mail- und Webadressen in den Angaben werden verlinkt; Mehrsprachigkeit über Filter wird unterstützt.
* Dark-Mode-fähig (nutzt die Farbvariablen des Themes), Druckansicht, `prefers-reduced-motion`.

### Sonstiges ###
* Fehler behoben: Die Datenschutzbeauftragten-Angabe wurde bei der Prüfung, ob etwas angezeigt werden soll, nicht berücksichtigt; leere Links wurden als leere Verweise ausgegeben.
* Privacy-API (speichert keine personenbezogenen Daten).
* PHPUnit-Tests für Ausfüllhilfe, Ausgabe und Web-Service.
* Standardtexte der Links: „Impressum“ und „Datenschutz“ (bisher „Allgemeine Datenschutzbestimmungen“).

## 1.0.4 (2024-11-29) ##
* Letzte Version der 1.x-Reihe.
