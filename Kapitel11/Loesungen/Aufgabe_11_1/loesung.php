<?php
    require_once("./includes/startTemplate.inc.php");

    //Kundennummer - Name
    $kundeArray=array("00328"=>"Schneider", "34223"=>"Meier", "3543"=>"Schmidt");
    //Kundennummer - Stadt
    $stadtArray=array("3543"=>"Essen", "00328"=>"Bochum", "34223"=>"Herne");

    $smarty->display('loesung.tpl');
?>
