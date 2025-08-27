<?php

    namespace App\Database\Tbls;

    class TblStatusPagamento {

        private $id;
        private $descricao;

        const STATUS_AGUARDANDO = 1;
        const STATUS_PAGO = 2;
        const STATUS_PROCESSAMENTO = 3;
        const STATUS_DEVOLVIDO = 4;
        const STATUS_CANCELADO = 5;
        const STATUS_REJEITADO = 6;
        const STATUS_COBRADO_VOLTA = 7;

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
