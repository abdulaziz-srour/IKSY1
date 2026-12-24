<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array3.php -->
    <title>Array besetzen und ausgeben</title>
</head>
<body>
    <?php
        for($i=0; $i<4; $i++)
        {
            $meinArray[$i]=$i*2;
        }
        foreach ($meinArray As $arrayWert)
        {
            echo "Der nächste Wert des Arrays ist $arrayWert <br>";
        }
    ?>
</body>
</html>