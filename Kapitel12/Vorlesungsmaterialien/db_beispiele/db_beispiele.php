<?php
require_once ("./DbFunctions.inc.php");

$link = DbFunctions::connectWithDatabase ();

// Ganze Tabelle/Treffermenge als zweidimensionales Array
$sql = "Select KundeNr, Name, Rabatt From Kunde";
$result = DbFunctions::getAssociativeResultArray($link, $sql);

echo "<h1>Ganze Tabelle/Treffermenge als zweidimensionales Array: </h1>";
print_r($result);



// Ganze Tabelle/Treffermenge als Array von Primärschlüssel-Wert-Paaren
$sql = "Select KundeNr, Name From Kunde";
$result = DbFunctions::getHash($link, $sql);

echo "<h1>Ganze Tabelle/Treffermenge als Array von Primärschlüssel-Wert-Paaren:</h1>";
print_r($result);




// Erste Zeile als assoziatives Array
$sql = "Select KundeNr, Name, Rabatt From Kunde where Name = 'Meier'";
$result = DbFunctions::getHashFromFirstRow($link, $sql);

echo "<h1>Erste Zeile als assoziatives Array:</h1>";
print_r($result);




// Genau ein Wert als Ergebnis
$sql = "Select Rabatt From Kunde where Name = 'Meier'";
$result = DbFunctions::getFirstFieldOfResult($link, $sql);

echo "<h1>Genau ein Wert als Ergebnis:</h1>";
print_r($result);







?>
