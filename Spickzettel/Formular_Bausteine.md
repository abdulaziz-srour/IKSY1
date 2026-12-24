# Formular-Bausteine: HTML, PHP und Ausgabe

Zum Nachschlagen in der Klausur. Baustein ins `<form>` kopieren, Namen anpassen, fertig. In die Lösung kommt nur, was die Aufgabe verlangt.

**Immer gleich:** `name` ist der Schlüssel in `$_POST`. `for` beim Label ist gleich der `id` des Feldes.

| Ich brauche | Baustein |
|---|---|
| das leere Formular drumherum | [Grundgerüst](#grundgerüst) |
| eine Zahl | [Zahl](#zahl) |
| ja oder nein, „als PDF?“ | [Checkbox](#checkbox) |
| eins aus einer Liste | [Auswahlliste](#auswahlliste) |
| eins von wenigen, alle sichtbar | [Radiobuttons](#radiobuttons) |
| einen Text | [Text](#text) |
| Datum, verstecktes Feld, Buttons | [Weitere Felder](#weitere-felder) |

---

## Grundgerüst

Template (`loesung.tpl`), alle Bausteine von unten kommen zwischen `<form>` und den Button:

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
            <label for="i_zahl">Zahl:</label>
            <input type="number" name="zahl" id="i_zahl" min="{$minZahl}" max="{$maxZahl}" required>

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

PHP dazu (`loesung.php`):

```php
<?php
    define("MIN_ZAHL", 1);
    define("MAX_ZAHL", 100);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/Sicherheit.inc.php");

    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);     // Formular anzeigen
        $smarty->assign("minZahl", MIN_ZAHL);
        $smarty->assign("maxZahl", MAX_ZAHL);
    } else {
        $zahl = $_POST["zahl"];
        $eingabeKorrekt = Sicherheit::istZahlImBereich($zahl, MIN_ZAHL, MAX_ZAHL);

        if(!$eingabeKorrekt) {
            $smarty->assign("fehler", true);
        } else {
            $ausgabeText = "Die Zahl ist " . $zahl . ".";       // hier rechnen
            $smarty->assign("ausgabeText", $ausgabeText);
        }
    }
    $smarty->display("loesung.tpl");
?>
```

- `method="POST"`: Die Werte landen in `$_POST`. Fehlt es, schickt der Browser GET, und es erscheint wieder nur das leere Formular.
- `action="{$PHP_SELF}"`: Das Formular schickt an dieselbe Seite.
- Der Button braucht `type="submit"` und muss **im** `<form>` stehen, die Felder auch.
- Der Pfad zur `formular.css` muss zum Ordner passen. In der `Klausur_Vorlage` liegt sie in `css/`.

---

## Zahl

```html
<label for="i_anzahl">Anzahl:</label>
<input type="number" name="anzahl" id="i_anzahl" min="{$minAnzahl}" max="{$maxAnzahl}" required>
```

Kommazahlen erlauben: `step="0.01"` ergänzen.

```php
$anzahl = $_POST["anzahl"];
$eingabeKorrekt = Sicherheit::istZahlImBereich($anzahl, MIN_ANZAHL, MAX_ANZAHL);
```

---

## Checkbox

```html
<label for="i_pdf">Ausgabe als PDF?</label>
<input type="checkbox" name="pdf" id="i_pdf" value="ja">
```

```php
$pdfGewuenscht = isset($_POST["pdf"]);      // true oder false
```

- Nicht angehakt heißt: Der Schlüssel **fehlt** in `$_POST`. Deshalb `isset` und nicht `$_POST["pdf"]`.
- Kein `required`, sonst muss man sie anhaken.
- Schon angehakt anzeigen: `checked` ergänzen.

Im Template ausgeben:

```smarty
{if $bindungGewuenscht}ja{else}nein{/if}
```

---

## Auswahlliste

```html
<label for="i_format">Papierformat:</label>
<select name="format" id="i_format" required>
    <option value="">bitte wählen</option>
    <option value="a4">A4</option>
    <option value="a3">A3</option>
</select>
```

`value` kommt in PHP an, der Text dazwischen ist nur für den Benutzer. Vorauswahl: `selected` bei einer `option`.

```php
$format = $_POST["format"];
switch($format) {
    case "a4":
        $preisProSeite = PREIS_A4;
        break;
    case "a3":
        $preisProSeite = PREIS_A3;
        break;
    default:
        $eingabeKorrekt = false;            // Manipulation abfangen
}
```

---

## Radiobuttons

```html
<input type="radio" name="team" id="i_klein" value="klein" checked>
<label for="i_klein">klein</label>
<input type="radio" name="team" id="i_gross" value="gross">
<label for="i_gross">groß</label>
```

Alle haben **denselben `name`**, aber verschiedene `id` und `value`.

```php
$team = isset($_POST["team"]) ? $_POST["team"] : "";   // nichts gewählt = Schlüssel fehlt
```

Danach mit `switch` und `default` prüfen, wie bei der Auswahlliste.

---

## Text

```html
<label for="i_name">Name:</label>
<input type="text" name="name" id="i_name" maxlength="30" required>
```

Nur bestimmte Wörter erlauben: `pattern="klein|mittel|groß" title="klein, mittel oder groß"`.
Fünfstellige PLZ: `pattern="[0-9]{literal}{5}{/literal}" title="5 Ziffern"`. `{literal}` braucht man nur im Smarty-Template, in einer `.html`-Datei steht einfach `[0-9]{5}`.

```php
$name = trim($_POST["name"]);
$eingabeKorrekt = $eingabeKorrekt && $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;
$smarty->assign("name", htmlentities($name));    // Text vom Benutzer nie ungeschützt ausgeben
```

---

## Weitere Felder

```html
<label for="i_datum">Datum:</label>
<input type="date" name="datum" id="i_datum" required>     <!-- kommt als 2027-02-15 an -->

<input type="hidden" name="nummer" value="{$nummer}">      <!-- unsichtbar, wird mitgeschickt -->

<button type="submit">Berechnen</button>
<button type="reset">Zurücksetzen</button>
```

---

## Mehrere Prüfungen verbinden

```php
$eingabeKorrekt = Sicherheit::istZahlImBereich($anzahl, MIN_ANZAHL, MAX_ANZAHL);
$eingabeKorrekt = $eingabeKorrekt && $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;
```

- Nur die **erste** Prüfung hat ein einfaches `=`. Alle weiteren beginnen mit `$eingabeKorrekt && …`, sonst überschreiben sie einen früheren Fehler.
- Ein `switch` mit `$eingabeKorrekt = false` im `default` kommt **nach** der ersten Prüfung.
- Erst **nach** allen Prüfungen `if(!$eingabeKorrekt)`, und gerechnet wird nur im `else`.

---

## Typische Fehler

| Problem | Ursache |
|---|---|
| Wert kommt in PHP nicht an | `name` fehlt, nur `id` ist da |
| `Undefined array key "pdf"` | Checkbox nicht angehakt, `isset` benutzen |
| Beide Radiobuttons lassen sich anwählen | `name` ist verschieden |
| Klick auf die Beschriftung tut nichts | `for` und `id` sind verschieden |
| Formularprüfung in PHP testen | kurz `novalidate` ins `<form>` schreiben |

Vollständiges Beispiel mit Zahl, Auswahlliste und Checkbox: `Kapitel8/Loesungen/Aufgabe_8_5_copyshop/`. Text und Radiobuttons: `Kapitel3/`.
