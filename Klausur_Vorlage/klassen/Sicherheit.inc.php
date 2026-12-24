<?php
    class Sicherheit
    {
        public static function istZahlImBereich($wert, $minimum, $maximum) {
            return is_numeric($wert) && $wert >= $minimum && $wert <= $maximum;
        }
    }
?>