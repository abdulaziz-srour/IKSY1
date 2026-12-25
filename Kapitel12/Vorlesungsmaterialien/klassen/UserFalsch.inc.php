<?php
    class UserFalsch
    {
        public static function holeIdVonBenutzernameUndPasswort($link, $name, $passwort)
        {
            $query="select UserId
    			from User
    			where Passwort=md5('$passwort')
    			and Username='$name'";
            return DbFunctions::getFirstFieldOfResult($link, $query);
        }
    }
?>