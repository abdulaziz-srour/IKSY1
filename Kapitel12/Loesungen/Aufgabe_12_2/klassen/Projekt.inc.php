<?php
    class Projekt
    {
        public static function getProjektByNr($link, $projektNr) {
            $query = "SELECT Projekt.ProjektNr, Projekt.Bezeichnung as Projektbezeichnung,
                    Projektart.Bezeichnung as Projektartbezeichnung, Projekt.AufwandTage
                    FROM Projekt
                    join Projektart on Projekt.ProjektartNr = Projektart.ProjektartNr
                    WHERE ProjektNr = $projektNr";
            return DbFunctions::getHashFromFirstRow($link, $query);
        }
        
        public static function getProjektByProjektartNr($link, $projektartNr) {
            $query = "SELECT ProjektNr, Bezeichnung, AufwandTage
                    FROM Projekt
                    WHERE ProjektartNr = $projektartNr";
            return DbFunctions::getAssociativeResultArray($link, $query);
        }
    }
?>