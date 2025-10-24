<?php

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include('../admin/inc/config.php');
//include('../admin/inc/functions.php');
//include('../admin/inc/CSRF_Protect.php');

/**
 * @var PDO $pdo
 */
$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();
//$csrf = new CSRF_Protect();

$guestRoutes = [
        '/cuidador/login',
        '/cuidador/login.php',
        '/cuidador/esqueci-minha-senha',
        '/cuidador/esqueci-minha-senha.php',
];

if (!isset($_SESSION['user']) and !in_array($_SERVER['REQUEST_URI'], $guestRoutes)) {
    header('location: ' . APP_CUIDADOR_URL . 'login.php');
    exit;
}

$error_message = $success_message = '';

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);

$logo = $row['logo'] ?? '';
$favicon = $row['favicon'] ?? '';
$color_front_end = $row['color_front_end'] ?? '';
$color_back_end = $row['color_back_end'] ?? '';
$color_text = $settings['color_text'] ?? null;
$color_button = $settings['color_button'] ?? null;
$meta_description = $row['meta_description_search_result_page'] ?? '';
$meta_keyword = $row['meta_keyword_search_result_page'] ?? '';
$meta_title = 'APP Cuidador - TrataFeridas';
$meta_title = 'APP Cuidador - TrataFeridas';
if (is_file("../images/{$row['login_cuidador_bg']}")) {
    $bg = BASE_URL . "images/{$row['login_cuidador_bg']}";
} else {
    $bg = null;
}
?>
<!DOCTYPE html>
<html class="no-js" lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
    <meta name="description" content="<?= $meta_description ?>">
    <meta name="keywords" content="<?= $meta_keyword ?>">
    <title><?= $meta_title ?></title>

    <link href="<?= BASE_URL . 'assets/uploads/' . $favicon ?>" rel="shortcut icon" type="image/png">

    <link rel="stylesheet" href="<?= BASE_URL ?>css/jquery-ui.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/animate.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/lightbox.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/normalize.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/datatables.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tagsinput.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/flatpickr.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/summernote.css">
    <style>

        .text-primary {
            color: <?= '#' . $color_text ?> !important;
        }

        .btn-primary {
            background-color: <?= '#' . $color_text ?> !important;
            border-color: <?= '#' . $color_text ?> !important;
        }

        .btn-outline-primary {
            --bs-btn-color: <?= '#' . $color_text ?> !important;
            --bs-btn-border-color: <?= '#' . $color_text ?> !important;
            --bs-btn-hover-bg: <?= '#' . $color_text ?> !important;
            --bs-btn-hover-border-color: <?= '#' . $color_text ?> !important;
            --bs-btn-active-bg: <?= '#' . $color_text ?> !important;
            --bs-btn-active-border-color: <?= '#' . $color_text ?> !important;
            --bs-btn-disabled-color: <?= '#' . $color_text ?> !important;
            --bs-btn-disabled-border-color: <?= '#' . $color_text ?> !important;
        }

        .top-header {
            background: <?= '#' . $color_front_end ?> !important;
            position: relative;
            z-index: 100;
        }

        .logo {
            padding: 5px 0;
        }

        .logo img {
            height: 40px !important;
        }

        .color-theme {
            color: <?= '#' . $color_front_end ?>;
        }

        .bg-theme {
            background-color: <?= '#' . $color_front_end ?>;
        }

    </style>
</head>
<body>
<div class="top-header">
    <div class="container">
        <div class="row align-items-center pt-1">
            <?php if (isset($_SESSION['user'])): ?>
                <div class="col">
                    <div class="top-header-left">
                        <div class="btn btn-link logo" style="box-shadow: none;">
                            <a href="<?= BASE_URL ?>cuidador">
                                <img src="<?= BASE_URL . 'assets/uploads/' . $logo ?>" alt="">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="top-header-right">
                        <a href="<?= APP_CUIDADOR_URL ?>logout" class="mx-1" style="color: #fff;">
                            <h6><u>Sair</u></h6>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="col text-center">
                    <div class="btn btn-link logo" style="box-shadow: none;">
                        <a href="<?= BASE_URL ?>">
                            <img src="<?= BASE_URL . 'assets/uploads/' . $logo ?>" alt="">
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
