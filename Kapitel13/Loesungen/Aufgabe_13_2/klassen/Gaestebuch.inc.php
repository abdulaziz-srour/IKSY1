<?php
    class Gaestebuch
    {
        public static function getAlleGaeste($link) {
            $query = "SELECT * FROM gaestebuch ORDER BY gaestebuchNr DESC";
            return DbFunctions::getAssociativeResultArray($link, $query);
        }
        
        public static function insert($link, $name, $eintrag) {
            $query = "insert into gaestebuch (Name, Eintrag) values ('$name', '$eintrag')";
            return DbFunctions::executeQuery($link, $query);
        }
    }
?>