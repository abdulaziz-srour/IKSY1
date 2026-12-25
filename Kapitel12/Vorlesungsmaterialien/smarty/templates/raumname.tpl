<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Räume</title>
    <link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
    <h2>
        Räume
    </h2>
    {if (isset($PHP_SELF))}
        <form name='raum' action='{$PHP_SELF}' method='post'>
            <label for="i_raumNr">Die Nummer des Raums</label>
            <input type="number" name="raumNr" id="i_raumNr" size=12><br>
            <input type="submit" name="Button1" value="Abschicken">
        </form>
    {else}
        {if ( isset( $raumNrNichtNumerisch))}
            Die Eingabe der Raumnummer war nicht numerisch!
        {elseif (isset($keinRaum))}
            Der Raum existiert nicht!
        {else}
            Der Name des Raums ist {$raumName}.
        {/if}
    {/if}
</body>
</html>