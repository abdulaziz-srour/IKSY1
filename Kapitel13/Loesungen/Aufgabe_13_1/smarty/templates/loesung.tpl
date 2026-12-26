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
        	<input type="hidden" name="csrfToken" value="{$csrfToken}">
        
        	<label for="i_projekt">Projektbezeichnungen:</label>
				<select name="projekt_nr" id="i_projekt" required>
				    <option value="">bitte wählen</option>
				    {foreach key=projektNr item=bezeichnung from=$projekte}
				        <option value="{$projektNr}">{$bezeichnung}</option>
				    {/foreach}
				</select>

        	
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
				    	<th>Projektbezeichnung</th>
				    	<th>Projektartbezeichnung</th>
				    	<th>Aufwand in Personentagen</th>
				    	<th>Projektkosten</th>
				    </tr>
				        <tr>
				            <td>{$projektNr}</td>
				            <td>{$projektbezeichnung}</td>
				            <td>{$projektartbezeichnung}</td>
				            <td>{$projektAufwandTage}</td>
				            <td>{$projektkosten|number_format:2:",":"."} €</td>
				        </tr>
				</table>
			{/if}
        {/if}
        <a href="loesung.php">Neue Eingabe</a>
    {/if}
</body>
</html>
