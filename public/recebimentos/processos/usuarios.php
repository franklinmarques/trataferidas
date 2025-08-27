<?php

	require_once("../vendor/autoload.php");
	session_start();

	use App\Controllers\UsuarioController;
	
	$response = [
		'success' => false,
		'msg' => "Rota não definida"
	];
	
	if(isset($_GET['op'])){
		
		$controller = new UsuarioController;
		$op = filter_input(INPUT_GET, 'op', FILTER_SANITIZE_SPECIAL_CHARS);
		
		switch($op){
			case "logar":
				$response = $controller->logar();
			break;
			case "deslogar":
				$response = $controller->deslogar();
			break;
			case "atualizar-logado":
				$response = $controller->atualizarLogado();
			break;
		}
		
	}

	echo json_encode($response);
	die();
?>
