<?php

	require_once("../../vendor/autoload.php");
	session_start();

	use App\Controllers\MercadoPagoController;
    use App\Controllers\ErroController;
	
	$controller = new MercadoPagoController();
	
	$result = $controller->getPageCredenciais();
	
	if($result['success']){

        $credenciais = $result['dados']['credenciais'];
		$ambientes = $result['dados']['ambientes'];

?>  
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		
		<link rel="stylesheet" href="../css/navigation.css">
		<link rel="stylesheet" href="../css/modal.css">
		<link rel="stylesheet" href="../css/spinner.css">
        <link rel="stylesheet" href="../css/form.css">

		<script type="text/javascript" src="../js/funcoes.js"></script>
		
		<title>Api</title>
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
                            <h2>Mercado Pago</h2>
                        </div>
                        <form id="form-salva-credenciais" autocomplete="off">
                            <div class="form-campos">
                                <div class="input-box">
									<span class="campo-title">Public Key</span>
									<input type="text" id="public-key" name="public-key" maxlength="100" value="<?php echo($credenciais->getPublicKey()); ?>" required />
								</div>
                                <div class="input-box">
									<span class="campo-title">Access Token</span>
									<input type="text" id="access-token" name="access-token" maxlength="100" value="<?php echo($credenciais->getAccessToken()); ?>" required />
								</div>
                                <div class="input-box-col-2">
                                    <div class="input-box">
                                        <span class="campo-title">Ambiente</span>
                                        <select id="ambiente" name="ambiente">
                                            <?php
                                                foreach($ambientes as $ambiente){
                                                    $selected = ($credenciais->getAmbiente() == $ambiente['id']) ? "selected" : "";
                                                    echo("<option value='{$ambiente['id']}' {$selected}>{$ambiente['descricao']}</option>");
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
								
                            </div>

                            <div class="button-box" style="margin-top: 70px;">
                                <button id="btn-salvar" type="submit">Salvar</button>
                            </div>
                    
                        </form>
                    </div>
                </div>

            </div>
				
			</div>
		</div>
		
		<script type="text/javascript" src="../js/auxiliares.js"></script>
		<script type="text/javascript" src="js/scripts.js?id=1"></script>
	</body>
</html>
<?php 
	}else{
        $erroController = new ErroController;
        $erroController->getPage($result);
	}
?>
