<?php

    namespace App\Utils;

    class MensagemUtil {

        public function setTipo($tipo){
            $_SESSION[SESSION_KEY]['msg']['tipo'] = $tipo;
        }

        public function getTipo(){
            return isset($_SESSION[SESSION_KEY]['msg']['tipo']) ? $_SESSION[SESSION_KEY]['msg']['tipo'] : "vazio";
        }

        public function setTexto($texto){
            $_SESSION[SESSION_KEY]['msg']['texto'] = $texto;
        }

        public function getTexto(){
            return isset($_SESSION[SESSION_KEY]['msg']['texto']) ? $_SESSION[SESSION_KEY]['msg']['texto'] : "";
        }

        public function set($tipo, $texto){
            $this->setTipo($tipo);
            $this->setTexto($texto);
        }

        public function get(){
            $conteudo = [
                "tipo" => $this->getTipo(),
                "texto" => $this->getTexto()
            ];

            unset($_SESSION[SESSION_KEY]['msg']);

            return $conteudo;
        }

    }

?>
