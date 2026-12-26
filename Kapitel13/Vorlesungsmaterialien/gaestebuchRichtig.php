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
        foreach ($gaestebuchEintragHash as $key=>$value)
        {
            $key=nl2br(htmlentities($key));
            $value=nl2br(htmlentities($value));
            $gaestebuchEintragNeu[$key]=$value;
        }
        if (count($gaestebuchEintragHash)==0)
        {
            $smarty->assign('keinResultat', true);
        }
        else
        {
            $smarty->assign('gaestebuchEintragHash', $gaestebuchEintragNeu);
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
    /*
     dies ist ein Gästebucheintrag
     <script type="text/javascript">
        alert("Na so was");
     </script>
     */
?>