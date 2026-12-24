<?php
    //startTemplate.inc.php
    $ROOT_DIR='/var/www/html/iks/Kapitel11/Loesungen/Aufgabe_11_1';
    require_once("$ROOT_DIR/vendor/autoload.php");
    
    $smarty=new Smarty\Smarty();
    $smarty->setTemplateDir("$ROOT_DIR/smarty/templates/");
    $smarty->setCompileDir("$ROOT_DIR/smarty/templates_c/");
    $smarty->setConfigDir("$ROOT_DIR/smarty/configs/");
    $smarty->setCacheDir("$ROOT_DIR/smarty/cache/");
?>
