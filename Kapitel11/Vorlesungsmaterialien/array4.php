<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array4.php -->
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
        foreach ($meinArray As $arrayZeile)
        {
            foreach ($arrayZeile As $arrayWert)
            {
                echo "$arrayWert  ";
            }
            echo "<br>";
        }
    ?>
</body>
</html>
