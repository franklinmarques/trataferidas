<?php

    namespace App\Repositories;

    use App\Database\DbConexao;
    use App\Database\Tbls\TblStatusPagamento;

    class StatusPagamentoRepository extends DbConexao {

        private $tbl;

        public function __construct(){
            $this->tbl = "status_pagamento";
        }

        public function findById($id){

            $statusPagamento = null;

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id LIMIT 1");
            $sql->bindParam(":id", $id, \PDO::PARAM_INT);
            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $statusPagamento = new TblStatusPagamento;
                $statusPagamento->parse($registro);
            }

            return $statusPagamento;
        }

        public function findAll(){

            $rows = array();

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl}");
            $sql->execute();

            if($sql->rowCount() > 0){
                while($registro = $sql->fetch()){
                    $row = new TblStatusPagamento;
                    $row->parse($registro);
                    $rows[] = $row;
                }
            }

            return $rows;
        }

    }

?>