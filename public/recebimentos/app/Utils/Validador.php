<?php

	namespace App\Utils;

	use App\Database\DbConexao;

	abstract class Validador {
		
		public static function isNome($nome, $num){
			if(empty($nome) || (!empty($nome) && empty(trim($nome)))){
				return [
					'success' => false,
					'msg' => "Nome vazio"
				];
			}
			$nome = trim($nome);
			if(strlen($nome) >= $num){
				return [
					"success" => true,
					"msg" => "Nome válido(a)!"
				];
			}else{
				return [
					"success" => false,
					"msg" => "Nome inválido(a), no mínimo {$num} caracteres!"
				];
			}
				
		}
		
		public static function isUsername($username){
			if(empty($username) || (!empty($username) && empty(trim($username)))){
				return [
					'success' => false,
					'msg' => "Username vazio"
				];
			}
			
			$username = trim($username);
			$pattern = "/^[A-Za-z][A-Za-z0-9]{5,31}$/";
			if (preg_match($pattern, $username)){
				return [
					"success" => true,
					"msg" => "Username válido!"
				];
			}

			return [
				"success" => false,
				"msg" => "Username inválido!"
			]; 
			
		}

		public static function isEmail($email) {
			
			if(empty($email) || (!empty($email) && empty(trim($email)))){
				return [
					'success' => false,
					'msg' => "Email vazio"
				];
			}
			
			$email = trim($email);
			$conta = "^[a-zA-Z0-9\._-]+@";
			$domino = "[a-zA-Z0-9\._-]+.";
			$extensao = "([a-zA-Z]{2,4})$";
			
			$pattern = "/".$conta.$domino.$extensao."/";
			
			if (preg_match($pattern, $email)){
				return [
					"success" => true,
					"msg" => "Email válido!"
				];
			}else{
				return [
					"success" => false,
					"msg" => "Email inválido!"
				];
			}
		}
		
		public static function isPassword($password){
			
			if(empty($password) || (!empty($password) && empty(trim($password)))){
				return [
					'success' => false,
					'msg' => "Senha vazia"
				];
			}
			
			$password = trim($password);
			
			$uppercase = preg_match('@[A-Z]@', $password);
			$lowercase = preg_match('@[a-z]@', $password);
			$number    = preg_match('@[0-9]@', $password);

			if(!$uppercase || !$lowercase || !$number || strlen($password) < 8) {
				return [
					"success" => false,
					"msg" => "Senha inválida!"
				];
			}else{
				return [
					"success" => true,
					"msg" => "Senha válida!"
				];
			}
			
		}
		
		 
		public static function isCelular($celular){
			
			if(empty($celular) || (!empty($celular) && empty(trim($celular)))){
				return [
					'success' => false,
					'msg' => "Celular vazio"
				];
			}
			
			$celular = trim($celular);
			
			if(preg_match('^\(+[0-9]{2,3}\) [0-9]{5}-[0-9]{4}$^', $celular)){
				return [
					'success' => true,
					'msg' => "Celular válido"
				];
			}else{
				return [
					'success' => false,
					'msg' => "Celular inválido"
				];
			}
		}

		public static function isCpf($cpf) {
	 
			// Extrai somente os números
			$cpf = preg_replace( '/[^0-9]/is', '', $cpf );
			 
			// Verifica se foi informado todos os digitos corretamente
			if (strlen($cpf) != 11) {
				return [
					'success' => false,
					'msg' => "Cpf inválido, tamanho insuficiente"
				];
			}

			// Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
			if (preg_match('/(\d)\1{10}/', $cpf)) {
				return [
					'success' => false,
					'msg' => "Cpf inválido"
				];
			}

			// Faz o calculo para validar o CPF
			for ($t = 9; $t < 11; $t++) {
				for ($d = 0, $c = 0; $c < $t; $c++) {
					$d += $cpf[$c] * (($t + 1) - $c);
				}
				$d = ((10 * $d) % 11) % 10;
				if ($cpf[$c] != $d) {
					return [
						'success' => false,
						'msg' => "Cpf inválido"
					];
				}
			}
			
			return [
				'success' => true,
				'msg' => "Cpf válido"
			];
		}

		public static function isCnpj($cnpj){
		
			//https://gist.github.com/guisehn/3276302
			
			$cnpj = preg_replace('/[^0-9]/', '', (string) $cnpj);
			
			// Valida tamanho
			if (strlen($cnpj) != 14){
				return [
					'success' => false,
					'msg' => "Cnpj inválido, tamanho insuficiente"
				];
			}

			// Verifica se todos os digitos são iguais
			if (preg_match('/(\d)\1{13}/', $cnpj)){
				return [
					'success' => false,
					'msg' => "Cnpj inválido"
				];
			}	

			// Valida primeiro dígito verificador
			for ($i = 0, $j = 5, $soma = 0; $i < 12; $i++)
			{
				$soma += $cnpj[$i] * $j;
				$j = ($j == 2) ? 9 : $j - 1;
			}

			$resto = $soma % 11;

			if ($cnpj[12] != ($resto < 2 ? 0 : 11 - $resto)){
				return [
					'success' => false,
					'msg' => "Cnpj inválido"
				];
			}

			// Valida segundo dígito verificador
			for ($i = 0, $j = 6, $soma = 0; $i < 13; $i++)
			{
				$soma += $cnpj[$i] * $j;
				$j = ($j == 2) ? 9 : $j - 1;
			}

			$resto = $soma % 11;

			if(!($cnpj[13] == ($resto < 2 ? 0 : 11 - $resto))){
				return [
					'success' => false,
					'msg' => "Cnpj inválido"
				];
			}

			return [
				'success' => true,
				'msg' => "Cnpj válido"
			];
		}

		public static function isCpfCnpj($cpfCnpj){

			// Extrai somente os números
			$cpfCnpj = preg_replace( '/[^0-9]/is', '', $cpfCnpj );
			 
			// Verifica se foi informado todos os digitos corretamente
			if (strlen($cpfCnpj) == 11) {
				return self::isCpf($cpfCnpj);
			}else if (strlen($cpfCnpj) == 14){
				return self::isCnpj($cpfCnpj);
			}

			return [
				'success' => false,
				'msg' => "CPF/CNPJ inválido, tamanho insuficiente"
			];
		}

		public static function isStatusCadastro($statusCadastroId){

			$statusLista = DbConexao::getStatusCadastroLista();
			$status = null;
			for($i = 0; $i < count($statusLista); $i++){
				if($statusCadastroId == $statusLista[$i]['id']){
					$status = $statusLista[$i];
					break;
				}
			}

			if($status == null){
				return [
					'success' => false,
					'msg' => "Status cadastro inválido"
				];
			}

			return [
				'success' => true,
				'msg' => "Status cadastro válido"
			];
		}

		public static function isCep($cep){
			if(preg_match('^[0-9]{5}-[0-9]{3}$^', $cep)){
				// Extrai somente os números
				$cep = preg_replace( '/[^0-9]/is', '', $cep);
				if(strlen($cep) == 8){
					return [
						'success' => true,
						'msg' => "Cep válido",
						'cepNumeros' => $cep
					];
				}else{
					return [
						'success' => false,
						'msg' => "Cep inválido, quantidade de números do cep diferente de 8",
						'cepNumeros' => $cep
					];
				}
				
			}else{
				return [
					'success' => false,
					'msg' => "Cep inválido"
				];
			}
		}
		
		public static function isUrl($url){
			$url = trim($url);
			if($url != null && $url != ""){
				$pattern = "|^http(s)?://[a-z0-9-]+(\.[a-z0-9-]+)*(:[0-9]+)?(/.*)?$|i";
				if (preg_match($pattern, $url)) {
					return [
						'success' => true,
						'msg' => "Url válida"
					];
				}
	
				return [
					'success' => false,
					'msg' => "Url inválida"
				];
			}else{
				return [
					'success' => false,
					'msg' => "Url inválida"
				];
			}
		}
		
	}
	
?>
	

