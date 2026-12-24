<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array1Template.tpl -->
    <title> Arrays im Template</title>
</head>
<body>
    {foreach key=index item=arrayWert from=$meinArray}
        Der Wert an der Stelle {$index} ist {$arrayWert}
        <br>
    {/foreach}
</body>
</html>