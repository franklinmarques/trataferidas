<?php

use App\Models\CategoryModel;
use App\Models\NewsModel;
use App\Models\PageModel;
use App\Models\SettingsModel;
use App\Services\Container;

ob_start();
include('../bootstrap.php');
/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */
$container = new Container();
$pdo = $container->get('pdo');

$csrf = $container->get('csrf');
$csrf::setSession();

$error_message = $success_message = '';
$error_message1 = $success_message1 = $og_slug = '';

// Getting the basic data for the website from database
$settings = (new SettingsModel)->asArray();

$logo = $settings['logo'] ?? null;
$favicon = $settings['favicon'] ?? null;
$contact_email = $settings['contact_email'] ?? null;
$contact_phone = $settings['contact_phone'] ?? null;
$color_front_end = $settings['color_front_end'] ?? null;
$color_text = $settings['color_text'] ?? null;
$color_button = $settings['color_button'] ?? null;
$color_back_end = $settings['color_back_end'] ?? null;
$top_bar_phone = $settings['top_bar_phone'] ?? null;
$top_bar_email = $settings['top_bar_email'] ?? null;


$statement = $pdo->prepare("SELECT b.*
                                  FROM tbl_menu a 
                                  JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                  WHERE a.page_id=?");
$statement->execute([1]);
$submenuAbout = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.page_id=?");
$statement->execute([6]);
$submenuPrivacy = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.page_id=?");
$statement->execute([8]);
$submenuDisclaimer = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT state_id, state_name, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_name', 'state_id');
$statesCode = array_column($result, 'state_code', 'state_id');


$statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                     FROM tbl_cities a
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id
                                     LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                     WHERE b.state_id=?
                                     ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$_SESSION['user']['state_id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');


$rowSegments = $pdo->query('SELECT * FROM tbl_segments ORDER BY segment_name ASC', PDO::FETCH_ASSOC)->fetchAll();
$segments = ['' => 'selecione...'] + array_column($rowSegments, 'segment_name', 'segment_id');

$rowDeficiencies = $pdo->query('SELECT * FROM tbl_deficiency ORDER BY FIELD(id, 0, id), name ASC', PDO::FETCH_ASSOC)->fetchAll();
$deficiencies = array_column($rowDeficiencies, 'name', 'id');

?>
<!DOCTYPE html>
<html class="no-js" lang="pt-br">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>

    <?php

    $og_photo = '';
    $og_title = '';
    $og_description = '';
    $meta_description = '';
    $meta_keyword = '';
    $meta_title = '';

    if (isset($_SERVER['REDIRECT_STATUS'])) {
        if ($_SERVER['REDIRECT_STATUS'] == '404') {
            $meta_title = 'TrataFeridas - 404';
        } elseif ($_SERVER['REDIRECT_STATUS'] == '500') {
            $meta_title = 'TrataFeridas - 500';
        }
    }

    // Getting the current page URL
    $cur_page = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'], '/') + 1);

    if ($cur_page == 'about.php') {
        $result = (new PageModel)->find(1)->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'faq.php') {
        $result = (new PageModel)->find(3)->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'testimonial.php') {
        $result = (new PageModel)->find(5)->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'contact.php') {
        $result = (new PageModel)->find(2)->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'news.php') {
        $result = (new PageModel)->find(4)->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'news-single.php') {
        $result = (new NewsModel)->find($_REQUEST['id'])->asArray();
        $og_photo = $result['photo'] ?? '';
        $og_title = $result['news_title'] ?? '';
        $og_description = substr(strip_tags($result['news_content'] ?? ''), 0, 200) . '...';
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'category.php') {
        $result = (new CategoryModel)->find($_REQUEST['id'])->asArray();
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'index.php') {
        $meta_description = $settings['meta_description_home'] ?? '';
        $meta_keyword = $settings['meta_keyword_home'] ?? '';
        $meta_title = $settings['meta_title_home'] ?? '';
    }

    if ($cur_page == 'search-result.php') {
        $meta_description = $settings['meta_description_search_result_page'] ?? '';
        $meta_keyword = $settings['meta_keyword_search_result_page'] ?? '';
        $meta_title = $settings['meta_title_search_result_page'] ?? '';
    }


    $statement = $pdo->prepare("SELECT * FROM tbl_service ORDER BY name");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $buscaTipos = array_column($result, 'name', 'name');

    ?>
    <meta name="description" content="<?= $meta_description ?>">
    <meta name="keywords" content="<?= $meta_keyword ?>">
    <title><?= $meta_title ?></title>

    <!-- Favicon -->
    <link href="<?= BASE_URL . 'assets/uploads/' . $favicon ?>" rel="shortcut icon" type="image/png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/jquery-ui.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/animate.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/lightbox.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/normalize.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/slicknav.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/chosen.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/datatables.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/jquery.zoom.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tagsinput.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/flatpickr.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/summernote.css">

    <?php if ($cur_page == 'news.php'): ?>
        <meta property="og:title" content="<?= $og_title ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?= BASE_URL . 'news.php?slug=' . $og_slug ?>">
        <meta property="og:description" content="<?= $og_description ?>">
        <meta property="og:image" content="<?= BASE_URL . 'assets/uploads/' . $og_photo ?>">
    <?php endif; ?>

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

        label {
            color: <?= '#' . $color_front_end ?> !important;
            font-weight: bold;
        }

        .card, .single-cv {
            border-radius: 7px;
        }

        .form-control:focus,
        .custom-file-input:focus ~ .custom-file-label {
            border-color: <?= '#' . $color_front_end ?>;
            box-shadow: none;
        }

        .logo {
            padding: 5px 0;
        }

        .slicknav_brand {
            width: 172px;
            height: auto;
            padding: 1px 12px;
        }

        .slicknav_menu {
            background: #fff !important;
            font-size: 16px;
        }

        .slicknav_menu span.slicknav_menutxt {
            display: none !important;
        }

        .slicknav_nav .slicknav_txtnode {
            margin-left: 15px;
            border: 1px solid #ccc;
        }

        .slicknav_menu a {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
            padding: 2px 10px;
        }

        .slicknav_btn {
            background-color: transparent;
            margin: 0;
        }

        .slicknav_menu .slicknav_menutxt {
            display: block;
            line-height: 1.188em;
            float: left;
            color: <?= '#' . $color_front_end ?>;
            font-weight: 700;
            text-shadow: 0 1px 3px rgba(187, 187, 187, 0.37);
        }

        .slicknav_menu .slicknav_icon-bar {
            background-color: <?= '#' . $color_front_end ?>;
        }

        .modal-content {
            background-color: rgba(255, 255, 255, 0.96);
            border-radius: .5rem;
        }

        .modal .btn-primary {
            -webkit-transition: all 0.4s ease;
            transition: all 0.4s ease;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>
        }

        ul.main-menu li ul li {
            display: none;
            padding: 0;
            background: #fff !important;
            visibility: hidden;
        }

        ul.main-menu li:hover ul li a {
            background: #fff !important;
            color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li ul li:hover a {
            background: #fff !important;
            color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li ul li:hover a:hover {
            background: <?= '#' . $color_front_end ?> !important;
            color: #fff !important;
        }

        .top-header,
        ul.main-menu li:hover a,
        .searchbox input[type='submit'],
        .headline h2:after,
        .service-item .more a,
        .job1 .item:hover,
        .testimonial-gallery .owl-dots .owl-dot.active,
        .latest-pra a,
        .newsletter-area .overlay,
        .footer-social-link ul li a,
        .scroll:before,
        .faq-accordion dt.open,
        .contact-form .btn-primary,
        .search-result .item .left .apply a {
            background: <?= '#' . $color_front_end ?> !important;
        }

        .top-header .btn {
            font-weight: 700;
        }

        ul.main-menu li a,
        .job1 .item .icon i,
        .footer-item ul li a:hover,
        .copyright .right ul li a:hover,
        .faq-accordion dt a,
        .faq-area .faq-accordion dt a:after,
        .single-blog-text ul li,
        .single-blog-text ul li a,
        .categories ul li:before,
        .contact-text i,
        .contact-text h3,
        .search-result .item h2,
        .search-result .item .right .part a,
        div.headline {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .job1 .item:hover,
        .testimonial-photo,
        .footer-social-link ul li a,
        .form-group input:focus,
        .form-group textarea:focus,
        .contact-form .btn-primary {
            border-color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li:hover a,
        .job1 .item:hover .icon i,
        .faq-accordion dt.open a,
        .faq-area .faq-accordion dt.open a:after {
            color: #fff !important;
        }

        .searchbox input[type='submit']:hover,
        .latest-pra a:hover,
        .contact-form .btn-primary:hover,
        .search-result .item .left .apply a:hover {
            background: #000 !important;
        }

        .contact-form .btn-primary:hover {
            border-color: #000 !important;
        }

        .footer-social-link ul li a:hover {
            background-color: transparent !important;
        }

        #nav li a ul.main-submenu {
            display: none;
        }

        #nav li a:hover ul.main-submenu {
            display: block;
        }

        ul.main-menu li ul {
            position: absolute;
            width: auto;
            top: 54px;
            left: auto;
            z-index: 999;
            white-space: nowrap;
            border: 1px solid #dddddd;
        }

        .logo img {
            height: 80px !important;
        }

        .btn_home {
            font-size: 1rem;
            padding: 0 1px;
            border-radius: 50%;
            width: 26px;
            text-align: center;
        }

        .btn_home i {
            margin-right: 0 !important;
        }

        .btn_home i:hover {
            color: <?= '#' . $color_front_end ?> !important;
        }

        @media only screen and (min-width: 768px) {
            .top-header a {
                font-size: 14px;
            }
        }

        @media only screen and (max-width: 767px) {
            .btn_home {
                width: 22px;
                height: 22px;
            }

            .slider-area .container .btn-group .service-item .desc p {
                font-size: 11px;
            }

            .slicknav_brand {
                width: 122px;
                height: auto;
                padding: 1px 12px;
            }

            .logo img {
                height: 48px !important;
            }

            .top-header a.nav-link {
                font-size: 12px !important;
                font-weight: normal !important;
            }
        }

        #menu_user .dropdown-menu,
        #menu_user_mobile .dropdown-menu {
            min-width: 120px !important;
            display: none;
        }

        #menu_user:hover .dropdown-menu,
        #menu_user_mobile:hover .dropdown-menu {
            display: block;
        }

        #menu_user .dropdown-menu a,
        #menu_user_mobile .dropdown-menu a {
            font-weight: bold !important;
            padding: 0 10px !important;
            color: #000 !important;
        }

        #menu_user .dropdown-menu a:hover,
        #menu_user_mobile .dropdown-menu a:hover {
            background-color: <?= '#' . $color_front_end ?> !important;
            color: #fff !important;
        }

        #modal_register .card {
            border-radius: 8px;
        }

        ul.main-menu li {
            position: relative;
            display: inline-block;
            padding: 2px 0 !important;
        }

        #form_register .form-select.register_family_or_service {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-radius: 6px;
        }

        #form_register .form-select.register_family_or_service:disabled {
            color: #b5bcbf;
        }

        #form_register .form-check-input {
            border: var(--bs-border-width) solid #0d6efd;
        }

        .btn_whatsapp {
            background-image: url(images/SolicitarContato.png);
            background-color: transparent;
            background-size: contain;
            background-repeat: no-repeat;
            width: 117px;
            height: 41px;
            box-shadow: none;
            border-radius: 0 !important;
        }
    </style>

    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-MQX3QC8P');</script>
    <!-- End Google Tag Manager -->

</head>

<body>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);
if (empty($user)) {
    $statement = $pdo->prepare('DESCRIBE tbl_user');
    $statement->execute();
    $user = $statement->fetchAll(PDO::FETCH_COLUMN);
    $user = array_combine($user, array_pad([], count($user), null));
}

// Getting Facebook comment code from the database
$statement = $pdo->prepare("SELECT * FROM tbl_comment WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    echo $row['code_body'];
}


$statement = $pdo->prepare("SELECT name FROM tbl_service ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionalServices = array_column($result, 'name');

$statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE product = 1 ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$productFamilies = array_column($result, 'name');

$statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE service = 1 ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$serviceFamilies = array_column($result, 'name');

?>

<audio id="background_audio_cadastro">
    <source src="<?= BASE_URL . 'media/Cadastro.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<!--Top-Header Start-->
<div class="top-header">
    <div class="container">


        <nav class="navbar navbar-expand-lg p-0">
            <div class="container-fluid">
                <div class="d-inline-flex align-items-center">
                    <div class="btn btn-link logo" style="box-shadow: none;">
                        <a href="<?= BASE_URL ?>">
                            <img src="<?= BASE_URL . 'assets/uploads/' . $logo ?>" alt="">
                        </a>
                    </div>
                    <span class="text-light">|</span>
                    <?php if (isset($_SESSION['user'])): ?>

                    <?php endif; ?>
                    <a class="btn btn-outline-light d-none btn-sm ms-1 rounded-circle text-center btn_home"
                       href="<?= BASE_URL ?>"><i class="fa fa-home text-light"></i></a>
                    <a class="btn btn-outline-light d-none btn-sm ms-1 rounded-circle text-center btn_home"
                       href="<?= BASE_URL ?>contact"><i class="fa fa-envelope text-light"></i></a>
                    <a class="nav-link text-white ms-3 d-none" role="button" data-bs-toggle="modal"
                       data-bs-target="#modal_about" data-redirect="privacy-policy?tab=1"><u>Sobre nós</u></a>
                    <a class="btn btn_whatsapp ms-3"
                       title="Se deseja que o fornecedor te contate, acione este botão."
                       data-bs-toggle="tooltip" data-placement="bottom"
                       href="https://wa.me/5545991088423?text=Ol%C3%A1,%20eu%20gostaria%20de%20saber%20mais%20sobre%20os%20servi%C3%A7os%20do%20Trata%20Feridas">
                    </a>
                </div>

                <?php if (!in_array($_SERVER['SCRIPT_NAME'], ['/index.php', '/contact.php'], true)): ?>
                    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup"
                            aria-expanded="false"
                            aria-label="Toggle navigation">
                        <?php if (isset($_SESSION['user'])): ?>
                            <span class="text-white me-2"
                                  style="font-size: 16px;">Olá, <?= mb_strimwidth($_SESSION['user']['name'], 0, 12, '...') ?></span>
                        <?php endif; ?>
                        <span class="fa fa-bars text-white"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarNavAltMarkup">
                        <div class="navbar-nav d-lg-none">
                            <hr class="d-lg-none my-1 opacity-50 text-white">
                            <a role="button" class="nav-link text-white" onclick="exibirModalBoasVindas();">Como
                                funciona</a>
                            <a role="button" class="nav-link text-white" onclick="exibirModalAfiliados();">Quero ser um
                                afiliado</a>
                            <a role="button" class="nav-link text-white" onclick="exibirModalDivulgacao();">Divulgue
                                gratuitamente</a>
                        </div>
                        <div class="navbar-nav">
                            <?php if (isset($_SESSION['user'])): ?>
                                <!--<a class="nav-link text-white" href="<?php /*/*= BASE_URL . 'privacy-policy?tab=1' */ ?>"><u>Central de
                                    plantões</u></a>-->
                                <!--<a class="nav-link text-white" href="<?php /*= BASE_URL . 'central-vagas?tab=1' */ ?>"><u>Portal de
                                    vagas</u></a>-->
                                <!--<a class="nav-link text-white" href="<?php /*= BASE_URL . 'cursos' */ ?>"><u>Central de
                                    cursos</u></a>-->
                                <!--                            <a class="nav-link text-white" href="--><?php //= BASE_URL ?><!--"><u>Clube de descontos</u></a>-->
                            <?php else: ?>
                                <!--<a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_unauthorized" data-redirect="privacy-policy?tab=1">Central de
                                    plantões</a>-->
                                <!--<a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_unauthorized" data-redirect="central-vagas?tab=1">Portal de
                                    vagas</a>-->
                                <!--<a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_unauthorized" data-redirect="cursos">Central de cursos</a>-->
                                <!--<a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_unauthorized" data-redirect="index">Clube de descontos</a>-->
                            <?php endif; ?>
                        </div>
                        <div class="navbar-nav">
                            <?php if (isset($_SESSION['user'])): ?>
                                <div class="d-none d-lg-block">
                                    <div class="nav-item dropdown d-none d-lg-block">
                                        <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                                           data-bs-toggle="dropdown" aria-expanded="false">
                                            Olá, <?= mb_strimwidth($_SESSION['user']['name'], 0, 12, '...') ?>
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <?php if ($_SESSION['user']['role'] == 'Admin'): ?>
                                                    <a class="dropdown-item" href="<?= ADMIN_URL ?>" target="_blank">Área
                                                        do
                                                        administrador</a>
                                                <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                                                    <a class="dropdown-item" href="<?= BASE_URL ?>about">Área do
                                                        profissional</a>
                                                <?php elseif (in_array($_SESSION['user']['role'], ['Product Company', 'Service Company'])): ?>
                                                    <a class="dropdown-item" href="<?= BASE_URL ?>area-da-empresa">Área
                                                        do
                                                        fornecedor</a>
                                                <?php endif; ?>
                                            </li>
                                            <li><a class="dropdown-item" role="button" onclick="set_profile();">Editar
                                                    perfil</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item"
                                                   href="<?= BASE_URL . 'User.php/logout' ?>">Sair</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="d-lg-none">
                                    <hr class="my-1 opacity-50 text-white">
                                    <?php if ($_SESSION['user']['role'] == 'Admin'): ?>
                                        <a class="nav-link text-white" href="<?= ADMIN_URL ?>" target="_blank"><u>Área
                                                do
                                                administrador</u></a>
                                    <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                                        <a class="nav-link text-white" href="<?= BASE_URL ?>about"><u>Área do
                                                profissional</u></a>
                                    <?php elseif (in_array($_SESSION['user']['role'], ['Product Company', 'Service Company'])): ?>
                                        <a class="nav-link text-white" href="<?= BASE_URL ?>area-da-empresa"><u>Área do
                                                fornecedor</u></a>
                                    <?php endif; ?>
                                    <a class="nav-link text-white" role="button" onclick="set_profile();">Editar
                                        perfil</a>
                                    <a class="nav-link text-white"
                                       href="<?= BASE_URL . 'User.php/logout' ?>"><u>Sair</u></a>
                                </div>
                            <?php else: ?>
                                <hr class="d-lg-none my-1 opacity-50 text-white">
                                <a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_login">Entrar</a>
                                <span class="d-none d-lg-block text-white py-2">|</span>
                                <a class="nav-link text-white" role="button" data-bs-toggle="modal"
                                   data-bs-target="#modal_register">Cadastre-se</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </nav>

    </div>
</div>

<div class="container d-none">
    <div id="slicknav"></div>
</div>

<!--Menu Start-->
<div class="menu-area d-none">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-auto d-none d-lg-block">
                <div class="localization">
                    <?php
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://ipinfo.io/' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') . '/json');
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
                    $ipInfo = json_decode(curl_exec($ch));
                    curl_close($ch);

                    $resultado = $ipInfo->city ?? '';

                    if (isset($ipInfo->region)) {
                        $resultado .= ' - ' . $ipInfo->region;
                    }
                    if (isset($ipInfo->country)) {
                        $resultado .= ', ' . Locale::getDisplayRegion('-' . $ipInfo->country, 'pt-br');
                    }

                    ?>
                </div>
            </div>
            <div class="col col-lg">
                <div class="menu">
                    <ul id="nav" class="main-menu">
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_page");
                        $statement->execute();
                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($result as $row) {
                            if ($row['page_id'] == 1 and $row['status'] == 'Active') {
                                $page_name_about = $row['page_name'];
                            }
                            if ($row['page_id'] == 2 and $row['status'] == 'Active') {
                                $page_name_contact = $row['page_name'];
                            }
                            if ($row['page_id'] == 3 and $row['status'] == 'Active') {
                                $page_name_faq = $row['page_name'];
                            }
                            if ($row['page_id'] == 4 and $row['status'] == 'Active') {
                                $page_name_blog = $row['page_name'];
                            }
                            if ($row['page_id'] == 5 and $row['status'] == 'Active') {
                                $page_name_testimonial = $row['page_name'];
                            }
                            if ($row['page_id'] == 6 and $row['status'] == 'Active') {
                                $page_name_privacy = $row['page_name'];
                            }
                            if ($row['page_id'] == 7 and $row['status'] == 'Active') {
                                $page_name_terms = $row['page_name'];
                            }
                            if ($row['page_id'] == 8 and $row['status'] == 'Active') {
                                $page_name_disclaimer = $row['page_name'];
                            }
                            if ($row['page_id'] == 9 and $row['status'] == 'Active') {
                                $page_name_plans = $row['page_name'];
                            }
                        }
                        ?>

                        <li><a href="<?= BASE_URL ?>">Home</a></li>

                        <?php if (isset($page_name_disclaimer)): ?>
                            <li>
                                <a style="cursor: pointer;"><?= $page_name_disclaimer ?></a>
                                <ul class="main-submenu">
                                    <?php foreach ($submenuDisclaimer as $k => $submenu):
                                        $request = $submenu['menu_private_access'] ? '' : '?kw=&lc=&ct=&cp=';
                                        $suffix = !str_contains($submenu['menu_url'], '?tab=') ? '.php' : '';
                                        ?>
                                        <li>
                                            <?php if ($user['role'] == 'Company'): ?>
                                                <a href="<?= BASE_URL . $submenu['menu_url'] . $suffix . $request ?>"><?= $submenu['menu_name'] ?></a>
                                            <?php elseif ($user['role'] == 'Professional'): ?>
                                                <a href="javascript:void(0)"
                                                   style="cursor: not-allowed;"><?= $submenu['menu_name'] ?></a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" data-bs-toggle="modal"
                                                   data-bs-target="#modal_unauthorized"><?= $submenu['menu_name'] ?></a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_privacy)): ?>
                            <li>
                                <a style="cursor: pointer;"><?= $page_name_privacy ?></a>
                                <ul class="main-submenu">
                                    <?php foreach ($submenuPrivacy as $k => $submenu):
                                        $request = $submenu['menu_private_access'] ? '' : '?kw=&lc=&ct=&cp=';
                                        $suffix = !str_contains($submenu['menu_url'], '?tab=') ? '.php' : '';
                                        ?>
                                        <li>
                                            <?php if ($user['role'] == 'Company'): ?>
                                                <a href="<?= BASE_URL . $submenu['menu_url'] . $suffix . $request ?>"><?= $submenu['menu_name'] ?></a>
                                            <?php elseif ($user['role'] == 'Professional'): ?>
                                                <a href="javascript:void(0)"
                                                   style="cursor: not-allowed;"><?= $submenu['menu_name'] ?></a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" data-bs-toggle="modal"
                                                   data-bs-target="#modal_unauthorized"><?= $submenu['menu_name'] ?></a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_plans)): ?>
                            <li><a href="<?= BASE_URL ?>plans.php"><?= $page_name_plans ?></a></li>
                        <?php endif; ?>

                        <?php if (isset($page_name_faq)): ?>
                            <li>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <a href="<?= BASE_URL ?>contratar-cuidador.php"><?= $page_name_faq ?></a>
                                <?php else: ?>
                                    <a role="link" style="cursor: pointer;" data-bs-toggle="modal"
                                       data-bs-target="#modal_unauthorized"
                                       data-redirect="contratar-cuidador"><?= $page_name_faq ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_testimonial)): ?>
                            <li>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <a href="<?= BASE_URL ?>quero-ser-cuidador.php"><?= $page_name_testimonial ?></a>
                                <?php else: ?>
                                    <a role="link" style="cursor: pointer;" data-bs-toggle="modal"
                                       data-bs-target="#modal_unauthorized"
                                       data-redirect="quero-ser-cuidador"><?= $page_name_testimonial ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_blog)): ?>
                            <li><a href="<?= BASE_URL ?>news.php"><?= $page_name_blog ?></a></li>
                        <?php endif; ?>

                        <?php if (isset($page_name_terms)): ?>
                            <li>
                                <a href="<?= BASE_URL ?>terms-and-conditions.php"><?= $page_name_terms ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_contact)): ?>
                            <li>
                                <a href="<?= BASE_URL; ?>contact.php"><?= $page_name_contact ?></a>
                            </li>
                        <?php endif; ?>

                        <div class="d-block d-md-none" style="background-color: #eee;">
                            <li role="separator" class="divider"></li>
                            <?php if (isset($_SESSION['user'])): ?>
                                <li><a href="javascript:void(0)" onclick="set_profile();">Editar perfil</a></li>
                                <li><a href="<?= BASE_URL . 'User.php/logout' ?>">Sair</a></li>
                            <?php else: ?>
                                <li><a href="#" data-bs-toggle="modal" data-bs-target="#modal_login">Entrar</a>
                                </li>&emsp;
                                <li><a href="#" data-bs-toggle="modal" data-bs-target="#modal_register">Cadastro</a>
                                </li>
                            <?php endif; ?>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_login" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title login" style="color: <?= '#' . $color_front_end ?>">Entrar no portal</h4>
                <h4 class="modal-title forget_password">Recuperar senha</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form_login" action="#" method="post" class="login">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="redirect"/>
                    <div class="form-group">
                        <label for="form_login_email"></label>
                        <input type="email" name="email" id="form_login_email" class="form-control"
                               placeholder="E-mail">
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class="form-group">
                        <label for="form_login_password"></label>
                        <input type="password" name="password" id="form_login_password" class="form-control"
                               placeholder="Senha">
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me">
                        <label class="form-check-label" for="remember_me">Manter-me conectado</label>
                    </div>
                </form>

                <form id="form_forget_password" action="#" method="post" class="forget_password">
                    <?php $csrf->echoInputField(); ?>
                    <p>Receba em sua caixa de e-mail um link exclusivo para a página de reconfiguração da sua senha.</p>
                    <div class="form-group">
                        <label for="form_forget_password_email"></label>
                        <input type="email" class="form-control" name="email" id="form_forget_password_email"
                               placeholder="E-mail de recuperação de senha">
                        <span class="help-block text-danger"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <div>
                    <div class="login">
                        <a href="javascript:void(0)" onclick="go_to_forget_password()"><u>Esqueceu sua
                                senha?</u></a>
                    </div>
                    <div class="forget_password">
                        <a href="javascript:void(0)" onclick="go_to_login()"><i
                                    class="fa fa-arrow-left"></i> <u>Voltar ao portal</u></a>
                    </div>
                </div>
                <div>
                    <div class="login">
                        <button type="button" class="btn btn-primary" onclick="login();">Entrar</button>
                    </div>
                    <div class="forget_password">
                        <button type="button" class="btn btn-primary" onclick="forget_password();">Enviar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_register" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center"
                 style="border-bottom: 0; background: #fff; color: <?= '#' . $color_front_end ?>">
                <h4 class="modal-title d-none d-sm-block mb-3" style="font-family: inherit; font-weight: bold;">
                    Cadastre-se gratuitamente preenchendo os campos abaixo</h4>
                <div class="modal-title d-block d-sm-none">
                    <h4 style="font-family: inherit; font-weight: bold;">TrataFeridas</h4>
                </div>
                <div class="ml-3 d-block d-md-none" style="margin-left: 5px;">
                    <button type="button" class="btn btn-primary rounded-circle ml-3 btnAudioCadastro"
                            onclick="executarAudioCadastro();" style="width: 38px;">
                        <i class="fa fa-volume-up text-white"></i>
                    </button>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 0 1rem;">
                <form id="form_register" action="#" method="post">
                    <?php $csrf->echoInputField(); ?>

                    <div class="row">
                        <div class="col-12 col-sm-auto">
                            <label style="font-weight:bold; color: <?= '#' . $color_front_end ?>">Selecione o seu
                                perfil:</label>
                        </div>
                        <div class="col-12 col-sm">
                            <div class="form-check pb-2">
                                <input class="form-check-input" type="radio" name="user_type" id="role_contractor"
                                       value="Contractor">
                                <label class="form-check-label" for="role_contractor">1 -
                                    Contratante/comprador/cliente</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type" id="role_professional"
                                       value="Professional" checked>
                                <label class="form-check-label" for="role_professional">2 - Profissional prestador de
                                    serviços</label>
                            </div>
                            <select id="professional_service" name="professional_service"
                                    class="form-select form-select-sm register_family_or_service w-auto ms-4" disabled>
                                <option value="">Selecionar tipo</option>
                                <?php foreach ($professionalServices as $professionalService): ?>
                                    <option value="<?= $professionalService ?>"><?= $professionalService ?></option>
                                <?php endforeach; ?>
                            </select>
                            <!--<div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type" id="role_affiliate"
                                       value="Affiliate">
                                <label class="form-check-label" for="role_affiliate">3 - Afiliado</label>
                            </div>-->
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type"
                                       id="role_product_company"
                                       value="Product Company">
                                <label class="form-check-label" for="role_product_company">3 - Fornecedor de
                                    produtos</label>
                            </div>
                            <select id="product_family" name="product_family"
                                    class="form-select form-select-sm register_family_or_service w-auto ms-4" disabled>
                                <option value="">Selecionar tipo</option>
                                <?php foreach ($productFamilies as $productFamily): ?>
                                    <option value="<?= $productFamily ?>"><?= $productFamily ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type"
                                       id="role_service_company"
                                       value="Service Company">
                                <label class="form-check-label" for="role_service_company">4 - Fornecedor de
                                    serviços</label>
                            </div>

                            <select id="service_family" name="service_family"
                                    class="form-select form-select-sm register_family_or_service w-auto ms-4" disabled>
                                <option value="">Selecionar tipo</option>
                                <?php foreach ($serviceFamilies as $serviceFamily): ?>
                                    <option value="<?= $serviceFamily ?>"><?= $serviceFamily ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-3 mt-2 mt-sm-0">
                            <!--<div class="row">
                                <div class="col">
                                    <button id="btn_register_0" type="button" class="btn btn-success float-end"
                                            onclick="register();" disabled>
                                        Finalizar cadastro
                                    </button>
                                </div>
                            </div>-->
                            <div class="row mt-4">
                                <div class="col">
                                    <label for="form_register_referral_affiliate_code" class="text-danger">Código do seu
                                        indicador</label>
                                    <input type="text" class="form-control rounded-2" name="referral_affiliate_code"
                                           id="form_register_referral_affiliate_code" style="width: 150px;">
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-auto d-none d-md-block">
                            <button type="button" class="btn btn-primary rounded-circle ml-3 btnAudioCadastro"
                                    onclick="executarAudioCadastro();" style="width: 38px;">
                                <i class="fa fa-volume-up text-white"></i>
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_name">Nome *</label>
                            <input type="text" class="form-control" name="name" id="form_register_name"
                                   placeholder="Nome">
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-auto">
                            <label for="form_register_state_id">Estado</label>
                            <select class="form-select" name="state_id" id="form_register_state_id"
                                    onchange="search_cities_register();">
                                <option value=""<?= strlen($user['state_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                    Estado
                                </option>
                                <?php foreach ($statesCode as $stateId => $stateCode): ?>
                                    <option value="<?= $stateId ?>"<?= ($user['state_id'] === $stateId ? ' selected' : '') ?>><?= $stateCode ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-12 col-md">
                            <label for="form_register_city_id">Cidade</label>
                            <select class="form-select" name="city_id" id="form_register_city_id">
                                <option value=""<?= strlen($user['city_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                    Cidade
                                </option>
                                <?php foreach ($cities as $cityId => $cityName): ?>
                                    <option value="<?= $cityId ?>"<?= ($user['city_id'] === $cityId ? ' selected' : '') ?>><?= $cityName ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_phone">Telefone (WhatsApp)</label>
                            <input type="text" class="form-control phone" name="phone" id="form_register_phone"
                                   placeholder="Telefone">
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-12 col-md">
                            <label for="form_register_email">E-mail *</label>
                            <input type="email" class="form-control" name="email" id="form_register_email"
                                   placeholder="E-mail">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_password">Senha *</label>
                            <input type="password" class="form-control" name="password" id="form_register_password"
                                   placeholder="Senha"
                                   autocomplete="new-password">
                            <span class="help-block text-danger"></span>
                        </div>

                        <div class="col-12 col-md">
                            <label for="form_register_confirm_password">Confirmar senha *</label>
                            <input type="password" class="form-control" name="confirm_password"
                                   id="form_register_confirm_password"
                                   placeholder="Senha"
                                   autocomplete="new-password">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="checkbox">
                        <br>
                        <label for="form_register_terms_and_conditions">
                            <input type="checkbox" name="terms_and_conditions" id="form_register_terms_and_conditions">
                            Concordo com a &nbsp;<a
                                    href="<?= BASE_URL . 'politicas-de-privacidade.php' ?>" target="_blank"><u>política
                                    de privacidade</u></a> e &nbsp;<a
                                    href="<?= BASE_URL . 'terms-and-conditions.php' ?>" target="_blank"><u>termos de
                                    uso</u></a> da plataforma TrataFeridas *
                            <span class="help-block text-danger"></span>
                        </label>
                        <p>Ao concordar com nossa política de privacidade e termos de uso, eu dou meu consentimento para
                            que a plataforma utilize meus dados pessoais nos termos da Lei Geral de Proteção de Dados
                            (LGPD).</p>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_register" type="button" class="btn btn-success" onclick="register();" disabled>
                    Finalizar cadastro
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_about" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Sobre nós</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-0">
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et dolore magna aliqua.</p>
            </div>
            <div class="modal-footer pt-1">
                <div class="row justify-content-center">
                    <div class="col-auto mt-2">
                        <button type="button" class="btn btn-sm btn-default btn-block" data-bs-dismiss="modal">Fechar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_unauthorized" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Aviso</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-0">
                <p>Para usar os serviços gratuitos do portal, é necessário cadastrar-se ou fazer login.</p>
            </div>
            <div class="modal-footer pt-1">
                <div class="row justify-content-center">
                    <div class="col-auto mt-2">
                        <button id="aa" type="button" class="btn btn-sm btn-primary btn-block" data-bs-dismiss="modal"
                                data-bs-toggle="modal"
                                data-bs-target="#modal_login" data-redirect="">Sou cadastrado - Entrar
                        </button>
                        <br>
                    </div>
                    <div class="col-auto mt-2">
                        <button type="button" class="btn btn-sm btn-primary btn-block" data-bs-dismiss="modal"
                                data-bs-toggle="modal"
                                data-bs-target="#modal_register">Quero me cadastrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="modal_welcome_new_user" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><span id="welcome_username" class="text-primary">Caro usuário</span></h4>
            </div>
            <div class="modal-body text-center" id="welcome_message">
                <p style="font-size: 18px;">Seja <span id="welcome_status">bem-vindo</span> ao Portal "TrataFeridas". A
                    partir desse momento, seus serviços e/ou produtos serão divulgados nas principais redes sociais por
                    meio de nosso Portal.</p>
                <p style="font-size: 18px;">Nosso objetivo é aproximar você a potenciais contratantes de seus serviços
                    ou compradores de seus produtos.</p>
                <p style="font-size: 18px;">Sua opinião é muito importante para nós. Fale conosco sempre que
                    desejar.</p>
                <br>
                <p style="font-size: 18px;">Para entrar na plataforma, faça o login.</p>
            </div>
            <div class="modal-body text-center" id="welcome_message_2" style="display: none;">
                <p style="font-size: 18px;">Seja <span id="welcome_status">bem-vindo</span> ao Ecossistema
                    "TrataFeridas".
                    Como afiliado você participará do resultado financeiro de todos os membros que você indicar e que
                    vierem a efetivamente se inscrever no ecossistema, isso por todo o tempo que permanecerem ativos na
                    plataforma.
                </p>
                <p style="font-size: 18px;">Quanto maior for o número de indicados se tornarem ativos, maior será sua
                    participação nos resultados financeiros gerados por estes participantes.
                </p>
                <p style="font-size: 18px;">Faça login na plataforma e conheça a sua área de acompanhamento e controle
                    dos seus indicados!</p>
                <br>
                <p style="font-size: 18px;">Não se esqueça, a sua opinião é muito importante para nós. Fale conosco
                    sempre que desejar.</p>
                <p style="font-size: 18px;">Para entrar na plataforma do ecossistema, faça login com o seu usuário e
                    senha!</p>
            </div>
            <div class="modal-footer">
                <button id="welcome_role" type="button" class="btn btn-primary" data-role="" onclick="welcome(this);">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_profile" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Cadastro do usuário</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs">
                        <?php if ($user['role'] == 'Contractor'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#user_info" role="tab"
                                   aria-controls="user_info" aria-selected="false"><h6>Meus dados</h6></a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $user['role'] != 'Contractor' ? 'active' : '' ?>"
                               data-bs-toggle="tab" href="#user_account" role="tab"
                               aria-controls="user_account" aria-selected="false"><h6>Dados de acesso</h6></a>
                        </li>
                        <?php if (in_array($user['role'], ['Company', 'Professional'])): ?>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#user_profile" role="tab"
                                   aria-controls="user_profile" aria-selected="true"><h6>Foto/vídeo</h6></a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item text-end text-nowrap d-none d-md-block">
                            <button id="btn_delete_user_account" type="button" class="btn btn-danger"
                                    style="margin-left: 200%;" onclick="delete_user_account();">Excluir conta
                            </button>
                        </li>
                        <li class="nav-item text-end text-nowrap d-block d-md-none">
                            <button id="btn_delete_user_account" type="button" class="btn btn-danger"
                                    style="margin-left: 15%;" onclick="delete_user_account();">Excluir conta
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade <?= $user['role'] == 'Contractor' ? 'show active' : '' ?>"
                             id="user_info" role="tabpanel" aria-labelledby="user_info_tab">
                            <form id="form_user_info" method="post">
                                <div class="form-group">
                                    <label for="form_user_info_name">Nome *</label>
                                    <input type="text" class="form-control" name="name" id="form_user_info_name"
                                           placeholder="Nome" value="<?= $user['name'] ?>">
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_zip_code">CEP (somente números) *</label>
                                        <input type="text" class="form-control zip_code" name="zip_code"
                                               id="form_user_info_zip_code" placeholder="CEP"
                                               value="<?= $user['zip_code'] ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_phone">Telefone (DDD + número)</label>
                                        <input type="text" class="form-control" name="phone" id="form_user_info_phone"
                                               placeholder="Telefone (DDD + número)"
                                               value="<?= $user['phone'] ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-auto">
                                        <label for="form_user_info_state_id">Estado</label>
                                        <select class="form-select" name="state_id" id="form_user_info_state_id"
                                                onchange="search_cities_profile();">
                                            <option value=""<?= strlen($user['state_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                                Estado
                                            </option>
                                            <?php foreach ($statesCode as $stateId => $stateCode): ?>
                                                <option value="<?= $stateId ?>"<?= ($user['state_id'] === $stateId ? ' selected' : '') ?>><?= $stateCode ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col">
                                        <label for="form_user_info_city_id">Cidade</label>
                                        <select class="form-select" name="city_id" id="form_user_info_city_id">
                                            <option value=""<?= strlen($user['city_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                                Cidade
                                            </option>
                                            <?php foreach ($cities as $cityId => $cityName): ?>
                                                <option value="<?= $cityId ?>"<?= ($user['city_id'] === $cityId ? ' selected' : '') ?>><?= $cityName ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_source">Como ficou sabendo</label>
                                        <select class="form-select" name="source" id="form_user_info_source">
                                            <option value="Facebook">Facebook</option>
                                            <option value="Instagram">Instagram</option>
                                            <option value="Twitter">Twitter</option>
                                            <option value="Google">Google</option>
                                            <option value="YouTube">YouTube</option>
                                            <option value="Portal de notícias">Portal de notícias</option>
                                            <option value="Amigos">Amigos</option>
                                            <option value="Família">Família</option>
                                            <option value="TV">TV</option>
                                            <option value="Rádio">Rádio</option>
                                            <option value="Jornal">Jornal</option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <button id="btn_save_user_info" type="button" class="btn btn-primary"
                                    onclick="save_user_info();">Salvar
                            </button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                        </div>
                        <div class="tab-pane fade <?= $user['role'] != 'Contractor' ? 'show active' : '' ?>"
                             id="user_account" role="tabpanel" aria-labelledby="user_account_tab">
                            <form id="form_user_account" method="post">
                                <div class="form-group">
                                    <label for="form_user_account_email">E-mail *</label>
                                    <input type="email" class="form-control" name="email" id="form_user_account_email"
                                           placeholder="E-mail"
                                           value="<?= $user['email'] ?? null ?>">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="form_user_account_password">Senha *</label>
                                    <input type="password" class="form-control password_profile" name="password"
                                           id="form_user_account_password"
                                           placeholder="Senha" autocomplete="new-password" disabled>
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="form_user_account_confirm_password">Confirmar senha *</label>
                                    <input type="password" class="form-control password_profile"
                                           name="confirm_password" id="form_user_account_confirm_password"
                                           placeholder="Senha" autocomplete="new-password" disabled>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" id="edit_password_profile" name="edit_password">
                                                Editar senha <span class="help-block text-danger"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <button id="btn_save_user_account" type="button" class="btn btn-primary"
                                                onclick="save_user_account();">Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="user_profile" role="tabpanel"
                             aria-labelledby="user_profile_tab">
                            <form id="form_user_profile" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Foto Existente</label>
                                    <div class="col-sm-8">
                                        <?php if ($user['photo']): ?>
                                            <img src="assets/uploads/<?= $user['photo'] ?>" class="existing-photo"
                                                 style="height: 80px;" alt="">
                                        <?php else: ?>
                                            <img src="assets/uploads/no-photo1.jpg" class="existing-photo"
                                                 style="height: 80px;" alt="">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Alterar foto</label>
                                    <div class="col-sm-8">
                                        <input type="file" name="photo" accept="image/*">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Vídeo Existente</label>
                                    <div class="col-sm-8">
                                        <?php if ($user['video']): ?>
                                            <video width="240" height="180" controls>
                                                <source src="assets/uploads/<?= $user['video'] ?>">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php else: ?>
                                            <img src="assets/uploads/no-photo1.jpg"
                                                 class="existing-photo" style="height: 80px;" alt="">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Alterar vídeo</label>
                                    <div class="col-sm-8">
                                        <input type="file" name="video" accept="video/*">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <button id="btn_save_user_profile" type="button" class="btn btn-primary" value=""
                                    onclick="save_user_profile();">Salvar
                            </button>
                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const logo = '<a href="<?= BASE_URL ?>"><img src="<?= BASE_URL . 'assets/uploads/' . $logo ?>" alt=""></a>';
</script>
