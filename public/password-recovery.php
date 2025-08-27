<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $search_photo = $row['search_photo'];
    $color_front_end = $row['color_front_end'];
}
?>

<style>
    .recovery-form {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        background: #fff !important;
        margin-top: 20px;
        margin-bottom: 20px;
        padding: 2px 20px 20px 20px;
        position: relative;
    }

    .recovery-form input[type="email"],
    .recovery-form input[type="password"] {
        border-radius: 0;
    }

    .recovery-form .btn-primary {
        -webkit-transition: all 0.4s ease;
        transition: all 0.4s ease;
        border-radius: 0;
        padding: 10px 20px;
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>
    }

    .recovery-form a {
        float: right;
    }
</style>


<div class="slider-area">
    <div class="slider-item"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $search_photo ?>); padding: 50px 0 50px 0;">
        <div class="bg-2" style="opacity:0.1;"></div>
        <div class="container">
            <div class="recovery-form">
                <h3 class="recovery-head">Recuperação de senha</h3>

                <p>Receba em sua caixa de e-mail um link exclusivo para a página de reconfiguração da sua senha.</p>

                <form accept="<?= BASE_URL . 'password-recovery.php' ?>" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="">E-mail</label>
                            <input type="email" class="form-control" name="email" placeholder="E-mail">
                        </div>

                        <button type="submit" class="btn btn-primary" name="form_login">Enviar</button>
                        <a href="<?= BASE_URL ?>login.php"><i class="fa fa-arrow-left"></i> <u>Voltar ao
                                portal</u></a>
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
