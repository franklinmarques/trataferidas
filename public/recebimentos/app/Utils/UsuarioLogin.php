<?php

    namespace App\Utils;

    use App\Database\DbConexao;
    use App\Repositories\UsuarioRepository;

    class UsuarioLogin {

        private $key;
        private $usuario;
        private $permissoes;

        public function __construct(){
            $this->key = SESSION_KEY;
            $this->permissoes = array();
        }

        public function criaLogin($usuario){
            $_SESSION[$this->key]['login']['userId'] = $usuario->getId();
        }

        public function isLogado(){
			$logado = false;
            if(isset($_SESSION[$this->key]['login']['userId']) && $_SESSION[$this->key]['login']['userId'] != null){
                $this->usuario = $this->getUsuario();
                if($this->usuario != null){
                    $logado = true;
                    $options = [
                        'expires' => 0,
                        'path' => '/',
                        'domain' => '', // leading dot for compatibility or use subdomain
                        'secure' => true,     // or false
                        'httponly' => true,    // or false
                        'sameSite' => 'Lax' // None || Lax  || Strict
                    ];
                    setcookie(SESSION_KEY . '-uuid', session_id(), $options);
                }
            }
            return $logado;
        }

        public function verificarLogadoPagina(){
            if(!$this->isLogado()){
                header("Location: ../login/index.php");
            }
        }

        public function deslogar(){
            if(isset($_SESSION[$this->key])){
                unset($_SESSION[$this->key]);
            }
        }

        public function getUserId(){
            return $_SESSION[$this->key]['login']['userId'];
        }

        public function getUsuario(){

            if($this->usuario == null){
                $userId = $this->getUserId();
                if($userId == null){
                    return null;
                }

                $repository = new UsuarioRepository();
                $this->usuario = $repository->findById($userId);
                if($this->usuario != null && intval($this->usuario->getStatusCadastroId()) != DbConexao::STATUS_CADASTRO_ATIVO){
                    return null;
                }
            }

            return $this->usuario;
        }

        public function isAdmin(){
            $this->usuario = $this->getUsuario();
            $nivelId = intval($this->usuario->getNivelId());
            return ($nivelId == 1);
        }

        private function verificaPermissao($nome, $nivelId){

			$tem = false;
            if(count($this->permissoes) == 0){
                $this->permissoes[] = [
                    'nome' => "MERCADO_PAGO_CREDENCIAIS",
                    'niveis' => [1, 2]
                ];
            }

            for($i = 0; $i < count($this->permissoes); $i++){
                if($nome == $this->permissoes[$i]['nome'] && in_array($nivelId, $this->permissoes[$i]['niveis'])){
                    $tem = true;
                    break;
                }
            }

			return $tem;
		}

        public function verificarPermissaoPagina($nome){
            $this->usuario = $this->getUsuario();
            if($this->usuario == null){
                header("Location: ../login/index.php");
            }

            $nivelId = intval($this->usuario->getNivelId());
            if($nivelId != 1){//Administrador
				if(!$this->verificaPermissao($nome, $nivelId)){
					header("Location: ../vendas/index.php");
				}
            }
        }

        public function verificarPermissaoFuncao($nome){

            $this->usuario = $this->getUsuario();
            if($this->usuario == null){
                return [
                    'success' => false,
                    'msg' => "Usuário não logado ou não existe",
                    'code' => 1
                ];
            }

            $nivelId = intval($this->usuario->getNivelId());
            if($nivelId == 1){//Administrador
                return [
                    'success' => true,
                    'msg' => "Usuário ".$this->usuario->getUsername()." possui a permissao {$nome}"
                ];
            }

			if(!$this->verificaPermissao($nome, $nivelId)){
				return [
					'success' => false,
					'msg' => "Usuário ".$this->usuario->getUsername()." não possui a permissao {$nome}",
					'code' => 2
				];
			}

			return [
				'success' => true,
				'msg' => "Usuário ".$this->usuario->getUsername()." possui a permissao {$nome}"
			];
        }

	}
?>
