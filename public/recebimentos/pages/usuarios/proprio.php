<?php


    require_once("../../vendor/autoload.php");
    session_start();

    use App\Controllers\UsuarioController;
    use App\Controllers\ErroController;

    $controller = new UsuarioController;
    
    $result = $controller->getPageProprio();
    
    if($result['success']){
		
		$usuario = $result['dados']

?>
<!Doctype html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/navigation.css">
        <link rel="stylesheet" href="../css/modal.css">
        <link rel="stylesheet" href="../css/spinner.css">
        <link rel="stylesheet" href="../css/form.css">

		<!-- Máscara de celular -->
		<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
		<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
		
        <script type="text/javascript" src="../js/funcoes.js"></script>

        <title>Usuário</title>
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
                            <h2>Usuário</h2>
                        </div>
                        <form id="form-cadastro-usuario" autocomplete="off">
                            <div class="form-campos">
                                <div class="input-box">
                                    <span class="campo-title">Nome</span>
                                    <input type="text" id="nome-usuario" placeholder="Nome" value="<?php echo($usuario->getNome()); ?>" maxlength="60" />
                                </div>
                                <div class="input-box">
                                    <span class="campo-title">Username</span>
                                    <input type="text" id="username" placeholder="Username" value="<?php echo($usuario->getUsername()); ?>" maxlength="30" />
                                </div>
                                <div class="input-box">
                                    <span class="campo-title">Email</span>
                                    <input type="text" id="email-usuario" placeholder="Email" value="<?php echo($usuario->getEmail()); ?>" maxlength="60" />
                                </div>
                                <div class="input-box-col-2">
									<div class="input-box">
										<span class="campo-title">Celular</span>
										<input type="text" id="celular-usuario" placeholder="Telefone" value="<?php echo($usuario->getCelular()); ?>" maxlength="20" />
									</div>
                                    <div class="input-box">
                                        <span class="campo-title">Senha</span>
                                        <input type="password" id="senha-usuario" placeholder="Senha" maxlength="20" />
                                    </div>
                                </div>
                                <div class="input-box-col-2">
                                    <div class="input-box">
                                        <span class="campo-title">Nova Senha</span>
                                        <input type="password" id="senha-usuario2" placeholder="Nova senha" maxlength="20"/>
                                    </div>
                                    <div class="input-box">
                                        <span class="campo-title">Confirmar Nova Senha</span>
                                        <input type="password" id="senha-usuario3" placeholder="Confirmar nova senha" maxlength="20" />
                                    </div>
                                </div>
                            </div>
                            <div class="button-box">
                                <button id="btn-salvar" type="submit">Salvar</button>
                            </div>
                    
                        </form>
                    </div>
                </div>

            </div>


        </div>


        <script type="text/javascript" src="../js/auxiliares.js"></script>
        <script type="text/javascript" src="js/proprio.js?id=2"></script>
    </body>
</html>
<?php 
	}else{
		$erroController = new ErroController();
		$erroController->getPage($result);
	}
?>
