<?php

    namespace App\Database\Tbls;

    use App\Database\DbConexao;

    class TblProduto {

        private $id;
        private $nome;
        private $valor;
        private $usuarioId;
        private $statusCadastroId;
        private $dataCriacao;
        private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->nome = $form['nome'];
            $this->valor = $form['valor'];
            $this->usuarioId = $form['usuario_id'];
            $this->setStatusCadastroId($form['status_cadastro_id']);
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'nome' => $this->nome,
                'valor' => $this->valor,
                'usuario_id' => $this->usuarioId,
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

        public function setValor($valor){
            $this->valor = $valor;
            return $this;
        }

        public function getValor(){
            return $this->valor;
        }

        public function setUsuarioId($usuarioId){
            $this->usuarioId = $usuarioId;
            return $this;
        }

        public function getUsuarioId(){
            return $this->usuarioId;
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
				throw new \Exception("Status cadastro do produto desconhecido");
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