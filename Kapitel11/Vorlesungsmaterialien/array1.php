<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array1.php -->
    <title>Array besetzen und ausgeben</title>
</head>
<body>
    <?php
        for($i=0; $i<4; $i++)
        {
            $meinArray[$i]=$i*2;
        }
        $anzahlElemente=count($meinArray);
        for ($i=0; $i<$anzahlElemente; $i++)
        {
            echo "Der  Wert zum Index $i ist $meinArray[$i]<br>";
        }
    ?>
</body>
</html>