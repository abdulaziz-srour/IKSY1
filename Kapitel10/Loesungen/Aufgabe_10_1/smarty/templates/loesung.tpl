<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title> Erzeugung eines Flyers</title>
    <link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
    {if (isset($PHP_SELF))}
        <form name='euro' action='{$PHP_SELF}' method='post'>
            <label for="i_kurs">Kurs</label>
            <input type="number" name="kurs" id="i_kurs" size=12 step="any"><br>
            <input type="submit" name="Button1" value="Abschicken">
        </form>
    {/if}
</body>
</html>