<?php

	require_once("../../vendor/autoload.php");
	session_start();

	use App\Controllers\VendasController;
	use App\Controllers\ErroController;
	
	$controller = new VendasController();
	
	$result = $controller->getPageDetalhar();
	
	if($result['success']){

        $produtoPagamento = $result['dados']['produtoPagamento'];
        $transacoes = $result['dados']['transacoes'];

?>  
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		
		<link rel="stylesheet" href="../css/navigation.css">
        <link rel="stylesheet" href="../css/form.css">
        <link rel="stylesheet" href="../css/table.css">
				
		<script type="text/javascript" src="../js/funcoes.js"></script>
		
		<title>Detalhes Venda</title>
	</head>
	<body>
		
		<div id="modal-fundo"></div>
		<div class="spinner"></div>
		
		<div class="container">
			<?php

				require_once("../template/functions.php");
				
				navigation();

			?>
			
			<div class="main">
				
				<?php topBar(); ?>
				
				<div class="form-container">
                    <div class="form-box">
                        <div class="form-header">
                            <h2>Detalhes Venda</h2>
                        </div>
                        <form autocomplete="off">
                            <div class="form-campos">
								<div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Id</span>
										<input type="text" id="produto-pagamento-id" name="produto-pagamento-id" value="<?php echo($produtoPagamento['id']); ?>" readonly />
									</div>
									<div class="input-box">
										<span class="campo-title">Status</span>
										<input type="text" id="status-pagamento" name="status-pagamento" value="<?php echo($produtoPagamento['status_pagamento']); ?>" readonly />
									</div>
								</div>
                                <div class="input-box">
									<span class="campo-title">Produto</span>
									<input type="text" id="produto-nome" name="produto-nome" value="<?php echo($produtoPagamento['produto_nome']); ?>" readonly />
								</div>

								<div class="input-box">
									<span class="campo-title">Comprador</span>
									<input type="text" id="comprador" name="comprador" value="<?php echo($produtoPagamento['comprador']); ?>" readonly />
								</div>
								
								<div class="input-box">
									<span class="campo-title">Email</span>
									<input type="text" id="email" name="email" value="<?php echo($produtoPagamento['email']); ?>" readonly />
								</div>

                                <div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Valor</span>
										<input type="text" id="valor" name="valor" value="R$ <?php echo($produtoPagamento['valor_formatado']); ?>" readonly />
									</div>
									<div class="input-box">
										<span class="campo-title">Data solicitação</span>
										<input type="text" id="data-solicitacao" name="data-solicitacao" value="<?php echo($produtoPagamento['data_solicitacao']); ?>" readonly />
									</div>
								</div>

								<div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Hora solicitação</span>
										<input type="text" id="hora-solicitacao" name="hora-solicitacao" value="<?php echo($produtoPagamento['hora_solicitacao']); ?>" readonly />
									</div>
									
									<?php
									if(isset($produtoPagamento['data_pagamento'])){
									?>
										<div class="input-box">
											<span class="campo-title">Data pagamento</span>
											<input type="text" id="data-pagamento" name="data-pagamento" value="<?php echo($produtoPagamento['data_pagamento']); ?>" readonly />
										</div>
										
									</div>
									
									 <div class="input-box-col-2">
										<div class="input-box">
											<span class="campo-title">Hora pagamento</span>
											<input type="text" id="hora-pagamento" name="hora-pagamento" value="<?php echo($produtoPagamento['hora_pagamento']); ?>" readonly />
										</div>
									</div>
										
									<?php
									}else{
										echo("</div>");
									}
									?>
									
								<div class="form-subtitulo">
									<div class="form-subtitulo-text" style="width: 100%;">
										<h2>Histórico de transações</h2>
									</div>
                        		</div>

								<div class="table-box">
									<table class="table-conteudo">
										<thead>
											<th>ID</th>
											<th>STATUS</th>
											<th>DATA</th>
											<th>HORA</th>
										</thead>
										<tbody id="tbody-transacoes">
											<?php
											
												if(count($transacoes) > 0){
													foreach($transacoes as $transacao){
														echo("<tr>");
														echo("<td data-label='Id'>{$transacao['id']}</td>");
														echo("<td data-label='Status'>{$transacao['status_transacao']}</td>");
														echo("<td data-label='Data'>{$transacao['data']}</td>");
														echo("<td data-label='Hora'>{$transacao['hora']}</td>");
														echo("</tr>");
													}
												}else{
													echo("<tr><td colspan='4' style='text-align: center;'>Nenhuma transação</td></tr>");
												}
											?>
										</tbody>
									</table>
								</div>

                            </div>
                    
                        </form>
                    </div>
                </div>

            </div>
				
			</div>
		</div>
		
		<script type="text/javascript" src="../js/auxiliares.js"></script>
	</body>
</html>
<?php 
	}else{
        $erroController = new ErroController;
        $erroController->getPage($result);
	}
?>
