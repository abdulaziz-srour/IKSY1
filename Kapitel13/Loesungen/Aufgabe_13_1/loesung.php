<?php
    session_start();
    
    define("KOSTEN_PRO_TAG", 750);
    define("ZUSATZKOSTEN_AB_PERSONENTAGE", 10);
    define("ZUSATZKOSTEN_IN_PROZENT", 10);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Sicherheit.inc.php");
    require_once("./klassen/Projekt.inc.php");
    
    $link = DbFunctions::connectWithDatabase();
    $projekte = Projekt::getAlleProjektNrUndbezeichnungen($link);
    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        
        if(!isset($_SESSION["csrfToken"])) {
            $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
        }
        $smarty->assign("csrfToken", $_SESSION["csrfToken"]);
        
        foreach($projekte As $nummer => $bezeichnung) {               // Auswahlliste aus getHash
            $projekte[$nummer] = htmlentities($bezeichnung);
        }
        $smarty->assign("projekte", $projekte);
    } else {
        if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
            unset($_SESSION["csrfToken"]);
            die("CSRF Token ungültig!");
        }
        
        $projektNr = $_POST["projekt_nr"];
        if(!isset($projekte[$projektNr])) {      // 1. prüfen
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
                $aufwandTage = $projekt["AufwandTage"];
                $smarty->assign("projektAufwandTage", $aufwandTage);
                
                $projektkosten = $aufwandTage * 750;
                if($aufwandTage >= ZUSATZKOSTEN_AB_PERSONENTAGE) {
                    $projektkosten = $projektkosten * (100 + ZUSATZKOSTEN_IN_PROZENT) / 100;
                }
                $smarty->assign("projektkosten", $projektkosten);
            }
        }
    }
    $smarty->display('loesung.tpl');
?>
