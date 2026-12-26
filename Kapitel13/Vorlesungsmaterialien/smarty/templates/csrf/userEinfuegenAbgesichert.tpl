<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User einfügen</title>
    <link rel="stylesheet" href="../formular.css" type="text/css">
</head>
<body>
    <h2>
        User einfügen
    </h2>
    {if (isset($PHP_SELF))}
        <form name='userInput' action='{$PHP_SELF}' method='post'>
            <input type="hidden" name="csrfToken" value="{$csrfToken}" />
            <label for="i_user">Benutzername</label>
            <input type="text" name="user" id="i_user" size=12><br>

            <label for="i_passwort">Passwort</label>
            <input type="text" name="passwort" id="i_passwort" size=12><br>

            <input type="submit" name="Button1" value="Abschicken">
        </form>
    {else}
        Der Benutzer wurde erfolgreich eingefügt!
    {/if}
</body>
</html>
