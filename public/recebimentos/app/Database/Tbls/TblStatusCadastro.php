<?php

    namespace App\Database\Tbls;

    class TblStatusCadastro {

        private $id;
        private $descricao;

        const ATIVO = 1;
        const INATIVO = 2;
        const EXCLUIDO = 3;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->descricao = $form['descricao'];
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'descricao' => $this->descricao
            ];
        }

        public function setId($id){
            $this->id = $id;
            return $this;
        }

        public function getId(){
            return $this->id;
        }

        public function setDescricao($descricao){
            $this->descricao = $descricao;
            return $this;
        }

        public function getDescricao(){
            return $this->descricao;
        }

    }

?>