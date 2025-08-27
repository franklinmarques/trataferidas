<?php

    namespace App\Controllers;

    use App\Database\Tbls\TblMercadoPagoCredenciais;
	use App\Database\Tbls\TblTransacao;
	use App\Database\Tbls\TblTipoEntidade;
	use App\Database\Tbls\TblProvedorPagamento;
	use App\Database\Tbls\TblStatusCadastro;
    use App\Repositories\MercadoPagoCredenciaisRepository;
	use App\Api\MercadoPagoClientApi;
    use App\Services\MercadoPagoService;
    use App\Utils\UsuarioLogin;
    use App\Utils\Config;
    use App\Utils\OpcoesUtil;
    use App\Database\DbConexao;
    use App\Repositories\TransacaoRepository;
    use App\Repositories\ProdutoPagamentoRepository;
    use App\Database\Tbls\TblStatusPagamento;

    class MercadoPagoController {

        public function getPageCredenciais(){

            try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarPermissaoPagina("MERCADO_PAGO_CREDENCIAIS");
					
                    $repository = new MercadoPagoCredenciaisRepository();
                    $mercadoPagoCredenciais = $repository->findByUsuarioId($usuarioLogin->getUserId());

                    if($mercadoPagoCredenciais == null){
                        $mercadoPagoCredenciais = new TblMercadoPagoCredenciais;
                    }
					
					return [
                        'success' => true,
                        'msg' => "Página de credenciais do Mercado Pago carregada com sucesso",
                        'dados' => [
                           'credenciais' => $mercadoPagoCredenciais,
                           'ambientes' => OpcoesUtil::getAmbientes()
                        ]
                    ];
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			} catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao acessar página de credenciais do Mercado Pago",
					'erro' => $e->getMessage()
				];
			}

        }

        public function salvarCredenciais(){

            try {
				
				if($_SERVER['REQUEST_METHOD'] == "POST"){
					
					$usuarioLogin = new UsuarioLogin();
					$temPermissao = $usuarioLogin->verificarPermissaoFuncao("MERCADO_PAGO_CREDENCIAIS");
					if(!$temPermissao['success']){
						return $temPermissao;
					}

                    $form = [
                        'public_key' => (isset($_POST['public-key'])) ? trim(filter_input(INPUT_POST, 'public-key', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
                        'access_token' => (isset($_POST['access-token'])) ? trim(filter_input(INPUT_POST, 'access-token', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
                        'ambiente' => (isset($_POST['ambiente'])) ? trim(filter_input(INPUT_POST, 'ambiente', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'usuario_id' => $usuarioLogin->getUserId()
                    ];
					
                    $service = new MercadoPagoService();
                    return $service->salvarCredenciais($form);
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			} catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao salvar credenciais do Mercado Pago: ".$e->getMessage()
				];
			}

        }

		public function findPayment(){

			try {

				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$paymentId = (isset($_GET['payment_id'])) ? trim(filter_input(INPUT_GET, 'payment_id', FILTER_SANITIZE_NUMBER_INT)) : null;
					if($paymentId == null){
						return [
							'success' => false,
							'msg' => "Payment Id não identificado"
						];
					}

					$produtoPagamentoRepository = new ProdutoPagamentoRepository();
					$produtoPagamento = $produtoPagamentoRepository->findByPaymentId($paymentId);
					if($produtoPagamento == null){
						return [
							'success' => false,
							'msg' => "Produto pagamento com esse payment_id não encontrado"
						];
					}

					$mercadoPagoCredenciaisRepository = new MercadoPagoCredenciaisRepository();
					$credenciais = $mercadoPagoCredenciaisRepository->findAll();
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
						$messageError = (isset($paymentResponse['message'])) ? $paymentResponse['message'] : "não foi possível criar o payment pix no Mercado Pago";
						return [
							'success' => false,
							'msg' => $error.": ".$messageError
						];
					}
		
					$paymentStatus = $paymentResponse['status'];
					$mercadoPagoService = new MercadoPagoService();
					$statusPagamentoId = $mercadoPagoService->getStatusPagamentoId($paymentStatus);
					$dataAtual = strval(date('Y-m-d H:i:s'));
		
					$externalReference = $paymentResponse['external_reference'];
					$transacaoRepository = new TransacaoRepository();
					$transacoes = $transacaoRepository->findByCodigoIdentificacao($externalReference);
					$transacao = null;
					if(count($transacoes) > 0){
						$transacao = $transacoes[count($transacoes) - 1];
					}else{
						$transacao = new TblTransacao;
						$transacao->setTipoEntidadeId(TblTipoEntidade::PRODUTO)
							->setEntidadePagamentoId($produtoPagamento->getId())
							->setProvedorPagamentoId(TblProvedorPagamento::MERCADO_PAGO)
							->setCodigoIdentificacao($externalReference)
							->setStatusTransacao('')
							->setStatusCadastroId(TblStatusCadastro::ATIVO)
							->setDataCriacao($dataAtual);
					}
		
					if($transacao->getStatusTransacao() != $paymentStatus){
						$transacao->setStatusTransacao($paymentStatus);
						$insert = $transacaoRepository->insert($transacao);
						if(!$insert){
							return [
								'success' => false,
								'msg' => "Transação não pode ser cadastrada",
								'dados' => $transacao->toArray()
							];
						}
		
						$produtoPagamento->setStatusPagamentoId($statusPagamentoId);
		
						$produtoPagamento->setDataAtualizacao($dataAtual);
						$updateProdutoPagamento = $produtoPagamentoRepository->update($produtoPagamento);
					}
		
					return [
						'success' => true,
						'msg' => "Transação encontrada com sucesso",
						'dados' => [
							'payment_status' => $paymentResponse['status'],
							'status_pagamento_id' => $statusPagamentoId
						]
					];

				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}

			}catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao buscar pagamento: ".$e->getMessage()
				];
			}

		}	
        
        public function webhook(){
			
			$transacao = false;
			$pdo = null;

            try {
				
				if($_SERVER['REQUEST_METHOD'] == "POST"){
					
					$json = file_get_contents("php://input");
				
					$params = [
						'data_id' => (isset($_GET['data_id'])) ? trim(filter_input(INPUT_GET, 'data_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'type' => (isset($_GET['type'])) ? trim(filter_input(INPUT_GET, 'type', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'json' => json_decode($json, true)
					];
					
					$pdo = DbConexao::getPdo();
                    $pdo->beginTransaction();
                    $transacao = true;
					
					$service = new MercadoPagoService();
					$result = $service->webhook($params);
					if($result['success']){
                        $pdo->commit();
                    }else{
                        $pdo->rollBack();
                    }

                    return $result;
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida!"
					];
				}
				
			} catch(\Exception $e){
				if($transacao){
                    $pdo->rollBack();
                }
				return [
					'success' => false,
					'msg' => "Erro ao usar webhook do Mercado Pago",
					'erro' => $e->getMessage()
				];
			}

        }
        
        public function getPagePagamento(){
			
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$params = [
						'collection_id' => (isset($_GET['collection_id'])) ? trim(filter_input(INPUT_GET, 'collection_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'collection_status' => (isset($_GET['collection_status'])) ? trim(filter_input(INPUT_GET, 'collection_status', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'payment_id' => (isset($_GET['payment_id'])) ? trim(filter_input(INPUT_GET, 'payment_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'status' => (isset($_GET['status'])) ? trim(filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'external_reference' => (isset($_GET['external_reference'])) ? trim(filter_input(INPUT_GET, 'external_reference', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'payment_type' => (isset($_GET['payment_type'])) ? trim(filter_input(INPUT_GET, 'payment_type', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'merchant_order_id' => (isset($_GET['merchant_order_id'])) ? trim(filter_input(INPUT_GET, 'merchant_order_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'preference_id' => (isset($_GET['preference_id'])) ? trim(filter_input(INPUT_GET, 'preference_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'site_id' => (isset($_GET['site_id'])) ? trim(filter_input(INPUT_GET, 'site_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'processing_mode' => (isset($_GET['processing_mode'])) ? trim(filter_input(INPUT_GET, 'processing_mode', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'merchant_account_id' => (isset($_GET['merchant_account_id'])) ? trim(filter_input(INPUT_GET, 'merchant_account_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null
					];
					
					if($params['external_reference'] == null){
						return [
							'success' => false,
							'msg' => "Não foi possível identificar o pagamento, external_reference não identificado"
						];
					}
					
					$transacaoRepository = new TransacaoRepository();
					$transacao = $transacaoRepository->findByCodigoIdentificacao($params['external_reference']);
					if(count($transacao) == 0){
						return [
							'success' => false,
							'msg' => "Nenhuma transação registrada com esse external_reference"
						];
					}
					
					$transacao = $transacao[0];
					$produtoPagamentoRepository = new ProdutoPagamentoRepository();
					$produtoPagamento = $produtoPagamentoRepository->findByViewId($transacao->getEntidadePagamentoId());
					if($produtoPagamento == null){
						return [
							'success' => false,
							'msg' => "Pagamento não encontrado"
						];
					}
					
					$tituloPagina = "Pagamento bem sucedido";
					$titulo = "Pagamento realizado com sucesso!";
					if($produtoPagamento['status_pagamento_id'] != TblStatusPagamento::STATUS_PAGO){
						$tituloPagina = "Pagamento pendente";
						$titulo = "Seu pagamento ainda não foi efetuado!";
					}

					$pago = (intval($produtoPagamento['status_pagamento_id']) == TblStatusPagamento::STATUS_PAGO); 
					
					return [
						'success' => true,
						'msg' => "Pagamento encontrado com sucesso",
						'dados' => [
							'tituloPagina' => $tituloPagina,
							'titulo' => $titulo,
							'externalReference' => $params['external_reference'],
							'produtoPagamento' => $produtoPagamento,
							'pago' => $pago,
							'urlRetorno' => Config::getUrlRaiz()."/pages/vendas/index.php"
						]
					];
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			}catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao acessar página de pagamento: ".$e->getMessage()
				];
			}
			
		}

		public function getPagePagamento2(){
			
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$params = [
						'collection_id' => (isset($_GET['collection_id'])) ? trim(filter_input(INPUT_GET, 'collection_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'collection_status' => (isset($_GET['collection_status'])) ? trim(filter_input(INPUT_GET, 'collection_status', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'payment_id' => (isset($_GET['payment_id'])) ? trim(filter_input(INPUT_GET, 'payment_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'status' => (isset($_GET['status'])) ? trim(filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'external_reference' => (isset($_GET['external_reference'])) ? trim(filter_input(INPUT_GET, 'external_reference', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'payment_type' => (isset($_GET['payment_type'])) ? trim(filter_input(INPUT_GET, 'payment_type', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'merchant_order_id' => (isset($_GET['merchant_order_id'])) ? trim(filter_input(INPUT_GET, 'merchant_order_id', FILTER_SANITIZE_NUMBER_INT)) : null,
						'preference_id' => (isset($_GET['preference_id'])) ? trim(filter_input(INPUT_GET, 'preference_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'site_id' => (isset($_GET['site_id'])) ? trim(filter_input(INPUT_GET, 'site_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'processing_mode' => (isset($_GET['processing_mode'])) ? trim(filter_input(INPUT_GET, 'processing_mode', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'merchant_account_id' => (isset($_GET['merchant_account_id'])) ? trim(filter_input(INPUT_GET, 'merchant_account_id', FILTER_SANITIZE_SPECIAL_CHARS)) : null
					];
					
					if($params['external_reference'] == null){
						return [
							'success' => false,
							'msg' => "Não foi possível identificar o pagamento, external_reference não identificado"
						];
					}

        			$urlRetorno = Config::getUrlRaiz()."/";
					$produtoPagamentoRepository = new ProdutoPagamentoRepository();
        			$produtoPagamento = $produtoPagamentoRepository->findByViewExternalReference($params['external_reference']);
					if($produtoPagamento == null){
						return [
							'success' => false,
							'msg' => "Produto pagamento com esse external reference não encontrado",
							'url_retorno' => $urlRetorno
						];
					}

					if(!empty($produtoPagamento['preference_id']) && $produtoPagamento['preference_id'] != $params['preference_id']){
						return [
							'success' => false,
							'msg' => "Preference Id não corresponde ao registrado neste produto pagamento"
						];
					}

					if(!empty($produtoPagamento['payment_id']) && $produtoPagamento['payment_id'] != $params['payment_id']){
						return [
							'success' => false,
							'msg' => "Payment Id não corresponde ao registrado neste produto pagamento"
						];
					}else{
						$service = new MercadoPagoService();
						$atualizaPagamento = $service->atualizaPagamento($produtoPagamento, $params['payment_id']);
						if(!$atualizaPagamento['success']){
							$atualizaPagamento['url_retorno'] = $urlRetorno;
							return $atualizaPagamento;
						}

						$produtoPagamento = $atualizaPagamento['dados']['produto_pagamento'];
					}

					$titulo_pagina = "Pagamento bem sucedido";
					$titulo = "Pagamento realizado com sucesso!";
					$status_pagamento_id = intval($produtoPagamento['status_pagamento_id']);
					if($status_pagamento_id != TblStatusPagamento::STATUS_PAGO){
						$titulo_pagina = "Pagamento pendente";
						$titulo = "Seu pagamento ainda não foi efetuado!";
					}

					$pago = ($status_pagamento_id == TblStatusPagamento::STATUS_PAGO); 
					
					return [
						'success' => true,
						'msg' => "Pagamento encontrado com sucesso",
						'dados' => [
							'tituloPagina' => $titulo_pagina,
							'titulo' => $titulo,
							'externalReference' => $params['external_reference'],
							'produtoPagamento' => $produtoPagamento,
							'pago' => $pago,
							'urlRetorno' => $urlRetorno
						]
					];
								
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			}catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao acessar página de pagamento: ".$e->getMessage()
				];
			}
			
		}

    }

?>
