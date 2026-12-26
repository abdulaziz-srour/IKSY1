<?php
    session_start();
    
    define("MAX_LAENGE_NAME", 50);
    define("MAX_LAENGE_EINTRAG", 500);

    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Gaestebuch.inc.php");
    
    $link = DbFunctions::connectWithDatabase();
    $gaeste = Gaestebuch::getAlleGaeste($link);
    if($_SERVER['REQUEST_METHOD'] != "POST") {
        $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
        
        if(!isset($_SESSION["csrfToken"])) {
            $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
        }
        $smarty->assign("csrfToken", $_SESSION["csrfToken"]);
        
        $smarty->assign("maxLaengeName", MAX_LAENGE_NAME);
        $smarty->assign("maxLaengeEintrag", MAX_LAENGE_EINTRAG);
        
        if($gaeste === NULL) {
            $smarty->assign("leer", true);
        } else {
            foreach($gaeste As $index => $gast) {
                $gaeste[$index]["gaestebuchNr"] = htmlentities($gast["gaestebuchNr"]);
                $gaeste[$index]["Name"] = htmlentities($gast["Name"]);
                $gaeste[$index]["Eintrag"] = nl2br(htmlentities($gast["Eintrag"]));
            }
            $smarty->assign("gaeste", $gaeste);
        }
    } else {
        if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
            unset($_SESSION["csrfToken"]);
            die("CSRF Token ungültig!");
        }
        
        $name = trim($_POST["name"]); 
        $eintrag = trim($_POST["eintrag"]);
        $eingabeKorrekt = $name != "" && mb_strlen($name) <= MAX_LAENGE_NAME;
        $eingabeKorrekt = $eingabeKorrekt && $eintrag != "" && mb_strlen($name) <= MAX_LAENGE_EINTRAG;
        
        if(!$eingabeKorrekt) {
            $smarty->assign("fehler", $eingabeKorrekt);
        } else {
            Gaestebuch::insert($link, DbFunctions::escape($link, $name), DbFunctions::escape($link, $eintrag));
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }
    $smarty->display('loesung.tpl');
?>
