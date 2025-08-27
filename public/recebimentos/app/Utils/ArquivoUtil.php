<?php

	namespace App\Utils;

	class ArquivoUtil {
		
		public function lerArquivoTransacao($nomeArquivo){
		
			$dir = Config::getTransacoesDir();
			$arquivo = file_get_contents($dir."/".$nomeArquivo);
			if($arquivo === false){
				return [
					'success' => false,
					'msg' => "Arquivo nao encontrado"
				];
			}
			
			return json_decode($arquivo, true);
		}
	
		public function criaArquivoTransacao($nomeArquivo){
		
			$dir = Config::getTransacoesDir();
			//criamos o arquivo 
			$arquivo = fopen($dir."/".$nomeArquivo,'w'); 
			//verificamos se foi criado 
			if ($arquivo == false){
				return [
					'success' => false,
					'msg' => "Não foi possível criar o arquivo {$nomeArquivo}!"
				];
			}else{
				$dados = [
					'success' => false,
					'msg' => "Ainda não notificado!"
				];
				
				$json = json_encode($dados);
				fwrite($arquivo, $json); 
				//Fechamos o arquivo após escrever nele 
				fclose($arquivo);
				
				return [
					'success' => true,
					'msg' => "Arquivo criado com sucesso!",
					'arquivo' => $nomeArquivo
				];
			}  
			
		}
		
		public function notificaArquivoTransacao($nomeArquivo){
			
			$dir = Config::getTransacoesDir();
			$arquivo = fopen($dir."/".$nomeArquivo,'w'); 
			//verificamos se foi criado 
			if ($arquivo == false){
				return [
					'success' => false,
					'msg' => "Não foi possível atualizar o arquivo {$nomeArquivo}!"
				];
			}else{
				$dados = [
					'success' => true,
					'msg' => "Notificado!"
				];
				
				$json = json_encode($dados);
				fwrite($arquivo, $json); 
				//Fechamos o arquivo após escrever nele 
				fclose($arquivo);
				
				return [
					'success' => true,
					'msg' => "Arquivo atualizado com sucesso!",
					'arquivo' => $nomeArquivo
				];
			}  
			
		}
		
	}

?>
