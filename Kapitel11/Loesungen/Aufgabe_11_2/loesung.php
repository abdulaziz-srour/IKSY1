<?php
    require_once("./includes/startTemplate.inc.php");
    
    //Kundennummer - Name
    $kundeArray=array("00328"=>"Schneider", "34223"=>"Meier", "3543"=>"Schmidt");
    //Kundennummer - Stadt
    $stadtArray=array("3543"=>"Essen", "00328"=>"Bochum", "34223"=>"Herne");
    //Name - Vorname
    $kundeArray2=array("Schmidt"=>"Emma", "Schneider"=>"Simon", "Meier"=>"Till");
    
    
    $PHP_SELF = $_SERVER['PHP_SELF'];
    $REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
    
    if($REQUEST_METHOD != "POST") {
        $smarty -> assign("PHP_SELF", $PHP_SELF);
        asort($kundeArray);
        $smarty->assign("kundeNachnameArray", $kundeArray);
        $smarty->assign("kundeVornameArray", $kundeArray2);
    } else {
        $kunde = $_POST["kunde"];
        if(isset($kundeArray[$kunde])) {
            $kundenNachname = $kundeArray[$kunde];
            $kundenVorname = $kundeArray2[$kundenNachname];
            $kundenName = $kundenVorname . " " . $kundenNachname;
            $smarty->assign("ausgabeText", "Der Kunde $kundenName wohnt in {$stadtArray[$kunde]}.");
        } else {
            $smarty->assign("fehler", true);
        }
    }
    
    $smarty->display('loesung.tpl');
?>
