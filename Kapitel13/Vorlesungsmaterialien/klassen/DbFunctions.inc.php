<?php

    class DbFunctions
    {

        public static function connectWithDatabase()
        {
            $link=mysqli_connect('localhost', 'wiInf', 'wiInf');
            $query="use wiInf_IKSYVorlesung";
            self::executeQuery($link, $query);
            return $link;
        }

        public static function getHash($link, $query)
        {
            $result=self::executeQuery($link, $query);
            $countRows=mysqli_num_rows($result);
            if ($countRows==0)
            {
                return null;
            }
            $fieldList=array();
            for ($i=0; $i<$countRows; $i++)
            {
                $row=mysqli_fetch_row($result);
                $fieldList[$row[0]]=$row[1];
            }
            mysqli_free_result($result);
            return $fieldList;
        }

        public static function executeQuery($link, $query)
        {
            $result=mysqli_query($link, $query);
            return $result;
        }

        public static function getFirstFieldOfResult($link, $query)
        {
            $result=self::executeQuery($link, $query);
            if (mysqli_num_rows($result)==0)
            {
                return null;
            }
            $row=mysqli_fetch_row($result);
            mysqli_free_result($result);
            return ($row[0]);
        }

        public static function escape($link, $str)
        {
            if (ini_get('magic_quotes_gpc'))
            {
                $str=stripslashes($str);
            }
            return mysqli_real_escape_string($link, $str);
        }
    }

?>
