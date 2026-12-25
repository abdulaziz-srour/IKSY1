<?php
    class Projekt
    // `ProjektNr`, `Bezeichnung`, `ProjektartNr`, `AufwandTage`
    {
        public static function getProjektByNr($link, $projektNr) {
            $query = "SELECT Projekt.ProjektNr, Projekt.Bezeichnung as Projektbezeichnung,
                    Projektart.Bezeichnung as Projektartbezeichnung, Projekt.AufwandTage
                    FROM Projekt
                    join Projektart on Projekt.ProjektartNr = Projektart.ProjektartNr
                    WHERE ProjektNr = $projektNr";
            return DbFunctions::getHashFromFirstRow($link, $query);
        }
    }
?>