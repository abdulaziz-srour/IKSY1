<?php
    require_once("./includes/startTemplate.inc.php");
    
    $smarty->assign("PHP_SELF", $_SERVER['PHP_SELF']);
    //Kundennummer - Name
    $kundeArray=array("00328"=>"Schneider", "34223"=>"Meier", "3543"=>"Schmidt");
    //Kundennummer - Stadt
    $stadtArray=array("3543"=>"Essen", "00328"=>"Bochum", "34223"=>"Herne");
    
    asort($kundeArray);
    $smarty->assign("kundeArray", $kundeArray);
    $smarty->assign("stadtArray", $stadtArray);
    $kunde = $_POST["kunde"];
    if(isset($kundeArray[$kunde])) {
        $smarty->assign("ausgabeText", "Der Kunde {$kundeArray[$kunde]} wohnt in {$stadtArray[$kunde]}");
    } else {
        $smarty->assign("ausgabeText", "Unzulässige Eingabe");
    }
    $smarty->display('loesung.tpl');
?>
