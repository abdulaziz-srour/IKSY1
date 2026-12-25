# Kapitel 12: Datenbank mit PHP, DbFunctions, SQL-Injection

Skript `phpScript.pdf`, Seiten 138–155 · Beispiele: `Kapitel12/Vorlesungsmaterialien` · Aufgaben 12.1 bis 12.3

So gehst du vor: Erst die Vorbereitung, dann Teil A bis E lesen und die „Selbst ausprobieren“-Schritte machen. Danach löst du in Teil F die Aufgaben.

| Block (1,5 h) | Inhalt |
|---|---|
| 1 | Vorbereitung, Teil A bis C |
| 2 | Teil D und E, Aufgabe 12.1 |
| 3 | Aufgabe 12.2, dann 12.3 |

**Warum dieses Kapitel wichtig ist:** Die Probeklausuren arbeiten mit einer Datenbank. Der Dozent empfiehlt, deine Lösung zu 12.1 als Vorlage für alle weiteren Aufgaben zu nehmen. Der Ablauf ist immer derselbe: verbinden, Eingabe prüfen, Abfrage in einer eigenen Klasse, Ergebnis mit `htmlentities` ausgeben.

---

## Vorbereitung

1. In der VM im Terminal:
   ```bash
   cd ~/eclipse-workspace/IKSY1
   git pull
   ```
2. Bibliotheken holen und `templates_c` anlegen:
   ```bash
   for ordner in Kapitel12/Vorlesungsmaterialien Kapitel12/Loesungen/Aufgabe_* Klausur_Vorlage; do
     mkdir -p "$ordner/smarty/templates_c"
     chmod 777 "$ordner/smarty/templates_c"
     composer install --working-dir="$ordner"
   done
   ```
3. Die drei Datenbanken importieren. So machst du es auch in der Klausur:
   `http://localhost/phpmyadmin` öffnen, mit `wiInf` anmelden, auf der **Startseite** (keine Datenbank anklicken) oben **Importieren** wählen, Datei aussuchen, unten **Importieren** klicken. Das Ganze dreimal:

   | Datei in `Kapitel12/sql/` | Wofür |
   |---|---|
   | `wiInf_IKSYVorlesung.sql` | Vorlesungsbeispiele (Tabellen `Raum`, `User`) |
   | `wiInf_Kopierladen.sql` | `db_beispiele.php` (Tabelle `Kunde`) |
   | `wiInf_Projekt.sql` | Aufgaben 12.1 bis 12.3 (Tabellen `Projekt`, `Projektart`) |

   Die Datenbank legt jede Datei selbst an. Du kannst sie jederzeit neu importieren, dann ist alles wieder wie am Anfang.
4. In Eclipse `IKSY1` markieren, **F5**.
5. Test: `http://localhost/iks/Kapitel12/Vorlesungsmaterialien/datenbankZugriffRaum.php` zeigt eine Tabelle mit 42 Räumen.

**Was an den Dateien anders ist als beim Prof:**

- Seine Beispiele verbinden sich mit dem Hochschulserver `pav050`. Hier steht überall `localhost`, also deine eigene Datenbank.
- `wiInf_Projekt` und `IKSYVorlesung` stammen **vom Hochschulserver** (Export vom 25.12.2026), in den Kursdateien fehlen sie. In `wiInf_Projekt` habe ich zwei Projekte (5 und 6) und die Projektart `Let's Learn` zum Testen ergänzt. Die Tabelle `User` ist nachgebaut, weil die echten Passwörter unbekannt sind. Einträge anderer Studierender sind entfernt.
- `IKSYVorlesung` heißt hier `wiInf_IKSYVorlesung`, weil dein Benutzer `wiInf` nur Datenbanken benutzen darf, die mit `wiInf_` anfangen.

Was schon da ist:

```
Kapitel12/
├── sql/                       die drei Datenbanken
├── Vorlesungsmaterialien/     Beispiele des Profs, dazu db_beispiele/
└── Loesungen/
    ├── Aufgabe_12_1/          Gerüst, dazu klassen/DbFunctions und klassen/Sicherheit vom Prof
    └── Aufgabe_12_2/          nur das Gerüst, die Klassen kopierst du aus 12.1
```

Fehler und Ungenauigkeiten im Skript und in den Original-Dateien:

| Wo | Was nicht stimmt |
|---|---|
| Skript S. 140 | Der Text spricht von der Datenbank `testIntranet`, gemeint ist `IKSYVorlesung`. |
| Skript S. 142 | `$raumHash[1}` und `$zeile[0]]` sind Tippfehler. Richtig: `$raumHash[1]`, `$zeile[0]`. |
| Skript S. 146–148 | Abgedruckt ist die Klasse `User`, das Script benutzt aber `UserFalsch` (liegt in `klassen/`). Die Beschreibung mit `password_verify` gehört zu `anmeldung.php`, nicht zu Beispiel 12.8. |
| Skript S. 150 | `escape(trim($link, $_POST['name']))` ist falsch geklammert. Richtig: `escape($link, trim($_POST['name']))`. |
| Skript S. 150 | `magic_quotes_gpc` gibt es seit PHP 5.4 nicht mehr. Die Abfrage in `escape` stört nicht, macht aber nichts. |
| Beispiel 12.1 | `if (!$result)` greift nie: Seit PHP 8.1 bricht ein SQL-Fehler das Programm sofort ab. |
| `anmeldung.php` | Unbekannter Benutzername: `Deprecated: password_verify(): Passing null …`. |
| Musterlösung 12.1 | Bei einer Projektnummer, die es nicht gibt, kommen drei Warnungen `Trying to access array offset on null`. Außerdem fehlt `htmlentities`. |
| `Projektkosten.inc.php` | `DEFINE` steht in der Funktion. Gehört nach oben in `loesung.php`. |

---

## Teil A: So kommt PHP an die Daten (S. 138–143)

Die Datenbank ist ein eigener Server. PHP verbindet sich, schickt SQL als String hin und bekommt ein Ergebnis zurück. `datenbankZugriffRaum.php` macht das Schritt für Schritt:

```php
$link = mysqli_connect('localhost', 'wiInf', 'wiInf');   // 1. verbinden: Server, Benutzer, Passwort
mysqli_query($link, "use wiInf_IKSYVorlesung");          // 2. Datenbank wählen
$query = "Select RaumNr, Name from Raum";                // 3. SQL als String
$result = mysqli_query($link, $query);                   // 4. abschicken
$anzahlZeilen = mysqli_num_rows($result);                // 5. auswerten
for ($i = 0; $i < $anzahlZeilen; $i++) {
    $zeile = mysqli_fetch_row($result);                  //    nächste Zeile als Array
    $raumHash[$zeile[0]] = $zeile[1];                    //    RaumNr => Name
}
```

- **`$link`** ist die Verbindung, wie `Connection` bei JDBC in Java. Jede Datenbankfunktion braucht sie als ersten Parameter.
- **`$result`** ist noch keine Tabelle, sondern ein Objekt mit einem Zeiger, wie `ResultSet` in Java. Jeder Aufruf von `mysqli_fetch_row` holt eine Zeile und rückt den Zeiger weiter.
- `localhost` oder `127.0.0.1`: Beides ist dein eigener Rechner.

Diese Funktionen musst du verstehen, aber nicht selbst schreiben. Das übernimmt `DbFunctions`.

### SQL, das du hier brauchst

| Ziel | SQL |
|---|---|
| bestimmte Spalten | `Select ProjektNr, Bezeichnung from Projekt` |
| nur passende Zeilen, Zahl | `… where ProjektNr = 3` |
| nur passende Zeilen, Text | `… where Name = 'Meier'` (Apostrophe!) |
| zwei Bedingungen | `… where … and …` |
| neue Zeile | `insert into User (Username, Passwort) values ('meier', 'abc')` |

**Zwei Tabellen verbinden:** In `Projekt` steht nur die Nummer der Projektart. Den Namen holst du aus `Projektart`, wie bei den zwei Arrays mit derselben Kundennummer in Aufgabe 11.1:

```sql
Select Projekt.Bezeichnung as Projektbezeichnung,
       Projektart.Bezeichnung as Projektartbezeichnung
from Projekt, Projektart
where Projekt.ProjektartNr = Projektart.ProjektartNr
and Projekt.ProjektNr = 1
```

- Gibt es eine Spalte in beiden Tabellen, gehört der Tabellenname davor. Sonst: `Column 'Bezeichnung' in field list is ambiguous`.
- **`as` ist hier Pflicht.** Ohne `as` heißen beide Spalten `Bezeichnung`, und im PHP-Array bleibt nur die zweite übrig, ohne Meldung.
- Vergisst du die erste `where`-Zeile, wird jedes Projekt mit jeder Projektart kombiniert: 18 Zeilen statt 6.

**Dasselbe mit `join`**, wie du es aus dem Modul Datenbanken (PostgreSQL) kennst. Das Ergebnis ist gleich, `join` steht aber nicht im Skript:

```sql
Select Projekt.Bezeichnung as Projektbezeichnung,
       Projektart.Bezeichnung as Projektartbezeichnung
from Projekt join Projektart on Projekt.ProjektartNr = Projektart.ProjektartNr
where Projekt.ProjektNr = 1
```

**Was in MySQL anders ist als in PostgreSQL:**

| Thema | PostgreSQL | MySQL |
|---|---|---|
| Text vergleichen | achtet auf Groß-/Kleinschreibung | achtet hier nicht darauf: `'marketingprojekt'` findet `Marketingprojekt` |
| `ilike` | gibt es | gibt es nicht, `like` reicht |
| Texte verbinden | `a \|\| b` | `concat(a, b)`, denn `\|\|` heißt „oder“ |
| Doppelte Anführungszeichen | für Namen: `"Projekt"` | für Text. Namen in Backticks: `` `Projekt` `` |
| Tabellennamen | ohne `"` immer klein | unter Linux genau wie angelegt: `projekt` findet `Projekt` nicht |
| Nummer automatisch | `serial` | `auto_increment` |
| `full join` | gibt es | gibt es nicht |

**Jede Abfrage zuerst in phpMyAdmin testen** (Datenbank anklicken, Reiter **SQL**). Klappt sie dort, kopierst du sie nach PHP und ersetzt den festen Wert durch die Variable.

### Selbst ausprobieren

1. In phpMyAdmin `wiInf_Projekt` öffnen und beide Tabellen ansehen. Genauso findest du in der Klausur die Spaltennamen heraus.
2. Die Abfrage oben im Reiter **SQL** ausführen. Danach einmal ohne `as` und einmal ohne die erste `where`-Zeile.

---

## Teil B: DbFunctions und eigene Tabellenklasse (S. 143–145)

Stünde das alles in jeder Datei, müsstest du beim Wechsel des Servers alles ändern. Deshalb gibt es drei Ebenen:

| Datei | Aufgabe | Wer schreibt sie? |
|---|---|---|
| `loesung.php` | Ablauf: prüfen, Funktionen aufrufen, ausgeben. **Kein SQL** | du |
| `klassen/Projekt.inc.php` | alle Abfragen zu dieser Tabelle, **eine Klasse pro Thema** | du |
| `klassen/DbFunctions.inc.php` | verbinden, abschicken, Ergebnis in ein Array umwandeln | der Prof |

In `DbFunctions` änderst du in der Klausur nur zwei Zeilen:

```php
$link = mysqli_connect('localhost', 'wiInf', 'wiInf');
$query = "use wiInf_Projekt";
```

So sieht eine Tabellenklasse aus (`klassen/Raum.inc.php`):

```php
class Raum
{
    public static function holeNameVonNummer($link, $raumNr)
    {
        $query = "Select Name
                  from Raum
                  where RaumNr=$raumNr";
        return DbFunctions::getFirstFieldOfResult($link, $query);
    }
}
```

Und so wird sie benutzt:

```php
require_once("./klassen/DbFunctions.inc.php");
require_once("./klassen/Raum.inc.php");

$link = DbFunctions::connectWithDatabase();
$raumName = Raum::holeNameVonNummer($link, $raumNr);
```

`$link` holst du **einmal** in `loesung.php` und gibst es an jede Funktion weiter.

---

## Teil C: Welche Funktion für welches Ergebnis?

Dozenten-Tipp 4: „Datenbankergebnisse passend auslesen“. Das ist die wichtigste Tabelle des Kapitels. Die Beispiele laufen in `db_beispiele/db_beispiele.php`:

| Was kommt heraus? | Funktion | Spalten im `Select` |
|---|---|---|
| **ein Wert** | `getFirstFieldOfResult` | 1 |
| **eine Zeile** | `getHashFromFirstRow` | beliebig viele |
| **mehrere Zeilen** | `getAssociativeResultArray` | beliebig viele |
| **mehrere Zeilen, nur Nummer → Name** (Auswahlliste) | `getHash` | genau 2, Nummer zuerst |
| **nichts** (`insert`) | `executeQuery` | |

So sehen die Ergebnisse aus:

```php
// Select Rabatt from Kunde where Name = 'Meier'
$rabatt = DbFunctions::getFirstFieldOfResult($link, $query);
// 10
// Zugriff: $rabatt

// Select KundeNr, Name, Rabatt from Kunde where Name = 'Meier'
$kunde = DbFunctions::getHashFromFirstRow($link, $query);
// ["KundeNr" => 2, "Name" => "Meier", "Rabatt" => 10]
// Zugriff: $kunde["Name"]

// Select KundeNr, Name, Rabatt from Kunde
$kunden = DbFunctions::getAssociativeResultArray($link, $query);
// [0 => ["KundeNr" => 1, "Name" => "Mustermann", "Rabatt" => 20],
//  1 => ["KundeNr" => 2, "Name" => "Meier", "Rabatt" => 10]]
// Zugriff: $kunden[1]["Name"], also $kunden[Zeile][Spalte]

// Select KundeNr, Name from Kunde
$namen = DbFunctions::getHash($link, $query);
// [1 => "Mustermann", 2 => "Meier"]
// Zugriff: $namen[2]
```

- Es zählt, was im `Select` steht, nicht wie viele Spalten die Tabelle hat.
- `getHashFromFirstRow` klingt wie `getHash`, liefert aber nur **eine** Zeile.
- **Alle vier geben `null` zurück, wenn nichts gefunden wurde.** Deshalb immer mit `is_null($ergebnis)` prüfen, bevor du es benutzt.
- Die Schlüssel heißen genau wie die Spalten im `Select`, mit derselben Groß-/Kleinschreibung. Mit `as` zählt der neue Name.
- Aus der Datenbank kommt alles als String, auch Zahlen. Zum Rechnen ist das egal.

### Mehrere Zeilen im Template ausgeben

```smarty
<table>
    <tr><th>Nummer</th><th>Name</th></tr>
    {foreach item=kunde from=$kunden}
        <tr>
            <td>{$kunde.KundeNr}</td>
            <td>{$kunde.Name}</td>
        </tr>
    {/foreach}
</table>
```

`{$kunde.Name}` ist in Smarty dasselbe wie `{$kunde["Name"]}`.

### Selbst ausprobieren

1. `http://localhost/iks/Kapitel12/Vorlesungsmaterialien/db_beispiele/db_beispiele.php` öffnen und mit der Tabelle vergleichen. Mit `Strg+U` (Quelltext) ist die Ausgabe besser lesbar.
2. In `db_beispiele.php` zweimal `Meier` durch `Müller` ersetzen: Beide Ergebnisse sind leer, das ist `null`.

---

## Teil D: SQL-Injection (S. 145–155)

Die Eingabe des Benutzers wird Teil des SQL-Strings. Gibt er selbst SQL ein, führt die Datenbank es aus. Der Schutz hängt vom **Datentyp** ab (Dozenten-Tipp 8):

| Eingabe | Im SQL | Schutz |
|---|---|---|
| **Zahl** | `where RaumNr = $raumNr` | **prüfen**, ob es eine Zahl ist |
| **Text** | `where Username = '$name'` | **Apostrophe** im SQL **und** `DbFunctions::escape` |

### D.1 Zahlen

`raumnameFalsch.php` prüft nichts. Eingabe `99 or 1 = 1` ergibt:

```sql
Select Name from Raum where RaumNr=99 or 1 = 1
```

`1 = 1` stimmt immer, also werden alle Räume gefunden, obwohl es Raum 99 nicht gibt. `raumname.php` prüft vorher mit `is_numeric`. Du nimmst dafür `Sicherheit`:

```php
Sicherheit::isNumericalMin($nummer, MIN_NUMMER)            // Zahl und mindestens MIN
Sicherheit::isNumericalInBoundary($nummer, MIN, MAX)       // Zahl zwischen MIN und MAX
```

`escape` hilft bei Zahlen nicht, weil im Angriff gar kein Apostroph vorkommt.

### D.2 Text

`anmeldungFalsch.php` schützt nichts. Mit dem Benutzernamen `egal' or 1 = 1 #` bist du ohne Passwort angemeldet:

```sql
where Passwort=md5('egal') and Username='egal' or 1 = 1 #'
```

Der Apostroph hinter `egal` beendet den Text zu früh, und `#` macht den Rest zum Kommentar. Die Lösung setzt vor jeden Apostroph einen Backslash:

```php
$name = DbFunctions::escape($link, trim($_POST["name"]));
```

Jetzt steht im SQL `'egal\' or 1 = 1 #'`, also nur noch ein seltsamer Name, den es nicht gibt.

- `escape` braucht `$link`, also erst verbinden.
- Ohne `escape` stürzt die Seite auch bei harmlosen Eingaben wie `O'Neil` ab.
- `escape` ohne die Apostrophe im SQL schützt nicht. Beides gehört zusammen.
- **Nur für SQL:** Zum Ausgeben nimmst du den ursprünglichen Text, sonst steht `O\'Neil` auf der Seite.

### D.3 Passwörter

Passwörter stehen nie im Klartext in der Datenbank. `md5` ist veraltet, richtig ist:

```php
$hash = password_hash($passwort, PASSWORD_DEFAULT);        // beim Anlegen speichern
password_verify($passwort, $hashAusDb)                     // beim Anmelden: true oder false
```

Das ist wie dein Login aus 11.3, nur mit Benutzern aus der Datenbank: `anmeldung.php`.

### Selbst ausprobieren

Benutzer in der Übungsdatenbank: `admin` / `admin123`, `Meyer` / `frank123`, `Schmid` / `sabine123`.

| Datei | Eingabe | Ausgabe |
|---|---|---|
| `raumname.php` | `5` | AW 1-39 |
| `raumnameFalsch.php` | `99 or 1 = 1` | AW 01-36 DV, der Angriff klappt |
| `raumnameFalsch.php` | `abc` | Absturz: `Unknown column 'abc'` |
| `anmeldungFalsch.php` | `egal' or 1 = 1 #` / `egal` | „Sie sind angemeldet“, der Angriff klappt |
| `anmeldungBesser.php` | dasselbe | abgewiesen |
| `anmeldung.php` | `Meyer` / `frank123` | UserId 2 |

Das probierst du nur auf deinem eigenen Rechner aus.

---

## Teil E: Daten sicher ausgeben

Der Dozent will Ausgaben aus der Datenbank **immer** mit `htmlentities` sehen. Die Erklärung (XSS) kommt in Kapitel 13, benutzen musst du es ab jetzt. In `wiInf_Projekt` gibt es zum Testen ein Projekt mit dem Namen `Umzug <b>Rechenzentrum</b>`: Erscheint „Rechenzentrum“ fett, fehlt `htmlentities`.

```php
// eine Zeile
$smarty->assign("name", htmlentities($kunde["Name"]));

// mehrere Zeilen: jeden Text im Array ersetzen
foreach($kunden As $index => $kunde) {
    $kunden[$index]["Name"] = htmlentities($kunde["Name"]);
}
$smarty->assign("kunden", $kunden);
```

- In der Schleife `$kunden[$index][...]` ändern, nicht `$kunde[...]`. `$kunde` ist nur eine Kopie.
- Ein ganzes Array in `htmlentities` geht nicht, nur einzelne Texte.
- **Fürs PDF ohne `htmlentities`**, sonst steht dort `f&uuml;r`. Also `$ausgabeText` ohne bauen und erst bei `assign` umwandeln.

**Die Schutzfunktionen im Überblick:**

| Wann | Womit |
|---|---|
| Zahl geht in die Datenbank | `Sicherheit::isNumericalMin` oder `isNumericalInBoundary` |
| Text geht in die Datenbank | `DbFunctions::escape` |
| Text geht auf die Webseite | `htmlentities` |

---

## Teil F: Aufgaben

Alle Lösungen in `~/eclipse-workspace/IKSY1/Kapitel12/Loesungen/`. Bewertet wird wie in der Klausur: kein SQL in `loesung.php`, Abfragen in einer eigenen Klasse, Prüfung doppelt, Ausgaben mit `htmlentities`. Kommentare sind keine Pflicht.

| Aufgabe | Thema | Nummer im Skript | Ordner |
|---|---|---|---|
| **12.1** | Projekt über die Nummer anzeigen | 12.1 | `Aufgabe_12_1/` |
| **12.2** | Projekte einer Projektart als Tabelle | steht nicht im Skript | `Aufgabe_12_2/` |
| **12.3** | `Klausur_Vorlage` mit Datenbank | steht nicht im Skript | `Klausur_Vorlage/` |

12.2 übt, was in 12.1 fehlt: Text als Eingabe und mehrere Zeilen als Ausgabe.

### Aufgabe 12.1: Projektauswertung

Ordner `Aufgabe_12_1/`

> Sie sollen für ein Unternehmen Projekte auswerten. Diese sind in der Datenbank wiInf_Projekt auf dem Server pav050.hs-bochum.de abgelegt. Zu den Projekten gehören die Bezeichnung, die Art des Projektes sowie der Aufwand in Personentagen. Benutzername und Passwort lauten jeweils wiInf. Schreiben Sie ein Programm, das die Projektnummer als Eingabe erwartet und das die Projektbezeichnung, die Bezeichnung der Projektart und den Aufwand des jeweiligen Projektes ausgibt. Führen Sie alle aus Sicherheitsgründen notwendigen Prüfungen durch. Stellen Sie weiterhin client-seitig bereits sicher, dass für die Projektnummer nur Zahlen größer 0 eingegeben werden. Prüfen Sie die Grenzen für die Zahlen auch auf dem Server und verhindern Sie die Ausführung des Programms bei unerlaubten Eingaben. Benutzen Sie Klassen für den Datenbankzugriff, die serverseitigen Sicherheitsüberprüfungen und die Behandlung der Projektdaten. Das Eingabeformular und die Ausgabe dürfen Sie gerne mit CSS formatieren.

Statt `pav050` nimmst du `localhost`. In `klassen/DbFunctions.inc.php` ist das schon eingestellt, `klassen/Sicherheit.inc.php` liegt auch da. Die Klasse für die Projektdaten schreibst du selbst.

Aufruf: `http://localhost/iks/Kapitel12/Loesungen/Aufgabe_12_1/loesung.php`

Testwerte:

| Eingabe | Ausgabe |
|---|---|
| `1` | Restrukturierung der Website, Entwicklungsprojekt, 25 Personentage |
| `5` | Umzug \<b>Rechenzentrum\</b>, Marketingprojekt, 15 Personentage (Tags sichtbar, **nichts fett**) |
| `6` | Git für Einsteiger, Let's Learn, 3 Personentage |
| `99` | Hinweis, dass es das Projekt nicht gibt, **keine Warnung** |
| leer, `0`, `-1` | Browser weist ab |
| leer, `0`, `-1`, mit `novalidate` | **Unzulässige Eingabe** |
| manipuliert: `1 or 1 = 1` | **Unzulässige Eingabe** |

Für den letzten Test in Firefox: Rechtsklick auf das Feld → **Untersuchen**, `type="number"` in `type="text"` ändern und `novalidate` ins `<form>` schreiben.

### Aufgabe 12.2: Projekte einer Projektart

Ordner `Aufgabe_12_2/`

> Schreiben Sie ein Programm, das die Bezeichnung einer Projektart als Text erwartet. Geben Sie alle Projekte dieser Projektart in einer Tabelle mit Projektnummer, Bezeichnung und Aufwand aus. Geben Sie unter der Tabelle den gesamten Aufwand aller angezeigten Projekte in Personentagen aus. Die Eingabe ist verpflichtend und darf höchstens 50 Zeichen lang sein. Prüfen Sie dies auch auf dem Server. Gibt es zu der Eingabe keine Projekte, soll ein Hinweis erscheinen. Führen Sie alle aus Sicherheitsgründen notwendigen Prüfungen durch und benutzen Sie Klassen für den Datenbankzugriff und die Behandlung der Projektdaten.

Kopier zuerst deine Klassen aus 12.1:

```bash
cd ~/eclipse-workspace/IKSY1/Kapitel12/Loesungen
cp -r Aufgabe_12_1/klassen Aufgabe_12_2/
```

Binde nur die Klassen ein, die du wirklich benutzt.

Aufruf: `http://localhost/iks/Kapitel12/Loesungen/Aufgabe_12_2/loesung.php`

| Eingabe | Ausgabe |
|---|---|
| `Entwicklungsprojekt` | Projekte 1 und 4, gesamt **30** Personentage |
| `Marketingprojekt` | Projekte 2, 3 und 5, gesamt **29**, nichts fett |
| `marketingprojekt` | dasselbe, die Datenbank achtet hier nicht auf Groß-/Kleinschreibung |
| `Let's Learn` | Projekt 6, gesamt **3**, kein Absturz und kein `\` in der Ausgabe |
| `Marketing` | Hinweis: keine Projekte gefunden |
| `x' or 1 = 1 #` | Hinweis: keine Projekte gefunden |
| leer oder nur Leerzeichen, mit `novalidate` | **Unzulässige Eingabe** |

### Aufgabe 12.3: Klausur_Vorlage mit Datenbank

Ordner `Klausur_Vorlage/`

Bau die Datenbank in deine Vorlage ein, damit du in der Klausur nur noch Namen ändern musst:

1. `DbFunctions.inc.php` und `Projekt.inc.php` aus 12.1 nach `Klausur_Vorlage/klassen/` kopieren.
2. In `Projekt` eine Funktion ergänzen, die alle Projekte als Nummer → Bezeichnung zurückgibt.
3. Im Formular eine Auswahlliste **Projekt** ergänzen, gefüllt aus der Datenbank. Aufbau wie in 11.1, nur kommt das Array jetzt aus der Datenbank.
4. In PHP prüfen, ob es das gewählte Projekt gibt.
5. Der Ergebnissatz heißt jetzt: `Projekt Marktanalyse: Das Ergebnis ist 10.` Er soll auf der Webseite und im PDF richtig erscheinen.

Aufruf: `http://localhost/iks/Klausur_Vorlage/loesung.php`

| Projekt | Zahl | Ausgabe |
|---|---|---|
| Liste aufklappen | | sechs Projekte, bei Nummer 5 sind die Tags sichtbar |
| Git für Einsteiger | `5` | **Projekt Git für Einsteiger: Das Ergebnis ist 10.** |
| Git für Einsteiger, als PDF | `5` | derselbe Satz, mit `ü`, nicht mit `&uuml;` |
| Umzug \<b>Rechenzentrum\</b> | `5` | Tags sichtbar, nichts fett, auch im PDF |
| nichts gewählt, mit `novalidate` | `5` | **Unzulässige Eingabe** |
| manipulierter Wert `99` | `5` | **Unzulässige Eingabe**, keine Warnung |

---

Wenn du fertig bist (gern nach jeder Aufgabe), lade deinen Stand hoch und schreib mir „fertig“ im Thread:

```bash
cd ~/eclipse-workspace/IKSY1
git add Kapitel12 Klausur_Vorlage
git commit -m "Aufgabe 12.1 bearbeitet"
git push
```

Ich teste deine Lösung mit den Werten oben, korrigiere sie und erkläre Fehler. Erst danach gibt es eine Musterlösung.

---

## Spickzettel Kapitel 12 (für die Klausur-Mappe)

### Reihenfolge in der Klausur

1. `.sql` in phpMyAdmin importieren, Tabellen und Spaltennamen ansehen.
2. In `DbFunctions` zwei Zeilen anpassen: `mysqli_connect('localhost', 'wiInf', 'wiInf')` und `use wiInf_...`
3. Abfrage in phpMyAdmin testen.
4. Klasse für die Tabelle schreiben, in `loesung.php` aufrufen.

### Tabellenklasse

```php
class Kunde
{
    public static function holeAlleKunden($link) {                  // für die Auswahlliste
        $query = "Select KundeNr, Name from Kunde";
        return DbFunctions::getHash($link, $query);
    }

    public static function holeKunde($link, $kundennummer) {        // eine Zeile, Zahl
        $query = "Select Name, Rabatt from Kunde where KundeNr = $kundennummer";
        return DbFunctions::getHashFromFirstRow($link, $query);
    }

    public static function holeRabattVonName($link, $name) {        // ein Wert, Text mit ' '
        $query = "Select Rabatt from Kunde where Name = '$name'";
        return DbFunctions::getFirstFieldOfResult($link, $query);
    }

    public static function fuegeEin($link, $name, $rabatt) {        // neue Zeile
        $query = "insert into Kunde (Name, Rabatt) values ('$name', $rabatt)";
        DbFunctions::executeQuery($link, $query);
    }
}
```

### Welche Funktion?

| Ergebnis | Funktion |
|---|---|
| ein Wert | `getFirstFieldOfResult` |
| eine Zeile | `getHashFromFirstRow` |
| Nummer → Name | `getHash` |
| ganze Tabelle | `getAssociativeResultArray` |
| `insert` | `executeQuery` |

Nichts gefunden: immer `null`.

### In loesung.php

```php
require_once("./klassen/DbFunctions.inc.php");
require_once("./klassen/Sicherheit.inc.php");
require_once("./klassen/Kunde.inc.php");

$kundennummer = $_POST["kundennummer"];
if(!Sicherheit::isNumericalMin($kundennummer, MIN_KUNDENNUMMER)) {      // 1. prüfen
    $smarty->assign("fehler", true);
} else {
    $link = DbFunctions::connectWithDatabase();                         // 2. verbinden
    $kunde = Kunde::holeKunde($link, $kundennummer);                    // 3. holen
    if(is_null($kunde)) {                                               // 4. gefunden?
        $smarty->assign("keinKunde", true);
    } else {
        $smarty->assign("name", htmlentities($kunde["Name"]));          // 5. sicher ausgeben
    }
}
```

Text statt Zahl: `$name = trim($_POST["name"]);` prüfen, dann `DbFunctions::escape($link, $name)` an die Abfrage geben. Ausgeben mit `htmlentities($name)`, nicht den escapeten Text.

### Zwei Tabellen

```sql
Select Projekt.Bezeichnung as Projektbezeichnung, Projektart.Bezeichnung as Projektartbezeichnung
from Projekt, Projektart
where Projekt.ProjektartNr = Projektart.ProjektartNr
and Projekt.ProjektNr = $projektnummer
```

### Mehrere Zeilen

```php
foreach($kunden As $index => $kunde) {
    $kunden[$index]["Name"] = htmlentities($kunde["Name"]);
}
```

```smarty
{foreach item=kunde from=$kunden}
    <tr><td>{$kunde.KundeNr}</td><td>{$kunde.Name}</td></tr>
{/foreach}
```

### Fehlermeldungen

SQL-Fehler kommen immer als `Fatal error: Uncaught mysqli_sql_exception: …`. Wichtig ist der Text dahinter. Hilft er nicht weiter: kurz `echo $query;` in die Funktion schreiben und die Abfrage in phpMyAdmin einfügen.

| Meldung | Ursache |
|---|---|
| `Access denied for user 'wiInf'@'localhost' (using password: YES)` | Passwort oder Benutzer in `mysqli_connect` falsch |
| `Access denied … to database 'IKSYVorlesung'` | Name der Datenbank fängt nicht mit `wiInf_` an |
| `Unknown database '…'` | `.sql` nicht importiert oder Tippfehler hinter `use` |
| `getaddrinfo for pav050… failed` | noch der Hochschulserver eingetragen, `localhost` nehmen |
| `Connection refused` oder `No such file or directory` | MySQL läuft nicht: `sudo systemctl start mysql` |
| `Table '….projekt' doesn't exist` | Groß-/Kleinschreibung: Die Tabelle heißt `Projekt` |
| `Unknown column 'Marketingprojekt' in 'where clause'` | Apostrophe um den Text fehlen |
| `Unknown column 'Name' in 'field list'` | Spalte heißt anders, in phpMyAdmin nachsehen |
| `Column '…' in field list is ambiguous` | Spalte gibt es in beiden Tabellen: Tabellenname davor |
| `You have an error in your SQL syntax … near ''` | Variable ist leer, also vor der Prüfung abgefragt |
| `… near 's Learn''` | `escape` vergessen |
| `Trying to access array offset on null` | nichts gefunden, vorher `is_null` prüfen |
| `foreach() argument must be of type array\|object, null given` | nichts gefunden, vorher `is_null` prüfen |
| `Undefined array key "…"` | Spalte steht nicht im `Select` oder ist anders geschrieben |
| `Class "DbFunctions" not found` | `require_once` fehlt |
| Falscher Wert, keine Meldung | bei zwei gleichnamigen Spalten fehlt `as` |
| Viel zu viele Zeilen | `where`-Zeile zum Verbinden der Tabellen fehlt |
