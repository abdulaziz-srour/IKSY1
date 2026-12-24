<?php
    //array1Template.php
    require_once("./includes/startTemplate.inc.php");
    for($i=0; $i<4; $i++)
    {
        $meinArray[$i]=$i*2;
    }
    
    $smarty->assign('meinArray', $meinArray);
    $smarty->display('array1Template.tpl');
?>