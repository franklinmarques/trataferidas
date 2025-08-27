<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $result['color_front_end'];

$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=9");
$statement->execute();
$plan = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT * FROM tbl_plans ORDER BY plan_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$plan_id = [];
$plan_category = [];
$plan_description = [];
$plan_value = [];
$plan_has_view_counter = [];

foreach ($result as $row) {
    $plan_id[strval($row['plan_id'])] = $row['plan_id'];
    $plan_category[strval($row['plan_id'])] = $row['plan_category'];
    $plan_description[strval($row['plan_id'])] = $row['plan_description'];
    $plan_value[strval($row['plan_id'])] = number_format($row['plan_value'], 2, ',', '.');
    $plan_has_view_counter[strval($row['plan_id'])] = $row['plan_has_view_counter'];
}

?>

    <style>

        .list-group-item {
            padding: .3rem 1.25rem;
        }

        .container > hr {
            border-top: 1px solid<?= '#' . $color_front_end; ?>;
        }

        .banner-text h1 {
            font-size: 36px;
        }

        #title {
            color: <?= '#' . $color_front_end; ?> !important;
        }

        .categories ul li {
            margin: 5px 20px;
        }

        .categories ul li a {
            font-size: .8rem;
            font-weight: bold;
        }


        .card {
            width: 100%;
            border-width: 0;
            border-radius: .8rem;
            -webkit-box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
            -moz-box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
            box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
        }

        .card-header {
            min-height: 132px;
            /*vertical-align: middle !important;*/
            background-color: <?= '#' . $color_front_end; ?> !important;
            border-color: <?= '#' . $color_front_end; ?> !important;
            -webkit-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
            -moz-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
            box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
        }

        .card-body {
            min-height: 520px;
        }

        .card-body .card-title {
            color: <?= '#' . $color_front_end; ?> !important;
        }

        .card-header:first-child {
            border-top-right-radius: inherit;
            border-top-left-radius: inherit;
        }

        .card-footer:last-child {
            border-bottom-right-radius: inherit;
            border-bottom-left-radius: inherit;
        }

        .card-footer .btn {
            border-radius: 8px;
        }

        .list-group {
            padding-bottom: 10px;
        }

        @media only screen and (max-width: 767px) {
            .nav-tabs .nav-item a.nav-link h5 {
                font-size: 11px;
            }

            .table {
                font-size: 11px;
            }

            .table tbody ul li {
                padding-left: 5px;
                padding-right: 5px;
            }

            .card-body {
                min-height: auto;
            }
        }

    </style>


    <!--Banner Start-->
    <div class="banner-slider d-none d-md-block"
         style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $plan['banner']; ?>); background-size: 100% 100%;">
        <div class="bg" style="opacity: 0.1;"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1></h1>
            </div>
        </div>
    </div>
    <!--Banner End-->


    <div class="about-area">
        <div class="container">
            <!--<div class="headline">
                <div class="row">
                    <div class="col text-center ">
                        <h6><strong>Solicite contato: um consultor entrará em contato em até 1 dia útil.</strong></h6>
                    </div>
                </div>
            </div>
            <hr>-->

            <div class="row justify-content-center">
                <div class="col-12 col-md-6 p-4">
                    <div class="card">
                        <div class="card-header bg-primary text-center text-light align-items-center">
                            <h3 class="card-title"><strong>PROFISSIONAIS</strong></h3>
                            <h5 class="d-none d-md-block">Autônomos, estagiários, aprendizes...</h5>
                            <h6 class="d-block d-md-none">Autônomos, estagiários, aprendizes...</h6>
                        </div>
                        <div class="card-body text-center" style="padding: 0.8rem;">
                            <h5 class="card-title text-primary">Serviços gratuitos</h5>
                            <ul class="list-group list-group-flush text-left">
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Aprimore seu perfil profissional
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Encontre vagas gratuitas
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Encontre trabalhos gratuitos
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Cadastre seu currículo
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Torne-se um empreendedor
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Busca por plantões
                                </li>
                            </ul>
                            <h5 class="card-title text-primary">Serviços pagos</h5>
                            <ul class="list-group list-group-flush text-left">
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Melhore seu currículo
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Orientações para entrevistas
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Orientações de carreira
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-light text-center">
                            <?php if (!empty($_SESSION['user']['id'])): ?>
                                <a href="<?= BASE_URL ?>plan-management.php" class="btn btn-info btn-block">Solicite
                                    orçamento gratuito</a>
                            <?php else: ?>
                                <button class="btn btn-info btn-block" data-bs-toggle="modal"
                                        data-bs-target="#modal_unauthorized" data-redirect="plan-management">Solicite
                                    orçamento gratuito
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 p-4">
                    <div class="card">
                        <div class="card-header bg-primary text-center text-light">
                            <h3 class="card-title"><strong>CONTRATANTES</strong></h3>
                            <h5 class="d-none d-md-block">Empresas privadas, empresas públicas, organizações
                                diversas...</h5>
                            <h6 class="d-block d-md-none">Empresas privadas, empresas públicas, organizações
                                diversas...</h6>
                        </div>
                        <div class="card-body text-center" style="padding: 0.8rem;">
                            <h5 class="card-title text-primary">Recrutamento - Seleção</h5>
                            <h5 class="card-title text-primary text-left" style="font-size:1.1rem;">Serviços
                                gratuitos</h5>
                            <ul class="list-group list-group-flush text-left">
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['1']; ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['2']; ?>
                                </li>
                                <li class="list-group-item text-nowrap">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['3']; ?>
                                    - R$ <?= $plan_value['3'] ?> &emsp;<strong class="text-danger">(Gratuito até
                                        06/2021)</strong>
                                </li>
                            </ul>
                            <h5 class="card-title text-primary text-left" style="font-size:1.1rem;">Serviços pagos
                                (R$/mês)</h5>
                            <ul class="list-group list-group-flush text-left">
                                <!--<li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;Relatórios mensais
                                </li>-->
                            </ul>
                            <h5 class="card-title text-primary">Publicidade (R$/mês)</h5>
                            <ul class="list-group list-group-flush text-left">
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['4']; ?>
                                    - R$ <?= $plan_value['4'] ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['5']; ?>
                                    - R$ <?= $plan_value['5'] ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['6']; ?>
                                    - R$ <?= $plan_value['6'] ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['7']; ?>
                                    - R$ <?= $plan_value['7'] ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['8']; ?>
                                    - R$ <?= $plan_value['8'] ?>
                                </li>
                                <li class="list-group-item">
                                    <i class="fa fa-check text-success"></i>&ensp;<?= $plan_description['9']; ?>
                                    - R$ <?= $plan_value['9'] ?>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-light">
                            <?php if (!empty($_SESSION['user']['id'])): ?>
                                <a href="<?= BASE_URL ?>plan-management.php" class="btn btn-info btn-block">Contratar
                                    serviço</a>
                            <?php else: ?>
                                <button class="btn btn-info btn-block" data-bs-toggle="modal"
                                        data-bs-target="#modal_unauthorized" data-redirect="plan-management">Contratar
                                    serviço
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>