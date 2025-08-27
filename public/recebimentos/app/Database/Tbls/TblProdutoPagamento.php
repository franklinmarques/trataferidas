<?php

    namespace App\Database\Tbls;

    use App\Database\DbConexao;

    class TblProdutoPagamento {

        private $id;
        private $produtoId;
        private $produtoNome;
        private $comprador;
        private $email;
        private $phone;
        private $valor;
        private $provedorPagamentoId;
        private $statusPagamentoId;
        private $arquivoTransacao;
        private $paymentId;
        private $preferenceId;
        private $usuarioId;
        private $statusCadastroId;
        private $codigoInsercao;
        private $dataCriacao;
        private $dataAtualizacao;

        public function parse($form){
            $this->id = (isset($form['id'])) ? $form['id'] : null;
            $this->produtoId = $form['produto_id'];
            $this->produtoNome = $form['produto_nome'];
            $this->comprador = $form['comprador'];
            $this->email = $form['email'];
            $this->phone = $form['phone'];
            $this->valor = $form['valor'];
            $this->provedorPagamentoId = $form['provedor_pagamento_id'];
            $this->statusPagamentoId = $form['status_pagamento_id'];
            $this->arquivoTransacao = (isset($form['arquivo_transacao'])) ? $form['arquivo_transacao'] : null;
            $this->paymentId = (isset($form['payment_id'])) ? $form['payment_id'] : null;
            $this->preferenceId = (isset($form['preference_id'])) ? $form['preference_id'] : null;
            $this->usuarioId = $form['usuario_id'];
            $this->setStatusCadastroId($form['status_cadastro_id']);
            $this->codigoInsercao = (isset($form['codigo_insercao'])) ? $form['codigo_insercao'] : null;
            $this->dataCriacao = (isset($form['data_criacao'])) ? $form['data_criacao'] : null;
            $this->dataAtualizacao = (isset($form['data_atualizacao'])) ? $form['data_atualizacao'] : null;
        }

        public function toArray(){
            return [
                'id' => $this->id,
                'produto_id' => $this->produtoId,
                'produto_nome' => $this->produtoNome,
                'comprador' => $this->comprador,
                'email' => $this->email,
                'phone' => $this->phone,
                'valor' => $this->valor,
                'provedor_pagamento_id' => $this->provedorPagamentoId,
                'status_pagamento_id' => $this->statusPagamentoId,
                'arquivo_transacao' => $this->arquivoTransacao,
                'payment_id' => $this->paymentId,
                'preference_id' => $this->preferenceId,
                'usuario_id' => $this->usuarioId,
                'status_cadastro_id' => $this->statusCadastroId,
                'codigo_insercao' => $this->codigoInsercao,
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

        public function setProdutoId($produtoId){
            $this->produtoId = $produtoId;
            return $this;
        }

        public function getProdutoId(){
            return $this->produtoId;
        }

        public function setProdutoNome($produtoNome){
            $this->produtoNome = $produtoNome;
            return $this;
        }

        public function getProdutoNome(){
            return $this->produtoNome;
        }

        public function setComprador($comprador){
            $this->comprador = $comprador;
            return $this;
        }

        public function getComprador(){
            return $this->comprador;
        }

        public function setEmail($email){
            $this->email = $email;
            return $this;
        }

        public function getEmail(){
            return $this->email;
        }

        public function setPhone($phone){
            $this->phone = $phone;
            return $this;
        }

        public function getPhone(){
            return $this->phone;
        }

        public function setValor($valor){
            $this->valor = $valor;
            return $this;
        }

        public function getValor(){
            return $this->valor;
        }

        public function setProvedorPagamentoId($provedorPagamentoId){
            $this->provedorPagamentoId = $provedorPagamentoId;
            return $this;
        }

        public function getProvedorPagamentoId(){
            return $this->provedorPagamentoId;
        }

        public function setStatusPagamentoId($statusPagamentoId){
            $this->statusPagamentoId = $statusPagamentoId;
            return $this;
        }

        public function getStatusPagamentoId(){
            return $this->statusPagamentoId;
        }

        public function setArquivoTransacao($arquivoTransacao){
            $this->arquivoTransacao = $arquivoTransacao;
            return $this;
        }

        public function getArquivoTransacao(){
            return $this->arquivoTransacao;
        }

        public function setPaymentId($paymentId){
            $this->paymentId = $paymentId;
            return $this;
        }

        public function getPaymentId(){
            return $this->paymentId;
        }

        public function setPreferenceId($preferenceId){
            $this->preferenceId = $preferenceId;
            return $this;
        }

        public function getPreferenceId(){
            return $this->preferenceId;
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
				throw new \Exception("Status cadastro do produto pagamento desconhecido");
			}

			$this->statusCadastroId = $statusCadastroId;
			return $this;
		}

        public function getStatusCadastroId(){
            return $this->statusCadastroId;
        }

        public function setCodigoInsercao($codigoInsercao){
            $this->codigoInsercao = $codigoInsercao;
            return $this;
        }

        public function getCodigoInsercao(){
            return $this->codigoInsercao;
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