<?php
    define("MAX_LAENGE_BEZEICHNUNG", 50);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Projekt.inc.php");
    require_once("./klassen/Projektart.inc.php");
    
    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        $smarty->assign("maxLaengeBezeichnung", MAX_LAENGE_BEZEICHNUNG);
    } else {
        $link = DbFunctions::connectWithDatabase();  
        $projektartbezeichnung = trim($_POST["projektartbezeichnung"]);
        $eingabeKorrekt = $projektartbezeichnung != "" && mb_strlen($projektartbezeichnung) <= MAX_LAENGE_BEZEICHNUNG;
        
        if(!$eingabeKorrekt) {
            $smarty->assign("falscheEingabe", true);
        }
        else {
            $projektartbezeichnung = DbFunctions::escape($link, $projektartbezeichnung);
            $projektartNr = Projektart::getProjektartNrByBezeichnung($link, $projektartbezeichnung);                    // 3. holen
            
            if(is_null($projektartNr)) {                                               // 4. gefunden?
                $smarty->assign("keinProjektartNr", true);
            }
            else {
                $projekte = Projekt::getProjektByProjektartNr($link, $projektartNr["ProjektartNr"]);
                if(is_null($projekte)) {                                               // 4. gefunden?
                    $smarty->assign("keinProjekt", true);
                } else {
                    $summeAufwandTage = 0;
                    foreach($projekte As $index => $projekt) {
                        $projekte[$index]["ProjektNr"] = htmlentities($projekt["ProjektNr"]);
                        $projekte[$index]["Bezeichnung"] = htmlentities($projekt["Bezeichnung"]);
                        $projekte[$index]["AufwandTage"] = htmlentities($projekt["AufwandTage"]);
                        $summeAufwandTage += $projekt["AufwandTage"];
                    }
                    $smarty->assign("projekte", $projekte);
                    $smarty->assign("summe_aufwandtage", $summeAufwandTage);
                }
            }
        }
    }
    $smarty->display('loesung.tpl');
?>
