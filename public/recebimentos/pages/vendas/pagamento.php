<?php 

    require_once("../../vendor/autoload.php");
    use App\Controllers\MercadoPagoController;
    use App\Controllers\ErroController;

    $controller = new MercadoPagoController();
    $result = (ONLINE) ? $controller->getPagePagamento() : $controller->getPagePagamento2();

    if($result['success']){
		
        $dados = $result['dados'];
        $tituloPagina = $dados['tituloPagina'];
        $titulo = $dados['titulo'];
        $externalReference = $dados['externalReference'];
        $produtoPagamento = $dados['produtoPagamento'];
        $pago = $dados['pago'];
        $urlRetorno = $dados['urlRetorno'];

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo($tituloPagina); ?></title>
    <link rel="stylesheet" type="text/css" href="css/pagamento.css?id=38">
</head>
<body class="App">
  <h1><?php echo($titulo); ?></h1>
  <div class="wrapper">
	  <div class="status">
		<div class="status-header">
			<h4>Informação do pagamento</h4>
		</div>
		<div id="pagamento-info">
		  <br>
		  <p>Código de referência: <?php echo($externalReference); ?></p>
		  <p>Produto: <?php echo($produtoPagamento['produto_nome']); ?></p>
		  <p>Valor: R$ <?php echo($produtoPagamento['valor_formatado']); ?></p>
		  <p>Status: <?php echo($produtoPagamento['status_pagamento']); ?></p>
		  <p>Comprador: <?php echo($produtoPagamento['comprador']); ?></p>
		  <p>Data solicitação: <?php echo($produtoPagamento['data_criacao_br']); ?></p>
			<?php
				if($pago){
					echo("<p>Data pagamento {$produtoPagamento['data_atualizacao_br']}</p>");
				}
			?>
		</div>
     
    </div>

    <a class="btn-retorno" href="<?php echo($urlRetorno); ?>">
		<div>Ir para o site</div>
	</a>

  </div>
</body>
</html>
<?php
    }else{
        $erroController = new ErroController();
        $erroController->getPage($result);
    }
?>
