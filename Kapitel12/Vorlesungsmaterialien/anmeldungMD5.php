<?php
    require_once("./includes/startTemplate.inc.php");
    require_once('klassen/DbFunctions.inc.php');
    require_once('klassen/User.inc.php');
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
        $passwort=trim($_POST['password']);
        $passwordAusDb=User::holePasswortVonBenutzernamen($link, $name);
        if (md5($passwort) != $passwordAusDb)
        {
            $smarty->assign('keineAnmeldung', true);
        }
        else
        {
            $userId=User::holeIDVonBenutzernamen($link, $name);
            $smarty->assign('userId', $userId);
        }
    }
    $smarty->display('anmeldung.tpl');
?>