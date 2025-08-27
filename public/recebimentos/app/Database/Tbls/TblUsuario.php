<?php

	namespace App\Database\Tbls;

	use App\Database\DbConexao;
	
	class TblUsuario {
	
		private $id;
		private $nome;
		private $username;
		private $senha;
		private $email;
		private $celular;
		private $nivelId;
		private $usuarioCriacaoId;
        private $statusCadastroId;
		private $dataCriacao;
		private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->nome = $form['nome'];
            $this->username = $form['username'];
            $this->senha = (isset($form['senha'])) ? $form['senha'] : null;
            $this->email = $form['email'];
            $this->celular = $form['celular'];
            $this->nivelId = $form['nivel_id'];
            $this->usuarioCriacaoId = $form['usuario_criacao_id'];
            $this->setStatusCadastroId($form['status_cadastro_id']);
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }
		
		public function toArray(){
			return [
				'id' => $this->id,
				'nome' => $this->nome,
				'username' => $this->username,
				'senha' => $this->senha,
				'email' => $this->email,
				'celular' => $this->celular,
				'nivel_id' => $this->nivelId,
				'usuario_criacao_id' => $this->usuarioCriacaoId,
                'status_cadastro_id' => $this->statusCadastroId,
				'data_criacao' => $this->dataCriacao,
				'data_atualizacao' => $this->dataAtualizacao
			];
		}
		
		public function setId($id){
			$this->id = $id;
			return $this;
		}
	
		public function getId(){
			return $this->id;
		}
		
		public function setNome($nome){
			$this->nome = $nome;
			return $this;
		}
	
		public function getNome(){
			return $this->nome;
		}

		public function setUsername($username){
			$this->username = $username;
			return $this;
		}

		public function getUsername(){
			return $this->username;
		}
		
		public function setSenha($senha){
			$this->senha = $senha;
			return $this;
		}
	
		public function getSenha(){
			return $this->senha;
		}
		
		public function setEmail($email){
			$this->email = $email;
			return $this;
		}
	
		public function getEmail(){
			return $this->email;
		}
		
		public function setCelular($celular){
			$this->celular = $celular;
			return $this;
		}
		
		public function getCelular(){
			return $this->celular;
		}

		public function setNivelId($nivelId){
			$this->nivelId = $nivelId;
			return $this;
		}
		
		public function getNivelId(){
			return $this->nivelId;
		}
		
		public function setUsuarioCriacaoId($usuarioCriacaoId){
			$this->usuarioCriacaoId = $usuarioCriacaoId;
			return $this;
		}

		public function getUsuarioCriacaoId(){
			return $this->usuarioCriacaoId;
		}
        
        public function setStatusCadastroId($statusCadastroId){
			$statusLista = DbConexao::getStatusCadastroLista();
			$status = null;
			for($i = 0; $i < count($statusLista); $i++){
				if($statusCadastroId == $statusLista[$i]['id']){
					$status = $statusLista[$i];
					break;
				}
			}

			if($status == null){
				throw new \Exception("Status cadastro do usuário desconhecido");
			}
			$this->statusCadastroId = $statusCadastroId;
			return $this;
		}

		public function getStatusCadastroId(){
			return $this->statusCadastroId;
		}

		public function setDataCriacao($dataCriacao){
			$this->dataCriacao = $dataCriacao;
			return $this;
		}
	
		public function getDataCriacao(){
			return $this->dataCriacao;
		}
		
		public function setDataAtualizacao($dataAtualizacao){
			$this->dataAtualizacao = $dataAtualizacao;
			return $this;
		}
	
		public function getDataAtualizacao(){
			return $this->dataAtualizacao;
		}

	}

?>
