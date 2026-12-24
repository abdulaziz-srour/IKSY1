<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array5.php -->
    <title>Array besetzen und ausgeben</title>
</head>
<body>
    <?php

        $essen=array(
            'Montag'=>'Graupensuppe',
            'Dienstag'=>'Linsensuppe',
            'Mittwoch'=>'Hühnersuppe',
            'Donnerstag'=>'Gulaschsuppe',
            'Freitag'=>'Chili Con Carne'
        );
        foreach ($essen As $arraySchluessel=>$arrayWert)
        {
            echo "Am $arraySchluessel gibt es $arrayWert. <br>";
        }
    ?>
</body>
</html>