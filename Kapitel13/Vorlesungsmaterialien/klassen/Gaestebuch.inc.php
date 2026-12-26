<?php

	class Gaestebuch
	{
		public static function insert($link, $name, $eintrag)
		{
			$insertQuery = "insert into gaestebuch
        				(Name, Eintrag)
        			  values
        			  	('$name', '$eintrag')";
			DbFunctions::executeQuery($link, $insertQuery);
		}

		public static function getAllEntries($link)
		{
			$query = "Select Name, Eintrag
        		from gaestebuch";
			return DbFunctions::getHash($link, $query);
		}
	}