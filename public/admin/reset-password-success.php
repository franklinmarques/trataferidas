<?php

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include("inc/config.php");
//include("inc/CSRF_Protect.php");
//CSRF_Protect::setSession();
$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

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
    <title>Sucesso na redefinição de senha</title>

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
    <?php

    ?>
    <style>

        .login-page {
            background-image: url(<?= '../assets/uploads/' . $login_bg ?>) !important;
        }

        input[type=submit].btn-block {
            background: <?=  '#' . $color_back_end ?> !important;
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
        <h4 class="login-box-msg">Sucesso na redefinição de senha</h4>

        <?php if ($error_message): ?>
            <div class="error"><?= $error_message ?></div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="success"><?= $success_message ?></div>
        <?php endif; ?>

        <p class="login-box-msg" style="text-align: left;">
            A senha foi redefinida com sucesso. Agora você pode fazer login.<br><br>
            <a href="login.php" style="text-decoration: underline; color: green;">Voltar à página de login</a>
        </p>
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