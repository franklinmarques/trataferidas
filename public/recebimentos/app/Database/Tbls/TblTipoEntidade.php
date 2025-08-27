<?php

    namespace App\Database\Tbls;

    class TblTipoEntidade {

        private $id;
        private $nome;

        const PRODUTO = 1;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->nome = $form['nome'];
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'nome' => $this->nome
            ];
        }

        public function setId($id){
            $this->id = $id;
            return $this;
        }

        public function getId(){
            return $this->id;
        }

        public function setNome($nome){
            $this->nome = $nome;
            return $this;
        }

        public function getNome(){
            return $this->nome;
        }

    }

?>