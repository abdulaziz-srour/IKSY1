# Farben

**In den Probeklausuren stehen die Farben als Wort** („blau und gelb im Wechsel“), nicht als Zahlen. Du brauchst also je nach Stelle den englischen Namen oder die RGB-Werte.

| Wo? | Was schreibst du? | Beispiel |
|---|---|---|
| PDF (TCPDF) | drei Zahlen, 0 bis 255 | `$pdf->SetTextColor(255, 0, 0);` |
| Diagramm (SVGGraph, Kapitel 14) | englischer Name | `$colours = ['blue', 'yellow'];` |
| CSS | englischer Name oder Hexcode | `color: red;` oder `color: #FF0000;` |

## Werte

| Farbe | Name | RGB für TCPDF | Hexcode |
|---|---|---|---|
| Schwarz | `black` | `0, 0, 0` | `#000000` |
| Weiß | `white` | `255, 255, 255` | `#FFFFFF` |
| Rot | `red` | `255, 0, 0` | `#FF0000` |
| Grün | `green` | `0, 128, 0` | `#008000` |
| Blau | `blue` | `0, 0, 255` | `#0000FF` |
| Gelb | `yellow` | `255, 255, 0` | `#FFFF00` |
| Orange | `orange` | `255, 165, 0` | `#FFA500` |
| Violett | `violet` | `238, 130, 238` | `#EE82EE` |
| Lila | `purple` | `128, 0, 128` | `#800080` |
| Rosa | `pink` | `255, 192, 203` | `#FFC0CB` |
| Türkis | `turquoise` | `64, 224, 208` | `#40E0D0` |
| Braun | `brown` | `165, 42, 42` | `#A52A2A` |
| Grau | `gray` | `128, 128, 128` | `#808080` |
| Hellgrau | `lightgray` | `211, 211, 211` | `#D3D3D3` |
| Dunkelblau | `darkblue` | `0, 0, 139` | `#00008B` |
| Hellblau | `lightblue` | `173, 216, 230` | `#ADD8E6` |

Heller: alle drei Zahlen Richtung 255. Dunkler: alle drei Richtung 0. Drei gleiche Zahlen ergeben immer Grau.

## Im PDF

```php
$pdf->SetTextColor(255, 255, 255);              // Schrift weiß
$pdf->SetFillColor(0, 0, 139);                  // Hintergrund dunkelblau
$pdf->Cell(80, 8, "Produkt", 1, 1, 'L', true);  // true = Hintergrund füllen
$pdf->SetTextColor(0, 0, 0);                    // Schrift wieder schwarz
```

- Die Farbe gilt für alles, was **danach** kommt. Deshalb zurück auf Schwarz stellen.
- `SetFillColor` wirkt nur, wenn der 7. Wert in `Cell` `true` ist.
- Auf hellem Hintergrund schwarze Schrift, auf dunklem weiße.
