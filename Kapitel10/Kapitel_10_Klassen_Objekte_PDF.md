# Kapitel 10: Klassen und Objekte, Klassenfunktionen, PDF mit TCPDF

Skript `phpScript.pdf`, Seiten 110–122 · Beispiele: `Kapitel10/Vorlesungsmaterialien` · Aufgaben 10.1 bis 10.4

So gehst du vor: Erst die Vorbereitung, dann Teil A bis D lesen und die „Selbst ausprobieren“-Schritte machen. Danach löst du in Teil E die Aufgaben.

| Block (1,5 h) | Inhalt |
|---|---|
| 1 | Vorbereitung, Teil A bis D |
| 2 | Aufgabe 10.1, dann 10.2 |
| 3 | Aufgabe 10.3, dann 10.4 |

10.4 steht am Schluss, weil es dort nur ums Aussehen geht. Wird die Zeit knapp, ist das die Aufgabe, die du verschieben kannst.

**Warum dieses Kapitel wichtig ist:** In der `loesung.php` von Probeklausur 2 stehen genau die zwei Dinge aus diesem Kapitel, Klassenfunktionen und PDF:

```php
$betrag=Umzugsebuehren::berechneGebuehr($teamgroesse, $arbeitszeit, $entfernung, $lastenaufzug);
...
if ($pdf)
{
    $pdf=new TCPDF();
    $pdf->AddPage();
    ...
    $pdf->Output();
    exit();
}
```

Dozenten-Tipp 9: „Eigene Funktionen in Klassen in einem Unterordner“. Ab jetzt liegen deine Funktionen deshalb in `klassen/` und nicht mehr in `includes/`.

---

## Vorbereitung

Die Dateien liegen fertig im Repo. Kopieren musst du nichts, die Pfade in `startTemplate.inc.php` und zur `formular.css` stimmen schon.

1. In der VM im Terminal:
   ```bash
   cd ~/eclipse-workspace/IKSY1
   git pull
   ```
2. Bibliotheken holen und `templates_c` anlegen (beides liegt nicht auf GitHub):
   ```bash
   for ordner in Kapitel10/Vorlesungsmaterialien Kapitel10/Loesungen/Aufgabe_*; do
     mkdir -p "$ordner/smarty/templates_c"
     chmod 777 "$ordner/smarty/templates_c"
     composer install --working-dir="$ordner"
   done
   ```
3. In Eclipse `IKSY1` markieren, **F5**.
4. Test: `http://localhost/iks/Kapitel10/Vorlesungsmaterialien/produktFlyer.php` öffnen, Kurs `1.1` eingeben, abschicken. Es erscheint ein PDF mit „Seife 3 3.3“.

> **Wichtig: `composer install`, nicht `composer require tecnickcom/tcpdf`.** Das Skript (S. 113) nennt `require`. Das holt heute aber TCPDF 7, eine andere Hauptversion als im Kurs. `composer install` nimmt die Version aus der `composer.lock` (6.10.0), und damit sind alle Beispiele hier getestet.

Was schon da ist:

```
Kapitel10/
├── Vorlesungsmaterialien/     Beispiele des Profs
└── Loesungen/
    ├── Aufgabe_10_1/          Startpunkt: deine fertige 9.2
    ├── Aufgabe_10_2/          nur das Gerüst, den Rest kopierst du aus 10.1
    └── Aufgabe_10_4/          Startpunkt: produktFlyer.php des Profs, dazu bilder/logo.jpg
```

Fehler und Ungenauigkeiten im Skript und in den Original-Dateien:

| Wo | Was nicht stimmt |
|---|---|
| Skript S. 113, `helloWorldSmarty.php` | `autoload.php;"` hat ein Semikolon im Dateinamen, das Programm bricht ab. In deiner Kopie korrigiert, ebenso der Pfad (zeigte auf Kapitel 7). |
| Skript S. 115 | „Der erste Parameter ist die Höhe, der zweite die Breite“ ist vertauscht. Richtig: `Cell(Breite, Höhe, Text)`. |
| Skript S. 115, Fußnote 6 | `Output('datei.pdf')` erzeugt **keine** Datei auf dem Server. Das PDF geht trotzdem an den Browser, der Name ist nur der Vorschlag beim Speichern. |
| Skript S. 116 | Jan Slabon hat Fpdi geschrieben, nicht TCPDF. |
| Skript S. 117 | Nennt drei verschiedene Namen für die Fpdi-Klasse. Es funktioniert nur `new setasign\Fpdi\Tcpdf\Fpdi()`. |
| Skript S. 117 | „Klassen Euros oder Mensch“ kommen im Skript nicht vor. |
| `euro3.tpl` | Bindet `javascript/feldkontrolle.js` ein, die Datei fehlt. Das Formular funktioniert trotzdem. |
| `euro7.php` | Kurs 0 mit Zielwährung Euro: immer noch `DivisionByZeroError`, wie in Kapitel 9. |
| Musterlösung Skript 10.1 | Band TCPDF bis Dezember 2026 über den alten Pfad `./klassen/TCPDF/tcpdf.php` ein. In der neuen Fassung auf Sciebo ist das korrigiert. Bei dir lädt `vendor/autoload.php` TCPDF automatisch. |
| Musterlösung Skript 10.2 | Prüft keine Eingabe, und in `Bank.inc.php` steht `define` **in** der Funktion. Beim zweiten Aufruf kommt `Warning: Constant ZINSSATZ already defined`. |
| Musterlösung Skript 10.3 | Kein `exit()` nach `Output()`. Danach läuft noch `display` und schickt HTML hinter dem PDF her. Das geht nur gut, weil der Browser den Rest ignoriert. |

---

## Teil A: Klasse und Objekt (S. 110–113)

Eine **Klasse** ist der Bauplan, ein **Objekt** ist ein konkretes Ding nach diesem Bauplan. Eine Klasse fasst Daten (Eigenschaften) und Funktionen (Methoden) zusammen.

Du arbeitest seit Kapitel 7 mit einem Objekt:

```php
$smarty = new Smarty\Smarty();            // Objekt erzeugen
$smarty->assign('ausgabe', $ausgabe);     // Methode des Objekts aufrufen
```

- `new Klassenname()` erzeugt ein Objekt.
- `$objekt->methode(...)` ruft eine Methode auf.
- `Smarty\Smarty` ist der Klassenname mit **Namespace** davor. Der Namespace ist wie ein Ordner für Klassennamen: Zwei Bibliotheken dürfen beide eine Klasse `Fpdi` haben, solange der Teil davor verschieden ist.

Mit TCPDF machst du in Teil C genau dasselbe: `$pdf = new TCPDF();` und dann `$pdf->...`.

---

## Teil B: Klassenfunktionen (S. 117–120)

### B.1 Von der Funktion zur Klassenfunktion

Für eine Berechnung brauchst du kein Objekt. Du willst nur Funktionen sauber sammeln. Dafür gibt es **Klassenfunktionen** (statische Funktionen).

Vorher, Kapitel 9 (`includes/euroDollarUmrechnung.inc.php`):

```php
function euroDollarUmrechnung($zielwaehrung, $betrag, $kurs)
{
    ...
}
```

Nachher, Kapitel 10 (`klassen/Waehrungsfunktionen.inc.php`):

```php
class Waehrungsfunktionen
{
    public static function rechneUm($zielwaehrung, $betrag, $kurs)
    {
        ...
    }
}
```

Aufruf (`euro7.php`):

```php
require_once("./klassen/Waehrungsfunktionen.inc.php");
...
$umrechnungsBetrag = Waehrungsfunktionen::rechneUm($zielwaehrung, $betrag, $kurs);
```

Es ändern sich nur drei Dinge:

1. `class Name { ... }` kommt um die Funktionen herum.
2. `public static` kommt vor jedes `function`.
3. Beim Aufruf steht `Klassenname::` davor.

`public` heißt: von außen aufrufbar. `static` heißt: ohne Objekt aufrufbar.

### B.2 Konventionen (S. 120)

| Was | Regel | Beispiel |
|---|---|---|
| Klassenname | Großbuchstabe am Anfang | `Darlehen` |
| Dateiname | Klassenname + `.inc.php` | `Darlehen.inc.php` |
| Ordner | `klassen/` | `klassen/Darlehen.inc.php` |

**Der Vorteil:** Am Aufruf `Darlehen::berechneDarlehensbetrag(...)` siehst du sofort, in welcher Datei die Funktion steht. Und zwei Klassen dürfen gleich benannte Funktionen haben, `Kunde::holeAdresse` und `Lieferant::holeAdresse` stören sich nicht.

### B.3 Eine Klassenfunktion ruft eine andere derselben Klasse auf

Das steht nicht im Skript, du brauchst es aber, sobald eine Rechnung aus mehreren Schritten besteht (wie `berechneKopierkosten` in deiner 9.3). In derselben Klasse schreibst du `self::`

```php
class Copyshop
{
    public static function istRabattGewaehrt($anzahlSeiten, $anzahlExemplare)
    {
        ...
    }

    public static function berechneKopierkosten($anzahlSeiten, $anzahlExemplare, $preisProSeite)
    {
        if (self::istRabattGewaehrt($anzahlSeiten, $anzahlExemplare)) { ... }
    }
}
```

Ohne `self::` kommt `Call to undefined function istRabattGewaehrt()`.

Konstanten aus `define` benutzt du in der Klasse wie bisher direkt, ohne `self::` und ohne `$`.

### Selbst ausprobieren

1. `euro7.php` öffnen: Kurs `1.1`, Zielwährung `Dollar`, Betrag `100` ergibt 110.
2. In `Waehrungsfunktionen.inc.php` das Wort `static` löschen und neu abschicken: `Non-static method Waehrungsfunktionen::rechneUm() cannot be called statically`. Wieder einfügen.
3. In `euro7.php` das `Waehrungsfunktionen::` löschen: `Call to undefined function rechneUm()`. Wieder einfügen.

Diese zwei Meldungen siehst du in der Klausur am ehesten.

---

## Teil C: PDF mit TCPDF (S. 113–115)

### C.1 Der Grundaufbau

```php
$pdf = new TCPDF();                          // neues Dokument (A4, Millimeter)
$pdf->setPrintHeader(false);                 // schwarze Linie oben weg
$pdf->setPrintFooter(false);                 // schwarze Linie unten weg
$pdf->AddPage();                             // neue Seite

$pdf->SetFont('Helvetica', "B", 14);         // Schrift, Stil, Größe
$pdf->SetXY(10, 30);                         // 10 mm von links, 30 mm von oben
$pdf->Cell(0, 8, "Überschrift");             // eine Zeile

$pdf->SetFont('Helvetica', "", 10);
$pdf->SetXY(10, 45);
$pdf->MultiCell(0, 6, $ausgabeText, 0, 'L'); // Text mit Zeilenumbruch

$pdf->Output();                              // an den Browser schicken
exit();                                      // danach nichts mehr ausgeben
```

Ein `require_once` für TCPDF brauchst du nicht, das erledigt `vendor/autoload.php` in `startTemplate.inc.php`.

### C.2 Die wichtigsten Funktionen

| Aufruf | Bedeutung |
|---|---|
| `SetFont($schrift, $stil, $groesse)` | Stil: `""` normal, `"B"` fett, `"I"` kursiv |
| `SetXY($x, $y)` | Schreibposition in mm von oben links |
| `Cell($breite, $hoehe, $text, $rahmen, $umbruch, $ausrichtung, $fuellen)` | eine Zeile. Breite `0` = bis zum rechten Rand. Rahmen `0`/`1`. Umbruch `1` = danach in die nächste Zeile. Ausrichtung `'L'`, `'C'`, `'R'` |
| `MultiCell($breite, $hoehe, $text, $rahmen, $ausrichtung)` | Text, der umbrechen darf. `"\n"` im Text macht eine neue Zeile |
| `Image($datei, $x, $y, $breite)` | Bild. Ohne Höhe bleibt das Seitenverhältnis erhalten |
| `SetTextColor($r, $g, $b)`, `SetFillColor($r, $g, $b)` | Farben als RGB, 0 bis 255 |
| `Output()` | PDF im Browser anzeigen |
| `Output('flyer.pdf', 'D')` | PDF als Download |

**`Cell` oder `MultiCell`?** `Cell` bricht nicht um, langer Text läuft rechts aus der Seite. Für ganze Sätze nimm `MultiCell` und gib `'L'` für linksbündig an. Ohne `'L'` ist Blocksatz eingestellt. Deshalb steht „Dies ist ein schöner Text“ im Beispiel des Profs so weit auseinandergezogen.

### C.3 Umlaute und €

Deine Dateien sind in UTF-8 gespeichert, dann funktionieren `ä`, `ß` und `€` direkt. Der Dozent schreibt trotzdem immer `mb_convert_encoding($text, ENCODING)` mit `define("ENCODING", "UTF-8");`. Bei UTF-8-Text ändert das nichts. Übernimm es in deine Vorlage, so steht es in den Musterlösungen der Probeklausuren.

### C.4 Vor dem PDF darf nichts ausgegeben werden

Ein PDF ist eine Datei, kein HTML. Kommt vorher irgendein Zeichen, scheitert es:

```
TCPDF ERROR: Some data has already been output to browser, can't send PDF file
```

Die häufigsten Ursachen:

- ein `echo` oder `var_dump` zum Testen
- eine PHP-Warnung weiter oben. **Lies dann zuerst die Warnung**, sie ist der eigentliche Fehler.
- eine Leerzeile vor `<?php` oder mehrere Leerzeilen nach `?>` in einer eingebundenen Datei

Und nach `Output()` kommt immer `exit();`, sonst läuft `$smarty->display(...)` auch noch und schickt HTML hinter dem PDF her.

### Selbst ausprobieren

1. In `produktFlyer.php` das `MultiCell(0, 20, $einleitungstext)` um `, 0, 'L'` ergänzen. Der Text steht jetzt normal.
2. Direkt nach `else {` ein `echo "x";` einfügen und die Fehlermeldung ansehen. Wieder löschen.

---

## Teil D: Vererbung und PDF-Vorlagen (S. 112, 116–117)

**Kurz halten:** In den Musterlösungen der Probeklausuren 2 und 3 kommt das nicht vor. Einmal ansehen reicht.

**Vererbung:** Eine Klasse übernimmt mit `extends` alles von einer anderen und ergänzt etwas. `Fpdi` erbt von `TCPDF` und kann zusätzlich ein fertiges PDF als Hintergrund laden (`produktFlyerVorlage.php`):

```php
$pdf = new setasign\Fpdi\Tcpdf\Fpdi();
$pdf->setSourceFile('./pdfVorlagen/produktFlyer.pdf');
$pdfTemplate = $pdf->ImportPage(1);      // Seite 1 der Vorlage
$pdf->AddPage();
$pdf->useTemplate($pdfTemplate);         // als Hintergrund
```

`klassen/PdfFooter.inc.php` erbt wiederum von `Fpdi` und überschreibt nur die Fußzeile:

```php
class PdfFooter extends setasign\Fpdi\Tcpdf\Fpdi
{
    public function Footer()
    {
        $this->SetXY(-20, -12);          // negativ = von rechts und von unten
        ...
    }
}
```

`$this` ist das Objekt selbst. In `static`-Funktionen gibt es kein `$this`, weil es dort kein Objekt gibt.

Öffne `produktFlyerVorlageFooter.php` (Kurs `1.1`): Unten rechts steht „Seite 1“, ohne dass `Footer()` irgendwo aufgerufen wird. Das macht TCPDF selbst.

Abschnitt 10.7 (S. 120–122) ist JavaScript und nicht klausurrelevant, den kannst du überspringen.

---

## Teil E: Aufgaben

Alle Lösungen in `~/eclipse-workspace/IKSY1/Kapitel10/Loesungen/`. Bewertet wird wie in der Klausur, dazu jetzt: **Funktionen als Klassenfunktionen in `klassen/`, Dateiname = Klassenname.** Kommentare sind keine Pflicht.

Mach die Aufgaben in dieser Reihenfolge. **Achtung:** Im Skript haben sie andere Nummern. 10.3 hat keinen eigenen Lösungsordner, weil du dort deine `Klausur_Vorlage` umbaust.

| Aufgabe | Thema | Nummer im Skript | Ordner |
|---|---|---|---|
| **10.1** | Darlehen mit Klassenfunktionen | 10.2 | `Aufgabe_10_1/` |
| **10.2** | Darlehen zusätzlich als PDF | 10.3 | `Aufgabe_10_2/` |
| **10.3** | `Klausur_Vorlage` mit Klassen und PDF | steht nicht im Skript | `Klausur_Vorlage/` |
| **10.4** | Ein schönerer Flyer | 10.1 | `Aufgabe_10_4/` |

### Aufgabe 10.1: Darlehen mit Klassenfunktionen

Im Skript: 10.2 · Ordner `Aufgabe_10_1/`

> Erstellen Sie eine Lösung mit Klassenfunktionen zu Aufgabe 9.2.

In `Aufgabe_10_1/` liegt deine fertige 9.2 und läuft schon. Bau sie um:

1. Ordner `klassen/` anlegen.
2. Aus `includes/darlehenFunktionen.inc.php` wird `klassen/Darlehen.inc.php` mit der Klasse `Darlehen`.
3. Aus `includes/pruefFunktionen.inc.php` wird `klassen/Sicherheit.inc.php` mit der Klasse `Sicherheit`.
4. In `loesung.php` die `require_once`-Zeilen und alle Aufrufe anpassen.
5. Die beiden alten Dateien in `includes/` löschen. `startTemplate.inc.php` bleibt dort.

Die Konstanten bleiben oben in `loesung.php`, das Template bleibt unverändert.

Aufruf: `http://localhost/iks/Kapitel10/Loesungen/Aufgabe_10_1/loesung.php`

Testwerte (dieselben wie 9.2):

| Immobilienpreis | Eigenkapital | Ausgabe |
|---|---|---|
| 300000 | 90000 | Darlehen 210.000,00 €, **1.050,00 €** |
| 250000 | 100000 | Darlehen 150.000,00 €, **750,00 €** |
| 300000 | 60000 | **Ablehnung** (20,00 %) |
| 300000 | 89999.99 | **Ablehnung** |
| 200000 | 250000 | **Unzulässige Eingabe** |
| leer (mit `novalidate`) | 50000 | **Unzulässige Eingabe** |
| 0 (mit `novalidate`) | 0 | **Unzulässige Eingabe** |

### Aufgabe 10.2: PDF alternativ zur HTML-Ausgabe

Im Skript: 10.3 · Ordner `Aufgabe_10_2/`

> Ergänzen Sie die Lösung zu Aufgabe 10.2 um eine PDF Ausgabe alternativ zur HTML Ausgabe.

(Gemeint ist die 10.2 aus dem Skript, hier Aufgabe 10.1.)

Kopier zuerst deine 10.1 in das vorbereitete Gerüst:

```bash
cd ~/eclipse-workspace/IKSY1/Kapitel10/Loesungen
mkdir -p Aufgabe_10_2/smarty/templates
cp -r Aufgabe_10_1/klassen Aufgabe_10_1/loesung.php Aufgabe_10_2/
cp Aufgabe_10_1/smarty/templates/loesung.tpl Aufgabe_10_2/smarty/templates/
```

`composer.json` und `includes/startTemplate.inc.php` nicht überschreiben, sie sind schon für TCPDF und den richtigen Pfad eingestellt.

1. **Template:** eine Checkbox `name="pdf"` ins Formular.
2. **`loesung.php`:** Checkbox mit `isset` einlesen, wie die Bindung in deinem Copy-Shop.
3. **Neue Klasse `klassen/PdfAusgabe.inc.php`** mit der Klassenfunktion `gibTextAus($ueberschrift, $ausgabeText)`. Sie erzeugt das PDF aus Teil C.1. Überschrift fett in 14, Text normal in 10.
4. **Ausgabetext:** für das PDF einen String `$ausgabeText` zusammenbauen. In PHP formatierst du mit `number_format($betrag, 2, ",", ".")`. Zeilenumbruch: `"\n"` in **doppelten** Anführungszeichen.
5. Ist die Checkbox gesetzt: PDF ausgeben, dann `exit();`. Sonst HTML wie bisher.

Erst prüfen, dann PDF: Bei unzulässiger Eingabe kommt **immer** die HTML-Fehlermeldung, auch mit Häkchen.

| Eingabe | Häkchen | Ausgabe |
|---|---|---|
| 300000 / 90000 | nein | HTML-Tabelle wie in 10.1 |
| 300000 / 90000 | ja | PDF mit 300.000,00 €, 90.000,00 € und **1.050,00 €** |
| 300000 / 60000 | ja | PDF mit dem Ablehnungstext, mit Zeilenumbruch, nichts läuft aus der Seite |
| 200000 / 250000 | ja | **HTML** „Unzulässige Eingabe.“ |

### Aufgabe 10.3: Klausur-Vorlage mit Klassen und PDF (Schritt 4)

Steht nicht im Skript · Ordner `Klausur_Vorlage/`

Deine `Klausur_Vorlage` bekommt die Struktur, mit der du in die Klausur gehst. TCPDF steht dort schon in der `composer.json`, ein `composer install` im Ordner reicht.

1. `klassen/Sicherheit.inc.php` mit `istZahlImBereich`.
2. `klassen/Berechnung.inc.php` mit `berechneErgebnis($zahl)`. In der Klausur benennst du Klasse **und** Datei um, z. B. `Umzugsgebuehren`.
3. `klassen/PdfAusgabe.inc.php` aus 10.2 kopieren.
4. Checkbox „Als PDF ausgeben“ ins Template.
5. In `loesung.php` das Ergebnis als `$ausgabeText` bauen, z. B. „Das Ergebnis ist 42.“, und diesen einen Text für HTML **und** PDF benutzen. So machen es auch die Musterlösungen der Probeklausuren 2 und 3.
6. Alte Dateien `pruefFunktionen.inc.php` und `berechnungsFunktionen.inc.php` löschen.

Test: 21 ergibt 42 als HTML und als PDF. Leer und 101 (mit `novalidate`) ergeben „Unzulässige Eingabe.“, auch mit Häkchen.

Dozenten-Tipp 11: Eine Klasse, aus der du nichts benutzt, darf nicht eingebunden werden. Verlangt die Klausur **kein** PDF, lösch das `require_once` für `PdfAusgabe`.

### Aufgabe 10.4: Ein schönerer Flyer

Im Skript: 10.1 · Ordner `Aufgabe_10_4/`

> Beispiel 10.3 ist kein Vorbild perfekten Layouts. Gestalten Sie die pdf-Seite schöner. Binden Sie ein Logo und Abbildungen ein. Die notwendigen Funktionen entnehmen Sie bitte der TCPDF-Dokumentation!

In `Aufgabe_10_4/` liegt das Beispiel des Profs als `loesung.php`, dazu ein Beispiel-Logo in `bilder/logo.jpg`. Es geht nur ums Aussehen, eine Eingabeprüfung ist hier nicht nötig. Mindestens:

- die Linien oben und unten weg
- Logo oben rechts, Überschrift groß, fett und farbig
- Einleitungstext nicht mehr auseinandergezogen
- die drei Produkte als Tabelle aus `Cell`-Aufrufen mit Rahmen: Kopfzeile farbig, Spalten Produkt, Euro, Dollar, Preise rechtsbündig mit zwei Nachkommastellen
- mindestens eine weitere Abbildung (eigenes JPG in `bilder/`)

So entsteht eine Tabellenzeile:

```php
$pdf->SetX(15);
$pdf->Cell(80, 8, "Seife", 1, 0, 'L');
$pdf->Cell(40, 8, $preisEuro, 1, 0, 'R');
$pdf->Cell(40, 8, $preisDollar, 1, 1, 'R');   // vorletzte 1: danach neue Zeile
```

Für die farbige Kopfzeile vorher `SetFillColor(...)` und bei `Cell` als siebten Wert `true`.

Mit Kurs `1.1` müssen 3,30 $, 4,40 $ und 5,50 $ herauskommen. Bleibt das Bild weg, ohne dass eine Fehlermeldung kommt, stimmt der Pfad nicht: TCPDF meldet ein fehlendes Bild nicht.

---

Wenn du fertig bist (gern nach jeder Aufgabe), lade deinen Stand hoch und schreib mir „fertig“ im Thread:

```bash
cd ~/eclipse-workspace/IKSY1
git add Kapitel10 Klausur_Vorlage
git commit -m "Kapitel 10 bearbeitet"
git push
```

Beim `git push` fragt GitHub nach Benutzername und Personal Access Token (siehe VM-Anleitung, Schritt 9).

Ich lese deine Lösung dann auf GitHub, korrigiere sie und erkläre Fehler. Erst danach gibt es eine Musterlösung.

---

## Spickzettel Kapitel 10 (für die Klausur-Mappe)

### Klasse mit Klassenfunktionen

```php
// klassen/Sicherheit.inc.php
<?php
    class Sicherheit
    {
        public static function istZahlImBereich($wert, $minimum, $maximum)
        {
            return is_numeric($wert) && $wert >= $minimum && $wert <= $maximum;
        }
    }
?>
```

```php
// loesung.php
require_once("./klassen/Sicherheit.inc.php");
...
$eingabeKorrekt = Sicherheit::istZahlImBereich($eingabe, MIN_GRENZE, MAX_GRENZE);
```

### Welches Zeichen wann?

| Schreibweise | Wann |
|---|---|
| `$pdf->Cell(...)` | Methode eines Objekts, vorher `new` |
| `Darlehen::berechne...(...)` | Klassenfunktion (`static`), ohne Objekt |
| `self::berechne...(...)` | Klassenfunktion derselben Klasse, von innen |

### PDF oder HTML

```php
$pdfGewuenscht = isset($_POST["pdf"]);
...
if($pdfGewuenscht) {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('Helvetica', "B", 14);
    $pdf->SetXY(10, 30);
    $pdf->Cell(0, 8, mb_convert_encoding($ueberschrift, ENCODING));
    $pdf->SetFont('Helvetica', "", 10);
    $pdf->SetXY(10, 45);
    $pdf->MultiCell(0, 6, mb_convert_encoding($ausgabeText, ENCODING), 0, 'L');
    $pdf->Output();
    exit();
}
$smarty->assign("ausgabeText", $ausgabeText);
```

### Fehlermeldungen

| Meldung / Symptom | Ursache |
|---|---|
| `Class "Darlehen" not found` | `require_once` fehlt oder Klassenname falsch geschrieben |
| `Class "TCPDF" not found` | `composer install` im Ordner vergessen, oder TCPDF fehlt in der `composer.json` |
| `Non-static method … cannot be called statically` | `static` vergessen |
| `Call to undefined function berechne…()` | `Klassenname::` vergessen, innerhalb der Klasse `self::` |
| `Undefined constant "Darlehen"` | `Darlehen->` statt `Darlehen::` geschrieben |
| `Call to private method …` | `private` statt `public` |
| `Using $this when not in object context` | `$this` in einer `static`-Funktion |
| `Cannot redeclare class …` | zwei Dateien mit derselben Klasse, oder `require` statt `require_once` |
| `Constant … already defined` | `define` in einer Funktion, die mehrmals läuft |
| `TCPDF ERROR: Some data has already been output` | Ausgabe oder Warnung vor dem PDF (Teil C.4) |
| Text im PDF weit auseinandergezogen | `'L'` bei `MultiCell` fehlt |
| Text läuft rechts aus der Seite | `Cell` statt `MultiCell` |
| `\n` steht wörtlich im PDF | einfache statt doppelte Anführungszeichen |
| Bild fehlt, keine Meldung | Pfad falsch |
