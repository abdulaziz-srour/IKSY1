<?php
    session_start();
    
    define("KOSTEN_PRO_TAG", 750);
    define("ZUSATZKOSTEN_AB_PERSONENTAGE", 10);
    define("ZUSATZKOSTEN_IN_PROZENT", 10);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Projekt.inc.php");
    require_once("./klassen/Projektkosten.inc.php");
    
    $link = DbFunctions::connectWithDatabase();
    $projekte = Projekt::getAlleProjektNrUndbezeichnungen($link);
    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        
        if(!isset($_SESSION["csrfToken"])) {
            $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
        }
        $smarty->assign("csrfToken", $_SESSION["csrfToken"]);
        
        if(!is_null($projekte)) {
            foreach($projekte As $nummer => $bezeichnung) {
                $projekte[$nummer] = htmlentities($bezeichnung);
            }
        }
        $smarty->assign("projekte", $projekte);
    } else {
        if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
            unset($_SESSION["csrfToken"]);
            die("CSRF Token ungültig!");
        }
        
        $projektNr = $_POST["projekt_nr"];
        if(!isset($projekte[$projektNr])) {
            $smarty->assign("fehler", true);
        } else {
            $projekt = Projekt::getProjektByNr($link, $projektNr);
            if(is_null($projekt)) {
                $smarty->assign("keinProjekt", true);
            } else {
                $smarty->assign("projektNr", $projektNr);
                $smarty->assign("projektbezeichnung", htmlentities($projekt["Projektbezeichnung"]));
                $smarty->assign("projektartbezeichnung", htmlentities($projekt["Projektartbezeichnung"]));
                $aufwandTage = $projekt["AufwandTage"];
                $smarty->assign("projektAufwandTage", $aufwandTage);
                
                $smarty->assign("projektkosten", Projektkosten::berechneKosten($aufwandTage));
            }
        }
    }
    $smarty->display('loesung.tpl');
?>
