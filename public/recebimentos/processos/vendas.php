<?php

	require_once("../vendor/autoload.php");
	session_start();

	use App\Controllers\VendasController;
	
	$response = [
		'success' => false,
		'msg' => "Rota não definida"
	];
	
	if(isset($_GET['op'])){
		
		$controller = new VendasController;
		$op = filter_input(INPUT_GET, 'op', FILTER_SANITIZE_SPECIAL_CHARS);
		
		switch($op){
			case "carregar":
				$response = $controller->carregar();
			break;
			case "remover":
				$response = $controller->remover();
			break;
			case "comprar":
				$response = $controller->comprar();
			break;
		}
		
	}

	echo json_encode($response);
	die();
?>
