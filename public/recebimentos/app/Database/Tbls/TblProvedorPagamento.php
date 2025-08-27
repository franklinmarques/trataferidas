<?php

    namespace App\Database\Tbls;

    use App\Database\DbConexao;

    class TblProvedorPagamento {

        private $id;
        private $nome;
        private $statusCadastroId;
        private $dataCriacao;
        private $dataAtualizacao;

        const MERCADO_PAGO = 1;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->nome = $form['nome'];
            $this->setStatusCadastroId($form['status_cadastro_id']);
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'nome' => $this->nome,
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
				throw new \Exception("Status cadastro do provedor de pagamento desconhecido");
			}

			$this->statusCadastroId = $statusCadastroId;
			return $this;
		}

        public function getStatusCadastroId($statusCadastroId){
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