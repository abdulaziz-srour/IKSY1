<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="UTF-8">
	<title>Projekte einer Projektart</title>
	<link rel="stylesheet" type="text/css" href="formular.css">
</head>
<body>
	<h2>Projekte einer Projektart</h2>
	{if isset($PHP_SELF)}
        <form method="POST" action="{$PHP_SELF}">
			<label for="i_projektartbezeichnung">Projektartbezeichnung:</label>
			<input type="text" name="projektartbezeichnung" id="i_projektartbezeichnung" maxlength="{$maxLaengeBezeichnung}" required>
			
            <button type="submit">Abschicken</button>
        </form>
    {else}
        {if isset($falscheEingabe)}
            <p>Ungültige Eingabe.</p>
        {else}
        	{if isset($keinProjektartNr)}
            	<p>Keine Projektart gefunden.</p>
        	{else}
	        	{if isset($keinProjekt)}
		            <p>Kein Projekt gefunden.</p>
		        {else}
		            <table>
					    <tr>
					    	<th>ProjektNr</th>
					    	<th>Projektbezeichnung</th>
					    	<th>Aufwand in Personentagen</th>
					    </tr>
		            {foreach item=projekt from=$projekte}
					    <tr>
					    	<td>{$projekt.ProjektNr}</td>
					    	<td>{$projekt.Bezeichnung}</td>
					    	<td>{$projekt.AufwandTage}</td>
					    </tr>
					{/foreach}
		            </table>
		            <p>Summe aller Aufwandtage: {$summe_aufwandtage}</p>
		         {/if}
	        {/if}
        {/if}
        <a href="loesung.php">Neue Eingabe</a>
    {/if}
</body>
</html>
