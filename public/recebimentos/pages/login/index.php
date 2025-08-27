<?php

    require_once("../../vendor/autoload.php");
    session_start();

    use App\Controllers\UsuarioController;
    use App\Controllers\ErroController;
    use App\Utils\Config;

    $controller = new UsuarioController;
    $result = $controller->getPageLogin();

    if($result['success']){

?>

<!Doctype html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">

        <link rel="stylesheet" href="css/styles.css">
        <link rel="stylesheet" href="../css/modal.css">
        <link rel="stylesheet" href="../css/spinner.css">

        <script type="text/javascript" src="../js/funcoes.js"></script>

        <title>Login</title>
    </head>
    <body>
        <input type="hidden" id="base-url" value="<?php echo Config::getBaseUrl(); ?>" />
        <div id="modal-fundo">
        </div>
        <div class="spinner">
        </div>

        <div class="center">
            <h1>LOGIN</h1>
            <form id="form-login">
                <div class="txt_field">
                    <input type="text" id="username" required/>
                    <span></span>
                    <label>Username</label>
                </div>
                <div class="txt_field">
                    <input type="password" id="senha" required/>
                    <span></span>
                    <label>Password</label>
                </div>
                <!--<div class="pass">
					<a href="#">Esqueceu a senha?</a>
				</div>-->
				<input type="submit" value="Login" />
                <!--<div class="signup_link">
                    Não é membro? <a href="#">Cadastre-se</a>
                </div>-->
            </form>
        </div>

        <script type="text/javascript" src="js/scripts.js?id=2"></script>
    </body>
</html>

<?php

    }else{
        $erroController = new ErroController;
        $erroController->getPage($result['msg']);
    }

?>
