<?php

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_photo = $row['search_photo'];
$color_front_end = $row['color_front_end'];

?>

<style>
    .login-form {
        width: 100%;
        max-width: 400px;
        background: #fff !important;
        margin: 20px auto;
        padding: 2px 20px 20px 20px;
        position: relative;
    }

    .login-form input[type="email"],
    .login-form input[type="password"] {
        border-radius: 0;
    }

    .login-form .btn-primary {
        -webkit-transition: all 0.4s ease;
        transition: all 0.4s ease;
        border-radius: 0;
        padding: 10px 20px;
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>
    }

    .login-form a {
        float: right;
    }
</style>


<div class="slider-area">
    <div class="slider-item"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $search_photo ?>); padding: 40px 0 40px 0;">
        <div class="bg-2" style="opacity:0.1;"></div>
        <div class="container">
            <div class="login-form">
                <h3 class="login-head">Entrar no portal</h3>

                <form action="<?= BASE_URL . basename($_SERVER['REQUEST_URI']) ?>" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="login_email">E-mail</label>
                            <input type="email" class="form-control" name="email" id="login_email" placeholder="E-mail">
                        </div>

                        <div class="form-group">
                            <label for="login_password">Senha</label>
                            <input type="password" class="form-control" name="password" id="login_password"
                                   placeholder="Senha">
                        </div>

                        <button type="submit" class="btn btn-primary" name="form_login">Entrar</button>
                        <a href="<?= BASE_URL . 'password-recovery.php' ?>"><u>Esqueceu sua senha?</u></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php
require_once('scripts_js.php');
require_once('footer.php');
?>
