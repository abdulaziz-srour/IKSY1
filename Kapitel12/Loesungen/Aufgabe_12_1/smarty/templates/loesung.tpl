<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="UTF-8">
	<title>Projektauswertung</title>
	<link rel="stylesheet" type="text/css" href="formular.css">
</head>
<body>
	<h2>Projektauswertung</h2>
	{if isset($PHP_SELF)}
        <form method="POST" action="{$PHP_SELF}">
        	<label for="i_projektnr">Projektnummer:</label>
			<input type="number" name="projekt_nr" id="i_projektnr" min="{$minProjektNr}" required>
        	
            <button type="submit">Abschicken</button>
        </form>
    {else}
        {if isset($fehler)}
        	<p>Ungültige Eingabe.</p>
        {else}
        	{if isset($keinProjekt)}
            	<p>Kein Projekt gefunden.</p>
            {else}
	            <table>
				    <tr>
				    	<th>ProjektNr</th>
				    	<th>Bezeichnung</th>
				    	<th>ProjektartNr</th>
				    	<th>AufwandTage</th>
				    </tr>
				        <tr>
				            <td>{$projektNr}</td>
				            <td>{$projektBezeichnung}</td>
				            <td>{$projektProjektartNr}</td>
				            <td>{$projektAufwandTage}</td>
				        </tr>
				</table>
			{/if}
        {/if}
        <a href="loesung.php">Neue Eingabe</a>
    {/if}
</body>
</html>
