<?php

    namespace App\Utils;

    class OpcoesUtil {

        public static function getStatusCadastro(){
            $status = array();
            $status[] = ['id' => 1, 'descricao' => "Ativo"];
            $status[] = ['id' => 2, 'descricao' => "Inativo"];
            return $status;
        }

        public static function getAmbientes(){
            $status = array();
            $status[] = ['id' => "homo", 'descricao' => "Homologação"];
            $status[] = ['id' => "prod", 'descricao' => "Produção"];
            return $status;
        }

    }

?>