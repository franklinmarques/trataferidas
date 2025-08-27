<?php

    namespace App\Repositories;

    use App\Database\DbConexao;
    use App\Database\Tbls\TblNivel;

    class NivelRepository extends DbConexao {

        private $tbl;

        public function __construct(){
            $this->tbl = "niveis";
        }

        public function findAll(){

            $rows = array();

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl}");
            $sql->execute();

            if($sql->rowCount() > 0){
                while($registro = $sql->fetch()){
                    $nivel = new TblNivel;
                    $nivel->parse($registro);
                    $rows[] = $nivel;
                }
            }

            return $rows;
        }

    }

?>