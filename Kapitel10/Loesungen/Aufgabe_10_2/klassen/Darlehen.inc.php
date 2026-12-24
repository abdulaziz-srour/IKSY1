<?php
    class Darlehen
    {
        public static function berechneEigenkapitalquote($eigenkapital, $immobilienpreis) {
            return $eigenkapital / $immobilienpreis * 100;
        }
        
        public static function berechneDarlehensbetrag($immobilienpreis, $eigenkapital) {
            return $immobilienpreis - $eigenkapital;
        }
        
        public static function berechneMonatlicheBelastung($darlehensbetrag, $zinssatzProzent, $tilgungProzent) {
            return $darlehensbetrag * ($zinssatzProzent + $tilgungProzent) / 100 / MONATE_PRO_JAHR;
        }
    }
?>