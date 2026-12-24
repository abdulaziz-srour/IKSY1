<?php
    //array5Template.php
    require_once("./includes/startTemplate.inc.php");
    
    $essen=array(
        'Montag'=>'Graupensuppe',
        'Dienstag'=>'Linsensuppe',
        'Mittwoch'=>'Hühnersuppe',
        'Donnerstag'=>'Gulaschsuppe',
        'Freitag'=>'Chili Con Carne'
    );
    
    $smarty->assign('meinArray', $essen);
    $smarty->display('array5Template.tpl');
?>
