<?php

	namespace App\Services;
	
	use App\Database\Tbls\TblLogWebhookPagamento;
	use App\Repositories\LogWebhookPagamentoRepository;
	
	class LogWebhookPagamentoService {
	
		private $repository;
		
		public function __construct(){
			$this->repository = new LogWebhookPagamentoRepository();
		}
		
		public function registrar($conteudo, $provedorPagamentoId){
			
			$logWebhookPagamento = new TblLogWebhookPagamento;
			$logWebhookPagamento->setProvedorPagamentoId($provedorPagamentoId)
				->setCodigoIdentificacao($conteudo['codigo_identificacao'])
				->setConteudo(json_encode($conteudo))
				->setDataCriacao(strval(date('Y-m-d H:i:s')));
				
			$insert = $this->repository->insert($logWebhookPagamento);
			if(!$insert){
				return [
					'success' => false,
					'msg' => "Não foi possível registrar o log de pagamento",
					'dados' => $dados
				];
			}
			
			return [
				'success' => true,
				'msg' => "Log webhook pagamento registrado com sucesso"
			];
		}
		
	}

?>
