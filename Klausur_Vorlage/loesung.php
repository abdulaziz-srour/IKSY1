<?php
    session_start();                                        // 1. ganz oben in loesung.php


    define("MIN_GRENZE", 1);
    define("MAX_GRENZE", 100);
    
    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/Sicherheit.inc.php");
    require_once("./klassen/Berechnung.inc.php");
    require_once("./klassen/PdfAusgabe.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Projekt.inc.php");
    
    $PHP_SELF = $_SERVER['PHP_SELF'];
    $REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
    
    $ueberschrift = "Klausur-Vorlage";
    $smarty -> assign("ueberschrift", $ueberschrift);
    
    // vor dem if, denn Formular und Prüfung brauchen die Projekte
    $link = DbFunctions::connectWithDatabase();
    $projekte = Projekt::getAlleProjekte($link);
    
    if($REQUEST_METHOD != "POST") {
        // 2. GET-Zweig
        if(!isset($_SESSION["csrfToken"])) {
            $_SESSION["csrfToken"] = bin2hex(random_bytes(64));
        }
        $smarty->assign("csrfToken", $_SESSION["csrfToken"]);
        
        if(!is_null($projekte)) {
            foreach($projekte as $projektNr => $bezeichnung) {
                $projekte[$projektNr] = htmlentities($bezeichnung);
            }
        }
        $smarty -> assign("projekte", $projekte);
        $smarty -> assign("PHP_SELF", $PHP_SELF);
        $smarty -> assign("minGrenze", MIN_GRENZE);
        $smarty -> assign("maxGrenze", MAX_GRENZE);
    } else {
        // 4. POST-Zweig, als Erstes
        if(!isset($_POST["csrfToken"]) || !isset($_SESSION["csrfToken"]) || $_POST["csrfToken"] != $_SESSION["csrfToken"]) {
            unset($_SESSION["csrfToken"]);
            die("CSRF Token ungültig!");
        }
        
        $projektNr = $_POST["projekt_nr"];
        $zahl = $_POST["zahl"];
        $pdfGewuenscht = isset($_POST["pdf"]);
        $eingabeKorrekt = Sicherheit::istZahlImBereich($zahl, MIN_GRENZE, MAX_GRENZE);
        $eingabeKorrekt = $eingabeKorrekt && isset($projekte[$projektNr]);
        
        if(!$eingabeKorrekt) {
            $smarty -> assign("fehler", true);
        } else {
            $ergebnis = Berechnung::berechneErgebnis($zahl);
            $ausgabeText = "Projekt " . $projekte[$projektNr] . ": Das Ergebnis ist " . $ergebnis . ".";
            
            if($pdfGewuenscht) {
                PdfAusgabe::gibTextAus($ueberschrift, $ausgabeText);
                exit();
            }
            $smarty -> assign("ausgabeText", htmlentities($ausgabeText));
        }
    }
    $smarty -> display('loesung.tpl');
?>
