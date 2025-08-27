<?php

	namespace App\Controllers;
	
    use App\Database\DbConexao;
    use App\Repositories\UsuarioRepository;
	use App\Repositories\NivelRepository;
	use App\Services\UsuarioService;
	use App\Utils\UsuarioLogin;
	use App\Utils\OpcoesUtil;
	
	class UsuarioController {

        public function getPageLogin(){

            try {

                if($_SERVER['REQUEST_METHOD'] == "GET"){

                    $usuarioLogin = new UsuarioLogin();
                    if($usuarioLogin->isLogado()){
                        header("Location: ../vendas/index.php");
                    }else{
                        return [
                            'success' => true,
                            'msg' => "Página de login acessada com sucesso"
                        ];
                    }

                }else{
                    return [
                        'success' => false,
                        'msg' => "Requisição inválida"
                    ];
                }

            }catch(\Exception $e){
                return [
                    'success' => false,
                    'msg' => "Erro ao acessar página de login: ".$e->getMessage()
                ];
            }
        }
		
		public function logar(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "POST"){
					
					$form = [
						'username' => (isset($_POST['username'])) ? filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS) : null,
						'senha' => (isset($_POST['senha'])) ? filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS) : null
					];
					
					$erros = array();
                    if(empty($form['username'])){
                        $erros[] = "Username não pode ser vazio";
                    }
                    if(empty($form['senha'])){
                        $erros[] = "Senha não pode ser vazia";
                    }
                    
                    if(count($erros) > 0){
                        return [
                            'success' => false,
                            'msg' => $erros[0],
                            'erros' => $erros
                        ];
                    }

                    $usuarioRepository = new UsuarioRepository();
                    
                    $usuario = $usuarioRepository->findByUsername($form['username']);
                    if($usuario == null){
                        return [
                            'success' => false,
                            'msg' => "Username não encontrado"
                        ];
                    }

                    if($usuario->getStatusCadastroId() == DbConexao::STATUS_CADASTRO_INATIVO){
                        return [
                            'success' => false,
                            'msg' => "Usuário {$form['username']} está bloqueado!"
                        ];
                    }
                    
                    $senha = $usuario->getSenha();
                    if(password_verify($form['senha'], $senha)){
                        $usuarioLogin = new UsuarioLogin();
                        $usuarioLogin->criaLogin($usuario);
                        return [
                            'success' => true,
                            'msg' => "Usuário logado com sucesso"
                        ];
                    }else{
                        return [
                            'success' => false,
                            'msg' => "Username ou senha incorretos"
                        ];
                    }  
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			} catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao logar usuário: ".$e->getMessage()
				];
			}
			
		}
		
		public function deslogar(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->deslogar();
					
					return [
						'success' => true,
						'msg' => "Usuário deslogado com sucesso"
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
					'msg' => "Erro ao deslogar usuário: ".$e->getMessage()
				];
			}
			
		}
		
		public function getPageProprio(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "GET"){
					
					$usuarioLogin = new UsuarioLogin();
					$usuarioLogin->verificarLogadoPagina();

                    $usuario = $usuarioLogin->getUsuario();
                    if($usuario == null){
                        $usuarioLogin->deslogar();
						header("Location: ../login/index.php");
                    }

                    if($usuario->getStatusCadastroId() != DbConexao::STATUS_CADASTRO_ATIVO){
                        $usuarioLogin->deslogar();
						header("Location: ../login/index.php");
                    }

                    return [
                        'success' => true,
                        'msg' => "Dados do usuário logado carregado com sucesso",
                        'dados' => $usuario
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
					'msg' => "Erro ao acessar a página de dados do usuário logado",
					'erro' => $e->getMessage()
				];
			}
			
		}
		
		public function atualizarLogado(){
		
			try {
				
				if($_SERVER['REQUEST_METHOD'] == "POST"){
					
					$usuarioLogin = new UsuarioLogin();
					if(!$usuarioLogin->isLogado()){
						return [
							'success' => false,
							'msg' => "Usuário não logado",
                            'code' => 1
						];
					}
					
					$form = [
						'nome' => (isset($_POST['nome'])) ? trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'username' => (isset($_POST['username'])) ? trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'email' => (isset($_POST['email'])) ? trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL)) : null,
						'celular' => (isset($_POST['celular'])) ? trim(filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'senha' => (isset($_POST['senha'])) ? trim(filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'nova_senha' => (isset($_POST['nova-senha'])) ? trim(filter_input(INPUT_POST, 'nova-senha', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
						'confirma_nova_senha' => (isset($_POST['confirma-nova-senha'])) ? trim(filter_input(INPUT_POST, 'confirma-nova-senha', FILTER_SANITIZE_SPECIAL_CHARS)) : null,
					];
					
					$service = new UsuarioService();
					return $service->atualizarLogado($form);
					
				}else{
					return [
						'success' => false,
						'msg' => "Requisição inválida"
					];
				}
				
			} catch(\Exception $e){
				return [
					'success' => false,
					'msg' => "Erro ao atualizar dados do usuário logado: ".$e->getMessage()
				];
			}
			
		}
		
	}

?>
