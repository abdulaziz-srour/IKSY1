<?php
    //anmeldungBesser.php
    require_once("./includes/startTemplate.inc.php");
    require_once('klassen/DbFunctions.inc.php');
    require_once('klassen/UserFalsch.inc.php');
    $PHP_SELF=$_SERVER['PHP_SELF'];
    $REQUEST_METHOD=$_SERVER['REQUEST_METHOD'];
    if ($REQUEST_METHOD!="POST")
    {
        $smarty->assign('PHP_SELF', $PHP_SELF);
    }
    else
    {
        $link=DbFunctions::connectWithDatabase();
        $name=DbFunctions::escape($link, trim($_POST['name']));
        $passwort=DbFunctions::escape($link, trim($_POST['password']));
        $userId=UserFalsch::holeIdVonBenutzernameUndPasswort($link, $name, $passwort);
        if (is_null($userId))
        {
            $smarty->assign('keineAnmeldung', true);
        }
        else
        {
            $smarty->assign('userId', $userId);
        }
    }
    $smarty->display('anmeldung.tpl');
?>