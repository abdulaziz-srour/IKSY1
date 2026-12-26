<?php
    class User
    {
        public static function holePasswortVonBenutzernamen($link, $name)
        {
            $query="select Passwort
    			from User
    			where Username='$name'";
            return DbFunctions::getFirstFieldOfResult($link, $query);
        }
        
        public static function holePasswortNeuVonBenutzernamen($link, $name)
        {
            $query="select PasswortNeu
            from User
            where Username='$name'";
            return DbFunctions::getFirstFieldOfResult($link, $query);
        }

        public static function holeIDVonBenutzernamen($link, $name)
        {
            $query="select UserId
    			from User
    			where Username='$name'";
            return DbFunctions::getFirstFieldOfResult($link, $query);
        }

        public static function fuegeEin($link, $user, $passwort)
        {
            $passwortNeu = password_hash($passwort, PASSWORD_DEFAULT);            
            
            $insertQuery="insert into User
						(Username, Passwort, PasswortNeu)
					   values
					   	('$user', md5('$passwort'), '$passwortNeu')";
            DbFunctions::executeQuery($link, $insertQuery);
        }
    }
?>