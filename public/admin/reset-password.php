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

if (!isset($_GET['email']) || !isset($_GET['token'])) {
    header('location: ' . BASE_URL . 'login.php');
    exit;
}

$success_message = $error_message = '';

$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND token=?");
$statement->execute([$_GET['email'], $_GET['token']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$tot = $statement->rowCount();
if ($tot == 0) {
    header('location: ' . BASE_URL . 'admin/login.php');
    exit;
}

if (isset($_POST['form1'])) {

    $valid = 1;

    if (empty($_POST['new_password']) || empty($_POST['re_password'])) {
        $valid = 0;
        $error_message .= 'Por favor, digite novas senhas e digite-as novamente.\\n';
    } else {
        if ($_POST['new_password'] != $_POST['re_password']) {
            $valid = 0;
            $error_message .= 'As senhas não coincidem.\\n';
        }
    }

    if ($valid == 1) {
        $statement = $pdo->prepare("UPDATE tbl_user SET password=?, token=? WHERE email=?");
        $statement->execute([password_hash($_POST['new_password'], PASSWORD_ARGON2I), '', $_GET['email']]);
//        $statement->execute([md5($_POST['new_password']), '', $_GET['email']]);

        header('location: ' . BASE_URL . 'admin/reset-password-success.php');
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
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Redefinir senha</title>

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
                <label for="new_password"></label>
                <input class="form-control" placeholder="Nova Senha" id="new_password" name="new_password"
                       type="password" autocomplete="off" autofocus>
            </div>
            <div class="form-group has-feedback">
                <label for="re_password"></label>
                <input class="form-control" placeholder="Digite novamente a senha" id="re_password" name="re_password"
                       type="password" autocomplete="off" autofocus>
            </div>
            <div class="row">
                <div class="col-xs-8" style="padding-top: 7px;"></div>
                <div class="col-xs-4">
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