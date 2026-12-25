<?php
    require_once("./includes/startTemplate.inc.php");
    
    session_start();
    
    $PHP_SELF = $_SERVER['PHP_SELF'];
    
    if(isset($_SESSION["angemeldet"])) {
        $smarty->assign("sessionId", session_id());
    } else {
        $smarty->assign("fehler", true);
    }
    
    $smarty->display('bereich.tpl');
?>
