<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="UTF-8">
	<title>Projektauswertung</title>
	<link rel="stylesheet" type="text/css" href="formular.css">
</head>
<body>
	<h2>Gästebuch</h2>
	{if isset($PHP_SELF)}
        <form method="POST" action="{$PHP_SELF}">
        	<input type="hidden" name="csrfToken" value="{$csrfToken}">
        
        	<label for="i_name">Name:</label>
			<input type="text" name="name" id="i_name" maxlength="{$maxLaengeName}" required>

			<label for="i_eintrag">Eintrag:</label>
			<textarea name="eintrag" id="i_eintrag" rows="4" cols="40" maxlength="{$maxLaengeEintrag}" required></textarea>
			
            <button type="submit">Abschicken</button>
            
        </form>
	    {if isset($leer)}
	    	<p>Noch keine Gäste gespeichert</p>
	    {else}
			<table>
			    <tr>
			    	<th>Gaestebuchnummer</th>
			    	<th>Name</th>
			    	<th>Eintrag</th>
			    </tr>
		    	{foreach item=gast from=$gaeste}
			        <tr>
			            <td>{$gast.gaestebuchNr}</td>
			            <td>{$gast.Name}</td>
			            <td>{$gast.Eintrag}</td>
			        </tr>
				{/foreach}
			</table>
	    {/if}
    {else}
        {if isset($fehler)}
        	<p>Ungültige Eingabe.</p>
			<a href="loesung.php">Neue Eingabe</a>
        {/if}
    {/if}
</body>
</html>