<?php

    namespace App\Controllers;

    use App\Database\DbConexao;
    use App\Utils\UsuarioLogin;
    use App\Database\Tbls\TblTipoEntidade;
    use App\Repositories\StatusPagamentoRepository;
    use App\Repositories\ProdutoRepository;
    use App\Repositories\ProdutoPagamentoRepository;
    use App\Repositories\TransacaoRepository;
    use App\Services\VendasService;

    class VendasController {

        public function getPageIndex(){

            try {

                if($_SERVER['REQUEST_METHOD'] == "GET"){

                    $usuarioLogin = new UsuarioLogin();
                    $usuarioLogin->verificarLogadoPagina();

                    $statusPagamentoRepository = new StatusPagamentoRepository();
                    $statusPagamento = $statusPagamentoRepository->findAll();

                    return [
                        'success' => true,
                        'msg' => "Página de vendas carregada com sucesso",
                        'dados' =>  [
                            'statusPagamento' => $statusPagamento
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
                    'msg' => "Erro ao carregar página de vendas",
                    'erro' => $e->getMessage()
                ];
            }

        }

        public function carregar(){

            try{

                if($_SERVER['REQUEST_METHOD'] == "GET"){

                    $usuarioLogin = new UsuarioLogin();
                    $logado = $usuarioLogin->isLogado();
                    if(!$logado){
                        return [
                            'success' => false,
                            'msg' => "Usuário não logado",
                            'code' => 1
                        ];
                    }

                    $filters = [
                        'id' => (isset($_GET['id'])) ? trim(filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT)) : "",
                        'produto_nome' => (isset($_GET['produto'])) ? trim(filter_input(INPUT_GET, 'produto', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'comprador' => (isset($_GET['comprador'])) ? trim(filter_input(INPUT_GET, 'comprador', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'email' => (isset($_GET['email'])) ? trim(filter_input(INPUT_GET, 'email', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'valor_inicial' => (isset($_GET['valor-inicial'])) ? trim(filter_input(INPUT_GET, 'valor-inicial', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'valor_final' => (isset($_GET['valor-final'])) ? trim(filter_input(INPUT_GET, 'valor-final', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'data_criacao_inicial' => (isset($_GET['data-inicial'])) ? trim(filter_input(INPUT_GET, 'data-inicial', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'data_criacao_final' => (isset($_GET['data-final'])) ? trim(filter_input(INPUT_GET, 'data-final', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'status_pagamento_id' => (isset($_GET['status-pagamento'])) ? trim(filter_input(INPUT_GET, 'status-pagamento', FILTER_SANITIZE_NUMBER_INT)) : "",
                        'usuario_id' => ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId()
                    ];

                    $pagination = [
                        'limit' => (isset($_GET['limit'])) ? trim(filter_input(INPUT_GET, 'limit', FILTER_SANITIZE_NUMBER_INT)) : null,
                        'page' => (isset($_GET['page'])) ? trim(filter_input(INPUT_GET, 'page', FILTER_SANITIZE_NUMBER_INT)) : ""
                    ];

                    $service = new VendasService();
                    return $service->carregar($filters, $pagination);

                }else{
                    return [
                        'success' => false,
                        'msg' => "Requisição inválida"
                    ];
                }

            }catch(\Exception $e){
                return [
                    'success' => false,
                    'msg' => "Erro ao carregar vendas: ".$e->getMessage()
                ];
            }

        }

        public function remover(){

            try {

                if($_SERVER['REQUEST_METHOD'] == "GET"){

                    $usuarioLogin = new UsuarioLogin();
                    $logado = $usuarioLogin->isLogado();
                    if(!$logado){
                        return [
                            'success' => false,
                            'msg' => "Usuário não logado",
                            'code' => 1
                        ];
                    }

                    $cod = (isset($_GET['cod'])) ? trim(filter_input(INPUT_GET, 'cod', FILTER_SANITIZE_NUMBER_INT)) : null;
                    if($cod == null){
                        return [
                            'success' => false,
                            'msg' => "Venda para remoção não identificada"
                        ];
                    }

                    $repository = new ProdutoPagamentoRepository();
                    $userId = ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId();
                    $produtoPagamento = $repository->findById($cod, $userId);
                    if($produtoPagamento == null){
                        return [
                            'success' => false,
                            'msg' => "Venda não encontrada"
                        ];
                    }

                    $produtoPagamento->setStatusCadastroId(DbConexao::STATUS_CADASTRO_EXCLUIDO)
                        ->setDataAtualizacao(strval(date('Y-m-d H:i:s')));

                    $update = $repository->update($produtoPagamento);
                    if(!$update){
                        return [
                            'success' => false,
                            'msg' => "Não foi possível remover a venda"
                        ];
                    }

                    return [
                        'success' => true,
                        'msg' => "Venda excluída com sucesso"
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
                    'msg' => "Erro ao remover venda: ".$e->getMessage()
                ];
            }

        }

        public function getPageComprar(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

					$produtoId = (isset($_GET['cod'])) ? trim(filter_input(INPUT_GET, 'cod', FILTER_SANITIZE_NUMBER_INT)) : null;
					if(empty($produtoId)){
						return [
							'success' => false,
							'msg' => "Produto para compra não identificado",
							'code' => 3
						];
					}

					$repository = new ProdutoRepository();
					$userId = ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId();
					$produto = $repository->findById($produtoId, $userId);
					if($produto == null){
						return [
							'success' => false,
							'msg' => "Produto não encontrado",
							'code' => 4
						];
					}

					if(intval($produto->getStatusCadastroId()) != DbConexao::STATUS_CADASTRO_ATIVO){
						return [
							'success' => false,
							'msg' => "Produto inativo ou excluído"
						];
					}

					$produto = $produto->toArray();
					$produto['valor'] = "R$ ".number_format(floatval($produto['valor']), 2, ',', '.');
					
					return [
                        'success' => true,
                        'msg' => "Página de compra do produto carregada com sucesso",
                        'dados' => [
							'produto' => $produto,
                            'online' => (ONLINE) ? "S" : "N"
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
					'msg' => "Erro ao acessar página de compra do produto",
					'erro' => $e->getMessage()
				];
			}
			
		}

        public function comprar(){

            try{

                if($_SERVER['REQUEST_METHOD'] == "POST"){

                    $usuarioLogin = new UsuarioLogin();
                    $logado = $usuarioLogin->isLogado();
                    if(!$logado){
                        return [
                            'success' => false,
                            'msg' => "Usuário não logado",
                            'code' => 1
                        ];
                    }

                    $form = [
                        'produto_id' => (isset($_POST['produto-id'])) ? trim(filter_input(INPUT_POST, 'produto-id', FILTER_SANITIZE_NUMBER_INT)) : "",
                        'comprador' => (isset($_POST['comprador'])) ? trim(filter_input(INPUT_POST, 'comprador', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'email' => (isset($_POST['email'])) ? trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'cpf' => (isset($_POST['cpf'])) ? trim(filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'phone' => (isset($_POST['phone'])) ? trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'forma_pagamento' => (isset($_POST['forma-pagamento'])) ? trim(filter_input(INPUT_POST, 'forma-pagamento', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
                        'usuario' => $usuarioLogin->getUsuario()
                    ];

                    $service = new VendasService();
                    return $service->comprar($form);

                }else{
                    return [
                        'success' => false,
                        'msg' => "Requisição inválida"
                    ];
                }

            }catch(\Exception $e){
                return [
                    'success' => false,
                    'msg' => "Erro ao realizar compra do produto: ".$e->getMessage()
                ];
            }

        }
        
        public function getPageDetalhar(){

            try {

                if($_SERVER['REQUEST_METHOD'] == "GET"){

                    $usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

                    $cod = (isset($_GET['cod'])) ? trim(filter_input(INPUT_GET, 'cod', FILTER_SANITIZE_NUMBER_INT)) : null;
                    if($cod == null){
						return [
							'success' => false,
							'msg' => "Venda não identificada"
						];
					}
					
					$repository = new ProdutoPagamentoRepository();
					$userId = ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId();
					$produtoPagamento = $repository->findByViewId($cod, $userId);
					if($produtoPagamento == null){
						return [
							'success' => false,
							'msg' => "Venda não encontrada"
						];
					}
					
					if(intval($produtoPagamento['status_cadastro_id']) == DbConexao::STATUS_CADASTRO_EXCLUIDO){
						return [
							'success' => false,
							'msg' => "Venda excluída"
						];
					}
					
					$transacaoRepository = new TransacaoRepository();
					$transacoes = $transacaoRepository->findByVendaId($produtoPagamento['id'], TblTipoEntidade::PRODUTO);
					if(count($transacoes) > 0){
						$transacoes = array_map(function($transacao){
							$transacao = $transacao->toArray();
							$timestamp = strtotime(date($transacao['data_criacao']));
							$transacao['data'] = strval(date('d/m/Y', $timestamp));
							$transacao['hora'] = strval(date('H:i', $timestamp));
							return $transacao; 
						}, $transacoes);
					}
					
					return [
						'success' => true,
						'dados' => "Venda carregada com sucesso",
						'dados' => [
							'produtoPagamento' => $produtoPagamento,
							'transacoes' => $transacoes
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
                    'msg' => "Erro ao detalhar venda",
                    'erro' => $e->getMessage()
                ];
            }

        }

    }

?>
