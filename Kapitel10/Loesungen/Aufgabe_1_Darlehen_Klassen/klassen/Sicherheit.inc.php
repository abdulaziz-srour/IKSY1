<?php
    class Sicherheit
    {
        public static function istZahlImBereich($wert, $minimum, $maximum) {
            return is_numeric($wert) && $wert >= $minimum && $wert <= $maximum;
        }
        
        public static function istZahlAbMinimum($wert, $minimum) {
            return is_numeric($wert) && $wert >= $minimum;
        }
    }