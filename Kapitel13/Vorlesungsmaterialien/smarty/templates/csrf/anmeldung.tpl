<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Anmeldeseite</title>
</head>
<body>
<h2>
    Anmeldung
</h2>
  {if (isset($PHP_SELF))}
       <form name='anmeldung' action='{$PHP_SELF}' method='post'>
            <table border>
                <tr>
                    <td>
                        Name
                    </td>
                    <td>
                        <input type="text" name="name" size=12>
                    </td>
                </tr>
                <tr>
                    <td>
                        Passwort
                    </td>
                    <td>
                        <input type="password" name="passwort" size=12>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="Button1" value="Abschicken">
                    </td>
                </tr>
            </table>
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