<?php

    namespace App\Services;

    use App\Database\Tbls\TblMercadoPagoCredenciais;
	use App\Database\Tbls\TblProdutoPagamento;
    use App\Repositories\MercadoPagoCredenciaisRepository;
    use App\Utils\Config;
	use App\Utils\Utilitarios;
    use App\Database\Tbls\TblProvedorPagamento;
	use App\Services\LogWebhookPagamentoService;
    use App\Api\MercadoPagoClientApi;
    use App\Database\Tbls\TblTipoEntidade;
    use App\Database\Tbls\TblTransacao;
    use App\Database\Tbls\TblStatusCadastro;
    use App\Database\Tbls\TblStatusPagamento;
    use App\Repositories\TransacaoRepository;
    use App\Repositories\ProdutoPagamentoRepository;
    use App\Utils\ArquivoUtil;

    class MercadoPagoService {

        private $repository;
        private $credenciais;
        private $usuarioId;
		private $clientApi;

        public function __construct(){
            $this->repository = new MercadoPagoCredenciaisRepository();
        }

        public function setUsuarioId($usuarioId){
            $this->usuarioId = $usuarioId;
        }

        public function getCredenciais(){
            return $this->credenciais;
        }
        
        public function loadCredenciais(){
			if($this->credenciais == null){
                $this->credenciais = $this->repository->findByUsuarioId($this->usuarioId);
            }
		}

        public function salvarCredenciais($form){

            $erros = array();

            if(empty($form['public_key'])){
                $erros[] = "Public Key não pode ser vazio";
            }

            if(empty($form['access_token'])){
                $erros[] = "Access Token não pode ser vazio";
            }

            if(empty($form['ambiente'])){
                $erros[] = "Ambiente não pode ser vazio";
            }

            if(empty($form['usuario_id'])){
                $erros[] = "Usuário não identificado";
            }

            if(count($erros) > 0){
                return [
                    'success' => false,
                    'msg' => $erros[0],
                    'erros' => $erros
                ];
            }

            $dataAtual = strval(date('Y-m-d H:i:s'));

            $mercadoPagoCredenciais = $this->repository->findByUsuarioId($form['usuario_id']);
            if($mercadoPagoCredenciais != null){
                $form['id'] = $mercadoPagoCredenciais->getId();
                $form['data_criacao'] = $mercadoPagoCredenciais->getDataCriacao();
            }else{
                $form['data_criacao'] = $dataAtual;
                $mercadoPagoCredenciais = new TblMercadoPagoCredenciais;
            }

            $mercadoPagoCredenciais->parse($form);

            if($mercadoPagoCredenciais->getId() != null){
                $mercadoPagoCredenciais->setDataAtualizacao($dataAtual);
                $update = $this->repository->update($mercadoPagoCredenciais);
                if($update){
                    return [
                        'success' => true,
                        'msg' => "Credenciais do Mercado Pago salvas com sucesso"
                    ];
                }else{
                    return [
                        'success' => false,
                        'msg' => "Não foi possível salvar as credenciais do Mercado Pago"
                    ];
                }
            }else{
                $insert = $this->repository->insert($mercadoPagoCredenciais);
                if($insert){
                    return [
                        'success' => true,
                        'msg' => "Credenciais do Mercado Pago cadastradas com sucesso"
                    ];
                }else{
                    return [
                        'success' => false,
                        'msg' => "Não foi possível cadastrar as credenciais do Mercado Pago"
                    ];
                }
            }
        }

        private function initClientApi(){
			
			$this->loadCredenciais();

            if($this->credenciais == null){
				throw new \Exception("Credenciais do Mercado Pago não encontradas");
            }

			if($this->clientApi == null){
				$this->clientApi = new MercadoPagoClientApi();
				$this->clientApi->setAccessToken($this->credenciais->getAccessToken());
			}

        }

		public function createPreference($externalReference, $entidadeId, $comprador, $email, $phone, $description, $quantity, $price){

            $this->initClientApi();

			$response = $this->clientApi->createPreference($externalReference, $entidadeId, $comprador, $email, $phone, $description, $quantity, $price);
			if(!isset($response['id'])){
				$error = (isset($response['error'])) ? $response['error'] : "Error";
				$messageError = (isset($response['message'])) ? $response['message'] : "não foi possível criar preference no Mercado Pago";
				return [
                    'success' => false,
                    'msg' => $error.": ".$messageError
                ];
			}

			return [
                'success' => true,
                'msg' => "Preference criada com sucesso no Mercado Pago",
                'dados' => [
					'preference_id' => $response['id'],
					'public_key' => $this->credenciais->getPublicKey()
				]
            ];			
        }
        
        public function createPix($external_reference, $entidadeId, $comprador, $email, $phone, $cpf, $description, $quantity, $price){
			
			$this->initClientApi();
			
			$arquivoTransacao = $external_reference.".json";
			
			$response = $this->clientApi->createPayment($external_reference, "pix", $entidadeId, $comprador, $email, $phone, $cpf, $description, $quantity, $price);
			if(!isset($response['point_of_interaction'])){
				$error = (isset($response['error'])) ? $response['error'] : "Error";
				$messageError = (isset($response['message'])) ? $response['message'] : "não foi possível criar o payment pix no Mercado Pago";
				return [
					'success' => false,
					'msg' => $error.": ".$messageError
				];
			}
			
			return [
				'success' => true,
				'msg' => "Pix do Mercado Pago criado com sucesso",
				'dados' => [
					'qr_code' => $response['point_of_interaction']['transaction_data']['qr_code'],
					'qr_code_img' => $response['point_of_interaction']['transaction_data']['qr_code_base64'],
					'arquivo_transacao' => $arquivoTransacao,
					'external_reference' => $external_reference,
					'payment_id' => $response['id']
				]
			];
		}        
        
        public function webhook($params){

            $dataId = (isset($params['data_id'])) ? $params['data_id'] : null;
			if($dataId == null){
				return [
					'success' => false,
					'msg' => "data_id não encontrada"
				];
			}
			
			if($params['type'] != "payment"){
				return [
					'success' => false,
					'msg' => "Type na requisição não é payment"
				];
			}

            $todasCredenciais = $this->repository->findAll();
            if(count($todasCredenciais) == 0){
                return [
                    'success' => false,
                    'msg' => "Nenhuma credencial do Mercado Pago encontrada"
                ];
            }

            $achou = false;
            $clientApi = new MercadoPagoClientApi();
			$response = null;
            for($i = 0; $i < count($todasCredenciais); $i++){
                $this->credenciais = $todasCredenciais[$i];
                $clientApi->setAccessToken($this->credenciais->getAccessToken());
                $response = $clientApi->findPayment($dataId);
                if(isset($response['code']) && $response['code'] == "unauthorized"){
                    continue;
                }else if(isset($response['message']) && isset($response['error'])){
                    continue;
                }else{
                    $achou = true;
                    break;
                }
            }

			if(!$achou){
				return [
					'success' => false,
					'msg' => "Credenciais da api do Mercado Pago não encontrada"
				];
			}
			
			$params['codigo_identificacao'] = $response['external_reference'];

			$logWebhookPagamentoService = new LogWebhookPagamentoService();
			$logWebhookPagamentoService->registrar($params, TblProvedorPagamento::MERCADO_PAGO);

			$resultCodigoIdentificacao = Utilitarios::extrairDadosCodigoIdentificacaoTransacao($response['external_reference']);
			
			$codigoIdentificacao = $response['external_reference'];
			$tipoEntidadeId = $resultCodigoIdentificacao['tipoEntidadeId'];
			$entidadePagamentoId = $resultCodigoIdentificacao['entidadePagamentoId'];
			$dataAtual = strval(date('Y-m-d H:i:s'));
			
			$transacaoRepository = new TransacaoRepository();
			
			if($params['json']['action'] == "payment.created" || $params['json']['action'] == "payment.updated"){
				
				$transacao = array();
				
				if($params['json']['action'] == "payment.updated"){
					$transacao = $transacaoRepository->findByCodigoIdentificacao($codigoIdentificacao);
				}
				
				if(count($transacao) == 0){
					$transacao = new TblTransacao;
					$transacao->setTipoEntidadeId($tipoEntidadeId)
						->setEntidadePagamentoId($entidadePagamentoId)
						->setCodigoIdentificacao($codigoIdentificacao)
						->setProvedorPagamentoId(TblProvedorPagamento::MERCADO_PAGO)
						->setStatusTransacao($response['status'])
						->setStatusCadastroId(TblStatusCadastro::ATIVO)
						->setDataCriacao($dataAtual);
				}else{
					$transacao = $transacao[count($transacao) - 1];
					$transacao->setId(null)
						->setStatusTransacao($response['status'])
						->setDataCriacao($dataAtual);
				}
				
				$insert = $transacaoRepository->insert($transacao);
				if(!$insert){
					return [
						'success' => false,
						'msg' => "Não foi possível cadastrar a transação"
					];
				}
			}
			
			$statusPagamento = $this->getStatusPagamentoId($response['status']);

			$entidadePagamento = null;
			$entidadePagamentoRepository = null;
			$entidadeId = null;
			$entidadeNome = null;
			switch($tipoEntidadeId){
				case TblTipoEntidade::PRODUTO:
					$entidadePagamentoRepository = new ProdutoPagamentoRepository();
					$entidadePagamento = $entidadePagamentoRepository->findById($entidadePagamentoId);
					if($entidadePagamento == null){
						return [
							'success' => false,
							'msg' => "Produto pagamento não encontrado" 
						];
					}
					$entidadeId = $entidadePagamento->getProdutoId();
					$entidadeNome = "produto";
				break;
			}

			if($response['status'] == "approved"){
				if(intval($entidadePagamento->getStatusPagamentoId()) == TblStatusPagamento::STATUS_PAGO){
					return [
						'success' => true,
						'msg' => "Este {$entidadeNome} pagamento já foi processado"
					];
				}
			}
			
			$entidadePagamento->setStatusPagamentoId($statusPagamento)
				->setDataAtualizacao($dataAtual);
				
			$update = $entidadePagamentoRepository->update($entidadePagamento);
			if(!$update){
				return [
					'success' => false,
					'msg' => "Não foi possível atualizar o {$entidadeNome} pagamento"
				];
			}
			
			if($response['status'] == "approved"){
				switch($tipoEntidadeId){
					case TblTipoEntidade::PRODUTO:
						if(!empty($entidadePagamento->getArquivoTransacao())){
							$arquivoUtil = new ArquivoUtil;
							$notificaArquivoTransacao = $arquivoUtil->notificaArquivoTransacao($entidadePagamento->getArquivoTransacao().".json");
							$conteudo = [
								'codigo_identificacao' => $params['codigo_identificacao'],
								'notificacao_arquivo_transacao' => $notificacaoArquivoTransacao
							];
							$logWebhookPagamentoService->registrar($conteudo, TblProvedorPagamento::MERCADO_PAGO);
						}
					break;
				}
			}
			
			return [
				'success' => true,
				'msg' => "Notificação de pagamento processado com sucesso"
			];
		}

		public function getStatusPagamentoId($payment_status){

			switch($payment_status){
				case "pending":
					return TblStatusPagamento::STATUS_AGUARDANDO;
				break;
				case "approved":
					return TblStatusPagamento::STATUS_PAGO;
				break;
				case "authorized":
					return TblStatusPagamento::STATUS_PROCESSAMENTO;
				break;
				case "in_process":
					return TblStatusPagamento::STATUS_PROCESSAMENTO;
				break;
				case "in_mediation":
					return TblStatusPagamento::STATUS_PROCESSAMENTO;
				break;
				case "rejected":
					return TblStatusPagamento::STATUS_REJEITADO;
				break;
				case "cancelled":
					return TblStatusPagamento::STATUS_CANCELADO;
				break;
				case "refunded":
					return TblStatusPagamento::STATUS_DEVOLVIDO;
				break;
				case "charged_back":
					return TblStatusPagamento::STATUS_COBRADO_VOLTA;
				break;
				default:
					return TblStatusPagamento::STATUS_AGUARDANDO;
				break;
			}
		
		}

		public function atualizaPagamento($produtoPagamento, $paymentId){

			$dataAtual = strval(date('Y-m-d H:i:s'));

			$transacaoRepository = new TransacaoRepository();
			$transacoes = $transacaoRepository->findByCodigoIdentificacao($produtoPagamento['arquivo_transacao']);
			$transacao = null;
			if(count($transacoes) > 0){
				$transacao = $transacoes[count($transacoes) - 1];
			}else{
				$transacao = new TblTransacao;
				$transacao->setTipoEntidadeId(TblTipoEntidade::PRODUTO)
					->setEntidadePagamentoId($produtoPagamento['id'])
					->setProvedorPagamentoId(TblProvedorPagamento::MERCADO_PAGO)
					->setCodigoIdentificacao($produtoPagamento['arquivo_transacao'])
					->setStatusTransacao('')
					->setStatusCadastroId(TblStatusCadastro::ATIVO)
					->setDataCriacao($dataAtual);
			}
		
			$credenciais = $this->repository->findAll();
            if(count($credenciais) == 0){
                return [
                    'success' => false,
                    'msg' => "Nenhuma credencial do Mercado Pago encontrada"
                ];
            }

			$credenciais = $credenciais[0];

			$clientApi = new MercadoPagoClientApi();
			$clientApi->setAccessToken($credenciais->getAccessToken());
			$paymentResponse = $clientApi->findPayment($paymentId);
			if(!isset($paymentResponse['id'])){
				$error = (isset($paymentResponse['error'])) ? $paymentResponse['error'] : "Error";
				$messageError = (isset($paymentResponse['message'])) ? $paymentResponse['message'] : "não foi possível obter payment do Mercado Pago";
				return [
					'success' => false,
					'msg' => $error.": ".$messageError,
					'payment_response' => $paymentResponse
				];
			}
		
			if($produtoPagamento['arquivo_transacao'] != $paymentResponse['external_reference']){
				return [
					'success' => false,
					'msg' => "External reference do produto pagamento não corresponde ao retornado pela api do Mercado Pago"
				];
			}
		
			$paymentStatus = $paymentResponse['status'];
		
			if($transacao->getStatusTransacao() != $paymentStatus){
		
				$statusPagamentoId = $this->getStatusPagamentoId($paymentStatus);
				if($statusPagamentoId == 0){
					return [
						'success' => false,
						'msg' => "Status pagamento ".$paymentStatus." inválido"
					];
				}

				$produtoPagamento['status_pagamento_id'] = $statusPagamentoId;
				$produtoPagamento['payment_id'] = $paymentId;
				$produtoPagamento['data_atualizacao'] = $dataAtual;
				$rowProdutoPagamento = new TblProdutoPagamento;
				$rowProdutoPagamento->parse($produtoPagamento);
				$produtoPagamentoRepository = new ProdutoPagamentoRepository();
				$update = $produtoPagamentoRepository->update($rowProdutoPagamento);
				$produtoPagamento = $produtoPagamentoRepository->findByViewId($rowProdutoPagamento->getId());
		
				$transacao->setStatusTransacao($paymentStatus);
				$insert = $transacaoRepository->insert($transacao);
				if(!$insert){
					return [
						'success' => false,
						'msg' => "Transação não pode ser cadastrada",
						'dados' => $transacao->toArray()
					];
				}
			}
		
			return [
				'success' => true,
				'msg' => "Transação atualizada com sucesso",
				'dados' => [
					'payment_status' => $paymentResponse['status'],
					'produto_pagamento' => $produtoPagamento
				]
			];

		}

    }

?>
