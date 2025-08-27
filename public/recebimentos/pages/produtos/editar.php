<?php

	require_once("../../vendor/autoload.php");
	session_start();

	use App\Controllers\ProdutoController;
	use App\Controllers\ErroController;
	
	$controller = new ProdutoController();
	
	$result = $controller->getPageAtualizar();
	
	if($result['success']){

        $produto = $result['dados']['produto'];
        $statusLista = $result['dados']['statusLista'];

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

		<!-- Máscaras -->
		<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
		<script type="text/javascript" src="../js/libs/jquery.maskMoney.min.js"></script>
				
		<script type="text/javascript" src="../js/funcoes.js"></script>
		
		<title>Atualizar Produto</title>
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
                            <h2>Atualizar Produto</h2>
                        </div>
                        <form id="form-atualiza-produto" autocomplete="off">
                            <div class="form-campos">
                                <input type="hidden" id="produto-id" name="produto-id" value="<?php echo($produto['id']); ?>" />
                                <div class="input-box">
									<span class="campo-title">Nome</span>
									<input type="text" id="nome" name="nome" value="<?php echo($produto['nome']); ?>" placeholder="" maxlength="100" required />
								</div>
                                <div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Valor</span>
										<input type="text" id="valor" name="valor" value="<?php echo($produto['valor']); ?>" placeholder="0.00" required />
									</div>
                                    <div class="input-box">
										<span class="campo-title">Status</span>
										<select id="status" name="status">
											<?php
												foreach($statusLista as $status){
                                                    $selected = (intval($produto['status_cadastro_id']) == $status['id']) ? "selected" : "";
													echo("<option value='{$status['id']}' {$selected}>{$status['descricao']}</option>");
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
		<script type="text/javascript" src="js/editar.js?id=1"></script>
	</body>
</html>
<?php 
    }else{
        $erroController = new ErroController;
        $erroController->getPage($result);
	}
?>
