<?php

    namespace App\Repositories;

    use App\Database\DbConexao;
    use App\Database\Tbls\TblMercadoPagoCredenciais;

    class MercadoPagoCredenciaisRepository extends DbConexao {

        private $tbl;

        public function __construct(){
            $this->tbl = "mercado_pago_credenciais";
        }

        public function findAll(){

            $rows = array();

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl}");
            $sql->execute();

            if($sql->rowCount() > 0){
                while($registro = $sql->fetch()){
                    $mercadoPagoCredenciais = new TblMercadoPagoCredenciais;
                    $mercadoPagoCredenciais->parse($registro);
                    $rows[] = $mercadoPagoCredenciais;
                }
            }

            return $rows;
        }

        public function findByUsuarioId($usuarioId){

            $mercadoPagoCredenciais = null;

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE usuario_id = :usuario_id LIMIT 1");
            $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $mercadoPagoCredenciais = new TblMercadoPagoCredenciais;
                $mercadoPagoCredenciais->parse($registro);
            }

            return $mercadoPagoCredenciais;
        }

        public function insert($mercadoPagoCredenciais){

            $row = $mercadoPagoCredenciais->toArray();

            $sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(public_key, access_token, ambiente, usuario_id, data_criacao)
            VALUES(:public_key, :access_token, :ambiente, :usuario_id, :data_criacao)");
            $sql->bindParam(":public_key", $row['public_key'], \PDO::PARAM_STR);
            $sql->bindParam(":access_token", $row['access_token'], \PDO::PARAM_STR);
            $sql->bindParam(":ambiente", $row['ambiente'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
            $sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
            $sql->execute();

            return ($sql->rowCount() > 0);
        }

        public function update($mercadoPagoCredenciais){

            $row = $mercadoPagoCredenciais->toArray();

            $sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET public_key = :public_key, access_token = :access_token, ambiente = :ambiente, usuario_id = :usuario_id, data_atualizacao = :data_atualizacao WHERE id = :id");
            $sql->bindParam(":public_key", $row['public_key'], \PDO::PARAM_STR);
            $sql->bindParam(":access_token", $row['access_token'], \PDO::PARAM_STR);
            $sql->bindParam(":ambiente", $row['ambiente'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
            $sql->bindParam(":data_atualizacao", $row['data_atualizacao'], \PDO::PARAM_STR);
            $sql->bindParam(":id", $row['id'], \PDO::PARAM_INT);
            $sql->execute();

            return ($sql->rowCount() > 0);
        }

        public function delete($id){

            $sql = self::getPdo()->prepare("DELETE FROM {$this->tbl} WHERE id = :id");
            $sql->bindParam(":id", $id, \PDO::PARAM_INT);
            $sql->execute();

            return ($sql->rowCount() > 0);
        }

    }

?>
