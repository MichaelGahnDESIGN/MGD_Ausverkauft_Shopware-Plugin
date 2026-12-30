# Änderungen

## [2.5.13] - 2026-12-30

- Der Knopf „Jetzt aktualisieren“ bringt das Update jetzt sicher zu Ende, auch wenn automatische Updates aus sind (Baukasten 1.37.1).

## [2.5.12] - 2026-12-30

- Baukasten 1.37.0: Updates kommen jetzt direkt von theme.michael-gahn.de. Automatische Updates sind aus, bis du sie mit deinem Konto einschaltest. Von Hand aktualisieren geht immer ohne Konto.

## [2.5.11] - 2026-12-26

- Baukasten 1.34.0: Updates tragen jetzt ein digitales Wasserzeichen, damit Originaldateien erkennbar bleiben. Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.5.10] - 2026-12-24

- Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (MGD-HINWEISE.md). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.5.9] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.5.8] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.5.7] - 2026-12-13

- Neues Design für MGD Tools: übersichtliche Lizenz-Karte mit Dein Stand, Free-Lizenz einklappbar. Baukasten 1.24.0. Dein Shop (das, was Kunden sehen) ändert sich nicht.

## [2.5.6] - 2026-12-12

- Gemeinsamer MGD-Baukasten 1.23.0: kleine Verbesserungen bei der Konto-Verbindung und bei Link-Farben im Admin. Dein Shop (das, was Kunden sehen) ändert sich nicht.

## [2.5.5] - 2026-12-03

- Farben nur noch Schwarz, Weiß und Rot, neues rotes Plugin-Symbol, Hinweis auf der Produktseite ruhiger, Bestandsgrenze nie negativ, neuer Baukasten 1.22.1.

## [2.5.4] - 2026-12-03

- Ruhigeres MGD-Design ohne KI-Look, eigene Primärfarbe auf Knöpfen und Links hell und dunkel lesbar (Baukasten 1.21.9).

## [2.5.3] - 2026-12-03

- Dunkel-Modus: Fokusrahmen im Katalog gut sichtbar (Baukasten 1.21.6).

## [2.5.2] - 2026-12-03

- Dunkel-Modus: Knöpfe auch unter der Maus gut lesbar (Baukasten 1.21.4).

## [2.5.1] - 2026-12-03

- Dunkel-Modus: alle Knöpfe und Schilder gut lesbar, Umschalter größer (Baukasten 1.21.2).

## [2.5.0] - 2026-12-03

- Einheitliches MGD-Design mit Hell/Dunkel und Umschalter, Konto-Karte ganz oben (Baukasten 1.21.1).

## [2.4.0] - 2026-12-02

- Neue Karte Konto: Shop mit dem Kundenkonto auf theme.michael-gahn.de verbinden (Baukasten 1.20.0).

## [2.2.0] - 2026-11-28

- Baukasten 1.17.0: Anmeldung auch bei Update und Aktivieren, Farbwähler-Verbesserungen.

## [2.1.1] - 2026-11-25

- Aktueller Baukasten, einheitliche Version.

## 1.1.1 – 2026-11-24

- Der alte GitHub-Update-Check ist ganz entfernt, auch der Schalter „GitHub-Updates“ in den Einstellungen. Updates laufen über die Seite **Einstellungen → Erweiterungen → MGD Ausverkauft**.
- Nach dem Update `bin/console cache:clear`, danach `bin/console scheduled-task:register`.

## 1.1.0 – 2026-11-24

Diese Version ist eine Brückenversion. Deine Einstellungen bleiben genau so, wie sie sind.

- **Neue Seite „MGD Ausverkauft“** unter **Einstellungen → Erweiterungen**. Dort siehst du Version, Update-Stand, weitere Plugins und den Schalter „Installation melden“.
- **Updates über theme.michael-gahn.de:** Gibt es eine neue Version, zeigt die Seite den Knopf **„Jetzt aktualisieren“**. Vorher werden Herkunft (GitHub), Größe und Prüfsumme der Datei geprüft. Es gibt kein automatisches Update.
- Den Knopf sehen nur Admins mit den Rechten „Erweiterungen hochladen“ und „Erweiterungen verwalten“. Klappt das Update nicht, zeigt die Seite einen Download-Link und 3 einfache Schritte.
- **Weitere Plugins** stehen jetzt auf dieser Seite.
- Der alte GitHub-Update-Check (Scheduled Task und Schalter „GitHub-Updates“) ist abgeschaltet.
- **Löschen:** Deinstallierst du das Plugin, wird die Installation bei theme.michael-gahn.de abgemeldet.
- Technik: gemeinsamer Plugin-Baukasten aus dem Pro-Repo unter `src/Kit`. Nach dem Update einmal `bin/console cache:clear`, danach `bin/console scheduled-task:register`.

## 1.0.2 – 2026-10-22

- Plugin-Icon lokal eingebunden und im Release-Paket enthalten.
- Darstellung in der Erweiterungsverwaltung ergänzt beziehungsweise verbessert.
- Keine Änderung an Fachlogik, Einstellungen oder Datenbank.
