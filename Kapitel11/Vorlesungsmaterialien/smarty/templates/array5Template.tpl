<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- array5Template.tpl -->
    <title> Arrays im Template</title>
</head>
<body>
    {foreach key=index item=arrayWert from=$meinArray}
        Am {$index} gibt es {$arrayWert}.
        <br>
    {/foreach}
</body>
</html>