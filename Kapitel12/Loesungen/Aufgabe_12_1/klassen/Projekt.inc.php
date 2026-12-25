<?php
    class Projekt
    {
        public static function getProjektByNr($link, $projektNr) {
            $query = "SELECT *
                    FROM Projekt
                    WHERE ProjektNr = $projektNr";
            return DbFunctions::getHashFromFirstRow($link, $query);
        }
    }
?>