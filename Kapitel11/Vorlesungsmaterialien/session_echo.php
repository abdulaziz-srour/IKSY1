<?php
    /*Datei ./php/session_echo.php*/

    session_start();
    
    if(isset($_SESSION['name'])) {
        echo $_SESSION['name'];
        echo session_id();
    }
    else {
        echo "Die Session wurde beendet!";
    }
?>