<?php

	namespace App\Repositories;
	
	use App\Database\DbConexao;
	use App\Database\Clausula;
	use App\Database\Tbls\TblUsuario;
	
	class UsuarioRepository extends DbConexao {
		
		private $tbl;
		private $view;
		
		public function __construct(){
			$this->tbl = "usuarios";
			$this->view = "vw_usuarios";
		}
		
		public function findById($id){
		
			$usuario = null;
			
			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id = :id LIMIT 1");
			$sql->bindParam(":id", $id, \PDO::PARAM_INT);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				$registro = $sql->fetch();
				$usuario = new TblUsuario;
                $usuario->parse($registro);
			}
			
			return $usuario;
		}
		
		public function findByUsername($username){
		
			$usuario = null;
			$statusCadastroExcluido = self::STATUS_CADASTRO_EXCLUIDO;
			
			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE username = :username AND status_cadastro_id != :status_cadastro_excluido LIMIT 1");
			$sql->bindParam(":username", $username, \PDO::PARAM_STR);
			$sql->bindParam(":status_cadastro_excluido", $statusCadastroExcluido, \PDO::PARAM_INT);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				$registro = $sql->fetch();
				$usuario = new TblUsuario;
                $usuario->parse($registro);
			}
			
			return $usuario;
		}
		
		public function buscarRepetidosCadastrar($username, $email){
		
			$rows = array();
			$statusCadastroExcluido = self::STATUS_CADASTRO_EXCLUIDO;
			
			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE status_cadastro_id != :status_cadastro_excluido AND (username = :username OR email = :email)");
			$sql->bindParam(":status_cadastro_excluido", $statusCadastroExcluido, \PDO::PARAM_INT);
			$sql->bindParam(":username", $username, \PDO::PARAM_STR);
			$sql->bindParam(":email", $email, \PDO::PARAM_STR);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				while($registro = $sql->fetch()){
                    $usuario = new TblUsuario;
                    $usuario->parse($registro);
					$rows[] = $usuario;
				}
			}
			
			return $rows;
		}
		
		public function buscarRepetidosAtualizar($id, $username, $email){
		
			$rows = array();
			$statusCadastroExcluido = self::STATUS_CADASTRO_EXCLUIDO;

			$sql = self::getPdo()->prepare("SELECT * FROM {$this->tbl} WHERE id != :id AND status_cadastro_id != :status_cadastro_excluido AND (username = :username OR email = :email)");
			$sql->bindParam(":id", $id, \PDO::PARAM_INT);
			$sql->bindParam(":status_cadastro_excluido", $statusCadastroExcluido, \PDO::PARAM_INT);
			$sql->bindParam(":username", $username, \PDO::PARAM_STR);
			$sql->bindParam(":email", $email, \PDO::PARAM_STR);
			$sql->execute();
			
			if($sql->rowCount() > 0){
				while($registro = $sql->fetch()){
                    $usuario = new TblUsuario;
                    $usuario->parse($registro);
					$rows[] = $usuario;
				}
			}
			
			return $rows;
		}

		private function criaRowView($registro){

			$usuario = new TblUsuario;
			$usuario->parse($registro);
			$usuario = $usuario->toArray();
			$usuario['nivel'] = $registro['nivel'];
			$usuario['usuario_criacao'] = $registro['usuario_criacao'];
			$usuario['status_cadastro'] = $registro['status_cadastro'];
			$usuario['data_criacao_br'] = $registro['data_criacao_br'];
			$usuario['data_atualizacao_br'] = $registro['data_atualizacao_br'];

			return $usuario;
		}
		
		public function insert($usuario){
		
			$row = $usuario->toArray();
			
			$sql = self::getPdo()->prepare("INSERT INTO {$this->tbl}(nome, username, senha, email, celular, nivel_id, usuario_criacao_id, status_cadastro_id, data_criacao)
			VALUES(:nome, :username, :senha, :email, :celular, :nivel_id, :usuario_criacao_id, :status_cadastro_id, :data_criacao)");
			$sql->bindParam(":nome", $row['nome'], \PDO::PARAM_STR);
			$sql->bindParam(":username", $row['username'], \PDO::PARAM_STR);
			$sql->bindParam(":senha", $row['senha'], \PDO::PARAM_STR);
			$sql->bindParam(":email", $row['email'], \PDO::PARAM_STR);
			$sql->bindParam(":celular", $row['celular'], \PDO::PARAM_STR);
			$sql->bindParam(":nivel_id", $row['nivel_id'], \PDO::PARAM_INT);
			$sql->bindParam(":usuario_criacao_id", $row['usuario_criacao_id'], \PDO::PARAM_INT);
			$sql->bindParam(":status_cadastro_id", $row['status_cadastro_id'], \PDO::PARAM_INT);
			$sql->bindParam(":data_criacao", $row['data_criacao'], \PDO::PARAM_STR);
			$sql->execute();
			
			return ($sql->rowCount() > 0); 
		}
		
		public function update($usuario){
		
			$retorno = false;
			$row = $usuario->toArray();
			
			$sql = self::getPdo()->prepare("UPDATE {$this->tbl} SET nome = :nome, username = :username, senha = :senha, email = :email, celular = :celular, nivel_id = :nivel_id, usuario_criacao_id = :usuario_criacao_id, status_cadastro_id = :status_cadastro_id, data_atualizacao = :data_atualizacao WHERE id = :id");
			$sql->bindParam(":nome", $row['nome'], \PDO::PARAM_STR);
			$sql->bindParam(":username", $row['username'], \PDO::PARAM_STR);
			$sql->bindParam(":senha", $row['senha'], \PDO::PARAM_STR);
			$sql->bindParam(":email", $row['email'], \PDO::PARAM_STR);
			$sql->bindParam(":celular", $row['celular'], \PDO::PARAM_STR);
			$sql->bindParam(":nivel_id", $row['nivel_id'], \PDO::PARAM_INT);
			$sql->bindParam(":usuario_criacao_id", $row['usuario_criacao_id'], \PDO::PARAM_INT);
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
