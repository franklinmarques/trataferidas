<?php

	require_once("../vendor/autoload.php");
	session_start();

	use App\Controllers\ProdutoController;
	
	$response = [
		'success' => false,
		'msg' => "Rota não definida"
	];
	
	if(isset($_GET['op'])){
		
		$controller = new ProdutoController;
		$op = filter_input(INPUT_GET, 'op', FILTER_SANITIZE_SPECIAL_CHARS);
		
		switch($op){
			case "carregar":
				$response = $controller->carregar();
			break;
			case "cadastrar":
				$response = $controller->cadastrar();
			break;
			case "atualizar":
				$response = $controller->atualizar();
			break;
			case "remover":
				$response = $controller->remover();
			break;
		}
		
	}

	echo json_encode($response);
	die();
?>
