<?php

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include('inc/config.php');
//include('inc/functions.php');
//include('inc/CSRF_Protect.php');

/**
 * @var PDO $pdo
 */

$container = new Container();
$pdo = $container->get('pdo');

$csrf = $container->get('csrf');
//$csrf = new CSRF_Protect();
$error_message = $success_message = $error_message1 = $success_message1 = '';

// Check if the user is logged in or not
if (!isset($_SESSION['user']) or (isset($_SESSION['user']['role']) and $_SESSION['user']['role'] != 'Admin')) {
    header('location: login.php');
    exit;
}

// Getting data from the website settings table
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$favicon = $row['favicon'] ?? '';
$receive_email = $row['receive_email'] ?? '';
$color_back_end = $row['color_back_end'] ?? '';

// Current Page Access Level check for all pages
$cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);

$cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Painel de Administração</title>

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link href="<?= BASE_URL . 'assets/uploads/' . $favicon ?>" rel="shortcut icon" type="image/png">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="css/datepicker3.css">
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/datatables.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.css">
    <link rel="stylesheet" href="css/AdminLTE.min.css">
    <link rel="stylesheet" href="css/_all-skins.min.css">
    <link rel="stylesheet" href="css/on-off-switch.css">
    <link rel="stylesheet" href="css/summernote.css">
    <link rel="stylesheet" href="css/tagsinput.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        a {
            text-decoration: none;
        }

        .form-group {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        .sidebar-menu > li > a,
        .sidebar-menu .treeview-menu > li > a {
            padding: 4px 5px 4px 15px;
            display: block;
        }

        .skin-blue .wrapper,
        .skin-blue .main-header .logo,
        .skin-blue .main-header .navbar,
        .skin-blue .main-sidebar,
        .content-header .content-header-right a,
        .content .form-horizontal .btn-success {
            background-color: <?= '#' . $color_back_end; ?> !important;
        }

        .content-header .content-header-right a,
        .content .form-horizontal .btn-success {
            border-color: <?= '#' . $color_back_end; ?> !important;
        }

        .content-header > h1,
        .content-header .content-header-left h1,
        h3 {
            color: <?= '#' . $color_back_end; ?> !important;
        }

        .box.box-info,
        .nav-tabs-custom > .nav-tabs > li.active {
            border-top-color: <?= '#' . $color_back_end; ?> !important;
        }

        .skin-blue .sidebar a {
            color: #fff !important;
        }

        .skin-blue .sidebar-menu > li > .treeview-menu {
            margin: 0 !important;
        }

        .skin-blue .sidebar-menu > li > a {
            border-left: 0 !important;
        }

    </style>

</head>

<body class="login-page hold-transition fixed skin-blue sidebar-mini">

<div class="wrapper">

    <header class="main-header">

        <a href="index.php" class="logo">
            <span class="logo-lg">TrataFeridas</span>
        </a>

        <nav class="navbar navbar-static-top">
            <div class="justify-content-start">
                <a href="#" class="sidebar-toggle" data-bs-toggle="offcanvas" role="button">
                    <span class="sr-only">Alternar navegação</span>
                </a>
                <span style="float: left; line-height: 45px; color: #fff; padding-left: 15px; font-size: 18px;">Painel de Administração</span>
            </div>

            <div class="navbar-custom-menu">
                <ul class="nav justify-content-end align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>" target="_blank">Visitar site</a>
                    </li>
                    <li class="nav-item dropdown user user-menu">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                           aria-expanded="false">
                            <img src="../assets/uploads/<?= $_SESSION['user']['photo'] ?>"
                                 class="user-image rounded-circle rounded-sm" alt="User Image">
                            <span class="hidden-xs">Admin</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile-edit.php">Editar Perfil</a></li>
                            <li><a class="dropdown-item" href="logout.php">Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

        </nav>
    </header>

    <aside class="main-sidebar">
        <section class="sidebar">

            <ul class="sidebar-menu">

                <li class="treeview <?= $cur_page == 'index.php' ? 'active' : '' ?>">
                    <a href="index.php">
                        <i class="fa fa-hand-o-right"></i> <span>Painel</span>
                    </a>
                </li>

                <li class="treeview <?= $cur_page == 'settings.php' ? 'active' : '' ?>">
                    <a href="settings.php">
                        <i class="fa fa-hand-o-right"></i> <span>Configurações</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['page-add.php', 'page.php', 'page-edit.php']) ? 'active' : '' ?>">
                    <a href="page.php">
                        <i class="fa fa-hand-o-right"></i> <span>Páginas</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['job-category.php', 'job-category-add.php', 'job-category-edit.php', 'company.php', 'company-add.php', 'company-edit.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de trabalho</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="job-category.php"><i class="fa fa-circle-o"></i> Categorias de trabalho</a></li>
                        <li><a href="company.php"><i class="fa fa-circle-o"></i> Empresas</a></li>
                    </ul>
                </li>

                <li class="treeview <?= in_array($cur_page, ['category-add.php', 'category.php', 'category-edit.php', 'news-add.php', 'news.php', 'news-edit.php', 'comment.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de Notícias</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="category.php"><i class="fa fa-circle-o"></i> Categorias</a></li>
                        <li><a href="news.php"><i class="fa fa-circle-o"></i> Notícias</a></li>
                        <li><a href="comment.php"><i class="fa fa-circle-o"></i> Comentários</a></li>
                    </ul>
                </li>

                <li class="treeview <?= in_array($cur_page, ['testimonial-add.php', 'testimonial.php', 'testimonial-edit.php']) ? 'active' : '' ?>">
                    <a href="testimonial.php">
                        <i class="fa fa-hand-o-right"></i> <span>Seção de Depoimentos</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['service-add.php', 'service.php', 'service-edit.php', 'default-service.php', 'default-product.php', 'experience.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de Serviços</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="service.php"><i class="fa fa-circle-o"></i> Profissionais padrão</a></li>
                        <li><a href="default-service-family.php"><i class="fa fa-circle-o"></i> Perfis/famílias de
                                Usuários</a>
                        </li>
                        <li><a href="default-service.php"><i class="fa fa-circle-o"></i> Serviços Padrão</a>
                        </li>
                        <li><a href="default-product.php"><i class="fa fa-circle-o"></i> Produtos Padrão</a>
                        </li>
                        <li><a href="experience.php"><i class="fa fa-circle-o"></i> Experiências/vivências</a>
                        </li>
                    </ul>
                </li>

                <li class="treeview <?= in_array($cur_page, ['partner-add.php', 'partner.php', 'partner-edit.php']) ? 'active' : '' ?>">
                    <a href="partner.php">
                        <i class="fa fa-hand-o-right"></i> <span>Parceiros/Anunciantes</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['faq-category-add.php', 'faq-category.php', 'faq-category-edit.php', 'faq-add.php', 'faq.php', 'faq-edit.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de FAQ</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="faq-category.php"><i class="fa fa-circle-o"></i> Categoria de FAQ</a></li>
                        <li><a href="faq.php"><i class="fa fa-circle-o"></i> FAQ</a></li>
                    </ul>
                </li>

                <li class="treeview <?= in_array($cur_page, ['offer-category-add.php', 'offer-category.php', 'offer-category-edit.php']) ? 'active' : '' ?>">
                    <a href="offer-category.php">
                        <i class="fa fa-hand-o-right"></i> <span>Categoria de Ofertas</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['course-knowledge-area-add.php', 'course-knowledge-area.php', 'course-knowledge-area-edit.php', 'course-specialization-add.php', 'course-specialization.php', 'course-specialization-edit.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de Cursos</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="course-knowledge-area.php"><i class="fa fa-circle-o"></i> Áreas de Conhecimento</a>
                        </li>
                        <li><a href="course-specialization.php"><i class="fa fa-circle-o"></i> Especializações</a></li>
                        <li><a href="course-free.php"><i class="fa fa-circle-o"></i> Cursos Gratuitos</a></li>
                    </ul>
                </li>

                <li class="treeview <?= in_array($cur_page, ['advertisement-add.php', 'advertisement.php', 'advertisement-edit.php']) ? 'active' : '' ?>">
                    <a href="advertisement.php">
                        <i class="fa fa-hand-o-right"></i> <span>Anúncios</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['file-add.php', 'file.php', 'file-edit.php']) ? 'active' : '' ?>">
                    <a href="file.php">
                        <i class="fa fa-hand-o-right"></i> <span>Upload de arquivos (mídia)</span>
                    </a>
                </li>

                <li class="treeview <?= $cur_page == 'social-media.php' ? 'active' : '' ?>">
                    <a href="social-media.php">
                        <i class="fa fa-hand-o-right"></i> <span>Mídias Sociais</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['subscriber.php', 'subscriber-csv.php']) ? 'active' : '' ?>">
                    <a href="subscriber.php">
                        <i class="fa fa-hand-o-right"></i> <span>Assinantes</span>
                    </a>
                </li>

                <li class="treeview <?= in_array($cur_page, ['curriculum-vitae.php', 'user.php', 'user-edit.php', 'user-delete.php', 'segment.php', 'segment-add.php', 'segment-edit.php', 'segment-delete.php']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Seção de usuários</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="segment.php"><i class="fa fa-circle-o"></i> Segmentos</a></li>
                        <li><a href="deficiency.php"><i class="fa fa-circle-o"></i> Deficiências</a></li>
                        <li><a href="curriculum-vitae.php"><i class="fa fa-circle-o"></i> C.V.</a></li>
                        <li><a href="plans.php"><i class="fa fa-circle-o"></i> Planos</a></li>
                        <li><a href="system-access.php"><i class="fa fa-circle-o"></i> Acessos ao sistema</a></li>
                        <li><a href="user.php"><i class="fa fa-circle-o"></i> Usuários</a></li>
                    </ul>
                </li>

            </ul>
        </section>
    </aside>

    <div class="content-wrapper">