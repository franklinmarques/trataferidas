<?php

    namespace App\Utils;

    abstract class Config {

        public static function getAmbiente(){
            return AMBIENTE;
        }

        public static function getDbName(){
            return (AMBIENTE == "prod") ? DBNAME : DBNAME_DESENV;
        }

        public static function getDbHost(){
            return (AMBIENTE == "prod") ? DB_HOST : DB_HOST_DESENV;
        }

        public static function getDbUser(){
            return (AMBIENTE == "prod") ? DB_USER : DB_USER_DESENV;
        }

        public static function getDbPassword(){
            return (AMBIENTE == "prod") ? DB_PASSWORD : DB_PASSWORD_DESENV;
        }

        public static function getBaseUrl(){
            return (AMBIENTE == "prod") ? BASE_URL : BASE_URL_DESENV;
        }

        public static function getUrlRaiz(){
            return (AMBIENTE == "prod") ? URL_RAIZ : URL_RAIZ_DESENV;
        }
        
        public static function getTransacoesDir(){
            return (AMBIENTE == "prod") ? TRANSACOES_DIR : TRANSACOES_DIR_DESENV;
        }

    }

?>

