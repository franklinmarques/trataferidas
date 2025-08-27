<?php

    namespace App\Database\Tbls;

    class TblNivel {

        private $id;
        private $descricao;
        private $dataCriacao;
        private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->descricao = $form['descricao'];
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'descricao' => $this->descricao,
                'data_criacao' => $this->dataCriacao,
                'data_atualizacao' => $this->dataAtualizacao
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

        public function setDataCriacao($dataCriacao){
            $this->dataCriacao = $dataCriacao;
            return $this;
        }

        public function getDataCriacao(){
            return $this->dataCriacao;
        }

        public function setDataAtualizacao($dataAtualizacao){
            $this->dataAtualizacao = $dataAtualizacao;
            return $this;
        }

        public function getDataAtualizacao(){
            return $this->dataAtualizacao;
        }

    }

?>