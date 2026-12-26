# Formular-Bausteine: HTML, PHP und Ausgabe

Ablauf in der Klausur: [Grundgerüst](#grundgerüst) kopieren, Felder einsetzen, Namen anpassen, Prüfungen ergänzen.

| Ich brauche | Baustein | Prüfung in PHP |
|---|---|---|
| eine Zahl | [Zahl](#zahl) | `Sicherheit::istZahlImBereich($zahl, MIN, MAX)` |
| einen Text | [Text](#text) | `$name != "" && mb_strlen($name) <= MAX_LAENGE` |
| mehrzeiligen Text | [Mehrzeiliger Text](#mehrzeiliger-text) | wie Text |
| eins aus einer Liste | [Auswahlliste](#auswahlliste) | `isset($liste[$auswahl])` oder `switch` mit `default` |
| ja oder nein, „als PDF?“ | [Checkbox](#checkbox) | keine, nur `isset($_POST["pdf"])` |
| eins von wenigen, alle sichtbar | [Radiobuttons](#radiobuttons) | `isset`, dann wie Auswahlliste |
| Datum, Passwort, verstecktes Feld | [Weitere Felder](#weitere-felder) | je nach Feld |

**Gilt für alle Felder:**

- `name` ist der Schlüssel in `$_POST`. Ohne `name` kommt nichts an.
- `for` beim Label ist gleich der `id` des Feldes.
- Immer **doppelt prüfen**: im HTML (`required`, `min`, `max`) und in PHP.

---

## Grundgerüst

`loesung.tpl`:

```smarty
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Titel</title>
    <link rel="stylesheet" type="text/css" href="css/formular.css">
</head>
<body>
    <h2>Überschrift</h2>
    {if isset($PHP_SELF)}
        <form method="POST" action="{$PHP_SELF}">
            <!-- hier die Felder -->
            <button type="submit">Abschicken</button>
        </form>
    {else}
        {if isset($fehler)}
            <p>Unzulässige Eingabe.</p>
        {else}
            <p>{$ausgabeText}</p>
        {/if}
        <a href="loesung.php">Neue Eingabe</a>
    {/if}
</body>
</html>
```

`loesung.php`:

```php
<?php
    define("MIN_ANZAHL", 1);
    define("MAX_ANZAHL", 100);
    define("MAX_LAENGE_NAME", 30);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/Sicherheit.inc.php");

    // Arrays für Auswahllisten hier, vor dem if

    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        $smarty->assign("minAnzahl", MIN_ANZAHL);
        $smarty->assign("maxAnzahl", MAX_ANZAHL);
        $smarty->assign("maxLaengeName", MAX_LAENGE_NAME);
    } else {
        // 1. Werte holen
        $anzahl = $_POST["anzahl"];
        $name = trim($_POST["name"]);

        // 2. prüfen: mit true starten, jede Prüfung mit $eingabeKorrekt && ...
        $eingabeKorrekt = true;
        $eingabeKorrekt = $eingabeKorrekt && Sicherheit::istZahlImBereich($anzahl, MIN_ANZAHL, MAX_ANZAHL);
        $eingabeKorrekt = $eingabeKorrekt && $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;

        // 3. erst nach allen Prüfungen rechnen
        if(!$eingabeKorrekt) {
            $smarty->assign("fehler", true);
        } else {
            $ausgabeText = htmlentities($name) . " bestellt " . $anzahl . " Stück.";
            $smarty->assign("ausgabeText", $ausgabeText);
        }
    }
    $smarty->display("loesung.tpl");
?>
```

**Ein oder mehrere Felder prüfen:**

```php
// nur ein Feld: direkt zuweisen
$eingabeKorrekt = $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;

// mehrere Felder: mit true starten, jede Prüfung kann es auf false setzen
$eingabeKorrekt = true;
$eingabeKorrekt = $eingabeKorrekt && $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;
$eingabeKorrekt = $eingabeKorrekt && Sicherheit::istZahlImBereich($anzahl, MIN_ANZAHL, MAX_ANZAHL);
```

- `Undefined variable $eingabeKorrekt`: Die Zeile mit `= true` fehlt. Alle Bausteine unten gehen davon aus, dass sie da ist.
- Fehlt `$eingabeKorrekt &&` bei einer späteren Prüfung, überschreibt sie einen früheren Fehler.

---

## Zahl

```html
<label for="i_anzahl">Anzahl:</label>
<input type="number" name="anzahl" id="i_anzahl" min="{$minAnzahl}" max="{$maxAnzahl}" required>
```

```php
$anzahl = $_POST["anzahl"];
$eingabeKorrekt = $eingabeKorrekt && Sicherheit::istZahlImBereich($anzahl, MIN_ANZAHL, MAX_ANZAHL);
```

Kommazahlen erlauben: `step="0.01"` ergänzen. In PHP kommt die Zahl immer mit Punkt an (`2.5`).

---

## Text

```html
<label for="i_name">Name:</label>
<input type="text" name="name" id="i_name" maxlength="{$maxLaengeName}" required>
```

```php
$name = trim($_POST["name"]);                       // Leerzeichen am Rand weg
$eingabeKorrekt = $eingabeKorrekt && $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;
```

- **Ausgabe im HTML immer mit `htmlentities($name)`.** Im PDF ohne, sonst steht dort `&uuml;` statt `ü`.
- Nur bestimmte Wörter: `pattern="klein|mittel|groß" title="klein, mittel oder groß"`
- Fünfstellige PLZ: `pattern="[0-9]{literal}{5}{/literal}" title="5 Ziffern"`. `{literal}` nur im `.tpl`, in einer `.html`-Datei steht `[0-9]{5}`.

---

## Mehrzeiliger Text

```html
<label for="i_eintrag">Eintrag:</label>
<textarea name="eintrag" id="i_eintrag" rows="4" cols="40" maxlength="{$maxLaengeEintrag}" required></textarea>
```

```php
$eintrag = trim($_POST["eintrag"]);
$eingabeKorrekt = $eingabeKorrekt && $eintrag != "" && mb_strlen($eintrag) <= MAX_LAENGE_EINTRAG;
```

- „Höchstens 500 Zeichen“ macht `maxlength`. `rows` und `cols` sind nur die sichtbare Größe und begrenzen nichts.
- `<textarea>` braucht ein eigenes Ende-Tag und hat **kein** `type` und kein `value`. Zwischen den Tags nichts schreiben, auch kein Leerzeichen, sonst steht es im Feld.
- Ausgabe mit Zeilenumbrüchen: `nl2br(htmlentities($eintrag))`

---

## Auswahlliste

`value` kommt in PHP an, der Text dazwischen ist nur für den Benutzer. Die leere erste Option mit `required` erzwingt eine Auswahl.

### Einträge aus einem Array, mit foreach

Für viele Einträge oder Daten, die schon in einem Array stehen. Schlüssel = `value`, Wert = sichtbarer Text.

```php
// VOR dem if, denn Formular (GET) und Prüfung (POST) brauchen das Array
$kundeArray = array("00328" => "Schneider", "34223" => "Meier", "3543" => "Schmidt");
asort($kundeArray);                                 // nach Namen sortieren, Schlüssel bleiben

// im GET-Zweig
$smarty->assign("kundeArray", $kundeArray);

// im POST-Zweig
$kundennummer = $_POST["kundennummer"];
$eingabeKorrekt = $eingabeKorrekt && isset($kundeArray[$kundennummer]);
// erst im else nach der Prüfung:
$kundenname = $kundeArray[$kundennummer];
```

```smarty
<label for="i_kunde">Kunde:</label>
<select name="kundennummer" id="i_kunde" required>
    <option value="">bitte wählen</option>
    {foreach key=kundennummer item=nachname from=$kundeArray}
        <option value="{$kundennummer}">{$nachname}</option>
    {/foreach}
</select>
```

Merken: `key=` und `item=` **ohne** `$`, `from=` und die Ausgabe **mit** `$`. Nie `sort`, das ersetzt die Schlüssel durch 0, 1, 2.

### Wenige feste Einträge

```html
<label for="i_format">Papierformat:</label>
<select name="format" id="i_format" required>
    <option value="">bitte wählen</option>
    <option value="a4">A4</option>
    <option value="a3">A3</option>
</select>
```

```php
$format = $_POST["format"];
switch($format) {                                   // steht NACH der ersten Prüfung
    case "a4":
        $preisProSeite = PREIS_A4;
        break;
    case "a3":
        $preisProSeite = PREIS_A3;
        break;
    default:
        $eingabeKorrekt = false;                    // leer oder manipuliert
}
```

Vorauswahl: `selected` in die `<option>` schreiben.

---

## Checkbox

```html
<label for="i_pdf">Ausgabe als PDF?</label>
<input type="checkbox" name="pdf" id="i_pdf" value="ja">
```

```php
$pdfGewuenscht = isset($_POST["pdf"]);              // true oder false
```

- Nicht angehakt heißt: Der Schlüssel **fehlt** in `$_POST`. Deshalb `isset`.
- Kein `required`, sonst muss man sie anhaken. Vorausgewählt: `checked`.
- Im Template ausgeben: `{if $bindungGewuenscht}ja{else}nein{/if}`

---

## Radiobuttons

Alle mit **demselben `name`**, aber eigener `id` und eigenem `value`:

```html
<input type="radio" name="team" id="i_klein" value="klein" checked>
<label for="i_klein">klein</label>
<input type="radio" name="team" id="i_gross" value="gross">
<label for="i_gross">groß</label>
```

```php
$team = "";                                         // nichts gewählt: Schlüssel fehlt
if(isset($_POST["team"])) {
    $team = $_POST["team"];
}
```

Danach prüfen wie bei der Auswahlliste, mit `switch` und `default`.

---

## Weitere Felder

```html
<input type="date" name="datum" id="i_datum" required>          <!-- kommt als 2027-02-15 an -->
<input type="password" name="passwort" id="i_passwort" required>
<input type="hidden" name="nummer" value="{$nummer}">           <!-- unsichtbar, trotzdem in PHP prüfen -->
<button type="reset">Zurücksetzen</button>
```

---

## Typische Fehler

| Problem | Ursache |
|---|---|
| `Undefined array key "…"` | `name` fehlt oder ist anders geschrieben. Bei Checkbox und Radio: `isset` vergessen |
| Nach dem Abschicken wieder das leere Formular | `method="POST"` fehlt |
| Button tut nichts | steht außerhalb von `<form>` |
| Auswahlliste ist leer | `assign` für das Array fehlt im GET-Zweig oder der Name ist anders |
| Liste hat nur einen Eintrag mit dem Namen des Arrays | `$` bei `from=` fehlt |
| `Undefined variable $kundeArray` nach dem Abschicken | Array steht im GET-Zweig statt vor dem `if` |
| Alle Radiobuttons lassen sich anwählen | `name` ist verschieden |
| Klick auf die Beschriftung tut nichts | `for` und `id` sind verschieden |
| CSS fehlt | Pfad passt nicht. In der `Klausur_Vorlage` ist es `css/formular.css` |

**PHP-Prüfung testen:** kurz `novalidate` ins `<form>` schreiben, dann leer, 0, negativ und zu groß abschicken.
