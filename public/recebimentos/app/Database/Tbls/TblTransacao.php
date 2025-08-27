<?php

    namespace App\Database\Tbls;

    use App\Database\DbConexao;

    class TblTransacao {

        private $id;
        private $tipoEntidadeId;
        private $entidadePagamentoId;
        private $provedorPagamentoId;
        private $codigoIdentificacao;
        private $statusTransacao;
        private $statusCadastroId;
        private $dataCriacao;
        private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->tipoEntidadeId = $form['tipo_entidade_id'];
            $this->entidadePagamentoId = $form['entidade_pagamento_id'];
            $this->provedorPagamentoId = $form['provedor_pagamento_id'];
            $this->codigoIdentificacao = $form['codigo_identificacao'];
            $this->statusTransacao = $form['status_transacao'];
            $this->setStatusCadastroId($form['status_cadastro_id']);
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'tipo_entidade_id' => $this->tipoEntidadeId,
                'entidade_pagamento_id' => $this->entidadePagamentoId,
                'provedor_pagamento_id' => $this->provedorPagamentoId,
                'codigo_identificacao' => $this->codigoIdentificacao,
                'status_transacao' => $this->statusTransacao,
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

        public function setTipoEntidadeId($tipoEntidadeId){
            $this->tipoEntidadeId = $tipoEntidadeId;
            return $this;
        }

        public function getTipoEntidadeId(){
            return $this->tipoEntidadeId;
        }

        public function setEntidadePagamentoId($entidadePagamentoId){
            $this->entidadePagamentoId = $entidadePagamentoId;
            return $this;
        }

        public function getEntidadePagamentoId(){
            return $this->entidadePagamentoId;
        }

        public function setProvedorPagamentoId($provedorPagamentoId){
            $this->provedorPagamentoId = $provedorPagamentoId;
            return $this;
        }

        public function getProvedorPagamentoId(){
            return $this->provedorPagamentoId;
        }

        public function setCodigoIdentificacao($codigoIdentificacao){
            $this->codigoIdentificacao = $codigoIdentificacao;
            return $this;
        }

        public function getCodigoIdentificacao(){
            return $this->codigoIdentificacao;
        }

        public function setStatusTransacao($statusTransacao){
            $this->statusTransacao = $statusTransacao;
            return $this;
        }

        public function getStatusTransacao(){
            return $this->statusTransacao;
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
				throw new \Exception("Status cadastro da transação desconhecido");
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