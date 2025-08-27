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
 * @var CSRF_Protect $csrf
 * @var PDO $pdo
 */

$error_message = '';

if (isset($_POST['form1'])) {

    if (strlen(trim($_POST['email'])) > 0) {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $error_message .= 'O endereço de e-mail tem um formato inválido<br>';
        }
        if (strlen(trim($_POST['password'])) == 0) {
            $error_message .= 'A senha não pode ficar vazia<br>';
        }
    } else {
        if (strlen(trim($_POST['password'])) > 0) {
            $error_message = 'O e-mail não pode ficar vazio<br>';
        } else {
            $error_message = 'E-mail e senha não podem estar vazios<br>';
        }
    }
    if (empty($error_message)) {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND status=?");
        $statement->execute([$_POST['email'], 'Active']);
        $total = $statement->rowCount();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $row_password = null;
        $isAdmin = true;
        if ($total == 0) {
            $error_message .= 'As credenciais não correspondem a um usuário administrador<br>';
        } else {
            $row_password = $row['password'];
            $isAdmin = $row['role'] == 'Admin';

            if (!password_verify($_POST['password'], $row_password) or !$isAdmin) {
                $error_message .= 'As credenciais não correspondem a um usuário administrador<br>';
            } else {
                if (session_status() !== PHP_SESSION_ACTIVE) {
                    session_name('trataferidas-uuid');
                    session_start();
                }
                $_SESSION['user'] = $row;

                $statement = $pdo->prepare("SELECT * FROM tbl_system_access");
                $statement->execute();
                $total = $statement->rowCount();
                $statement = $pdo->prepare("INSERT INTO tbl_system_access (id,user_id,ip_address,user_agent,session_id,created_at) VALUES (?,?,?,?,?,NOW())");
                $statement->execute([$total + 1, $row['id'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], session_id()]);

                $csrf::setCookie(isset($_POST['remember_me']) ? strtotime('+1 month') : 0);
                header("location: index.php");
            }
        }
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
    <title>Login</title>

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
            background-image: url(<?= '../assets/uploads/' . $login_bg; ?>) !important;
        }

        input[type=submit].btn-block {
            background: <?= '#' . $color_back_end; ?> !important;
        }

        input[type=submit].btn-block,
        .form-control:focus {
            border-color: <?= '#' . $color_back_end; ?> !important;
        }
    </style>

</head>

<body class="hold-transition login-page sidebar-mini">

<div class="login-box">
    <div class="login-logo">
        <b><img src="../assets/uploads/<?= $logo_admin ?>" alt="" style="max-width: 100%;"></b>
    </div>
    <div class="login-box-body">
        <h4 class="login-box-msg">Admin Panel Login</h4>

        <?php if (isset($error_message)): ?>
            <div class="error"><?= $error_message ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group has-feedback">
                <label for="email"></label>
                <input class="form-control" placeholder="Endereço de e-mail" id="email" name="email" type="email"
                       autocomplete="off" autofocus>
            </div>
            <div class="form-group has-feedback">
                <label for="password"></label>
                <input class="form-control" placeholder="Senha" id="password" name="password" type="password"
                       autocomplete="off" value="">
            </div>
            <div class="form-group has-feedback form-check py-2">
                <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me" autocomplete="off">
                <label class="form-check-label" for="remember_me">Lembrar-me</label>
            </div>
            <div class="row">
                <div class="col-8 pt-1"><a href="forget-password.php" style="color: red;">Esqueci a senha?</a></div>
                <div class="col-4">
                    <input type="submit" class="btn btn-primary btn-block btn-flat login-button" name="form1"
                           value="Log In">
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