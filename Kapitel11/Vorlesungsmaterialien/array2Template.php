<?php
    //array2Template.php
    require_once("./includes/startTemplate.inc.php");
    for ($i=0; $i<4; $i++)
    {
        for ($j=0; $j<3; $j++)
        {
            $meinArray[$i][$j]=$i*$j;
        }
    }
    $smarty->assign('meinArray', $meinArray);
    $smarty->display('array2Template.tpl');
?>