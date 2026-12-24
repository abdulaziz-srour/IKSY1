# Kapitel 11: Arrays, assoziative Arrays, Schleifen und Session

Skript `phpScript.pdf`, Seiten 123–137 · Beispiele: `Kapitel11/Vorlesungsmaterialien` · Aufgaben 11.1 bis 11.3

So gehst du vor: Erst die Vorbereitung, dann Teil A bis E lesen und die „Selbst ausprobieren“-Schritte machen. Danach löst du in Teil F die Aufgaben.

| Block (1,5 h) | Inhalt |
|---|---|
| 1 | Vorbereitung, Teil A bis D, Aufgabe 11.1 |
| 2 | Aufgabe 11.2, Teil E, Aufgabe 11.3 |

**Warum dieses Kapitel wichtig ist:** Kapitel 12 (Datenbank) ist für die Klausur das wichtigste. Was dort aus der Datenbank kommt, ist ein **Array aus Zeilen**, und jede Zeile ist ein **assoziatives Array** (Spaltenname → Wert). Ausgegeben wird es mit `foreach`, im Template mit `{foreach}`. Genau das übst du hier, nur noch ohne Datenbank. Auswahllisten, deren Einträge aus einem Array kommen (11.1), kommen in den Probeklausuren mit Datenbank wieder.

Abschnitte, die du überspringen kannst: 11.1 und 11.2 (JavaScript-Beispiel mit den Volatilitäten) und die JavaScript-Teile in 11.5 und 11.6.1. JavaScript kommt in der Klausur nicht dran.

---

## Vorbereitung

Die Dateien liegen fertig im Repo, die Pfade in `startTemplate.inc.php` stimmen schon.

1. In der VM im Terminal:
   ```bash
   cd ~/eclipse-workspace/IKSY1
   git pull
   ```
2. Bibliotheken holen und `templates_c` anlegen (beides liegt nicht auf GitHub):
   ```bash
   for ordner in Kapitel11/Vorlesungsmaterialien Kapitel11/Loesungen/Aufgabe_*; do
     mkdir -p "$ordner/smarty/templates_c"
     chmod 777 "$ordner/smarty/templates_c"
     composer install --working-dir="$ordner"
   done
   ```
3. In Eclipse `IKSY1` markieren, **F5**.
4. Test: `http://localhost/iks/Kapitel11/Vorlesungsmaterialien/array5Template.php` öffnen. Es erscheint „Am Montag gibt es Graupensuppe.“ und so weiter bis Freitag.

Was schon da ist:

```
Kapitel11/
├── Vorlesungsmaterialien/     Beispiele des Profs (ohne die drei JavaScript-Dateien)
└── Loesungen/
    ├── Aufgabe_11_1/          loesung.php mit den beiden Arrays aus der Aufgabe, Template mit Überschrift
    ├── Aufgabe_11_2/          nur das Gerüst, den Rest kopierst du aus 11.1
    └── Aufgabe_11_3/          login.php, bereich.php, logout.php mit je einem leeren Template
```

Fehler und Ungenauigkeiten im Skript und in den Original-Dateien:

| Wo | Was nicht stimmt |
|---|---|
| Skript S. 123 | Die Koordinaten sind vertauscht. Im Bild ist a = (2,1) und b = (1,3), also a(1)=2, a(2)=1, b(1)=1, b(2)=3. |
| Skript S. 124/125 | Formel, Text und Code zur Varianz passen nicht zusammen (einmal durch n, einmal durch n−1, dazu ein doppeltes `varianz+=varianz+=`). Ist JavaScript, also egal. |
| Skript S. 128 | `echo "</pre>` ohne schließendes `";`. Abgeschrieben gibt das einen Parse error. Richtig: `echo "</pre>";` |
| Skript S. 132 | Der Text spricht von `$arrayVector`, im Code darüber heißt die Variable `$arrayZeile`. Gemeint ist dasselbe. |
| Skript S. 135 | „Beispiel 11.15 beginnt …“ meint das Template, also Beispiel 11.16. |
| Skript S. 135, Aufgabe 11.1 | Hinter `$stadtArray=array(...)` fehlt das Semikolon. In deiner `loesung.php` ist es schon ergänzt. |
| `session.php` & Co. | Der Kommentar nennt den Ordner `./php/`, die Dateien liegen aber direkt im Ordner. Stört nicht. |
| Musterlösung 11.1 und 11.2 | Prüft den gewählten Wert nicht. Ein manipulierter Wert gibt `Warning: Undefined array key` und den Satz „Kunde  wohnt in“ mit Lücken. |
| Musterlösung 11.3 | Benutzername und Passwort stehen ohne Konstanten im Code, in der Session wird der String `"true"` gespeichert statt `true`. |

---

## Teil A: Arrays in PHP (S. 126–127)

Ein Array fasst mehrere Werte unter einem Namen zusammen. Der Index steht in eckigen Klammern und beginnt bei **0**.

```php
$meinArray[0] = 23;            // Array entsteht beim ersten Benutzen
$meinArray[1] = 45;

$meinArray = array(23, 45);    // dasselbe in einer Zeile
$meinArray = array();          // leeres Array

echo count($meinArray);        // 2, die Anzahl der Elemente
```

**Unterschiede zu Java:**

| Java | PHP |
|---|---|
| `int[] a = new int[4];` | kein `new`, keine feste Größe: `$a = array();` oder einfach `$a[0] = 1;` |
| alle Elemente vom selben Typ | Zahlen und Strings dürfen gemischt sein |
| `a.length` | `count($a)` |

Das Skript empfiehlt, ein Array vor dem Benutzen mit `array()` anzulegen. Mach das in deinen Lösungen, dann ist klar, dass die Variable ein Array ist.

### Inhalt schnell ansehen

Zum Testen, nicht für die fertige Lösung:

```php
echo "<pre>";
print_r($essen);
echo "</pre>";
```

Ausgabe:

```
Array
(
    [Montag] => Graupensuppe
    [Dienstag] => Linsensuppe
    ...
)
```

**Achtung:** In einer Datei, die ein PDF erzeugt oder eine Session startet, macht dieses `echo` Fehler (siehe Teil E und Kapitel 10, Teil C.4). Danach wieder löschen.

---

## Teil B: Assoziative Arrays (S. 127)

Der Index darf auch ein String sein. Dann heißt er **Schlüssel**. Das ist wie eine `HashMap<String, String>` in Java, nur mit eckigen Klammern statt `get` und `put`.

```php
$essen['Montag'] = "Graupensuppe";              // wie map.put("Montag", "Graupensuppe")
echo $essen['Montag'];                          // wie map.get("Montag")

$essen = array('Montag'   => 'Graupensuppe',    // vorbelegen mit =>
               'Dienstag' => 'Linsensuppe');
```

### Zwei Arrays über denselben Schlüssel verbinden

So sind die Daten in Aufgabe 11.1 aufgebaut. Die Kundennummer ist in beiden Arrays der Schlüssel:

```php
$kundeArray = array("00328"=>"Schneider", "34223"=>"Meier", "3543"=>"Schmidt");
$stadtArray = array("3543"=>"Essen", "00328"=>"Bochum", "34223"=>"Herne");

$kundennummer = "34223";
echo $kundeArray[$kundennummer];   // Meier
echo $stadtArray[$kundennummer];   // Herne
```

Die Reihenfolge in den beiden Arrays ist egal, es zählt nur der Schlüssel. In Kapitel 12 übernimmt diese Rolle der Primärschlüssel einer Tabelle.

### Gibt es den Schlüssel?

Fragst du einen Schlüssel ab, den es nicht gibt, kommt `Warning: Undefined array key`. Vorher prüfen geht mit `isset`, das du von der Checkbox kennst:

```php
isset($kundeArray["34223"])   // true
isset($kundeArray["328"])     // false, der Schlüssel heißt "00328"
isset($kundeArray[""])        // false
```

Das ist die PHP-Prüfung für eine Auswahlliste, deren Einträge aus einem Array kommen. Ein `switch` mit festen `case`-Werten wie im Copy-Shop geht hier nicht, weil die Werte im Array stehen und sich ändern können.

> **Kleine Falle (getestet):** PHP macht aus dem Schlüssel `"34223"` die Zahl 34223, `"00328"` bleibt wegen der führenden Null ein String. Beim Zugriff merkst du davon nichts, `$kundeArray["34223"]` und `$kundeArray[34223]` finden dasselbe. Nur `"328"` ist eben nicht `"00328"`.

### Sortieren

Das Skript sagt auf S. 127 nur, dass PHP Arrays sortieren kann, und verweist auf die Funktionsreferenz. Aufgabe 11.1 verlangt es, und die Musterlösung des Profs benutzt `asort`:

| Aufruf | Sortiert nach | Schlüssel |
|---|---|---|
| `asort($kundeArray);` | Wert (A bis Z) | **bleiben erhalten** |
| `sort($kundeArray);` | Wert (A bis Z) | werden durch 0, 1, 2 ersetzt |

Getestet mit dem Kunden-Array:

```
asort:  [34223] => Meier   [3543] => Schmidt   [00328] => Schneider
sort:   [0] => Meier       [1] => Schmidt      [2] => Schneider
```

Nach `sort` sind die Kundennummern weg, und du findest die Stadt nicht mehr. Für assoziative Arrays also immer **`asort`**.

Beide Funktionen ändern das Array selbst und geben nichts Brauchbares zurück. Also nicht `$kundeArray = asort($kundeArray);` schreiben, sonst steht in `$kundeArray` nur noch `true`.

---

## Teil C: Schleifen über Arrays (S. 129–133)

### C.1 for-Schleife mit count

Kennst du aus Java. Geht nur bei Arrays mit Index 0, 1, 2, …

```php
for ($i = 0; $i < 4; $i++) {
    $meinArray[$i] = $i * 2;          // besetzen: 0, 2, 4, 6
}
$anzahlElemente = count($meinArray);
for ($i = 0; $i < $anzahlElemente; $i++) {
    echo "Der Wert zum Index $i ist $meinArray[$i]<br>";
}
```

### C.2 foreach

Wie die erweiterte for-Schleife `for (int wert : meinArray)` in Java:

```php
foreach ($meinArray As $arrayWert) {
    echo "Der nächste Wert des Arrays ist $arrayWert <br>";
}
```

`foreach` kann ein Array nur lesen, nicht anlegen. Zum Besetzen brauchst du `for` oder einzelne Zuweisungen.

### C.3 foreach mit Schlüssel

Für assoziative Arrays, wie `for (Map.Entry e : map.entrySet())` in Java:

```php
foreach ($essen As $tag => $gericht) {
    echo "Am $tag gibt es $gericht. <br>";
}
```

Die Namen hinter `As` wählst du selbst. Sprechende Namen wie `$tag => $gericht` statt `$arraySchluessel => $arrayWert` geben in der Klausur Punkte.

### C.4 Zweidimensionale Arrays

Ein zweidimensionales Array ist ein Array, dessen Elemente wieder Arrays sind, also eine Tabelle aus Zeilen:

```php
$meinArray[2][1] = 5;                 // Zeile 2, Spalte 1

foreach ($meinArray As $arrayZeile) {         // jede Zeile ist ein Array
    foreach ($arrayZeile As $arrayWert) {     // jeder Wert in der Zeile
        echo "$arrayWert ";
    }
    echo "<br>";
}
```

In einem String mit doppelten Anführungszeichen brauchst du bei **zwei** Klammerpaaren geschweifte Klammern drumherum:

```php
echo "Wert {$meinArray[2][1]}";   // richtig: Wert 5
echo "Wert $meinArray[2][1]";     // falsch: Warning: Array to string conversion, Ausgabe „Wert Array[1]“
```

### Selbst ausprobieren

1. `array1.php` bis `array5.php` nacheinander öffnen und die Ausgabe mit dem Code vergleichen.
2. In `array5.php` vor dem `foreach` einfügen: `echo "<pre>"; print_r($essen); echo "</pre>";`
3. In `array2.php` bei `echo "{$meinArray[$i][$j]}  ";` die geschweiften Klammern entfernen und die Warnung ansehen. Wieder einfügen.

---

## Teil D: Arrays in Smarty (S. 133–135)

Ein Array übergibst du wie jede Variable mit `assign`. Im Template läuft dann `{foreach}`:

```php
$smarty->assign('meinArray', $essen);
```

```smarty
{foreach key=tag item=gericht from=$meinArray}
    Am {$tag} gibt es {$gericht}.<br>
{/foreach}
```

| Teil | Bedeutung | PHP-Gegenstück |
|---|---|---|
| `from=$meinArray` | das übergebene Array, **mit** `$` | `foreach ($meinArray …` |
| `item=gericht` | Name für den Wert, **ohne** `$` | `As … $gericht` |
| `key=tag` | Name für den Schlüssel, **ohne** `$`, darf fehlen | `As $tag => …` |
| `{$gericht}` | Ausgabe, jetzt wieder **mit** `$` | `echo $gericht` |

Verschachtelt für zweidimensionale Arrays (`array2Template.tpl`):

```smarty
{foreach key=zeile item=arrayZeile from=$meinArray}
    Zeile {$zeile}:
    {foreach item=arrayWert from=$arrayZeile}
        {$arrayWert}
    {/foreach}
    <br>
{/foreach}
```

Bei `item=arrayZeile` steht kein `$`, bei `from=$arrayZeile` in der inneren Schleife schon.

### Auswahlliste aus einem Array

Das brauchst du in Aufgabe 11.1 und später mit der Datenbank. Der Schlüssel kommt ins `value`, der Wert ist der sichtbare Text:

```smarty
<select name="kundennummer" id="i_kunde" required>
    <option value="">bitte wählen</option>
    {foreach key=kundennummer item=nachname from=$kundeArray}
        <option value="{$kundennummer}">{$nachname}</option>
    {/foreach}
</select>
```

Die leere erste Option mit `required` sorgt dafür, dass der Browser „nichts gewählt“ abweist.

### Selbst ausprobieren

1. `array1Template.php`, `array2Template.php` und `array5Template.php` öffnen.
2. In `array5Template.tpl` das `$` bei `from=$meinArray` löschen und neu laden: Es kommt **keine** Fehlermeldung, die Schleife läuft einmal mit dem Text „meinArray“. Wieder einfügen.

---

## Teil E: Superglobale Arrays und Session (S. 135–137)

### E.1 Superglobale Arrays

Du benutzt sie schon die ganze Zeit. Es sind assoziative Arrays, die PHP selbst füllt:

| Array | Inhalt |
|---|---|
| `$_POST` | Formularfelder bei `method="POST"`, Schlüssel ist das `name`-Attribut |
| `$_GET` | Werte aus der Adresse, z. B. `seite.php?id=5` |
| `$_SERVER` | Angaben zum Aufruf, z. B. `$_SERVER['PHP_SELF']`, `$_SERVER['REQUEST_METHOD']` |
| `$_SESSION` | deine eigenen Werte, die über mehrere Seiten erhalten bleiben |
| `$_FILES` | hochgeladene Dateien |

### E.2 Warum eine Session?

HTTP vergisst alles nach jeder Seite. Ruft der Browser `bereich.php` auf, weiß der Server nicht, dass derselbe Browser vorher auf `login.php` das richtige Passwort eingegeben hat. Die Session löst das:

1. `session_start()` auf der ersten Seite legt auf dem Server einen Speicher an und schickt dem Browser eine **Session-ID** als Cookie (`PHPSESSID`).
2. Bei jedem weiteren Aufruf schickt der Browser das Cookie mit.
3. `session_start()` auf der nächsten Seite findet über die ID denselben Speicher wieder, und `$_SESSION` ist wieder gefüllt.

### E.3 Die drei Bausteine

```php
// Seite 1: Wert speichern
session_start();
$_SESSION['angemeldet'] = true;

// Seite 2: Wert lesen
session_start();
if (isset($_SESSION['angemeldet'])) {
    $sessionId = session_id();        // die ID als String
}

// Seite 3: alles löschen
session_start();
session_unset();                      // alle Werte in $_SESSION löschen
session_destroy();                    // den Speicher auf dem Server löschen
```

**Merke (Skript S. 136):** Jede Seite, die die Session benutzt, braucht `session_start()`. Auch die Seite zum Ausloggen, sonst weiß sie nicht, welche Session sie löschen soll.

**`session_start()` muss vor jeder Ausgabe stehen**, genau wie beim PDF. Das Cookie wird im Kopf der Antwort mitgeschickt, und der ist weg, sobald das erste Zeichen HTML rausgegangen ist. Mit Smarty ist das leicht, weil `display` erst ganz am Ende ausgibt. Schreib `session_start()` trotzdem ganz nach oben, direkt nach den `define`-Zeilen.

Nach dem Ausloggen bleibt das Cookie im Browser (Skript S. 137). Das ist kein Problem: Die Session dazu ist leer, `isset($_SESSION['angemeldet'])` ist `false`.

### Selbst ausprobieren

Die Reihenfolge ist wichtig:

1. `session_echo.php` öffnen: „Die Session wurde beendet!“ (es gibt noch keine)
2. `session.php` öffnen: weiße Seite, aber die Session ist jetzt angelegt
3. `session_echo.php` neu laden: „Diese Session hat die ID: …“ mit einer langen Zeichenkette
4. In Firefox `F12` → Reiter **Web-Speicher** → **Cookies** → `http://localhost`: Dort steht `PHPSESSID` mit derselben Zeichenkette.
5. `session_unset.php` öffnen, dann `session_echo.php` neu laden: wieder „beendet“. Das Cookie steht immer noch da.
6. In `session_echo.php` die Zeile `session_start();` auskommentieren, nach Schritt 2 neu laden: „Die Session wurde beendet!“, obwohl sie läuft. Ohne `session_start()` ist `$_SESSION` leer. Wieder einkommentieren.

---

## Teil F: Aufgaben

Alle Lösungen in `~/eclipse-workspace/IKSY1/Kapitel11/Loesungen/`. Bewertet wird wie in der Klausur. Kommentare sind keine Pflicht. Die Nummern sind dieselben wie im Skript.

| Aufgabe | Thema | Ordner |
|---|---|---|
| **11.1** | Kundenauswahl aus zwei Arrays | `Aufgabe_11_1/` |
| **11.2** | Kundenauswahl mit Vornamen | `Aufgabe_11_2/` |
| **11.3** | Login mit Session über drei Seiten | `Aufgabe_11_3/` |

### Aufgabe 11.1: Kundenauswahl

Ordner `Aufgabe_11_1/`

> Gegeben sind folgende Arrays (eigentlich würde man so etwas aus einer Datenbank auslesen, aber dazu kommen wir später. Also konstruieren wir uns was mehr oder weniger Schönes):
> ```php
> //Kundennummer - Name
> $kundeArray=array("00328"=>"Schneider", "34223"=>"Meier", "3543"=>"Schmidt");
> //Kundennummer - Stadt
> $stadtArray=array("3543"=>"Essen", "00328"=>"Bochum", "34223"=>"Herne");
> ```
> Erstellen Sie ein Formular, welches ein Dropdownmenü (select) mit den Nachnamen der Kunden enthält. Nach Auswahl des Nachnamens soll dieser mit der jeweiligen Stadt ausgegeben werden, z.B. Der Kunde Meier wohnt in Herne.
> Sortieren Sie das Dropdownmenü nach Nachnamen.

Die beiden Arrays stehen schon in `loesung.php`. Bau darum das GET/POST-Gerüst aus deiner `Klausur_Vorlage`. PDF und eigene Klassen braucht diese Aufgabe nicht, also auch kein `require_once` dafür.

- Auswahlliste mit `{foreach}` aus dem Array bauen (Teil D), Kundennummer als `value`.
- Prüfung doppelt: `required` im Formular und `isset` in PHP (Teil B).
- Text vom Server, der aus Daten kommt, mit `htmlentities` ausgeben. In Kapitel 12 kommen diese Daten aus der Datenbank, und dort ist das Pflicht.

Aufruf: `http://localhost/iks/Kapitel11/Loesungen/Aufgabe_11_1/loesung.php`

Testwerte:

| Eingabe | Ausgabe |
|---|---|
| Liste aufklappen | Reihenfolge **Meier, Schmidt, Schneider** |
| Meier | **Der Kunde Meier wohnt in Herne.** |
| Schmidt | **Der Kunde Schmidt wohnt in Essen.** |
| Schneider | **Der Kunde Schneider wohnt in Bochum.** (die führende 0 in 00328 muss erhalten bleiben) |
| nichts gewählt | Browser verlangt eine Auswahl |
| nichts gewählt, mit `novalidate` | **Unzulässige Eingabe** |
| manipulierter Wert `328` | **Unzulässige Eingabe**, keine Warnung |

So manipulierst du den Wert: In Firefox auf die Auswahlliste rechtsklicken → **Untersuchen**. Im Code bei einer `<option>` doppelt auf den Wert hinter `value=` klicken, `328` eintippen, Enter. Dann diese Option wählen und abschicken.

### Aufgabe 11.2: Mit Vornamen

Ordner `Aufgabe_11_2/`

> Unsere Datenhaltung ist leider nicht die Allerbeste. Die Vornamen der Kunden sind folgendermaßen gespeichert:
> ```php
> //Name - Vorname
> $kundeArray2=array("Schmidt"=>"Emma", "Schneider"=>"Simon", "Meier"=>"Till");
> ```
> Ergänzen Sie sowohl das Dropdownmenü wie auch die Ausgabe sinnvoll um die jeweiligen Vornamen.

(Die beiden Theoriefragen dahinter lassen wir weg.)

Kopier zuerst deine 11.1 in das vorbereitete Gerüst:

```bash
cd ~/eclipse-workspace/IKSY1/Kapitel11/Loesungen
cp Aufgabe_11_1/loesung.php Aufgabe_11_2/
cp -r Aufgabe_11_1/smarty/templates Aufgabe_11_2/smarty/
```

`composer.json` und `includes/startTemplate.inc.php` nicht überschreiben, der Pfad ist schon richtig.

Hier verbindet der **Nachname** die beiden Arrays, nicht die Kundennummer. Den Vornamen zu einer Kundennummer findest du also in zwei Schritten: erst den Nachnamen aus `$kundeArray`, dann damit den Vornamen aus `$kundeArray2`. Am einfachsten baust du dir dafür mit `foreach` ein neues Array Kundennummer → voller Name (Teil C.3) und benutzt es für Liste, Prüfung und Ausgabe.

| Eingabe | Ausgabe |
|---|---|
| Liste aufklappen | Reihenfolge nach **Nachnamen**: Till Meier, Emma Schmidt, Simon Schneider (oder „Meier, Till“ usw.) |
| Till Meier | **Der Kunde Till Meier wohnt in Herne.** |
| Emma Schmidt | **Der Kunde Emma Schmidt wohnt in Essen.** |
| Simon Schneider | **Der Kunde Simon Schneider wohnt in Bochum.** |
| manipulierter Wert `328` | **Unzulässige Eingabe**, keine Warnung |

### Aufgabe 11.3: Login mit Session

Ordner `Aufgabe_11_3/`

> Erstellen Sie eine Seite (1) in php mit Eingabefeldern für Benutzername und Passwort. Bei erfolgreichem Login soll auf einer zweiten Seite (2) die Session-ID ausgegeben werden und ein Link zum Ausloggen verfügbar sein. Nach dem Ausloggen soll auf der dritten Seite (3) darauf hingewiesen werden. Verwenden Sie zum Login 'admin' als Benutzername und '12345678' als Passwort. Halten Sie Programmlogik und Layout durch das Templatesystem Smarty getrennt.

Die drei Seiten sind angelegt, jede mit eigenem Template:

| Seite | Datei | Aufgabe |
|---|---|---|
| (1) | `login.php` + `login.tpl` | Formular, Zugangsdaten prüfen, bei Erfolg Wert in `$_SESSION` speichern |
| (2) | `bereich.php` + `bereich.tpl` | nur wenn angemeldet: Session-ID und Link „Ausloggen“, sonst Hinweis und Link zum Login |
| (3) | `logout.php` + `logout.tpl` | Session beenden, Hinweis ausgeben |

- `login.php` bekommt das GET/POST-Gerüst. Benutzername und Passwort sind feste Werte aus der Aufgabe, also **Konstanten** oben in der Datei.
- Nach erfolgreichem Login zeigt `login.php` eine Erfolgsmeldung mit einem Link zu `bereich.php`. Die Session-ID selbst gibt erst Seite (2) aus.
- Passwortfeld mit `type="password"`, beide Felder mit `required`.
- Jede der drei Seiten braucht `session_start()` (Teil E.3).
- Seite (2) muss auch funktionieren, wenn jemand sie direkt aufruft, ohne angemeldet zu sein.

Aufruf: `http://localhost/iks/Kapitel11/Loesungen/Aufgabe_11_3/login.php`

Testwerte, der Reihe nach:

| Schritt | Ausgabe |
|---|---|
| `bereich.php` direkt aufrufen | **nicht angemeldet**, Link zum Login, keine Session-ID |
| `admin` / `123` | Fehlermeldung |
| `Admin` / `12345678` | Fehlermeldung (Groß-/Kleinschreibung zählt) |
| beide Felder leer, mit `novalidate` | Fehlermeldung, keine Warnung |
| `admin` / `12345678` | Erfolg, Link zu Seite (2) |
| Link klicken | **Session-ID** (lange Zeichenkette) und Link „Ausloggen“ |
| `bereich.php` neu laden | dieselbe Session-ID |
| „Ausloggen“ klicken | Hinweis „ausgeloggt“ |
| Zurück-Taste und `bereich.php` neu laden (`F5`) | **nicht angemeldet** |

Das Passwort steht hier zum Üben im Klartext im Code. In einer echten Anwendung macht man das nicht.

**Tipp, nicht aus der Vorlesung:** Statt des Links kann `login.php` nach erfolgreichem Login mit `header("Location: bereich.php");` und danach `exit();` direkt auf Seite (2) weiterleiten. Für die Aufgabe reicht der Link.

---

Wenn du fertig bist (gern nach jeder Aufgabe), lade deinen Stand hoch und schreib mir „fertig“ im Thread:

```bash
cd ~/eclipse-workspace/IKSY1
git add Kapitel11
git commit -m "Kapitel 11 bearbeitet"
git push
```

Ich lese deine Lösung dann auf GitHub, teste sie mit den Werten oben, korrigiere sie und erkläre Fehler. Erst danach gibt es eine Musterlösung.

---

## Spickzettel Kapitel 11 (für die Klausur-Mappe)

### Arrays anlegen und lesen

```php
$zahlen = array(23, 45);                              // Index 0, 1
$stadt  = array("3543" => "Essen", "00328" => "Bochum");
$stadt["34223"] = "Herne";                            // ergänzen
echo count($stadt);                                   // 3
asort($stadt);                                        // nach Wert sortieren, Schlüssel bleiben
echo "<pre>"; print_r($stadt); echo "</pre>";         // nur zum Testen
```

### Schleifen

```php
foreach ($stadt As $kundennummer => $ort) { ... }     // mit Schlüssel
foreach ($zahlen As $zahl) { ... }                    // nur Werte
for ($i = 0; $i < count($zahlen); $i++) { ... }       // nur bei Index 0, 1, 2 …
echo "Wert {$tabelle[2][1]}";                         // zwei Klammern: { } im String
```

### Auswahlliste aus einem Array

```php
$smarty->assign("kundeArray", $kundeArray);
...
$kundennummer = $_POST["kundennummer"];
$eingabeKorrekt = isset($kundeArray[$kundennummer]);  // gibt es den Schlüssel?
```

```smarty
<select name="kundennummer" id="i_kunde" required>
    <option value="">bitte wählen</option>
    {foreach key=kundennummer item=nachname from=$kundeArray}
        <option value="{$kundennummer}">{$nachname}</option>
    {/foreach}
</select>
```

### Session

```php
session_start();                       // auf JEDER Seite, vor jeder Ausgabe
$_SESSION["angemeldet"] = true;        // speichern
if (isset($_SESSION["angemeldet"])) {  // lesen
    $smarty->assign("sessionId", session_id());
}
session_unset();                       // ausloggen: Werte löschen
session_destroy();                     //            Session löschen
```

### Fehlermeldungen

| Meldung / Symptom | Ursache |
|---|---|
| `Undefined array key "328"` | Schlüssel gibt es nicht. Vorher mit `isset` prüfen |
| `Array to string conversion`, Ausgabe „Array“ | ganzes Array mit `echo` ausgegeben, oder bei `[ ][ ]` im String die `{ }` vergessen |
| `foreach() argument must be of type array\|object` | Variable ist kein Array, z. B. Name falsch geschrieben |
| `Parse error: syntax error, unexpected variable` | Semikolon hinter `array(...)` in der Zeile davor fehlt |
| Kundennummern sind 0, 1, 2 statt 00328 … | `sort` statt `asort` |
| In der Variablen steht nur `1` / `true` | `$a = asort($a);` geschrieben, `asort($a);` reicht |
| Liste hat einen Eintrag mit dem Text des Array-Namens | `from=meinArray` ohne `$` im Template |
| `Undefined global variable $_SESSION` | `session_start()` fehlt |
| Session-Wert ist auf der nächsten Seite weg, keine Meldung | `session_start()` fehlt auf dieser Seite |
| `session_start(): Session cannot be started after headers have already been sent` | vor `session_start()` wurde schon etwas ausgegeben (`echo`, Leerzeile vor `<?php`) |
