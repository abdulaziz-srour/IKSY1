<?php
    require_once("./includes/startTemplate.inc.php");
    session_start();
    session_unset();
    session_destroy();
    
    $smarty->assign("ausgabeText", "Ausgeloggt!");
    $smarty->display('logout.tpl');
?>
