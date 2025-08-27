<?php 

    require_once("../../vendor/autoload.php");
    use App\Utils\Config;
    
    $cod = (isset($_GET['cod']))  ? trim(filter_input(INPUT_GET, 'cod', FILTER_SANITIZE_SPECIAL_CHARS)) : null;

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagamento falhou</title>
    <link rel="stylesheet" type="text/css" href="css/pagamento.css">
</head>
<body class="App">
    <h1>Falha ao realizar pagamento, não concluído!</h1>
    <div class="wrapper">

    <a class="btn-retorno" href="<?php echo(Config::getBaseUrl()."/pages/vendas/comprar.php?cod={$cod}"); ?>">
		<div>Ir para o site</div>
	</a>

  </div>
</body>
</html>
