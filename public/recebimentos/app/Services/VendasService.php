<?php

    namespace App\Services;

	use App\Database\DbConexao;
	use App\Database\Tbls\TblProdutoPagamento;
	use App\Database\Tbls\TblProvedorPagamento;
	use App\Database\Tbls\TblStatusPagamento;
	use App\Database\Tbls\TblTipoEntidade;
    use App\Repositories\ProdutoPagamentoRepository;
	use App\Repositories\ProdutoRepository;
	use App\Repositories\UsuarioRepository;
	use App\Utils\Validador;
	use App\Utils\ArquivoUtil;
	use App\Utils\Utilitarios;

    class VendasService {

        private $repository;

        public function __construct(){
            $this->repository = new ProdutoPagamentoRepository();
        }

        public function carregar($filters, $pagination){

            if(!empty($filters['valor_inicial']) && !empty($filters['valor_final'])){
				$valorInicio = floatval($filters['valor_inicial']);
				$valorFim = floatval($filters['valor_final']);
				if($valorInicio > $valorFim){
					return [
						'success' => false,
						'msg' => "Valor inicial não pode ser maior que valor final"
					];
				}
			}

			if(!empty($filters['data_criacao_inicial']) && !empty($filters['data_criacao_final'])){
				$dataInicio = strtotime(date($filters['data_criacao_inicial']));
				$dataFim = strtotime(date($filters['data_criacao_final']));
				if($dataInicio > $dataFim){
					return [
						'success' => false,
						'msg' => "Data inicial não pode ser maior que data final"
					];
				}
			}

			$pagination['orderBy'] = ["data_criacao DESC"];

			$dados = $this->repository->filter($filters, $pagination);

			return [
				'success' => true,
				'msg' => "Vendas carregadas",
				'dados' => $dados
			];

        }

		public function comprar($form){

			$erros = array();
			$compradorValido = Validador::isNome($form['comprador'], 3);
			$emailValido = Validador::isEmail($form['email']);
			$cpfValido = Validador::isCpf($form['cpf']);
			$phoneValido = Validador::isCelular($form['phone']);

			if(empty($form['produto_id'])){
				$erros[] = "Produto para comprar não identificado";
			}

			if(!$compradorValido['success']){
				$erros[] = "O nome do comprador deve ter no mínimo 3 caracteres";
			}

			if(!$emailValido['success']){
				$erros[] = "Email {$form['email']} inválido";
			}

			if(!$phoneValido['success']){
				$erros[] = "Telefone {$form['phone']} inválido";
			}

			$formasPagamento = ["checkout-pro", "pix"];
			if(!in_array($form['forma_pagamento'], $formasPagamento)){
				$erros[] = "Forma pagamento inválida";
			}else{
				if($form['forma_pagamento'] == "pix"){
					if(!$cpfValido['success']){
						$erros[] = "CPF {$form['cpf']} inválido";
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

			$produtoRepository = new ProdutoRepository();
			$usuario = $form['usuario'];
			$nivelId = intval($usuario->getNivelId());
			$userId = ($nivelId == 1) ? null : $usuario->getId();
			$produto = $produtoRepository->findById($form['produto_id'], $userId);
			if($produto == null){
				return [
					'success' => false,
					'msg' => "Produto para comprar não encontrado"
				];
			}

			if(intval($produto->getStatusCadastroId()) != DbConexao::STATUS_CADASTRO_ATIVO){
				return [
					'success' => false,
					'msg' => "Produto inativo ou excluído"
				];
			}

			$dataAtual = strval(date('Y-m-d H:i:s'));

			$produtoPagamento = new TblProdutoPagamento;
			$produtoPagamento->setProdutoId($form['produto_id'])
				->setProdutoNome($produto->getNome())
				->setComprador($form['comprador'])
				->setEmail($form['email'])
				->setPhone($form['phone'])
				->setValor($produto->getValor())
				->setProvedorPagamentoId(TblProvedorPagamento::MERCADO_PAGO)
				->setStatusPagamentoId(TblStatusPagamento::STATUS_AGUARDANDO)
				->setUsuarioId($usuario->getId())
				->setStatusCadastroId(DbConexao::STATUS_CADASTRO_ATIVO)
				->setCodigoInsercao(DbConexao::geraCodigoInsercao())
				->setDataCriacao($dataAtual);

			$resultInsert = $this->insert($produtoPagamento);
			if(!$resultInsert['success']){
				return $resultInsert;
			}

			$produtoPagamento = $resultInsert['dados'];
			$mercadoPagoService = new MercadoPagoService();
			
			if($nivelId == 1 || $nivelId == 2){
				$mercadoPagoService->setUsuarioId($usuario->getId());
			}else if($nivelId == 3){
				$mercadoPagoService->setUsuarioId($usuario->getUsuarioCriacaoId());
			}else{
				return [
					'success' => false,
					'msg' => "Nível de acesso desconhecido"
				];
			}

			switch($form['forma_pagamento']){
				case "checkout-pro":
					
					$createPreference = $mercadoPagoService->createPreference($produtoPagamento->getArquivoTransacao(), $produto->getId(), $produtoPagamento->getComprador(), $produtoPagamento->getEmail(), $produtoPagamento->getPhone(), $produto->getNome(), 1, floatval($produto->getValor()));
					if(!$createPreference['success']){
						return $createPreference;
					}
					$produtoPagamento->setPreferenceId($createPreference['dados']['preference_id']);
					$update = $this->repository->update($produtoPagamento);
					if(!$update){
						return [
							'success' => false,
							'msg' => "Não foi possível adicionar o preference id a solicitação de pagamento do produto",
							'produto_pagamento' => $produtoPagamento->toArray()
						];
					}

					return $createPreference;
				break;
				case "pix":
					
					$createPix = $mercadoPagoService->createPix($produtoPagamento->getArquivoTransacao(), $produto->getId(), $produtoPagamento->getComprador(), $produtoPagamento->getEmail(), $produtoPagamento->getPhone(), $form['cpf'], $produto->getNome(), 1, floatval($produto->getValor()));
					if(!$createPix['success']){
						return $createPix;
					}
					
					$produtoPagamento->setPaymentId($createPix['dados']['payment_id']);

					$arquivoUtil = new ArquivoUtil;
					$createPix['cria_arquivo_transacao'] = $arquivoUtil->criaArquivoTransacao($createPix['dados']['arquivo_transacao']);

					$produtoPagamento->setArquivoTransacao($createPix['dados']['external_reference']);
					$update = $this->repository->update($produtoPagamento);
					if(!$update){
						return [
							'success' => false,
							'msg' => "Não foi possível adicionar o arquivo de transaçao a solicitação de pagamento do produto"
						];
					}
					
					return $createPix;
					
				break;
			}

		}

		private function insert($produtoPagamento){

			$insert = $this->repository->insert($produtoPagamento);
			if(!$insert){
				return [
					'success' => false,
					'msg' => "Não foi possível registrar a compra"
				];
			}

			$produtoPagamento = $this->repository->getUltimoRegistro();
			if($produtoPagamento == null){
				return [
					'success' => false,
					'msg' => "Compra recém-criada não encontrada"
				];
			}

			$dataAtual = strval(date('Y-m-d H:i:s'));

			$externalReference = Utilitarios::gerarCodigoIdentificacaoTransacao(TblProvedorPagamento::MERCADO_PAGO, TblTipoEntidade::PRODUTO, $produtoPagamento->getId());

			$produtoPagamento->setArquivoTransacao($externalReference)
				->setCodigoInsercao(null)
				->setDataAtualizacao($dataAtual);

			$update = $this->repository->update($produtoPagamento);
			if(!$update){
				return [
					'success' => false,
					'msg' => "Não foi possível atualizar a compra recém-criada"
				];
			}

			return [
				'success' => true,
				'msg' => "Compra registrada com sucesso",
				'dados' => $produtoPagamento
			];
		}

    }

?>
