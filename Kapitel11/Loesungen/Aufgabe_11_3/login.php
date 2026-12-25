<?php
    require_once("./includes/startTemplate.inc.php");
    
    define("BENUTZERNAME", "admin");
    define("PASSWORT", "12345678");
    
    session_start();
    
    $PHP_SELF = $_SERVER['PHP_SELF'];
    $REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
    
    
    if($REQUEST_METHOD != "POST") {
        $smarty -> assign("PHP_SELF", $PHP_SELF);
    } else {
        $benutzername = $_POST["benutzername"];
        $passwort = $_POST["passwort"];
        if($benutzername === BENUTZERNAME && $passwort === PASSWORT) {
            $_SESSION["angemeldet"] = true;
            header("Location: bereich.php");
            exit();
        } else {
            $smarty->assign("fehler", true);
        }
    }
    
    $smarty->display('login.tpl');
?>
