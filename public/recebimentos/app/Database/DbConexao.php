<?php

	namespace App\Database;

	use App\Utils\Config;

	abstract class DbConexao {
		
		private static $pdo;
		
		const STATUS_CADASTRO_ATIVO = 1;
		const STATUS_CADASTRO_INATIVO = 2;
		const STATUS_CADASTRO_EXCLUIDO = 3;
		
		const ROW_OBJECT = "object";
		const ROW_ARRAY = "array";
		
		public static function getPdo(){
			if(!self::$pdo){
				$host = Config::getDbHost();
				$dbname = Config::getDbName();
				$user = Config::getDbUser();
				$password = Config::getDbPassword();
				
				self::$pdo = new \PDO("mysql:host={$host};dbname={$dbname};charset=utf8", $user, $password);
				self::$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
			}
			return self::$pdo;
		}
		
		public function select($tbl, $query, $wheres, $page, $limit, $orderBy){
	
			$retorno = null;
			$paginate = false;
			$atual = 0;
			
			foreach($wheres as $k => $where){
				if($k == 0){
					$query .= " WHERE ";
				}else{
					$query .= " AND ";
				}
				$query .= "{$where['filtro']}";
			}
				
			if($orderBy){
				$query .= " ORDER BY";
				foreach($orderBy as $k => $order){
					if($k > 0){
						$query .= " ,";
					}
					$query .= " {$order}";
				}
			}
			
			if($page){
				$paginate = true;
				$atual = ($page - 1) * $limit;
				$query .= " LIMIT :atual, :limite";
			}
			
			$sql = self::getPdo()->prepare($query);
			foreach($wheres as $where){
				$sql->bindParam($where['nome'], $where['valor'], $where['tipo']);
			}
				
			if($paginate){
				$sql->bindParam(":atual", $atual, \PDO::PARAM_INT);
				$sql->bindParam(":limite", $limit, \PDO::PARAM_INT);
			}
			
			$sql->execute();
			
			$dados = [
				'registros' => $sql
			];
			
			if($paginate){
				$count = $this->selectCount($tbl, $wheres);
				$dados['paginate'] = [
					'atual' => $page,
					'limite' => $limit,
					'total' => $count
				];	
				
			}
			
			return $dados;
		}
		
		public function selectCount($tbl, $wheres){
			
			$retorno = null;
			$query = "SELECT COUNT(*) FROM {$tbl}";
			
			foreach($wheres as $k => $where){
				if($k == 0){
					$query .= " WHERE ";
				}else{
					$query .= " AND ";
				}
				$query .= "{$where['filtro']}";
			}
				
			$sql = self::getPdo()->prepare($query);
			foreach($wheres as $where){
				$sql->bindParam($where['nome'], $where['valor'], $where['tipo']);
			}
			$sql->execute();
				
			if($sql->rowCount() > 0){
				$row = $sql->fetch();
				$retorno = intval($row[0]);
			}else{
				throw new \Exception("Erro ao pegar o número de registros da tabela {$tbl}!");
			}
			
			return $retorno;
		}

		public static function getStatusCadastroLista(){
			$status = array();
			$status[] = ['id' => self::STATUS_CADASTRO_ATIVO, 'descricao' => "Ativo"];
			$status[] = ['id' => self::STATUS_CADASTRO_INATIVO, 'descricao' => "Inativo"];
			$status[] = ['id' => self::STATUS_CADASTRO_EXCLUIDO, 'descricao' => "Excluído"];

			return $status;
		}

		public static function getStatusCadastroSelect(){
			$statusExcluido = self::STATUS_CADASTRO_EXCLUIDO;
			return array_filter(self::getStatusCadastroLista(), function($status)use($statusExcluido){
				return ($status['id'] != $statusExcluido);
			});
		}
		
		public static function getStatusCadastro($status_cadastro_id){
			$statusLista = self::getStatusCadastroLista();
			$status = null;
			for($i = 0; $i < count($statusLista); $i++){
				if($status_cadastro_id == $statusLista[$i]['id']){
					$status = $statusLista[$i];
					break;
				}
			}

			if($status == null){
				throw new \Exception("Status cadastro desconhecido");
			}

			return $status;
		}

		public static function geraCodigoInsercao(){
			$codigo = rand(0, 100000);
			return strval(time()).strval($codigo);
		}
		
	}

?>

