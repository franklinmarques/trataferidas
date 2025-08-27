<?php

	namespace App\Database\Tbls;
	
	class TblLogWebhookPagamento {

		private $id;
		private $provedorPagamentoId;
		private $conteudo;
		private $codigoIdentificacao;
		private $dataCriacao;
		private $dataAtualizacao;
		
		public function parse($form){
			$this->id = (isset($form['id'])) ? $form['id'] : null;
			$this->provedorPagamentoId = $form['provedor_pagamento_id'];
			$this->conteudo = $form['conteudo'];
			$this->codigoIdentificacao = $form['codigo_identificacao'];
			$this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
			$this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
		}
		
		public function toArray(){
			return [
				'id' => $this->id,
				'provedor_pagamento_id' => $this->provedorPagamentoId,
				'conteudo' => $this->conteudo,
				'codigo_identificacao' => $this->codigoIdentificacao,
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
		
		public function setProvedorPagamentoId($provedorPagamentoId){
			$this->provedorPagamentoId = $provedorPagamentoId;
			return $this;
		}
		
		public function getProvedorPagamentoId(){
			return $this->provedorPagamentoId;
		}
		
		public function setConteudo($conteudo){
			$this->conteudo = $conteudo;
			return $this;
		}
		
		public function getConteudo(){
			return $this->conteudo;
		}

		public function setCodigoIdentificacao($codigoIdentificacao){
			$this->codigoIdentificacao = $codigoIdentificacao;
			return $this;
		}

		public function getCodigoIdentificacao(){
			return $this->codigoIdentificacao;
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
