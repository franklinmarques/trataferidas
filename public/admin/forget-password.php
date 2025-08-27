<?php

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include('inc/config.php');
//include('inc/CSRF_Protect.php');
//CSRF_Protect::setSession();
$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {

    $valid = 1;

    if (empty($_POST['email'])) {
        $valid = 0;
        $error_message .= "O e-mail não pode estar vazio.<br>";
    } else {
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message .= 'O endereço de e-mail deve ser válido.<br>';
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=?");
            $statement->execute([$_POST['email']]);
            $total = $statement->rowCount();
            if (!$total) {
                $valid = 0;
                $error_message .= 'Seu endereço de e-mail não foi encontrado em nosso sistema.<br>';
            }
        }
    }

    if ($valid == 1) {

        $token = md5(rand());

        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $receive_email = $row['receive_email'];
        }

        $statement = $pdo->prepare("UPDATE tbl_user SET token=? WHERE email=?");
        $statement->execute([$token, $_POST['email']]);

        $message = '<p>Para redefinir sua senha, <a href="' . BASE_URL . 'admin/reset-password.php?email=' . $_POST['email'] . '&token=' . $token . '">clique aqui</a> e digite uma nova senha';

        $to = $_POST['email'];
        $subject = "PEDIDO DE REDEFINIÇÃO DE SENHA PARA SITE";
        $headers = 'From: ' . $receive_email . "\r\n" .
            'Reply-To: ' . $receive_email . "\r\n" .
            "X-Mailer: PHP/" . phpversion() . "\r\n" .
            "MIME-Version: 1.0\r\n" .
            "Content-Type: text/html; charset=ISO-8859-1\r\n";

        mail($to, $subject, $message, $headers);

        $success_message = 'Um e-mail será enviado para o seu endereço de e-mail. Siga as instruções nele contidas.';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$color_back_end = $row['color_back_end'] ?? '';
$logo_admin = $row['logo_admin'] ?? '';
$login_bg = $row['login_bg'] ?? '';

?>
<!DOCTYPE html>
<html lang="pt-bt">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Esqueci a senha</title>

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="css/datepicker3.css">
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.css">
    <link rel="stylesheet" href="css/AdminLTE.min.css">
    <link rel="stylesheet" href="css/_all-skins.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>

        .login-page {
            background-image: url(<?= '../assets/uploads/' . $login_bg ?>) !important;
        }

        input[type=submit].btn-block {
            background: <?= '#' . $color_back_end ?> !important;
        }

        input[type=submit].btn-block,
        .form-control:focus {
            border-color: <?= '#' . $color_back_end ?> !important;
        }
    </style>

</head>

<body class="hold-transition login-page sidebar-mini">

<div class="login-box">
    <div class="login-logo">
        <b><img src="../assets/uploads/<?= $logo_admin ?>" alt="" style="max-width: 100%;"></b>
    </div>
    <div class="login-box-body">
        <h4 class="login-box-msg">Redefinir senha</h4>

        <?php if ($error_message): ?>
            <div class="error"><?= $error_message ?></div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="success"><?= $success_message ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group has-feedback">
                <label>
                    <input class="form-control" placeholder="Endereço de e-mail" name="email" type="email"
                           autocomplete="off" autofocus>
                </label>
            </div>
            <div class="row">
                <div class="col-8" style="padding-top: 7px;">
                    <a href="login.php" style="color: red;">Voltar à página de login</a>
                </div>
                <div class="col-4">
                    <input type="submit" class="btn btn-primary btn-block btn-flat login-button" name="form1"
                           value="Enviar">
                </div>
            </div>
        </form>
    </div>
</div>


<script src="js/jquery-2.2.3.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script src="js/select2.full.min.js"></script>
<script src="js/jquery.inputmask.js"></script>
<script src="js/jquery.inputmask.date.extensions.js"></script>
<script src="js/jquery.inputmask.extensions.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/icheck.min.js"></script>
<script src="js/fastclick.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/jquery.slimscroll.min.js"></script>
<script src="js/app.min.js"></script>
<script src="js/demo.js"></script>

</body>
</html>