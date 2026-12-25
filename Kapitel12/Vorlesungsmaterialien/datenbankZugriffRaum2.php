<?php
    //datenbankZugriffRaum2.php
    require_once("./includes/startTemplate.inc.php");
    require_once('klassen/DbFunctions.inc.php');
    require_once('klassen/Raum.inc.php');
    $link=DbFunctions::connectWithDatabase();
    $raumHash=Array();
    $raumHash=Raum::holeAlleNamenundNrsAlsHash($link);
    $smarty->assign('raumHash', $raumHash);
    $smarty->display('datenbankZugriffRaum.tpl');
?>