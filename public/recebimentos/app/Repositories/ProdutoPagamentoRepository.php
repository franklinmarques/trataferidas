<?php

    namespace App\Repositories;

    use App\Database\DbConexao;
    use App\Database\Clausula;
    use App\Database\Tbls\TblProdutoPagamento;
    use App\Database\Tbls\TblStatusPagamento;

    class ProdutoPagamentoRepository extends DbConexao {
        
        private $tbl;
        private $view;
        private $ultimo;

        public function __construct(){
            $this->tbl = "produto_pagamentos";
            $this->view = "vw_produto_pagamentos";
        }

        public function filter($filtros = null, $pagination = null){
		
			$query = "SELECT * FROM {$this->view}";
			$where = array();

            $clausula = new Clausula;
            $clausula->setFiltro("status_cadastro_id != :status_cadastro_excluido");
            $clausula->setNome(":status_cadastro_excluido");
            $clausula->setValor(self::STATUS_CADASTRO_EXCLUIDO);
            $clausula->setTipo(\PDO::PARAM_INT);
            $where[] = $clausula->toArray();
			
			if(isset($filtros)){

                if(isset($filtros['id']) && !empty($filtros['id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("id = :id");
					$clausula->setNome(":id");
					$clausula->setValor($filtros['id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['produto_id']) && !empty($filtros['produto_id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("produto_id = :produto_id");
					$clausula->setNome(":produto_id");
					$clausula->setValor($filtros['produto_id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['produto_nome']) && !empty($filtros['produto_nome'])){
					$clausula = new Clausula;
					$clausula->setFiltro("produto_nome LIKE :produto_nome");
					$clausula->setNome(":produto_nome");
					$clausula->setValor("%{$filtros['produto_nome']}%");
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['comprador']) && !empty($filtros['comprador'])){
					$clausula = new Clausula;
					$clausula->setFiltro("comprador LIKE :comprador");
					$clausula->setNome(":comprador");
					$clausula->setValor("%{$filtros['comprador']}%");
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['email']) && !empty($filtros['email'])){
					$clausula = new Clausula;
					$clausula->setFiltro("email = :email");
					$clausula->setNome(":email");
					$clausula->setValor($filtros['email']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['valor_inicial']) && !empty($filtros['valor_inicial'])){
					$clausula = new Clausula;
					$clausula->setFiltro("valor >= :valor_inicial");
					$clausula->setNome(":valor_inicial");
					$clausula->setValor($filtros['valor_inicial']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['valor_final']) && !empty($filtros['valor_final'])){
					$clausula = new Clausula;
					$clausula->setFiltro("valor <= :valor_final");
					$clausula->setNome(":valor_final");
					$clausula->setValor($filtros['valor_final']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['status_pagamento_id']) && !empty($filtros['status_pagamento_id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("status_pagamento_id = :status_pagamento_id");
					$clausula->setNome(":status_pagamento_id");
					$clausula->setValor($filtros['status_pagamento_id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['usuario_id']) && !empty($filtros['usuario_id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("usuario_id = :usuario_id");
					$clausula->setNome(":usuario_id");
					$clausula->setValor($filtros['usuario_id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['data_criacao_inicial']) && !empty($filtros['data_criacao_inicial'])){
					$clausula = new Clausula;
					$clausula->setFiltro("data_criacao >= :data_criacao_inicial");
					$clausula->setNome(":data_criacao_inicial");
					$clausula->setValor($filtros['data_criacao_inicial']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(isset($filtros['data_criacao_final']) && !empty($filtros['data_criacao_final'])){
					$clausula = new Clausula;
					$clausula->setFiltro("data_criacao <= :data_criacao_final");
					$clausula->setNome(":data_criacao_final");
					$clausula->setValor($filtros['data_criacao_final']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

            }

            $limit = (isset($pagination['limit'])) ? $pagination['limit'] : null;
            $page = (isset($pagination['page'])) ? $pagination['page'] : null;
            $orderBy = (isset($pagination['orderBy'])) ? $pagination['orderBy'] : null;
           
            $select = $this->select($this->view, $query, $where, $page, $limit, $orderBy);
			$sql = $select['registros'];
			if($sql->rowCount() > 0){
				$rows = array();
				while($registro = $sql->fetch()){
					$rows[] = $this->criaRowView($registro);
				}
				
				$select['registros'] = $rows;
			}else{
				$select['registros'] = [];
			} 
			
			return $select;
        }
        
        public function findById($id, $usuarioId = null){

            $produtoPagamento = null;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->execute();
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id AND usuario_id = :usuario_id LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->execute();
            }
           
            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $produtoPagamento = new TblProdutoPagamento;
                $produtoPagamento->parse($registro);
            }

            return $produtoPagamento;
        }

        public function findByPaymentId($paymentId, $usuarioId = null){

            $produtoPagamento = null;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE payment_id = :payment_id LIMIT 1");
                $sql->bindParam(":payment_id", $paymentId, \PDO::PARAM_STR);
                $sql->execute();
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE payment_id = :payment_id AND usuario_id = :usuario_id LIMIT 1");
                $sql->bindParam(":payment_id", $paymentId, \PDO::PARAM_STR);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->execute();
            }
           
            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $produtoPagamento = new TblProdutoPagamento;
                $produtoPagamento->parse($registro);
            }

            return $produtoPagamento;
        }
        
        public function findByViewId($id, $usuarioId = null){

            $row = null;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE id = :id LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->execute();
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE id = :id AND usuario_id = :usuario_id LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->execute();
            }
           
            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $row = $this->criaRowView($registro);
            }

            return $row;
        }

        public function findByViewExternalReference($externalReference, $usuarioId = null){

            $row = null;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE arquivo_transacao = :external_reference LIMIT 1");
                $sql->bindParam(":external_reference", $externalReference, \PDO::PARAM_STR);
                $sql->execute();
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE arquivo_transacao = :external_reference AND usuario_id = :usuario_id LIMIT 1");
                $sql->bindParam(":external_reference", $externalReference, \PDO::PARAM_STR);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->execute();
            }
           
            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $row = $this->criaRowView($registro);
            }

            return $row;
        }

        public function criaRowView($registro){

            $row = new TblProdutoPagamento;
            $row->parse($registro);
            $row = $row->toArray();

            $row['valor_formatado'] = number_format(floatval($row['valor']), 2, ',', '.');
            $row['provedor_pagamento'] = $registro['provedor_pagamento'];
            $row['status_pagamento'] = $registro['status_pagamento'];
            $row['status_cadastro'] = $registro['status_cadastro'];
            $row['data_criacao_br'] = $registro['data_criacao_br'];
            $timestamp = strtotime(date($registro['data_criacao']));
			$row['data_solicitacao'] = strval(date('d/m/Y', $timestamp));
			$row['hora_solicitacao'] = strval(date('H:i', $timestamp));
            $row['data_atualizacao_br'] = $registro['data_atualizacao_br'];
            if(intval($registro['status_pagamento_id']) == TblStatusPagamento::STATUS_PAGO){
				$timestamp = strtotime(date($registro['data_atualizacao']));
				$row['data_pagamento'] = strval(date('d/m/Y', $timestamp));
				$row['hora_pagamento'] = strval(date('H:i', $timestamp));
			}
           
            return $row;
        }

        public function getUltimoRegistro(){

            if($this->ultimo == null){
                return null;
            }

            $row = $this->ultimo->toArray();
            $produtoPagamento = null;

            $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE codigo_insercao = :codigo_insercao AND data_criacao = :data_criacao LIMIT 1");
            $sql->bindParam(":codigo_insercao", $row['codigo_insercao'], \PDO::PARAM_STR);
            $sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $produtoPagamento = new TblProdutoPagamento;
                $produtoPagamento->parse($registro);
            }

            return $produtoPagamento;
        }

        public function insert($produtoPagamento){

            $row = $produtoPagamento->toArray();
            $this->ultimo = $produtoPagamento;

            $sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(produto_id, produto_nome, comprador, email, phone, valor, provedor_pagamento_id, status_pagamento_id, arquivo_transacao, payment_id, preference_id, usuario_id, status_cadastro_id, codigo_insercao, data_criacao)
            VALUES(:produto_id, :produto_nome, :comprador, :email, :phone, :valor, :provedor_pagamento_id, :status_pagamento_id, :arquivo_transacao, :payment_id, :preference_id, :usuario_id, :status_cadastro_id, :codigo_insercao, :data_criacao)");
            $sql->bindParam(":produto_id", $row['produto_id'], \PDO::PARAM_INT);
            $sql->bindParam(":produto_nome", $row['produto_nome'], \PDO::PARAM_STR);
            $sql->bindParam(":comprador", $row['comprador'], \PDO::PARAM_STR);
            $sql->bindParam(":email", $row['email'], \PDO::PARAM_STR);
            $sql->bindParam(":phone", $row['phone'], \PDO::PARAM_STR);
            $sql->bindParam(":valor", $row['valor'], \PDO::PARAM_STR);
            $sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_pagamento_id", $row['status_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":arquivo_transacao", $row['arquivo_transacao'], \PDO::PARAM_STR);
            $sql->bindParam(":payment_id", $row['payment_id'], \PDO::PARAM_STR);
            $sql->bindParam(":preference_id", $row['preference_id'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
            $sql->bindParam(":codigo_insercao", $row['codigo_insercao'], \PDO::PARAM_STR);
            $sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
            $sql->execute();

            return ($sql->rowCount() > 0);
        }

        public function update($produtoPagamento){

            $row = $produtoPagamento->toArray();

            $sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET produto_id = :produto_id, produto_nome = :produto_nome, comprador = :comprador, email = :email, phone = :phone, valor = :valor, provedor_pagamento_id = :provedor_pagamento_id, status_pagamento_id = :status_pagamento_id, arquivo_transacao = :arquivo_transacao, payment_id = :payment_id, preference_id = :preference_id, usuario_id = :usuario_id, status_cadastro_id = :status_cadastro_id, codigo_insercao = :codigo_insercao, data_atualizacao = :data_atualizacao WHERE id = :id");
            $sql->bindParam(":produto_id", $row['produto_id'], \PDO::PARAM_INT);
            $sql->bindParam(":produto_nome", $row['produto_nome'], \PDO::PARAM_STR);
            $sql->bindParam(":comprador", $row['comprador'], \PDO::PARAM_STR);
            $sql->bindParam(":email", $row['email'], \PDO::PARAM_STR);
            $sql->bindParam(":phone", $row['phone'], \PDO::PARAM_STR);
            $sql->bindParam(":valor", $row['valor'], \PDO::PARAM_STR);
            $sql->bindParam(":provedor_pagamento_id", $row['provedor_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_pagamento_id", $row['status_pagamento_id'], \PDO::PARAM_INT);
            $sql->bindParam(":arquivo_transacao", $row['arquivo_transacao'], \PDO::PARAM_STR);
            $sql->bindParam(":payment_id", $row['payment_id'], \PDO::PARAM_STR);
            $sql->bindParam(":preference_id", $row['preference_id'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
            $sql->bindParam(":codigo_insercao", $row['codigo_insercao'], \PDO::PARAM_STR);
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
