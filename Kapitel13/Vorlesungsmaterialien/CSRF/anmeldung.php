<?php
	session_start();
	require_once("../includes/startTemplate.inc.php");
	require_once("$ROOT_DIR/klassen/DbFunctions.inc.php");
	require_once("$ROOT_DIR/klassen/User.inc.php");
	$PHP_SELF = $_SERVER['PHP_SELF'];
	$REQUEST_METHOD = $_SERVER['REQUEST_METHOD'];
	if ($REQUEST_METHOD != "POST")
	{
		$smarty->assign('PHP_SELF', $PHP_SELF);
	}
	else
	{
		$link = DbFunctions::connectWithDatabase();
		$name = DbFunctions::escape($link, trim($_POST['name']));
		$passwort = trim($_POST['passwort']);
		$passwordAusDb = User::holePasswortNeuVonBenutzernamen($link, $name);
		if (!password_verify($passwort, $passwordAusDb))
		{
		    $smarty->assign('keineAnmeldung', true);
		}
		else
		{
			$userId = User::holeIDVonBenutzernamen($link, $name);
			$_SESSION['userId'] = $userId;
			header('Location: ./userEinfuegen.php');
		}
	}
	$smarty->display('csrf/anmeldung.tpl');
?>