# ianseo-ger-rulesets

German Rulesets (DSB, DBSV) for ianseo

Module für das Regelwerk des DSB (Deutscher Schützenbund) und DBSV (Deutscher Bogensportverband) für ianseo

## Projektstatus

**Die Module befinden sich derzeit in Arbeit.**

Nach einer längeren Pause wurde das Projekt im Dezember 2025 erneut gestartet.

## Erweiterung "DSB Regelwerk"

### Autor(en)

- Andreas Schwotzer <andreas-schwotzer-bogensport@t-online.de>
  
### Inhalt

In der Auswahl der Regelwerke werden zusätzlich "DSB-Regelwerk" und "DBSV-Regelwerk" zur Verfügung gestellt.

Als Unter-Regelwerk sind (derzeit) umgesetzt:

- "Halle 18m - zwei Runden"

### Technische Umsetzung

Im Verzeichnis "Modules/Sets/" werden zzsätzlich die Verzeichnisse "GER-DSB" und "GER-DBSV" angelegt.

In anderen Ländern wurden zusätzlich die Dateien "lib.php" und "Setup_Target.php" genutzt um die Routinen zu effektivieren.

In dieser Umsetzung wurde Wert darauf gelegt, den Programmcode möglichst übersichtlich zu gestalten. Die dabei entstehende Redundanzen werden in Kauf genommen.

#### Datei `"sets.php"`

Diese Datei beinhaltet die Aufbereitung der Auswahl für "Regelwerk" und "Unter-Regelwerk".

#### Datei `"Setup_x_GER-xxx.php"`

Diese Dateien beinhalten die Routinen zur Erzeugung der Regelwerke in der Datenbank.

### Inbetriebnahme

#### In Docker-Container kopieren

<https://www.geeksforgeeks.org/devops/copying-files-to-and-from-docker-containers/#docker-copy-folder-from-host-to-container>

```shell
docker cp Sets/GER-DSB ianseo:/opt/ianseo/Modules/Sets/
docker cp Sets/GER-DBSV ianseo:/opt/ianseo/Modules/Sets/
```
