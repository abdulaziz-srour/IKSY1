<!DOCTYPE html>
<html lang="de">
<head>
	<meta charset="UTF-8">
	<title>Klausur-Vorlage</title>
	<link rel="stylesheet" type="text/css" href="css/formular.css">
</head>
<body>
	<h2>{$ueberschrift}</h2>
	{if isset($PHP_SELF)}
		<form method="POST" action="{$PHP_SELF}">
			<input type="hidden" name="csrfToken" value="{$csrfToken}">   {* 3. direkt nach <form> *}
		
			<label for="i_projektnr">Projekt:</label>
			<select name="projekt_nr" id="i_projektnr" required>
				<option value="">bitte wählen</option>
				{foreach key=projektNr item=bezeichnung from=$projekte}
					<option value="{$projektNr}">{$bezeichnung}</option>
				{/foreach}
			</select>
			
			<label for="i_zahl">Zahl:</label>
			<input id="i_zahl" type="number" name="zahl" min="{$minGrenze}" max="{$maxGrenze}" required>
			
			<label for="i_pdf">Ausgabe als PDF?</label>
			<input type="checkbox" name="pdf" id="i_pdf" value="ja">
			
			<button type="submit">Abschicken</button>
		</form>
	{else}
		{if isset($fehler)}
			<p>Unzulässige Eingabe.</p>
		{else}
			<p>{$ausgabeText}</p>
		{/if}
		<a href="loesung.php">Neue Berechnung</a>
	{/if}
</body>
</html>
