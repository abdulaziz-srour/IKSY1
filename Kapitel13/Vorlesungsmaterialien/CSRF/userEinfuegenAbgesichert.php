<?php
    session_start();
    require_once("../includes/startTemplate.inc.php");
    require_once("$ROOT_DIR/klassen/DbFunctions.inc.php");
    require_once("$ROOT_DIR/klassen/User.inc.php");
    if (!isset($_SESSION['userId']))
    {
        echo "Nicht angemeldet";
        exit(1);
    }
    $link=DbFunctions::connectWithDatabase();
    $PHP_SELF=$_SERVER['PHP_SELF'];
    $REQUEST_METHOD=$_SERVER['REQUEST_METHOD'];
    if ($REQUEST_METHOD!="POST")
    {
        if(!isset($_SESSION["csrfToken"])) 
        {
            $csrfToken = bin2hex(random_bytes(64));
            $_SESSION["csrfToken"] = $csrfToken;
        }
        $smarty->assign('csrfToken', $csrfToken);
        $smarty->assign('PHP_SELF', $PHP_SELF);
    }
    else
    {
        if(!isset($_POST["csrfToken"])||!isset($_SESSION["csrfToken"])||$_POST["csrfToken"] != $_SESSION["csrfToken"]) 
        {
          unset($_SESSION["csrfToken"]);
          die("CSRF Token ungültig!");
        }
        $user=DbFunctions::escape($link, trim($_POST['user']));
        $passwort=DbFunctions::escape($link, trim($_POST['passwort']));
        User::fuegeEin($link, $user, $passwort);
    }
    $smarty->display('csrf/userEinfuegenAbgesichert.tpl');
?>
