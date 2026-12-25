<?php
    define("MIN_PROJEKTNUMMER", 1);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Sicherheit.inc.php");
    require_once("./klassen/Projekt.inc.php");
    
    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        $smarty->assign("minProjektNr", MIN_PROJEKTNUMMER);
    } else {
        $projektNr = $_POST["projekt_nr"];
        if(!Sicherheit::isNumericalMin($projektNr, MIN_PROJEKTNUMMER)) {      // 1. prüfen
            $smarty->assign("fehler", true);
        } else {
            $link = DbFunctions::connectWithDatabase();                         // 2. verbinden
            $projekt = Projekt::getProjektByNr($link, $projektNr);                    // 3. holen
            if(is_null($projekt)) {                                               // 4. gefunden?
                $smarty->assign("keinProjekt", true);
            } else {
                $smarty->assign("projektNr", $projektNr);
                $smarty->assign("projektbezeichnung", htmlentities($projekt["Projektbezeichnung"]));
                $smarty->assign("projektartbezeichnung", htmlentities($projekt["Projektartbezeichnung"]));
                $smarty->assign("projektAufwandTage", $projekt["AufwandTage"]);
            }
        }
    }
    $smarty->display('loesung.tpl');
?>
