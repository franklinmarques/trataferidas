<?php

    namespace App\Repositories;

    use App\Database\DbConexao;
    use App\Database\Tbls\TblTransacao;

    class TransacaoRepository extends DbConexao {

        private $tbl;
        private $ultimo;

        public function __construct(){
            $this->tbl = "transacoes";
        }

        public function findById($id){

            $transacao = null;

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id LIMIT 1");
            $sql->bindParam(":id", $id, \PDO::PARAM_INT);
            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $transacao = new TblTransacao;
                $transacao->parse($registro);
            }

            return $transacao;
        }
        
         public function findByCodigoIdentificacao($codigoIdentificacao){

            $rows = array();

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE codigo_identificacao = :codigo_identificacao");
            $sql->bindParam(":codigo_identificacao", $codigoIdentificacao, \PDO::PARAM_STR);
            $sql->execute();

            if($sql->rowCount() > 0){
                while($registro = $sql->fetch()){
					$transacao = new TblTransacao;
					$transacao->parse($registro);
					$rows[] = $transacao;
				}
               
            }

            return $rows;
        }
        
        public function findByVendaId($vendaId, $tipoEntidadeId){
			
			$rows = array();
			
			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE tipo_entidade_id = :tipo_entidade_id AND entidade_pagamento_id = :entidade_pagamento_id ORDER BY data_criacao DESC");
			$sql->bindParam(":tipo_entidade_id", $tipoEntidadeId, \PDO::PARAM_INT);
			$sql->bindParam(":entidade_pagamento_id", $vendaId, \PDO::PARAM_INT);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				while($registro = $sql->fetch()){
					$transacao = new TblTransacao;
					$transacao->parse($registro);
					$rows[] = $transacao;
				}
			}
			
			return $rows;
		}

        public function insert($transacao){

            $row = $transacao->toArray();
            $this->ultimo = $transacao;

            $sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(tipo_entidade_id, entidade_pagamento_id, codigo_identificacao, provedor_pagamento_id, status_transacao, status_cadastro_id, data_criacao)
            VALUES(:tipo_entidade_id, :entidade_pagamento_id, :codigo_identificacao, :provedor_pagamento_id, :status_transacao, :status_cadastro_id, :data_criacao)");
            $sql->bindParam(":tipo_entidade_id", $row['tipo_entidade_id'], \PDO::PARAM_INT);
            $sql->bindParam(":entidade_pagamento_id", $row['entidade_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":codigo_identificacao", $row['codigo_identificacao'], \PDO::PARAM_STR);
            $sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_transacao", $row['status_transacao'], \PDO::PARAM_STR);
            $sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
            $sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
            $sql->execute();

            return ($sql->rowCount() > 0);
        }

        public function update($transacao){

            $row = $transacao->toArray();

            $sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET tipo_entidade_id = tipo_entidade_id, entidade_pagamento_id = :entidade_pagamento_id, codigo_identificacao = :codigo_identificacao, provedor_pagamento_id = :provedor_pagamento_id, status_transacao = :status_transacao, status_cadastro_id = :status_cadastro_id, data_atualizacao = :data_atualizacao WHERE id = :id");
            $sql->bindParam(":tipo_entidade_id", $row['tipo_entidade_id'], \PDO::PARAM_INT);
            $sql->bindParam(":entidade_pagamento_id", $row['entidade_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":codigo_identificacao", $row['codigo_identificacao'], \PDO::PARAM_STR);
            $sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_transacao", $row['status_transacao'], \PDO::PARAM_STR);
            $sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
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
