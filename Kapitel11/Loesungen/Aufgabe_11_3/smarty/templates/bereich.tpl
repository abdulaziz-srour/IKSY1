<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Angemeldet</title>
<link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
	{if isset($fehler)}
            <h2>Nicht angemeldet.</h2>
        	<a href="login.php">Link zum Login.</a>
    {else}
		<h2>Angemeldet</h2>
		<p>Session-ID: {$sessionId}</p>
        <a href="logout.php">Ausloggen</a>
    {/if}
</body>
</html>
