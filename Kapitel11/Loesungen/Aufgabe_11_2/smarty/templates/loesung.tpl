<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Kundenauswahl</title>
<link rel="stylesheet" href="formular.css" type="text/css">
</head>
<body>
	<h2>Kundenauswahl</h2>
	{if isset($PHP_SELF)}
		<form method="POST" action="{$PHP_SELF}">
	        <label for="i_kunde">Kunde:</label>
			<select name="kunde" id="i_kunde" required>
				<option value="">Bitte auswählen</option>
				{foreach key=kundennummer item=nachname from=$kundeNachnameArray}
				    <option value="{$kundennummer}">{$kundeVornameArray[{$nachname}]} {$nachname}</option>
				{/foreach}
			</select>
			<button type="submit">Abschicken</button>
	    </form>
	{else}
		{if isset($fehler)}
			<p>Unzulässige Eingabe.</p>
		{else}
			<p>{$ausgabeText}</p>
		{/if}
		<a href="loesung.php">Nochmal ausprobieren</a>
	{/if}
</body>
</html>