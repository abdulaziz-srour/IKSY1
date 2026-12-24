<?php
    /*Datei ./php/session_unset.php*/

    session_start();
    session_unset();
    session_destroy();
    
    if(isset($_SESSION['name'])) {
        echo $_SESSION['name'];
        echo session_id();
    }
    else {
        echo "Die Session wurde beendet!";
    }
?>