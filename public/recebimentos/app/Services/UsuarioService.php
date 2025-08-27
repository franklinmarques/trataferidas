<?php

	namespace App\Services;
	
    use App\Database\DbConexao;
	use App\Database\Tbls\TblUsuario;
	use App\Repositories\UsuarioRepository;
	use App\Utils\UsuarioLogin;
	use App\Utils\Validador;
	use App\Utils\MensagemUtil;
	
	class UsuarioService {
		
		private $repository;
		
		public function __construct(){
			$this->repository = new UsuarioRepository();
		}
		
		private function isValido($form, $acao){
		
			$erros = array();
			
			$validaNome = Validador::isNome($form['nome'], 8);
			$validaUsername = Validador::isUsername($form['username']);
			$validaEmail = Validador::isEmail($form['email']);
			$validaCelular = Validador::isCelular($form['celular']);
		
			if(!$validaNome['success']){
				$erros[] = "Nome deve ter no mínimo 8 caracteres";
			}
			
			if(!$validaUsername['success']){
				$erros[] = "Username {$form['username']} inválido";
			}
			
			if(!$validaEmail['success']){
				$erros[] = "Email inválido";
			}
			
			if(!$validaCelular['success']){
				$erros[] = "Celular inválido";
			}

			if(isset($form['nivel_id']) && empty($form['nivel_id'])){
				$erros[] = "Nível não identificado";
			}

			if(isset($form['status_cadastro_id']) && empty($form['status_cadastro_id'])){
				$erros[] = "Status não identificado";
			}
			
			if($acao == "cadastrar"){
				$validaSenha = Validador::isPassword($form['senha']);
				$validaConfirmaSenha = Validador::isPassword($form['confirma_senha']);
				if(!$validaSenha['success']){
					$erros[] = "Senha deve ter no mínimo 8 caracteres entre maiúsculas, minúsculas e números";
				}
				if(!$validaConfirmaSenha['success']){
					$erros[] = "Confirma senha deve ter no mínimo 8 caracteres entre maiúsculas, minúsculas e números";
				}
				if($form['senha'] != $form['confirma_senha']){
					$erros[] = "Senha e confirmar senha devem ser iguais";
				}
			}
			
			if($acao == "atualizar logado"){
				$validaNovaSenha = Validador::isPassword($form['nova_senha']);
				$validaConfirmaNovaSenha = Validador::isPassword($form['confirma_nova_senha']);
				if(!$validaNovaSenha['success']){
					$erros[] = "Nova senha deve ter no mínimo 8 caracteres entre maiúsculas, minúsculas e números";
				}
				if(!$validaConfirmaNovaSenha['success']){
					$erros[] = "Confirma nova senha deve ter no mínimo 8 caracteres entre maiúsculas, minúsculas e números";
				}
				if($form['nova_senha'] != $form['confirma_nova_senha']){
					$erros[] = "Nova senha e confirma nova senha devem ser iguais";
				}
			}
			
			if(count($erros) == 0){
				
				if($acao == "cadastrar"){
					$usuarios = $this->repository->buscarRepetidosCadastrar($form['username'], $form['email']);
					if(count($usuarios) > 0){
						foreach($usuarios as $usuario){
							if($form['username'] == $usuario->getUsername()){
								$erros[] = "Username {$form['username']} já está em uso tente outro";
							}
							if($form['email'] == $usuario->getEmail()){
								$erros[] = "Email {$form['email']} já está em uso tente outro";
							}
						}
					}
				}
				if($acao == "atualizar" || $acao == "atualizar logado"){
					$usuarios = $this->repository->buscarRepetidosAtualizar($form['id'], $form['username'], $form['email']);
					if(count($usuarios) > 0){
						foreach($usuarios as $usuario){
							if($form['username'] == $usuario->getUsername()){
								$erros[] = "Username {$form['username']} já está em uso tente outro";
							}
							if($form['email'] == $usuario->getEmail()){
								$erros[] = "Email {$form['email']} já está em uso tente outro";
							}
						}
					}
				}
				
				if(count($erros) > 0){
					return [
						'success' => false,
						'msg' => $erros[0],
                        'erros' => $erros
					];
				}
			}else{
				return [
					'success' => false,
					'msg' => $erros[0],
					'erros' => $erros
				];
			}
			
			return [
				'success' => true,
				'msg' => "Usuário válido"
			];
		}
		
		public function atualizarLogado($form){
			
			$usuarioLogin = new UsuarioLogin();
			$form['id'] = $usuarioLogin->getUserId();
			
			$validaUsuario = $this->isValido($form, "atualizar logado");
			if(!$validaUsuario['success']){
				return $validaUsuario;
			}
			
			$usuario = $this->repository->findById($usuarioLogin->getUserId());
			if($usuario == null){
				return [
					'success' => false,
					'msg' => "Usuário logado não encontrado",
					'code' => 1
				];
			}

            if($usuario->getStatusCadastroId() != DbConexao::STATUS_CADASTRO_ATIVO){
                return [
                    'success' => false,
                    'msg' => "Usuário não encontrado ou bloqueado",
                    'code' => 1
                ];
            }
			
			if(!password_verify($form['senha'], $usuario->getSenha())){
				return [
					'success' => false,
					'msg' => "Senha incorreta"
				];
			}
			
			$usuario->setNome($form['nome'])
				->setUsername($form['username'])
				->setEmail($form['email'])
				->setSenha(password_hash($form['nova_senha'], PASSWORD_BCRYPT))
				->setCelular($form['celular'])
				->setDataAtualizacao(strval(date('Y-m-d H:i:s')));
				
			$update = $this->repository->update($usuario);
			if(!$update){
				return [
					'success' => false,
					'msg' => "Não foi possível atualizar os dados do usuário logado"
				];
			}
			
			return [
				'success' => true,
				'msg' => "Usuário logado atualizado com sucesso"
			];
		}
	
	}

?>
