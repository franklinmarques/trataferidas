<?php

    namespace App\Services;

	use App\Database\Tbls\TblProduto;
	use App\Repositories\ProdutoRepository;
	use App\Utils\Validador;
	use App\Utils\MensagemUtil;
	use App\Utils\UsuarioLogin;

    class ProdutoService {

		public function carregar($filters, $pagination){

			if(!empty($filters['valor_inicio']) && !empty($filters['valor_fim'])){
				$valorInicio = floatval($filters['valor_inicio']);
				$valorFim = floatval($filters['valor_fim']);
				if($valorInicio > $valorFim){
					return [
						'success' => false,
						'msg' => "Valor inicial não pode ser maior que valor final"
					];
				}
			}

			if(!empty($filters['data_inicio']) && !empty($filters['data_fim'])){
				$dataInicio = strtotime(date($filters['data_inicio']));
				$dataFim = strtotime(date($filters['data_fim']));
				if($dataInicio > $dataFim){
					return [
						'success' => false,
						'msg' => "Data inicial não pode ser maior que data final"
					];
				}
			}

			$pagination['orderBy'] = ["nome ASC"];

			$repository = new ProdutoRepository();
			$dados = $repository->filter($filters, $pagination);

			return [
				'success' => true,
				'msg' => "Produtos carregados",
				'dados' => $dados
			];
		}
		
		private function isValido($form, $operacao){
		
			$erros = array();
			
			$nomeValido = Validador::isNome($form['nome'], 3);
			
			if($operacao == "atualizar" && empty($form['id'])){
				$erros[] = "Id para atualizar o produto não identificado";
			}
			
			if(!$nomeValido['success']){
				$erros[] = $nomeValido['msg'];
			}

			if(empty($form['valor'])){
				$erros[] = "Valor do produto {$form['valor']} inválido";
			}

			if(empty($form['usuario_id'])){
				$erros[] = "Usuário não identificado";
			}
			
			if(count($erros) > 0){
				return [
					'success' => false,
					'msg' => $erros[0],
					'error' => $erros
				];
			}
			
			return [
				'success' => true,
				'msg' => "Produto válido",
				'form' => $form
			];
		}

		public function cadastrar($form){
			
			$produtoValido = $this->isValido($form, "cadastrar");
			if(!$produtoValido['success']){
				return $produtoValido;
			}

			$form = $produtoValido['form'];
			
			$dataAtual = strval(date('Y-m-d H:i:s'));
			$form['data_criacao'] = $dataAtual;
			
			$produto = new TblProduto;
			$produto->parse($form);
			
			$repository = new ProdutoRepository();
			$insert = $repository->insert($produto);
			if(!$insert){
				return [
					'success' => false,
					'msg' => "Não foi possível cadastrar o produto"
				];
			}

			$mensagemUtil = new MensagemUtil;
			$mensagemUtil->set(true, "Produto cadastrado com sucesso");
			 
			return [
				'success' => true,
				'msg' => "Produto cadastrado com sucesso"
			];
		}

		public function atualizar($form){
			
			$produtoValido = $this->isValido($form, "atualizar");
			if(!$produtoValido['success']){
				return $produtoValido;
			}

			$form = $produtoValido['form'];
			$repository = new ProdutoRepository();
			$usuarioLogin = new UsuarioLogin();
			$userId = ($usuarioLogin->isAdmin()) ? null : $form['usuario_id'];
			$produto = $repository->findById($form['id'], $userId);
			if($produto == null){
				return [
					'success' => false,
					'msg' => "Produto não encontrado"
				];
			}

			$form['usuario_id'] = $produto->getUsuarioId();
			$form['data_criacao'] = $produto->getDataCriacao();
			$form['data_atualizacao'] = strval(date('Y-m-d H:i:s'));
			$produto->parse($form);
			
			$update = $repository->update($produto);
			if(!$update){
				return [
					'success' => false,
					'msg' => "Não foi possível atualizar o produto"
				];
			}

			$mensagemUtil = new MensagemUtil;
			$mensagemUtil->set(true, "Produto atualizado com sucesso");
			 
			return [
				'success' => true,
				'msg' => "Produto atualizado com sucesso"
			];
		}

    }

?>
