<?php
    define("ZINSSATZ_PROZENT", 5);
    define("TILGUNG_PROZENT", 1);
    define("MONATE_PRO_JAHR", 12);
    define("EIGENKAPITAL_MINDESTQUOTE", 30);
    define("MIN_IMMOBILIENPREIS", 1);
    define("MIN_EIGENKAPITAL", 0);
    
    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/Darlehen.inc.php");
    require_once("./klassen/Sicherheit.inc.php");
    require_once("./klassen/PdfAusgabe.inc.php");
    
    $PHP_SELF = $_SERVER['PHP_SELF'];
    $REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
    
    if($REQUEST_METHOD != "POST") {
        $smarty -> assign("PHP_SELF", $PHP_SELF);
        $smarty -> assign("minImmobilienpreis", MIN_IMMOBILIENPREIS);
        $smarty -> assign("minEigenkapital", MIN_EIGENKAPITAL);
    } else {
        $immobilienpreis = $_POST["immobilienpreis"];
        $eigenkapital = $_POST["eigenkapital"];
        
        $eingabeKorrekt = Sicherheit::istZahlAbMinimum($immobilienpreis, MIN_IMMOBILIENPREIS);
        $eingabeKorrekt = $eingabeKorrekt && Sicherheit::istZahlImBereich($eigenkapital, MIN_EIGENKAPITAL, $immobilienpreis);
        $pdfGewuenscht = isset($_POST["pdf"]);
        
        if(!$eingabeKorrekt) {
            $smarty->assign("fehler", true);
        } else {
            $eigenkapitalquote = Darlehen::berechneEigenkapitalquote($eigenkapital, $immobilienpreis);
            
            if($eigenkapitalquote < EIGENKAPITAL_MINDESTQUOTE) {
                if($pdfGewuenscht) {
                    $ueberschrift = "Eigenkapitalquote ist zu gering";
                    $ausgabeText = "Ihre Eigenkapitalquote von " . number_format($eigenkapitalquote, 2, ",", ".") . " %"
                    . " liegt unter " . EIGENKAPITAL_MINDESTQUOTE  . " %.\n"
                    . "Die Bank finanziert Immobilienerwerb mit einer so geringen Eigenkapitalquote nicht.";
                    
                    PdfAusgabe::gibTextAus($ueberschrift, $ausgabeText);
                    exit();
                }
                $smarty->assign("eigenkapitalquoteZuGering", true);
                $smarty->assign("eigenkapitalquote", $eigenkapitalquote);
                $smarty->assign("eigenkapitalMindestquote", EIGENKAPITAL_MINDESTQUOTE);
            } else {
                $darlehensbetrag = Darlehen::berechneDarlehensbetrag($immobilienpreis, $eigenkapital);
                $monatlicheBelastung = Darlehen::berechneMonatlicheBelastung($darlehensbetrag, ZINSSATZ_PROZENT, TILGUNG_PROZENT);
                
                if($pdfGewuenscht) {
                    $ueberschrift = "Darlehen mit Mindest-Eigenkapitalquote";
                    $ausgabeText= "Immobilienpreis: " . number_format($immobilienpreis, 2, ",", ".") . " €\n";
                    $ausgabeText= $ausgabeText . "Eigenkapital: " . number_format($eigenkapital, 2, ",", ".") . " €\n";
                    $ausgabeText= $ausgabeText . "Eigenkapitalquote: " . number_format($eigenkapitalquote, 2, ",", ".") . " %\n";
                    $ausgabeText= $ausgabeText . "Darlehensbetrag: " . number_format($darlehensbetrag, 2, ",", ".") . " €\n";
                    $ausgabeText= $ausgabeText . "monatliche Belastung: " . number_format($monatlicheBelastung, 2, ",", ".") . " €\n\n";
                    $ausgabeText= $ausgabeText . "Zinssatz: " . ZINSSATZ_PROZENT . " %\n";
                    $ausgabeText= $ausgabeText . "Tilgung: " . TILGUNG_PROZENT ." %";
                    
                    PdfAusgabe::gibTextAus($ueberschrift, $ausgabeText);
                    exit();
                }
                $smarty->assign("immobilienpreis", $immobilienpreis);
                $smarty->assign("eigenkapital", $eigenkapital);
                $smarty->assign("darlehensbetrag", $darlehensbetrag);
                $smarty->assign("monatlicheBelastung", $monatlicheBelastung);
                $smarty->assign("eigenkapitalquote", $eigenkapitalquote);
                $smarty->assign("zinssatzProzent", ZINSSATZ_PROZENT);
                $smarty->assign("tilgungProzent", TILGUNG_PROZENT);
            }
        }
    }
    $smarty -> display('loesung.tpl');
?>
