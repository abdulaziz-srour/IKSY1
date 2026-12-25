<?php
    class Projektart
    {
        public static function getProjektartNrByBezeichnung($link, $bezeichnung) {
            $query = "SELECT ProjektartNr
                        FROM Projektart
                        WHERE Bezeichnung = '$bezeichnung'";
            return DbFunctions::getHashFromFirstRow($link, $query);
        }
    }
?>