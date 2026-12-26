<?php
	session_start();
	if (!isset($_SESSION['userId']))
	{
		echo "Nicht angemeldet";
	}
	else
	{
		echo("userid= " . $_SESSION['userId']);
	}
?>