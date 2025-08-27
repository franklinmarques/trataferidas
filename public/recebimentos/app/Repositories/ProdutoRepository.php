<?php

    namespace App\Repositories;

    use App\Database\Clausula;
	use App\Database\DbConexao;
	use App\Database\Tbls\TblProduto;
    use App\Utils\Config;
	
	class ProdutoRepository extends DbConexao {
		
		private $tbl;
        private $view;
		
		public function __construct(){
			$this->tbl = "produtos";
            $this->view = "vw_produtos";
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

                if(!empty($filtros['id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("id = :id");
					$clausula->setNome(":id");
					$clausula->setValor($filtros['id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['nome'])){
					$clausula = new Clausula;
					$clausula->setFiltro("nome LIKE :nome");
					$clausula->setNome(":nome");
					$clausula->setValor("%{$filtros['nome']}%");
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['valor_inicio'])){
					$clausula = new Clausula;
					$clausula->setFiltro("valor >= :valor_inicio");
					$clausula->setNome(":valor_inicio");
					$clausula->setValor($filtros['valor_inicio']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['valor_fim'])){
					$clausula = new Clausula;
					$clausula->setFiltro("valor <= :valor_fim");
					$clausula->setNome(":valor_fim");
					$clausula->setValor($filtros['valor_fim']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['data_inicio'])){
					$clausula = new Clausula;
					$clausula->setFiltro("data_criacao >= :data_inicio");
					$clausula->setNome(":data_inicio");
					$clausula->setValor($filtros['data_inicio']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['data_fim'])){
					$clausula = new Clausula;
					$clausula->setFiltro("data_criacao <= :data_fim");
					$clausula->setNome(":data_fim");
					$clausula->setValor($filtros['data_fim']);
					$clausula->setTipo(\PDO::PARAM_STR);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['usuario_id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("usuario_id = :usuario_id");
					$clausula->setNome(":usuario_id");
					$clausula->setValor($filtros['usuario_id']);
					$clausula->setTipo(\PDO::PARAM_INT);
					$where[] = $clausula->toArray();
				}

                if(!empty($filtros['status_cadastro_id'])){
					$clausula = new Clausula;
					$clausula->setFiltro("status_cadastro_id = :status_cadastro_id");
					$clausula->setNome(":status_cadastro_id");
					$clausula->setValor($filtros['status_cadastro_id']);
					$clausula->setTipo(\PDO::PARAM_INT);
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
					$row = $this->criaRowView($registro);
					$rows[] = $row;
				}
				
				$select['registros'] = $rows;
			}else{
				$select['registros'] = [];
			} 
			
			return $select;
        }

        public function findById($id, $usuarioId = null){

            $produto = null;
            $statusExcluido = self::STATUS_CADASTRO_EXCLUIDO;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id AND status_cadastro_id != :status_excluido LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id AND usuario_id = :usuario_id AND status_cadastro_id != :status_excluido LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }

            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $produto = new TblProduto;
                $produto->parse($registro);
            }

            return $produto;
        }
        
        public function findAll($usuarioId){

            $rows = array();
            
            $statusExcluido = self::STATUS_CADASTRO_EXCLUIDO;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE status_cadastro_id != :status_excluido ORDER BY nome");
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE usuario_id = :usuario_id AND status_cadastro_id != :status_excluido ORDER BY nome");
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }
            $sql->execute();

            if($sql->rowCount() > 0){
                while($registro = $sql->fetch()){
                    $produto = new TblProduto;
                    $produto->parse($registro);
                    $rows[] = $produto;
                }
            }

            return $rows;
        }

        public function findByViewId($id, $usuarioId){

            $produto = null;
            $statusExcluido = self::STATUS_CADASTRO_EXCLUIDO;
            $sql = null;

            if($usuarioId == null){
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE id = :id AND status_cadastro_id != :status_excluido LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }else{
                $sql = self::getPdo()->prepare("SELECT * FROM {$this->view} WHERE id = :id AND usuario_id = :usuario_id AND status_cadastro_id != :status_excluido LIMIT 1");
                $sql->bindParam(":id", $id, \PDO::PARAM_INT);
                $sql->bindParam(":usuario_id", $usuarioId, \PDO::PARAM_INT);
                $sql->bindParam(":status_excluido", $statusExcluido, \PDO::PARAM_INT);
            }
            $sql->execute();

            if($sql->rowCount() > 0){
                $registro = $sql->fetch();
                $produto = $this->criaRowView($registro);
            }

            return $produto;
        }

        public function criaRowView($registro){

            $produto = new TblProduto;
            $produto->parse($registro);
            $produto = $produto->toArray();
            $produto['valor_formatado'] = number_format(floatval($registro['valor']), 2, ',', '.');
            $produto['usuario_criacao'] = $registro['usuario_criacao'];
            $produto['status_cadastro'] = $registro['status_cadastro'];
            $produto['data_criacao_br'] = $registro['data_criacao_br'];
            $produto['data_atualizacao_br'] = $registro['data_atualizacao_br'];

            return $produto;
        }

        public function insert($produto){

            $row = $produto->toArray();

            $sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(nome, valor, usuario_id, status_cadastro_id, data_criacao)
            VALUES(:nome, :valor, :usuario_id, :status_cadastro_id, :data_criacao)");
            $sql->bindParam(":nome", $row['nome'], \PDO::PARAM_STR);
            $sql->bindParam(":valor", $row['valor'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
            $sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
            $sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
            $sql->execute();
            
            return ($sql->rowCount() > 0);
        }
        
        public function update($produto){
			
			$row = $produto->toArray();
			
			$sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET nome = :nome, valor = :valor, usuario_id = :usuario_id, status_cadastro_id = :status_cadastro_id, data_atualizacao = :data_atualizacao WHERE id = :id");
            $sql->bindParam(":nome", $row['nome'], \PDO::PARAM_STR);
            $sql->bindParam(":valor", $row['valor'], \PDO::PARAM_STR);
            $sql->bindParam(":usuario_id", $row['usuario_id'], \PDO::PARAM_INT);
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
