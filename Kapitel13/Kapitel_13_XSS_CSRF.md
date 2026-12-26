# Kapitel 13: XSS und CSRF

Skript `phpScript.pdf`, Seiten 156–165 · Beispiele: `Kapitel13/Vorlesungsmaterialien` · Aufgaben 13.1 bis 13.3

So gehst du vor: Erst die Vorbereitung, dann Teil A bis C lesen und die „Selbst ausprobieren“-Schritte machen. Danach löst du in Teil D die Aufgaben.

| Block (1,5 h) | Inhalt |
|---|---|
| 1 | Vorbereitung, Teil A bis C, Aufgabe 13.1 anfangen |
| 2 | Aufgabe 13.1 fertig, dann 13.2 |
| 3 | Aufgabe 13.3 |

**Warum dieses Kapitel wichtig ist:** In **allen sieben Probeklausuren** steht der Satz „Sichern Sie die Ausgabe gegen XSS und CSRF ab!“. Die Lösung ist jedes Mal dieselbe: `htmlentities` bei jeder Ausgabe und rund zehn Zeilen für das Token. Der Dozent empfiehlt, deine Lösung zu 13.1 als Vorlage für alle weiteren Aufgaben zu nehmen.

---

## Vorbereitung

1. In der VM im Terminal:
   ```bash
   cd ~/eclipse-workspace/IKSY1
   git pull
   for ordner in Kapitel13/Vorlesungsmaterialien Kapitel13/Loesungen/Aufgabe_*; do
     mkdir -p "$ordner/smarty/templates_c"
     chmod 777 "$ordner/smarty/templates_c"
     composer install --working-dir="$ordner"
   done
   ```
2. In Eclipse `IKSY1` markieren, **F5**.
3. **Keine neue Datenbank nötig.** Du brauchst `wiInf_IKSYVorlesung` und `wiInf_Projekt` aus Kapitel 12. Zum Zurücksetzen die Datei aus `Kapitel12/sql/` neu importieren.
4. Test: `http://localhost/iks/Kapitel13/Vorlesungsmaterialien/gaestebuch.php` zeigt ein Formular und darunter fünf Einträge.

**Was an den Beispielen anders ist als beim Prof:** `localhost` statt `pav050`, angepasste Pfade zu CSS und Schadseite. Die Anmeldung liest das Passwort aus `PasswortNeu`, weil in deiner Tabelle dort der passende Hash steht. `SmartyEscaped` und `CallbackFunctions` fehlen, sie laufen mit der aktuellen Smarty-Version nicht und kommen im Skript nicht vor.

Was schon da ist:

```
Kapitel13/
├── Vorlesungsmaterialien/     Gästebuch, dazu CSRF/ mit Anmeldung und Schadseiten
└── Loesungen/
    ├── Aufgabe_13_1/          Kopie deiner fertigen Lösung 12.1 zum Weiterbauen
    └── Aufgabe_13_2/          nur das Gerüst mit DbFunctions
```

Fehler und Ungenauigkeiten im Skript und in den Original-Dateien:

| Wo | Was nicht stimmt |
|---|---|
| Skript S. 164, `userEinfuegenAbgesichert.php` | **Wichtig:** Öffnest du das Formular zum zweiten Mal, ist `$csrfToken` nicht gesetzt. Es kommt eine Warnung, das Token ist leer und das Abschicken schlägt fehl. Richtig: `assign("csrfToken", $_SESSION["csrfToken"])`. |
| `gaestebuch.php`, `gaestebuchRichtig.php` | Ist das Gästebuch leer, stürzt die Seite ab: `count()` kann mit `null` nichts anfangen. Mit `is_null` prüfen. |
| `Gaestebuch.inc.php` | `getHash` nimmt den Namen als Schlüssel. Schreibt jemand zweimal, sieht man nur den letzten Eintrag. Besser `getAssociativeResultArray`. |
| Skript S. 161 oben | Die Schleife schreibt in `$gaestebuchEintragHash` zurück. Ein Name mit HTML-Tags bliebe dann zusätzlich ungeschützt drin. Richtig steht es auf S. 160 mit einem neuen Array. |
| Skript S. 160, Beispiel 13.6 | Die Backslashes vor den Apostrophen müssen weg. |
| Skript S. 162 | Verweist auf Beispiel 13.11, gemeint ist 13.8. |
| Musterlösung 13.1 | Ein Projekt, das es nicht gibt (`99`), führt zu vier Warnungen und „0 Euro“. `DEFINE` steht in der Funktion statt oben in der Datei. |

---

## Teil A: XSS (S. 156–161)

**XSS** heißt: Jemand gibt HTML oder JavaScript ein, und deine Seite gibt es ungeprüft wieder aus. Der Browser **aller** Besucher führt es dann aus. Beispiel Gästebuch: Der Angreifer schreibt einen Eintrag mit `<script>`, der Server speichert ihn, und jeder Besucher bekommt ihn geschickt.

`DbFunctions::escape` hilft dagegen **nicht**. Es schützt nur die Datenbank, nicht den Browser.

### Die Lösung: htmlentities

```php
$smarty->assign("name", htmlentities($kunde["Name"]));
```

| Zeichen | wird zu |
|---|---|
| `<` | `&lt;` |
| `>` | `&gt;` |
| `"` | `&quot;` |
| `'` | `&#039;` |
| `ü` | `&uuml;` |

Der Browser zeigt die Zeichen wieder normal an, führt sie aber nicht mehr aus.

**Was muss durch `htmlentities`?**

| Ausgabe | `htmlentities`? |
|---|---|
| Text aus der Datenbank | **immer** |
| Text aus `$_POST` | **immer** |
| Texte in der Auswahlliste | ja, wenn du sie mit `foreach` baust. `{html_options}` macht es selbst |
| geprüfte oder berechnete Zahlen | nicht nötig, schadet aber nicht |
| **PDF** | **nein**, sonst steht dort `f&uuml;r` |
| Werte, die in die Datenbank gehen | nein, dafür ist `escape` da |

Mehrere Zeilen gehen wie in Kapitel 12 mit `foreach` und `$kunden[$index]["Name"] = htmlentities($kunde["Name"]);`.

### nl2br: Zeilenumbrüche erhalten

HTML ignoriert Zeilenumbrüche aus einer `<textarea>`. `nl2br` setzt `<br />` davor. Das ist kein Schutz, nur schönere Ausgabe:

```php
$text = nl2br(htmlentities($text));      // richtig
$text = htmlentities(nl2br($text));      // falsch: <br /> erscheint als Text
```

**Merke:** Erst schützen (innen), dann `<br />` einfügen (außen).

### Nach dem Speichern: header("Location: …")

```php
Gaestebuch::insert($link, $name, $eintrag);
header("Location: " . $_SERVER['PHP_SELF']);
exit();
```

`header` schickt den Browser auf die Seite zurück, diesmal mit GET. Ohne diese Zeile würde `F5` den Eintrag noch einmal speichern. Davor darf nichts ausgegeben werden, danach kommt immer `exit()`. Du kennst es vom Login aus 11.3.

### Selbst ausprobieren

1. `gaestebuch.php` öffnen und eintragen, Name `Test`:
   ```html
   <script>alert("Na so was");</script>
   ```
   Es geht ein Fenster auf, und zwar bei **jedem** Aufruf der Seite.
2. Jetzt `gaestebuchRichtig.php` öffnen: gleiche Daten, aber der Code steht nur als Text da. Mit `Strg+U` siehst du `&lt;script&gt;`.
3. In `gaestebuch.php` eintragen, Name `Test2`, Text `<b>fett</b>`. Vergleiche beide Seiten.
4. Datenbank zurücksetzen: `wiInf_IKSYVorlesung.sql` neu importieren.

---

## Teil B: CSRF (S. 161–165)

**CSRF** heißt: Eine fremde Seite schickt heimlich ein Formular an **deine** Anwendung ab, während du dort angemeldet bist. Dein Browser schickt den Session-Cookie automatisch mit, deshalb hält der Server die Anfrage für echt.

Im Beispiel ist der Admin angemeldet und öffnet `userE2.html`. Diese Seite enthält eine Kopie des Formulars mit versteckten Feldern und schickt es beim Laden selbst ab. Schon gibt es einen neuen Benutzer.

### Die Lösung: ein Token

Der Server denkt sich eine lange Zufallszahl aus. Er merkt sie sich in der Session **und** schreibt sie versteckt ins Formular. Beim Abschicken müssen beide gleich sein. Der Angreifer kann das Formular nachbauen, aber das Token kennt er nicht.

**1. Ganz oben in `loesung.php`**, vor allem anderen:

```php
session_start();
```

**2. Im GET-Zweig**, wenn das Formular angezeigt wird:

```php
if(!isset($_SESSION["csrfToken"])) {
    $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
}
$smarty->assign("csrfToken", $_SESSION["csrfToken"]);
```

**3. Im Template**, direkt nach `<form …>`:

```smarty
<input type="hidden" name="csrfToken" value="{$csrfToken}">
```

**4. Im POST-Zweig als Allererstes**, noch vor der Prüfung der Eingaben:

```php
if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
    unset($_SESSION["csrfToken"]);
    die("CSRF Token ungültig!");
}
```

- `random_bytes(64)` liefert 64 zufällige Bytes, `bin2hex` macht daraus 128 lesbare Zeichen.
- `die("…")` gibt den Text aus und beendet das Programm, wie `exit("…")`.
- **`assign` steht nach dem `if`, nicht darin.** Sonst fehlt das Token beim zweiten Öffnen, genau der Fehler aus dem Skript.
- `isset` kommt zuerst: Fehlt ein Wert, bricht `||` ab, bevor verglichen wird, wie in Java.
- Das Token bleibt für die ganze Session gleich. So funktionieren der Zurück-Knopf und mehrere Tabs.

### Selbst ausprobieren

Diese Adressen beginnen mit `http://localhost/iks/Kapitel13/Vorlesungsmaterialien/CSRF/`. Nimm **immer `localhost`**, nicht `127.0.0.1`, sonst fehlt der Session-Cookie.

| Schritt | Seite | Ergebnis |
|---|---|---|
| 1 | `anmeldung.php` mit `admin` / `admin123` | Formular „User einfügen“ |
| 2 | `userE2.html` | Du siehst nur „Toll“. In phpMyAdmin steht in der Tabelle `User` jetzt `ooooo`: **Der Angriff hat geklappt.** |
| 3 | `userE2Abgesichert.html` | Kein weiterer Benutzer. Meistens siehst du „CSRF Token ungültig!“ |
| 4 | `userEinfuegenAbgesichert.php` **zweimal** laden | beim zweiten Mal `Undefined variable $csrfToken` |

Repariere Schritt 4 mit der Zeile aus Punkt 2 oben. Danach muss das Formular auch beim zweiten Öffnen funktionieren.

Das probierst du nur auf deinem eigenen Rechner aus.

---

## Teil C: Alle Schutzfunktionen im Überblick

| Gefahr | Wo? | Schutz |
|---|---|---|
| **SQL-Injection**, Zahl | vor der Abfrage | `Sicherheit::isNumericalMin` oder `isNumericalInBoundary` |
| **SQL-Injection**, Text | vor der Abfrage | `DbFunctions::escape` und Apostrophe im SQL |
| **XSS** | bei der Ausgabe | `htmlentities` |
| **CSRF** | ganz am Anfang von POST | Token vergleichen |

Die Reihenfolge im POST-Zweig ist immer: **Token prüfen, Eingaben prüfen, Datenbank, rechnen, sicher ausgeben.**

---

## Teil D: Aufgaben

Alle Lösungen in `~/eclipse-workspace/IKSY1/Kapitel13/Loesungen/`. Bewertet wird wie in der Klausur.

| Aufgabe | Thema | Nummer im Skript | Ordner |
|---|---|---|---|
| **13.1** | Projektkosten mit Auswahlliste, XSS, CSRF | 13.1 | `Aufgabe_13_1/` |
| **13.2** | Eigenes Gästebuch, sicher | steht nicht im Skript | `Aufgabe_13_2/` |
| **13.3** | `Klausur_Vorlage` mit CSRF-Schutz | steht nicht im Skript | `Klausur_Vorlage/` |

13.2 übt, was in 13.1 fehlt: Text speichern und mehrere Zeilen sicher ausgeben.

### Aufgabe 13.1: Projektkosten

Ordner `Aufgabe_13_1/`, darin liegt schon deine Lösung zu 12.1.

> Entwickeln Sie Aufgabe 12.1 weiter. Realisieren Sie die Eingabe nun nicht mehr über ein Textfeld, in das die Projektnummer eingegeben wird, sondern über ein Dropdownmenü. Dieses soll die Namen der Projekte anzeigen und aus der Datenbank befüllt werden. Die Kosten pro Tag betragen 750 Euro. Ab einem Projektaufwand von 10 Personentagen fallen zusätzlich Verwaltungskosten in Höhe von 10% des Projektaufwandes an. Legen Sie die relevanten Werte auf Konstanten und erweitern Sie die Ausgabe um die Kosten des Projektes. Sichern Sie die Anwendung gegen XSS und CSRF ab!

Aufruf: `http://localhost/iks/Kapitel13/Loesungen/Aufgabe_13_1/loesung.php`

| Projekt | Tage | Kosten |
|---|---|---|
| Restrukturierung der Website | 25 | **20.625,00 €** |
| Onlinekampagne | 4 | **3.000,00 €** |
| Marktanalyse | 10 | **8.250,00 €** (Grenzfall) |
| Restrukturierung Adressdatenbank | 5 | **3.750,00 €** |
| Umzug \<b>Rechenzentrum\</b> | 15 | **12.375,00 €**, Tags sichtbar, nichts fett, auch in der Liste |
| Git für Einsteiger | 3 | **2.250,00 €** |

| Test | Ergebnis |
|---|---|
| nichts gewählt | Browser weist ab, mit `novalidate`: Fehlermeldung |
| Wert einer `<option>` auf `99` geändert | Fehlermeldung oder „kein Projekt gefunden“, **keine Warnung** |
| Wert des Tokens geändert | **CSRF Token ungültig!** |
| Formular zweimal laden, dann abschicken | funktioniert ohne Warnung |

Werte änderst du in Firefox mit Rechtsklick → **Untersuchen**. Das Token steht im `<input type="hidden">` direkt unter dem `<form>`.

### Aufgabe 13.2: Gästebuch

Ordner `Aufgabe_13_2/`

> Für die Webseite eines Vereins soll ein Gästebuch erstellt werden. Eingegeben werden der Name und der Eintrag in einem mehrzeiligen Textfeld. Beide Felder sind verpflichtend. Der Name darf höchstens 50, der Eintrag höchstens 500 Zeichen lang sein. Prüfen Sie dies auch auf dem Server und verhindern Sie das Speichern bei unerlaubten Eingaben. Die Einträge werden in der Datenbank wiInf_IKSYVorlesung in der Tabelle gaestebuch gespeichert. Unter dem Eingabeformular werden alle Einträge mit Name und Eintrag in einer Tabelle dargestellt, der neueste Eintrag steht oben. Zeilenumbrüche im Eintrag bleiben erhalten. Gibt es noch keinen Eintrag, soll ein Hinweis erscheinen. Nach dem Speichern wird wieder das Formular mit allen Einträgen angezeigt. Die Grenzen werden auf Konstanten gespeichert. Für den Zugriff auf die Tabelle erstellen Sie eine Klasse Gaestebuch. Sichern Sie die Anwendung gegen SQL-Injection, XSS und CSRF ab!

`klassen/DbFunctions.inc.php` ist schon auf `wiInf_IKSYVorlesung` eingestellt. `loesung.php`, die Klasse und das Template schreibst du selbst.

Aufruf: `http://localhost/iks/Kapitel13/Loesungen/Aufgabe_13_2/loesung.php`

| Name | Eintrag | Ergebnis |
|---|---|---|
| – | Seite nur öffnen | fünf Einträge, `Fan` oben, `Hans` unten |
| `O'Neil` | `Schöner Verein` | steht oben, kein Absturz, kein `\` |
| `Fan` | zwei Zeilen Text | zwei Zeilen, und **der alte Eintrag von `Fan` ist noch da** |
| `Test` | `<script>alert("Na so was");</script>` | Code als Text sichtbar, kein Fenster |
| `<b>Test</b>` | `Hallo` | Tags sichtbar, nichts fett |
| nur Leerzeichen | `Hallo` | **Unzulässige Eingabe**, nichts gespeichert |
| 51 Zeichen, ohne `maxlength` im Formular | `Hallo` | **Unzulässige Eingabe**, nichts gespeichert |
| `Test` | 501 Zeichen, ohne `maxlength` im Formular | **Unzulässige Eingabe**, nichts gespeichert |
| beliebig, Token geändert | beliebig | **CSRF Token ungültig!**, nichts gespeichert |

- Nach dem Speichern `F5` drücken: Der Eintrag darf nicht doppelt erscheinen.
- Leeres Gästebuch: in phpMyAdmin bei `gaestebuch` auf **Leeren** klicken. Der Hinweis muss ohne Warnung erscheinen. Danach die `.sql` neu importieren.

### Aufgabe 13.3: Klausur_Vorlage mit CSRF-Schutz

Ordner `Klausur_Vorlage/`

Bau das Token in deine Vorlage ein, denn du brauchst es in jeder Klausuraufgabe:

1. Die vier Bausteine aus Teil B einsetzen.
2. Nachsehen, dass jeder Text auf der Webseite durch `htmlentities` geht und das PDF ohne bleibt.

Aufruf: `http://localhost/iks/Klausur_Vorlage/loesung.php`

| Test | Ergebnis |
|---|---|
| Git für Einsteiger, `5` | **Projekt Git für Einsteiger: Das Ergebnis ist 10.** |
| dasselbe als PDF | derselbe Satz, mit `ü` |
| nach dem PDF im Browser zurück und noch einmal abschicken | funktioniert |
| Umzug \<b>Rechenzentrum\</b>, `5` | Tags sichtbar, nichts fett |
| Token geändert | **CSRF Token ungültig!**, auch wenn PDF angehakt ist |

---

Wenn du fertig bist (gern nach jeder Aufgabe), lade deinen Stand hoch und schreib mir „fertig“ im Thread:

```bash
cd ~/eclipse-workspace/IKSY1
git add Kapitel13 Klausur_Vorlage
git commit -m "Aufgabe 13.1 bearbeitet"
git push
```

Ich teste deine Lösung mit den Werten oben, korrigiere sie und erkläre Fehler. Erst danach gibt es eine Musterlösung.

---

## Spickzettel Kapitel 13 (für die Klausur-Mappe)

### CSRF: vier Stellen

```php
session_start();                                              // 1. ganz oben in loesung.php

// 2. GET-Zweig
if(!isset($_SESSION["csrfToken"])) {
    $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
}
$smarty->assign("csrfToken", $_SESSION["csrfToken"]);         // nach dem if, nicht darin
```

```smarty
<input type="hidden" name="csrfToken" value="{$csrfToken}">   {* 3. direkt nach <form> *}
```

```php
// 4. POST-Zweig, als Erstes
if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
    unset($_SESSION["csrfToken"]);
    die("CSRF Token ungültig!");
}
```

### XSS

```php
$smarty->assign("name", htmlentities($kunde["Name"]));        // ein Text

foreach($kunden As $index => $kunde) {                        // mehrere Zeilen
    $kunden[$index]["Name"] = htmlentities($kunde["Name"]);
}

foreach($projekte As $nummer => $bezeichnung) {               // Auswahlliste aus getHash
    $projekte[$nummer] = htmlentities($bezeichnung);
}

$text = nl2br(htmlentities($text));                           // mit Zeilenumbrüchen
```

Webseite **mit** `htmlentities`, PDF und Datenbank **ohne**.

### Speichern und Seite neu laden

```php
Gaestebuch::insert($link, DbFunctions::escape($link, $name), DbFunctions::escape($link, $eintrag));
header("Location: " . $_SERVER['PHP_SELF']);
exit();
```

### Fehlermeldungen

| Meldung | Ursache |
|---|---|
| `CSRF Token ungültig!` bei **jedem** Abschicken | `session_start()` fehlt (**keine** Warnung!), oder das versteckte Feld fehlt, steht außerhalb von `<form>` oder heißt anders, oder `assign("csrfToken", …)` fehlt (`Strg+U`: `value=""`, ebenfalls ohne Warnung) |
| `CSRF Token ungültig!` nur manchmal | Session abgelaufen oder Seite über `127.0.0.1` statt `localhost` geöffnet: Formular neu laden |
| `Undefined variable $csrfToken` in der PHP-Datei | `$csrfToken` nur im `if` gesetzt. `$_SESSION["csrfToken"]` übergeben |
| `Session cannot be started after headers have already been sent` | Ausgabe vor `session_start()` |
| `Cannot modify header information - headers already sent` | Ausgabe oder Warnung vor `header("Location: …")` |
| `count(): Argument #1 … null given` | nichts gefunden, `is_null` statt `count` nehmen |
| `htmlentities(): Argument #1 … must be of type string, array given` | ganzes Array übergeben, mit `foreach` einzeln umwandeln |
| `Cannot access offset of type string on string` in `…loesung.tpl.php` | `from="{$liste}"` statt `from=$liste` im `foreach`, oder die Liste kommt aus `getHash` statt aus `getAssociativeResultArray` |
| `Incorrect string value: '\xF0…'` | Emoji eingegeben, diese Tabelle kann keine speichern |
| `&uuml;` oder `&lt;` sichtbar | `htmlentities` doppelt oder im PDF benutzt |
| `<br />` als Text sichtbar | `nl2br` gehört außen: `nl2br(htmlentities($text))` |
