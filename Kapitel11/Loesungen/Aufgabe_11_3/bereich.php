<?php
    require_once("./includes/startTemplate.inc.php");
    
    session_start();
    
    if(isset($_SESSION["angemeldet"])) {
        $smarty->assign("sessionId", session_id());
    } else {
        $smarty->assign("fehler", true);
    }
    
    $smarty->display('bereich.tpl');
?>
