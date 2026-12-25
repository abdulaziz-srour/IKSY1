<?php
    //datenbankZugriffRaum.php
    require_once("./includes/startTemplate.inc.php");

    $link=mysqli_connect('localhost', 'wiInf', 'wiInf');

    $query="use wiInf_IKSYVorlesung";
    mysqli_query($link, $query);

    $query="Select RaumNr, Name from Raum";
    $result=mysqli_query($link, $query);

    if (!$result)
    {
        $errorNumber=mysqli_errno($link);
        $errorText=mysqli_error($link);
    }
    $anzahlZeilen=mysqli_num_rows($result);
    $raumHash=Array();

    for ($i=0; $i<$anzahlZeilen; $i++)
    {
        $zeile=mysqli_fetch_row($result);
        $raumHash[$zeile[0]]=$zeile[1];
    }

    $smarty->assign('raumHash', $raumHash);
    $smarty->display('datenbankZugriffRaum.tpl');
?>