# IKS 1: das Wichtigste auf einen Blick

Gemeinsames Gedächtnis für alle Kapitel. **Für mich** zum Nachschlagen, wenn ich nach Wochen etwas vergessen habe. **Für Claude** als Pflichtlektüre am Anfang jedes Threads.

Inhalt: [Regeln für Claude](#1-regeln-für-claude) · [Klausur](#2-klausur) · [USB-Stick](#3-usb-stick-vor-der-klausur) · [Code-Regeln](#4-code-regeln-kosten-in-der-klausur-punkte) · [Nach dem Pull](#5-nach-jedem-git-pull) · [Umgebung](#6-umgebung) · [Aufbau](#7-aufbau-des-repos) · [Nachschlagen](#8-schnell-nachschlagen) · [Fehlermeldungen](#9-häufigste-fehlermeldungen) · [Musterlösungen](#10-fehler-in-skript-und-musterlösungen) · [Stand](#11-stand)

---

## 1. Regeln für Claude

### Diese Datei pflegen

- **Zuerst lesen**, und zwar den neuesten Stand von `master`.
- **Ergänzen, wenn etwas Neues dauerhaft wichtig ist:** Klausurinfos, Stolperfallen, Änderungen an Umgebung oder Vorlage, Wünsche zur Arbeitsweise, abgeschlossene Kapitel.
- In den passenden Abschnitt schreiben und Veraltetes **ersetzen**, nichts doppelt. Kurz halten: Ausführliche Erklärungen gehören in die Kapitel-Datei.
- Die Änderung am besten in denselben Pull Request packen wie die Kapitel-Dateien. Gemergt wird vom Nutzer.
- **Gemergt wird mit „Rebase and merge“:** alle Commits einzeln im Verlauf, kein Merge-Commit. Deshalb braucht jeder Commit eine aussagekräftige Message, und im Branch darf kein Merge-Commit stehen (`git rebase origin/master` statt `git merge`).
- **Das Repo ist öffentlich.** Nichts Privates hinein: keine E-Mail-Adressen, Passwörter, Tokens, Termine oder Arbeitszeiten.

### So arbeiten wir

- Sprache: Deutsch, einfach und direkt. Java ist bekannt, Vergleiche damit helfen. SQL ist aus dem Modul Datenbanken bekannt (**PostgreSQL**, mit `join`), also nur Unterschiede zu MySQL erklären.
- **Ein Thread pro Kapitel.** Jedes Kapitel bekommt eine Datei `KapitelX/Kapitel_XX_*.md` im Stil der bisherigen: Vorbereitung, Fehler in den Unterlagen, Teile zum Lernen, Aufgaben mit Testwerten, Spickzettel, Fehlermeldungen.
- **Aufgaben durchnummerieren** (10.1, 10.2, 10.3 …) in der Reihenfolge, in der sie gemacht werden. Der Ordner trägt dieselbe Nummer (`Aufgabe_10_1`). Weicht die Nummer im Skript ab, steht sie direkt darunter.
- Vorlesungsbeispiele, Startordner und Kapitel-Datei auf GitHub bringen, damit in der VM nur noch `git pull` nötig ist.
- **Nur Programmieraufgaben.** Keine Theoriefragen, kein JavaScript, keine Pflicht zu Kommentaren im Code.
- Klausuraufgaben **wörtlich wie in der Klausur** und ohne Zusatzhilfen. Alle nötigen Daten (Auswahlwerte, Screenshots, Testwerte) direkt in die Datei, nicht nur ein Verweis.
- Im Spickzettel steht nur, was im Kapitel wirklich vorkam. Kurz, aber mit allem, was man zum Thema braucht, damit man nicht in mehreren Dateien suchen muss.
- **Musterlösung erst nach dem eigenen Versuch.** Bei „fertig“: Dateien lesen, mit den Testwerten laufen lassen (auch leer, 0, negativ, zu groß), dann korrigieren. Fehler, die Punkte kosten, zuerst, reine Optik zuletzt.
- **Im Code nur, was in Skript oder Vorlesung vorkam** (`nl2br` und `htmlentities` stehen erst in Kapitel 13). Ausnahme: `join` darf benutzt werden. Anderes höchstens als Tipp nennen und dazusagen, dass es nicht aus der Vorlesung ist.
- Behauptungen über PHP, Smarty und TCPDF vorher testen.
- Auf dem Rechner des Nutzers nur im Kursordner und im Projekt `IKSY1` etwas ändern.

---

## 2. Klausur

Angaben des Dozenten aus Moodle. Sie gehen allem anderen vor.

- **120 Minuten am Rechner**, ca. 30 Minuten vorher da sein. Termin: Februar 2027, genaues Datum bei der Hochschule prüfen.
- Unterlagen auf dem **USB-Stick** mitbringen und **vor** dem Start auf den Rechner kopieren.
- Ab dem Start: **kein Internet**, kein Stick, kein Handy, kein Tablet.
- Erlaubt: alles auf Papier (Skript, Übungen, Spickzettel) und ein Taschenrechner, der nicht kommunizieren kann.
- Aufbau wie die Probeklausuren 1 bis 7: **eine kleine Web-App** mit Formular, Prüfung, eigenen Klassen, Datenbank, Smarty und PDF, oft mit Diagramm.
- **JavaScript kommt nicht dran** (Kapitel 15 entfällt).
- **In allen sieben Probeklausuren steht:** „Sichern Sie die Ausgabe gegen XSS und CSRF ab!“ Also gehören `htmlentities` und das CSRF-Token in jede Lösung (Kapitel 13).

**Worauf der Dozent achtet:**

1. Eigene Vorlage vorbereiten und in der Klausur nur anpassen.
2. Schreibrechte für `templates_c`.
3. Richtiges Root-Verzeichnis (`$ROOT_DIR`).
4. Datenbankergebnisse passend auslesen, siehe `db_beispiele.php` aus der Vorlesung.
5. Konstanten für feste Werte.
6. Sprechende Namen.
7. **Prüfung doppelt:** im Formular (HTML5) **und** in PHP.
8. Sicherheit nach Datentyp (Zahl oder String). Ausgaben aus der Datenbank **immer** mit `htmlentities`.
9. Eigene Funktionen in Klassen in einem Unterordner.
10. Eine mitgebrachte Funktionssammlung ist erlaubt, aber in Klassen verpackt.
11. **Benutzte Klassen müssen eingebunden sein, unbenutzte dürfen nicht eingebunden sein.**
12. `DbFunctions` und `Sicherheit` aus der Vorlesung verwenden.

> **Schnelltest zu Punkt 11 am Ende der Klausur:** Zu jeder `require_once`-Zeile einer Klasse mit Strg+F nach `Klassenname::` suchen. Kein Treffer und auch kein `new Klassenname`? Zeile löschen.

**Erfahrungen aus früheren Klausuren** (mündlich weitergegeben, nicht vom Dozenten bestätigt, bei Widerspruch gilt Moodle):

- **Aufgabe zuerst ganz lesen und die Selects zählen.** Sonst kam eines vor, einmal waren es zwei. Wer das spät merkt, muss alle Klassen ändern. Unklar ist, ob Auswahllisten oder SQL-Abfragen gemeint waren, also beides üben.
- **Datum:** wurde vermutlich schon verlangt. Auf die Schreibweise achten (Datenbank `2027-02-01`, Ausgabe `01.02.2027`).
- **Am wichtigsten ist die Datenbankklasse.** Stimmen die Daten, ist ein Fehler in der Berechnung weniger schlimm.
- Die erste SQL-Abfrage ist meist leicht, die zweite schwerer. Darauf achten, ob eine Funktion alle Zeilen oder nur einen Wert liefert.
- Diagramme werden inzwischen verlangt, `foreach` kommt fast immer vor.
- Zusatzaufgabe für Bonuspunkte, wie in Probeklausur 6 und 7.
- Die Nachschreibklausur soll der Hauptklausur ähneln. Probeklausur 7 gilt als die schwerste, vor allem die Berechnung.
- **`localhost` oder `pav050`?** Offen. Die Probeklausuren 1 bis 5 und 7 nennen den eigenen Rechner, nur 6 nennt `pav050`. In `DbFunctions` beide Zeilen stehen lassen und die passende aktivieren.

---

## 3. USB-Stick vor der Klausur

- [ ] **`Klausur_Vorlage` mit fertigem `vendor/`-Ordner.** `vendor/` liegt **nicht auf GitHub**, und ohne Internet geht in der Klausur kein `composer install`. Also in der VM `composer install` ausführen und den Ordner **aus der VM** auf den Stick kopieren, nicht von GitHub herunterladen.
- [ ] Nachsehen, dass in `vendor/` diese drei liegen: `smarty`, `tecnickcom` (TCPDF), `goat1000` (SVGGraph).
- [ ] `DbFunctions`, `Sicherheit`, `db_beispiele.php`, eigene Klassen.
- [ ] **Das ganze Projekt** `IKSY1` mit `Spickzettel/`, Kapitel-Dateien und Lösungen, dazu das Skript. Spickzettel zusätzlich **ausdrucken**.
- [ ] Alles einmal auf dem Mint-Rechner (PHP 8.3) testen, nicht nur in der VM (PHP 8.5).

**In der Klausur, nach dem Kopieren der Vorlage:**

1. In `includes/startTemplate.inc.php` den Pfad `$ROOT_DIR` auf den neuen Ordner ändern.
2. Schreibrechte setzen (gehen beim Kopieren über den Stick oft verloren):
   ```bash
   mkdir -p smarty/templates_c
   chmod 777 smarty/templates_c
   ```
3. `loesung.php` im Browser öffnen, **bevor** die Klausur losgeht.
4. Die `.sql`-Datei der Aufgabe in phpMyAdmin importieren und in `klassen/DbFunctions.inc.php` die Zeile `use wiInf_...` auf diese Datenbank ändern.

**Muss ich TCPDF selbst einbinden?** Nein. `startTemplate.inc.php` lädt `vendor/autoload.php`, und das lädt TCPDF automatisch. Es reicht `new TCPDF()`. Eigene Klassen aus `klassen/` dagegen immer mit `require_once`.

---

## 4. Code-Regeln (kosten in der Klausur Punkte)

**Konstanten und Namen**
- Alle `define` stehen **ganz oben** in `loesung.php`. Jeder feste Wert aus der Aufgabe wird eine Konstante, auch die „3“ in „ab 3 Tagen“.
- Der Name nennt nicht den Wert: `RABATT_PROZENT`, nicht `RABATT_10`.
- Methodennamen dürfen englisch sein (`getProjektByNr`), Fachbegriffe aus der Aufgabe bleiben deutsch. Der Dozent mischt selbst.

**Prüfen und Rechnen**
- **Erst prüfen, dann rechnen.** Die Rechnung steht im `else` nach der Prüfung, sonst stürzt die Seite bei leerem Feld oder 0 ab.
- Unter- **und** Obergrenze prüfen, mit denselben Konstanten wie im Formular. „Größer 0“ heißt bei ganzen Zahlen `min="1"`, nicht `min="0"`.
- Checkbox mit `isset($_POST["name"])`, Auswahlliste mit `switch` und `default` für Manipulation. Kommen die Einträge aus einem Array: `isset($array[$auswahl])`.
- PHP-Prüfung testen: kurz `novalidate` ins `<form>` schreiben.

**Funktionen und Klassen**
- **Rechnungen gehören in eine eigene Klasse** (`Berechnung` in der Vorlage), nicht in `loesung.php`. Das verlangen die Probeklausuren 1 bis 5 und 7 ausdrücklich.
- Werte kommen als Parameter hinein und gehen mit `return` hinaus. Kein `echo`, `define`, `$_POST`, `$smarty` oder `global` darin.
- Klassenfunktionen sind `public static`. Aufruf von außen `Klasse::funktion()`, in derselben Klasse `self::funktion()`. Ohne `self::` geht es nicht, anders als in Java.

**Smarty**
- Kein `echo` in der PHP-Datei, `display` genau einmal am Ende.
- Attribute in Anführungszeichen: `min="{$minGrenze}"`. Die Seite beginnt mit `<!DOCTYPE html>` und `<html lang="de">`.
- Beträge: `{$betrag|number_format:2:",":"."} €`. Prozentsätze ohne, sonst steht da „19,00 %“.

**Datenbank**
- Kein SQL in `loesung.php`. Abfragen stehen in einer eigenen Klasse pro Tabelle, die `DbFunctions` benutzt.
- Zahl prüfen, Text mit `DbFunctions::escape` **und** Apostrophen im SQL, Ausgabe mit `htmlentities` (im PDF ohne).
- Nichts gefunden heißt `null`: mit `is_null` prüfen, bevor du das Ergebnis benutzt.

**CSRF**
- `session_start()` ganz oben, Token im GET-Zweig erzeugen, verstecktes Feld ins `<form>`, im POST-Zweig **als Erstes** vergleichen.
- An Smarty `$_SESSION["csrfToken"]` übergeben, und zwar **nach** dem `if(!isset(...))`, nicht darin.

**PDF**
- Den Ergebnistext einmal in `$ausgabeText` bauen und für HTML und PDF benutzen. Bei mehreren Zeilen oder einer Tabelle: im Template einzelne Werte ausgeben, `$ausgabeText` mit `"\n"` nur fürs PDF.
- Vor dem PDF darf **nichts** ausgegeben werden, auch keine Warnung. Nach `$pdf->Output()` immer `exit()`.
- Ungültige Eingabe: Fehlermeldung immer als HTML, nie als PDF.

---

## 5. Nach jedem `git pull`

`vendor/` und `templates_c/` sind absichtlich nicht auf GitHub. In jedem **neuen** Ordner mit einer `composer.json` einmal:

```bash
mkdir -p smarty/templates_c
chmod 777 smarty/templates_c
composer install
```

Danach in Eclipse `F5` auf dem Projekt.

- Immer **`composer install`**. Nicht `composer require tecnickcom/tcpdf`, das holt die neue Version 7, die nicht zum Kurs passt.
- Kopierst du eine Aufgabe in einen neuen Ordner: `$ROOT_DIR` anpassen.
- Vor dem Commit mit `git status` prüfen, dass kein `vendor/` dabei ist.
- Rechner wechseln: vorher `git push`, am anderen `git pull`. Datenbanken gehen nicht über Git, dort die `.sql` neu importieren.

---

## 6. Umgebung

| | Mac (Ubuntu-VM) | Linux-Mint-Rechner |
|---|---|---|
| System | Ubuntu 26.04 **ARM** in VMware, Cinnamon | Linux Mint 22.3 |
| PHP | 8.5 | **8.3, wie im Kurs** |
| Downloads | nur `arm64` / `aarch64` | `x86_64` / `amd64` |

- **Adressen:** Projekt `http://localhost/iks/` (auch `/IKSY1/`), Datenbank `http://localhost/phpmyadmin`. Der Ordner ist `~/eclipse-workspace/IKSY1`.
- **Datenbank:** Benutzer `wiInf`, das Passwort steht im Skript. Datenbanken heißen `wiInf_...`, andere Namen darf der Benutzer nicht anlegen. Die `.sql`-Dateien zu Kapitel 12 liegen in `Kapitel12/sql/`.
- Keine Funktionen benutzen, die es erst ab PHP 8.4 gibt.
- **Eclipse 2026-09 nicht auf 2026-12 aktualisieren:** Dort lassen sich keine PHP-Projekte anlegen ([bekannter Fehler](https://github.com/eclipse-pdt/pdt/issues/352)).
- Rote x in `vendor` und die Warnung zu `minlength` in Eclipse sind harmlos.
- **Debugger:** Haltepunkt setzen, einmal eine **`.php`**-Seite mit `?XDEBUG_SESSION_START=ECLIPSE` aufrufen (nicht die `.html`), dann das Formular abschicken. `F6` nächste Zeile, `F5` hinein, `F8` weiter. Aus mit `?XDEBUG_SESSION_STOP`.
- **Alle Seiten hängen?** In Eclipse läuft noch eine Debug-Sitzung: rotes Quadrat drücken.
- **Alte Seite im Browser?** `Strg+Umschalt+R`, und zwar auf der Formularseite.
- **Fehlerprotokoll:** `sudo tail -n 30 /var/log/apache2/error.log`

---

## 7. Aufbau des Repos

```
KapitelX/
├── Kapitel_XX_*.md            Erklärung, Aufgaben, Spickzettel
├── Vorlesungsmaterialien/     Beispiele vom Dozenten
└── Loesungen/Aufgabe_X_Y/     meine Lösungen, Nummer wie in der Kapitel-Datei
Spickzettel/                   Bausteine zum Kopieren, kommen auf den Stick
Klausur_Vorlage/               wächst mit jedem Kapitel, kommt auf den Stick
```

So sieht eine Lösung ab Kapitel 10 aus:

```
loesung.php                         Ablauf: Konstanten, prüfen, rechnen, ausgeben
klassen/*.inc.php                   eigene Klassen
includes/startTemplate.inc.php      $ROOT_DIR und Smarty
smarty/templates/loesung.tpl        HTML
smarty/templates_c/                 muss beschreibbar sein
composer.json, composer.lock
vendor/                             von composer install, nicht auf GitHub
```

---

## 8. Schnell nachschlagen

**Ablauf von `loesung.php`:** Dieselbe Datei wird zweimal aufgerufen. Beim ersten Mal (GET) zeigt sie das Formular, nach dem Abschicken (POST) prüft und rechnet sie. `$_SERVER['PHP_SELF']` ist die Adresse der Seite selbst. Sie steht im `action` und sagt dem Template gleichzeitig „Formular anzeigen“. Im POST-Zweig wird sie deshalb nicht übergeben.

```php
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    // PHP_SELF und Grenzen ans Template übergeben
} else {
    // Eingaben holen, prüfen
    if (!$eingabeKorrekt) {
        $smarty->assign("fehler", true);
    } else {
        // rechnen, dann PDF mit exit() oder assign
    }
}
$smarty->display("loesung.tpl");
```

| Thema | Merken |
|---|---|
| `$_POST` | Schlüssel ist das `name`-Attribut, nicht die `id` |
| `new Smarty\Smarty()` | `Smarty\` ist der Namespace, wie ein Package in Java |
| `::` und `->` | `::` für Klassenfunktionen, `->` für Objekte |
| `Cell(b, h, text, rahmen, zeile, ausrichtung, füllen)` | eine Zeile ohne Umbruch, Breite 0 = bis zum rechten Rand |
| `MultiCell(b, h, text, rahmen, 'L')` | längerer Text mit Umbruch. Ohne `'L'` wird er auseinandergezogen |
| Füllen mit `true` | nimmt die Farbe aus `SetFillColor`, ohne diese Zeile schwarz |
| `Image(pfad, x, y, breite)` | fehlt die Datei, bleibt die Stelle leer, ohne Meldung. Immer erst nach `AddPage()` |
| Seite in TCPDF | A4 = 210 mm breit, 297 mm hoch. Rechtsbündig: x = 210 − Rand − Breite |

| Wo steht was? | Kapitel |
|---|---|
| **Formular-Grundgerüst und alle Felder mit PHP dazu** (Checkbox, Auswahlliste mit `foreach`, Radio …) | `Spickzettel/Formular_Bausteine.md` |
| **Farben** (Name, RGB für TCPDF, Hexcode) | `Spickzettel/Farben.md` |
| Formulare, Tabellen, CSS | 3 |
| `require_once` | 5 |
| Konstanten, Operatoren | 6 |
| Beträge formatieren im Template: `{$betrag\|number_format:2:",":"."} €` | 7 (Spickzettel) |
| Beträge formatieren in PHP, z. B. fürs PDF: `number_format($betrag, 2, ",", ".")` | 6 (Spickzettel) |
| Smarty, Composer | 7 |
| GET/POST-Gerüst, `if`, `switch`, Prüfung | 8 |
| Funktionen | 9 |
| Klassen, PDF | 10 |
| Arrays, `foreach`, `asort`, Auswahlliste aus Array, Session | 11 |
| Datenbank: welche `DbFunctions`-Funktion, SQL, `escape`, SQL-Fehlermeldungen | 12 |
| XSS, CSRF-Token, `nl2br`, `header("Location: …")` | 13 |

---

## 9. Häufigste Fehlermeldungen

Mehr davon steht am Ende jeder Kapitel-Datei.

| Meldung | Ursache |
|---|---|
| `Failed opening required '…/vendor/autoload.php'` | `composer install` fehlt oder `$ROOT_DIR` ist falsch |
| `unable to write file … templates_c` | Ordner fehlt oder `chmod 777` fehlt |
| `Undefined array key "…"` | `name` im Formular fehlt, Checkbox nicht angehakt oder Seite direkt aufgerufen |
| `Unsupported operand types: string …` | mit leerem Feld gerechnet, also vor der Prüfung |
| `DivisionByZeroError` | durch 0 geteilt, vorher prüfen |
| `Class "…" not found` | `require_once` fehlt. Bei `TCPDF`: `composer install` fehlt |
| `Class "Smarty" not found` | `new Smarty\Smarty()` schreiben |
| `Call to undefined function` | `Klasse::` oder `self::` vergessen |
| `Constant … already defined` | `define` steht in einer Funktion |
| `TCPDF ERROR: Some data has already been output` | Ausgabe oder Warnung vor dem PDF |
| `Session cannot be started after headers have already been sent` | Ausgabe vor `session_start()` |
| `Trying to access array offset on null` | Datenbank hat nichts gefunden, vorher `is_null` prüfen |
| `CSRF Token ungültig!` bei jedem Abschicken | `session_start()`, `assign` oder das versteckte Feld fehlt, ohne Warnung |
| `mysqli_sql_exception: …` | SQL-Fehler, Liste am Ende von Kapitel 12 |
| `Array to string conversion` | Array mit `echo` ausgegeben, bei `[ ][ ]` im String `{ }` vergessen |
| `Syntax error in template` | Klammer, `$` oder `{/if}` fehlt, oft kurz vor der gemeldeten Stelle |
| Wert fehlt, keine Meldung | Name in `assign` und im Template verschieden |
| `403 Forbidden` oder Ordner fehlt in der Liste | Leserechte fehlen: `chmod -R u+rwX,go+rX KapitelX`, danach `templates_c` wieder auf 777 |
| `404 Not Found` | Pfad oder Groß-/Kleinschreibung falsch |

---

## 10. Fehler in Skript und Musterlösungen

Nicht blind abschreiben:

- **Kap. 5:** ASP- und JavaScript-Schreibweise für PHP gibt es seit PHP 7 nicht mehr, nur `<?php`.
- **Kap. 6:** `plusOperator.php` stürzt in PHP 8 ab, Strings verbindet man mit `.`.
- **Kap. 7:** Im Skript steht ein Semikolon im Pfad (`autoload.php;"`).
- **8.4:** Musterlösung rechnet falsch, sie mischt Prozent und Faktor.
- **9.2:** Musterlösung ohne Prüfung in PHP.
- **Skript 10.1** (bei uns 10.4): alter TCPDF-Pfad, in der neuen Fassung auf Sciebo korrigiert.
- **Skript 10.2** (bei uns 10.1): `define` in einer Funktion, keine Prüfung.
- **Skript 10.3** (bei uns 10.2): `exit()` nach dem PDF fehlt.
- **Skript 11.1:** Semikolon hinter `$stadtArray=array(...)` fehlt. Skript S. 128: `echo "</pre>` ohne Abschluss.
- **Musterlösung 11.1/11.2:** prüft die Auswahl nicht. **11.3:** Zugangsdaten ohne Konstanten.
- **Musterlösung 12.1:** Warnungen bei unbekannter Projektnummer, `htmlentities` fehlt.
- **`IKSYVorlesung` und `wiInf_Projekt`:** Keine `.sql` in den Kursdateien. In `Kapitel12/sql/` liegen die Tabellen vom Hochschulserver, dazu zwei Testprojekte und nachgebaute Benutzer.
- **Skript 13.11** (S. 164): Token fehlt beim zweiten Öffnen, weil `$csrfToken` nur im `if` gesetzt wird. **Gästebuch:** stürzt ab, wenn es leer ist, und zeigt pro Name nur einen Eintrag.
- **Musterlösung 13.1:** Warnungen bei unbekanntem Projekt, `DEFINE` in der Funktion.
- **Probeklausur 1:** `loesung.php` bindet `fpdf.php` ein, benutzt aber `TCPDF`. Zeile löschen (Regel 11 in Abschnitt 2).
- **`DbFunctions`** in Probeklausur 1 und `Uebung/Loesungen` verbindet sich mit dem Hochschulserver `pav050`. Auf dem eigenen Rechner die `localhost`-Zeile aktivieren.
- **Probeklausur 6:** als einzige ohne `.sql`. Die Datenbank `wiInf_Klemmbausteine` liegt nur auf `pav050`, erreichbar im Hochschulnetz oder per VPN. Der Export liegt auf Google Drive, einfach lokal importieren.
- **Probeklausur 2:** Eine Klasse heißt durch einen Tippfehler `Umzugsebuehren`.

---

## 11. Stand

| Kapitel | Stand |
|---|---|
| 1 bis 12 | fertig |
| 13 XSS, CSRF | 13.1 und 13.2 fertig, 13.3 offen |
| 14 Diagramme, QR-Codes | offen |
| 15 JavaScript | entfällt |

**Danach:** Probeklausur 1 (Copy-Shop mit Datenbank, PDF, XSS und CSRF, seit 22.12.2026 auf Sciebo), dann Probeklausur 2. Der Dozent empfiehlt, die Lösungen zu 12.1 und 13.1 als Vorlage für alle weiteren Aufgaben zu nehmen. Die Probeklausuren 3 bis 7 bleiben als Generalprobe unter Zeitdruck bis kurz vor der Klausur liegen.

**Ganz am Ende, nach allen Kapiteln:** Das Nachschlagen schneller machen. Die Spickzettel sind über viele Kapitel-Dateien verteilt, das dauert in der Klausur zu lange (Wunsch des Nutzers). Bis dahin nichts umbauen.

**Kursdateien:** zuletzt am 24.12.2026 mit Moodle und Sciebo abgeglichen. Google Drive ist auf diesem Stand. Claude kann in Drive nur Dateien ersetzen, die Claude selbst hochgeladen hat. Ältere löscht der Nutzer vorher selbst.

**Alle Datenbanken von `pav050`** (Export vom 25.12.2026) liegen auf Google Drive im Kursordner unter `Datenbanken_vom_Hochschulserver_pav050`, auch die für Aufgabe 14.4 (`wiInf_PersonenDB`). Nur geprüfte Teile auf GitHub bringen, manche Tabellen enthalten Namen.

**`Klausur_Vorlage` kann schon:** GET/POST-Gerüst, Prüfung, Fehler- und Ergebnisanzeige, Klassen (`Sicherheit`, `Berechnung`, `PdfAusgabe`), PDF per Checkbox, Datenbank mit Auswahlliste (`DbFunctions`, `Projekt`). **Kommt noch:** CSRF und XSS (13), Diagramm (14).
