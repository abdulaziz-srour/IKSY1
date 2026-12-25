<?php
    class Raum
    {
        public static function holeAlleNamenundNrsAlsHash($link)
        {
            $query="Select RaumNr,
				Name
				from Raum";
            return DbFunctions::getHash($link, $query);
        }

        public static function holeNameVonNummer($link, $raumNr)
        {
            $query="Select Name
				from Raum
				where RaumNr=$raumNr";
            return DbFunctions::getFirstFieldOfResult($link, $query);
        }
    }
?>