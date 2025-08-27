<?php

	namespace App\Repositories;
	
	use App\Database\DbConexao;
	use App\Database\Tbls\TblLogWebhookPagamento;
	
	class LogWebhookPagamentoRepository extends DbConexao {
	
		private $tbl;
		
		public function __construct(){
			$this->tbl = "logs_webhook_pagamento";
		}
		
		public function findById($id){
		
			$logWebhookPagamento = null;
			
			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id LIMIT 1");
			$sql->bindParam(":id", $id, \PDO::PARAM_INT);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				$registro = $sql->fetch();
				$logWebhookPagamento = new TblLogWebhookPagamento;
				$logWebhookPagamento->parse($registro);
			}
			
			return $logWebhookPagamento;
		}
		
		public function insert($logWebhookPagamento){
		
			$row = $logWebhookPagamento->toArray();
			
			$sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(provedor_pagamento_id, conteudo, codigo_identificacao, data_criacao)
			VALUES(:provedor_pagamento_id, :conteudo, :codigo_identificacao, :data_criacao)");
			$sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
			$sql->bindParam(":conteudo", $row['conteudo'], \PDO::PARAM_STR);
			$sql->bindParam(":codigo_identificacao", $row['codigo_identificacao'], \PDO::PARAM_STR);
			$sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
			$sql->execute();
			
			return ($sql->rowCount() > 0);
		}
		
		public function update($logWebhookPagamento){
		
			$row = $logWebhookPagamento->toArray();
			
			$sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET provedor_pagamento_id = :provedor_pagamento_id, conteudo = :conteudo, codigo_identificacao = :codigo_identificacao, data_atualizacao = :data_atualizacao WHERE id = :id");
			$sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
			$sql->bindParam(":conteudo", $row['conteudo'], \PDO::PARAM_STR);
			$sql->bindParam(":codigo_identificacao", $row['codigo_identificacao'], \PDO::PARAM_STR);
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
