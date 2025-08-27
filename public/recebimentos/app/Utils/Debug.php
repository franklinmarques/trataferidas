<?php

    namespace App\Utils;

    class Debug {

        public static function activeErrors(){
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
        }

    }

?>