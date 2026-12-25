<?php
    //raumname.php
    require_once("./includes/startTemplate.inc.php");
    require_once('klassen/DbFunctions.inc.php');
    require_once('klassen/Raum.inc.php');

    $PHP_SELF=$_SERVER['PHP_SELF'];
    $REQUEST_METHOD=$_SERVER['REQUEST_METHOD'];

    if ($REQUEST_METHOD!="POST")
    {
        $smarty->assign('PHP_SELF', $PHP_SELF);
    }
    else
    {
        $link=DbFunctions::connectWithDatabase();
        $raumNr=trim($_POST['raumNr']);
        if (!is_numeric($raumNr))
        {
            $smarty->assign('raumNrNichtNumerisch', true);
            $smarty->display('raumname.tpl');
            exit();
        }
        $raumName=Raum::holeNameVonNummer($link, $raumNr);
        if (is_null($raumName))
        {
            $smarty->assign('keinRaum', true);
        }
        else
        {
            $smarty->assign('raumName', $raumName);
        }
    }
    $smarty->display('raumname.tpl');
?>