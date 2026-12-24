<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array2.php -->
    <title>Array besetzen und ausgeben</title>
</head>
<body>
    <?php
        for ($i=0; $i<4; $i++)
        {
            for ($j=0; $j<3; $j++)
            {
                $meinArray[$i][$j]=$i*$j;
            }
        }
               
        $anzahlElemente=count($meinArray);
        for ($i=0; $i<$anzahlElemente; $i++)
        {
            $anzahlElementeZeile=count($meinArray[$i]);
            for ($j=0; $j<$anzahlElementeZeile; $j++)
            {
                echo "{$meinArray[$i][$j]}  ";
            }
            echo "<br>";
        }
    ?>
</body>
</html>