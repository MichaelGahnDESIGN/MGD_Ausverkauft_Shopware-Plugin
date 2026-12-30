# Datenschutz: MGD Ausverkauft (Shopware 6)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Einstellungen | Shopware-Konfiguration |
| Zufällige Installations-ID, Schlüssel, Zwischenspeicher | Shopware-Konfiguration |
| Bilder für die Liste „Weitere Plugins“ | Ordner `var/mgd-kit` |

Eigene Datenbanktabellen und gespeicherte Kundendaten wurden im Code nicht gefunden.

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Ohne „Daten behalten“ entfernt das Plugin die Einträge des gemeinsamen Grundbausteins. Die übrigen Einstellungen verwaltet Shopware (nicht in einem Shop geprüft).

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag | `https://theme.michael-gahn.de/api/v1/updates/mgd-ausverkauft-shopware.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-ausverkauft-shopware.json` | keine Shopdaten |
| Update herunterladen, nur auf Klick | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/shopware6.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Lizenzprüfung: in diesem Plugin ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Im Plugin-Code wurden keine Cookies und kein Browser-Speicher gefunden.

## Textbaustein für die Datenschutzerklärung

Für Besucher ist durch dieses Plugin voraussichtlich kein eigener Abschnitt nötig (bitte prüfen lassen). Für dein Verzeichnis der Verarbeitungen:

> Verantwortlich: [Name und Anschrift]. Anzeige ausverkaufter Artikel. Übermittlung von Shop-Domain, Installations-ID und Versionsangaben an theme.michael-gahn.de zur Update-Versorgung.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de und GitHub.
- Die Wiki-Seite [docs/wiki/Sicherheit-Datenschutz-und-Betrieb.md](docs/wiki/Sicherheit-Datenschutz-und-Betrieb.md) nennt nur GitHub. Sie passt nicht mehr zum aktuellen Code und sollte überarbeitet werden.
