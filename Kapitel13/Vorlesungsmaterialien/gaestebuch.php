<?php
    require_once("./includes/startTemplate.inc.php");
    require_once("./klassen/DbFunctions.inc.php");
    require_once("./klassen/Gaestebuch.inc.php");
    $PHP_SELF=$_SERVER['PHP_SELF'];
    $REQUEST_METHOD=$_SERVER['REQUEST_METHOD'];
    $link=DbFunctions::connectWithDatabase();
    if ($REQUEST_METHOD!="POST")
    {
        $smarty->assign('PHP_SELF', $PHP_SELF);
        $gaestebuchEintragHash=Gaestebuch::getAllEntries($link);
        if (count($gaestebuchEintragHash)==0)
        {
            $smarty->assign('keinResultat', true);
        }
        else
        {
            $smarty->assign('gaestebuchEintragHash', $gaestebuchEintragHash);
        }
    }
    else
    {
        $name=DbFunctions::escape($link, trim($_POST['name']));
        $eintrag=DbFunctions::escape($link, trim($_POST['eintrag']));
        Gaestebuch::insert($link, $name, $eintrag);
        header("Location: $PHP_SELF");
        exit(0);
    }
    $smarty->display('gaestebuch.tpl');
    
    //******** Beispiele für XSS-Angriffe ***********************
    /*
     dies ist ein Gästebucheintrag
    <script type="text/javascript">
        alert("Na so was");
    </script>
     
    <script type="text/javascript">
        function zeigeAlertEndlos()
        {
            alert("Ziemlich nervig!");
            timeoutId=setTimeout("zeigeAlertEndlos()", 60);
        }
        zeigeAlertEndlos();
    </script>
    
    <script type="text/javascript">
        var tabellen=document.getElementsByTagName("table");
        var anzahlTabellen=tabellen.length;
        alert("Auch nicht sehr viel besser!");
        for(i=0;i<anzahlTabellen;i++)
        {
            tabellen[0].parentNode.removeChild(tabellen[0]);
        }
    </script>
    
    <b onmouseover='var tabellen=document.getElementsByTagName("table");
                    var anzahlTabellen=tabellen.length;
                    alert("Auch nicht sehr viel besser!");
                    for(i=0;i<anzahlTabellen;i++)
                    {
                        tabellen[0].parentNode.removeChild(tabellen[0]);
                    }'>
        schöner text
    </b>
     */
?>