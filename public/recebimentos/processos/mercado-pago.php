<?php

    require_once("../vendor/autoload.php");
    session_start();

    use App\Controllers\MercadoPagoController;

    $response = [
        'success' => false,
        'msg' => "Rota não definida"
    ];

    if(isset($_GET['op'])){
        
        $controller = new MercadoPagoController;
        $op = filter_input(INPUT_GET, 'op', FILTER_SANITIZE_SPECIAL_CHARS);
        
        switch($op){
            case "salvar-credenciais":
                $response = $controller->salvarCredenciais();
            break;
            case "find-payment":
                $response = $controller->findPayment();
            break;
            case "webhook":
                $response = $controller->webhook();
            break;
        }
        
    }

    echo json_encode($response);
    die();

?>
