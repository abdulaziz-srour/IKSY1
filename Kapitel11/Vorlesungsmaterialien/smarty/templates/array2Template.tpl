<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><!-- array2Temlate.tpl -->
    <title> Arrays im Template</title>
</head>
<body>
    {foreach key=zeile item=arrayZeile from=$meinArray}
        Zeile {$zeile}:
        {foreach item=arrayWert from=$arrayZeile}
            {$arrayWert}
        {/foreach}
        <br>
    {/foreach}
</body>
</html>