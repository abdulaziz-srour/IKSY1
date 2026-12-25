<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <!-- anmeldung.tpl -->
    <title>Anmeldeseite</title>
    <link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
    <h2>
        Anmeldung
    </h2>
    {if (isset($PHP_SELF))}
        <form name='anmeldung' action='{$PHP_SELF}' method='post'>
            <label for="i_name">Name</label>
            <input type="text" name="name" id="i_name" size=12><br>
            <label for="i_password">Passwort</label>
            <input type="password" name="password" id="i_password" size=12><br>
            <input type="submit" name="Button1" value="Abschicken">
        </form>
    {else}
        {if (isset($keineAnmeldung))}
            Benutzername und Passwort stimmen nicht überein
        {else}
            Sie sind angemeldet. Ihre UserId ist: {$userId}.
        {/if}
    {/if}
</body>
</html>