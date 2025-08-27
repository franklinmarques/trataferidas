<?php

	namespace App\Controllers;
	
    use App\Utils\UsuarioLogin;
    use App\Utils\OpcoesUtil;
	use App\Database\DbConexao;
	use App\Repositories\ProdutoRepository;
    use App\Services\ProdutoService;
	
	class ProdutoController {

		public function getPageIndex(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

					$admin = ($usuarioLogin->isAdmin()) ? "S" : "N";
                    $statusLista = OpcoesUtil::getStatusCadastro();
					
					return [
                        'success' => true,
                        'msg' => "Página de listagem de produtos carregada com sucesso",
                        'dados' => [
							'admin' => $admin,
                            'statusLista' => $statusLista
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
					'msg' => "Erro ao acessar página de listagem de produtos",
					'erro' => $e->getMessage()
				];
			}
			
		}

		public function carregar(){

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

					$filters = [
						'id' => (isset($_GET['id'])) ? trim(filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT)) : "",
						'nome' => (isset($_GET['nome'])) ? trim(filter_input(INPUT_GET, 'nome', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'valor_inicio' => (isset($_GET['valor-inicial'])) ? trim(filter_input(INPUT_GET, 'valor-inicial', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'valor_fim' => (isset($_GET['valor-final'])) ? trim(filter_input(INPUT_GET, 'valor-final', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'data_inicio' => (isset($_GET['data-inicial'])) ? trim(filter_input(INPUT_GET, 'data-inicial', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'data_fim' => (isset($_POST['data-final'])) ? trim(filter_input(INPUT_GET, 'data-final', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'status_cadastro_id' => (isset($_GET['status'])) ? trim(filter_input(INPUT_GET, 'status', FILTER_SANITIZE_NUMBER_INT)) : "",
						'usuario_id' => ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId()
					];

					$pagination = [
						'limit' => (isset($_GET['limit'])) ? trim(filter_input(INPUT_GET, 'limit', FILTER_SANITIZE_NUMBER_INT)) : "",
						'page' => (isset($_GET['page'])) ? trim(filter_input(INPUT_GET, 'page', FILTER_SANITIZE_NUMBER_INT)) : ""
					];

					$service = new ProdutoService;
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
					'msg' => "Erro ao carregar produtos: ".$e->getMessage()
				];
			}

		}
		
		public function getPageCadastrar(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

                    $statusLista = OpcoesUtil::getStatusCadastro();
					
					return [
                        'success' => true,
                        'msg' => "Página de cadastro de produtos carregada com sucesso",
                        'dados' => [
                            'statusLista' => $statusLista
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
					'msg' => "Erro ao acessar página de cadastro do produto",
					'erro' => $e->getMessage()
				];
			}
			
		}

		public function cadastrar(){

			try {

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
						'nome' => (isset($_POST['nome'])) ? trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'valor' => (isset($_POST['valor'])) ? trim(filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'status_cadastro_id' => (isset($_POST['status'])) ? trim(filter_input(INPUT_POST, 'status', FILTER_SANITIZE_NUMBER_INT)) : "",
						'usuario_id' => $usuarioLogin->getUserId()
					];

					$service = new ProdutoService();
					return $service->cadastrar($form);

				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}

			}catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao cadastrar produto: ".$e->getMessage()
				];
			}

		}

		public function getPageAtualizar(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

					$produtoId = (isset($_GET['cod'])) ? trim(filter_input(INPUT_GET, 'cod', FILTER_SANITIZE_NUMBER_INT)) : null;
					if(empty($produtoId)){
						return [
							'success' => false,
							'msg' => "Produto para atualização não identificado",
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

					$produto = $produto->toArray();
					$produto['valor'] = "R$ ".number_format(floatval($produto['valor']), 2, ',', '.');

                    $statusLista = OpcoesUtil::getStatusCadastro();
					
					return [
                        'success' => true,
                        'msg' => "Página de atualização do produto carregada com sucesso",
                        'dados' => [
							'produto' => $produto,
                            'statusLista' => $statusLista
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
					'msg' => "Erro ao acessar página de atualização do produto",
					'erro' => $e->getMessage()
				];
			}
			
		}

		public function atualizar(){

			try {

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
						'id' => (isset($_POST['id'])) ? trim(filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT)) : "",
						'nome' => (isset($_POST['nome'])) ? trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'valor' => (isset($_POST['valor'])) ? trim(filter_input(INPUT_POST, 'valor', FILTER_SANITIZE_SPECIAL_CHARS)) : "",
						'status_cadastro_id' => (isset($_POST['status'])) ? trim(filter_input(INPUT_POST, 'status', FILTER_SANITIZE_NUMBER_INT)) : "",
						'usuario_id' => $usuarioLogin->getUserId()
					];

					$service = new ProdutoService();
					return $service->atualizar($form);

				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}

			}catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao atualizar produto: ".$e->getMessage()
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
                            'msg' => "Produto para remoção não identificada"
                        ];
                    }

                    $repository = new ProdutoRepository();
                    $userId = ($usuarioLogin->isAdmin()) ? null : $usuarioLogin->getUserId();
                    $produto = $repository->findById($cod, $userId);
                    if($produto == null){
                        return [
                            'success' => false,
                            'msg' => "Produto não encontrado"
                        ];
                    }

                    $produto->setStatusCadastroId(DbConexao::STATUS_CADASTRO_EXCLUIDO)
                        ->setDataAtualizacao(strval(date('Y-m-d H:i:s')));

                    $update = $repository->update($produto);
                    if(!$update){
                        return [
                            'success' => false,
                            'msg' => "Não foi possível remover o produto"
                        ];
                    }

                    return [
                        'success' => true,
                        'msg' => "Produto excluído com sucesso"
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
                    'msg' => "Erro ao remover produto: ".$e->getMessage()
                ];
            }

        }
		
	}

?>
