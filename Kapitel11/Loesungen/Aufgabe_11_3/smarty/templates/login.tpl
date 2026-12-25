<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
	<h2>Login</h2>
	{if isset($PHP_SELF)}
        <form method="POST" action="{$PHP_SELF}">
        	<label for="i_benutzername">Benutzername:</label>
			<input type="text" name="benutzername" id="i_benutzername" required>
        	
        	<label for="i_passwort">Passwort:</label>
        	<input type="password" name="passwort" id="i_passwort" required>
        	
            <button type="submit">Abschicken</button>
        </form>
    {else}
        {if isset($fehler)}
            <p>Ungültige Anmeldedaten.</p>
        	<a href="login.php">Neue Eingabe</a>
        {/if}
    {/if}
</body>
</html>
