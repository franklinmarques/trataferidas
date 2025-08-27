<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([1]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner = $row['banner'] ?? '';
$status = $row['status'] ?? '';

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $row['color_front_end'] ?? '000';


$statement = $pdo->prepare("SELECT * FROM tbl_service ORDER BY name");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$buscaTipos = array_column($result, 'name', 'name');


$statement = $pdo->prepare("SELECT DISTINCT(name) FROM tbl_products ORDER BY name");
$statement->execute();
$companyProductsResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaProdutos = array_column($companyProductsResult, 'name');

?>

    <style>

        .how_to_it_works_title {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        .contact-area .card {
            border-width: 0;
            background-color: transparent;
        }

        #como_funciona_passos h5,
        #como_funciona_passos p,
        #como_funciona_passos ul li {
            font-weight: bold;
        }

        #como_funciona_passos ul li {
            font-size: 14px;
        }

        #busca_oportunidades label {
            margin-bottom: 0;
            color: <?= '#' . $color_front_end ?>;
        }


        @media only screen and (min-width: 768px) {
            #busca_oportunidades .input-group-sm > .custom-select,
            #busca_oportunidades .input-group-sm > .form-control:not(textarea) {
                height: calc(2em + .5rem + 2px);
            }

            #busca_oportunidades .input-group-sm > .custom-select,
            #busca_oportunidades .input-group-sm > .form-control,
            #busca_oportunidades .input-group-sm > .input-group-append > .btn,
            #busca_oportunidades .input-group-sm > .input-group-append > .input-group-text,
            #busca_oportunidades .input-group-sm > .input-group-prepend > .btn,
            #busca_oportunidades .input-group-sm > .input-group-prepend > .input-group-text {
                padding: .25rem .5rem;
                font-size: .975rem;
                line-height: 2;
            }

            #busca_oportunidades .btn-group-sm > .btn,
            #busca_oportunidades .btn-sm {
                padding: .25rem .5rem;
                font-size: .975rem;
                line-height: 2;
                border-radius: .2rem;
            }

            .slider-area .container {
                max-width: 50%;
            }

            #how_to_hire_or_buy {
                font-size: 2rem !important;
            }
        }

        @media only screen and (max-width: 767px) {
            .banner-text h1 {
                font-size: 20px;
            }

            .searchbox {
                margin-top: 20px;
            }

            h4.text-info {
                font-size: 1rem !important;
            }

            #how_to_hire_or_buy {
                font-size: 1.7rem !important;
            }

            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades input::-webkit-input-placeholder,
            #busca_oportunidades input::-moz-placeholder {
                font-size: 10px;
            }

            #busca_oportunidades input::placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades select::placeholder,
            #busca_oportunidades select::-ms-input-placeholder,
            #busca_oportunidades select::-ms-input-placeholder {
                font-size: 0.6rem !important;
            }

            #busca_oportunidades label {
                margin-bottom: 0;
                color: #fff !important;
                font-size: .8rem;
            }
        }

        #busca_oportunidades .input-group-text,
        #busca_oportunidades .form-control {
            color: <?= '#' . $color_front_end ?>;
        }

        .slider-area .container .btn {
            border-radius: 10px !important;
            font-weight: bold;
        }

        .slider-area .container input,
        .slider-area .container select {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            font-weight: bold;
        }

        .slider-area .container span {
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            width: 32px;
        }

        .slider-area .container .btn-primary {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        .slider-area .container .btn-outline-primary {
            color: <?= '#' . $color_front_end ?>;
            background-color: #fff;
            border-color: <?= '#' . $color_front_end ?>;
        }

        .nav-tabs {
            border-bottom: 1px solid<?= '#' . $color_front_end ?>;
        }

        .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
            border-color: <?= '#' . $color_front_end ?> <?= '#' . $color_front_end ?> #fff;
        }

        .btn-primary {
            color: #fff !important;
            background-color: <?= '#' . $color_front_end ?> !important;
            border-color: <?= '#' . $color_front_end ?> !important;
        }

        .btn_inactive.btn-primary:not([disabled]):not(.disabled).active,
        .btn_inactive.btn-primary:not([disabled]):not(.disabled):active,
        .btn_inactive.btn-primary:not([disabled]):not(.disabled).hover,
        .btn_inactive.btn-primary:not([disabled]):not(.disabled):hover {
            color: #fff !important;
            background-color: <?= '#' . $color_front_end ?> !important;
            border-color: <?= '#' . $color_front_end ?> !important;
        }

        .btn_inactive.active,
        .btn_inactive:focus,
        .btn_inactive:hover,
        .btn_inactive.focus,
        .btn_inactive.hover,
        .btn_inactive.visited {
            text-decoration: none !important;
            box-shadow: unset !important;
            outline: 0 !important;
            cursor: default;
        }

    </style>

    <hr style="margin-top: 0; border: 1px solid <?= '#' . $color_front_end ?>;">

    <div class="contact-area">
        <div class="container text-center">
            <h3 class="how_to_it_works_title">O que é TrataFeridas?</h3>
            <h4 class="text-info" style="font-weight: bold;">TrataFeridas é uma central de profissionais e empresas da
                área de
                cuidados pessoais e saúde!</h4>
            <br>
            <h3 class="how_to_it_works_title">O que Fazemos?</h3>
            <h4 class="text-info" style="font-weight: bold;">Agrupamos em um só local e aproximamos quem quer contratar,
                de quem quer ser contratado, quem quer vender, de quem quer comprar, de uma forma simples e rápida.</h4>

            <div class="card center-block" style="color: <?= '#' . ($color_front_end) ?>">

                <hr style="border: 1px solid <?= '#' . ($color_front_end) ?>;">

                <img src="assets/uploads/Passos.jpg" alt="Passos" title="Passos para utilizar a TrataFeridas">
                <div class="row mt-2">
                    <div class="col-12 col-sm-3 mt-2 mb-3">
                        <div class="card">
                            <?php if (isset($_SESSION['user'])): ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">
                                    Crie
                                    uma conta gratuita
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                        data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modal_register">Crie uma
                                    conta gratuita
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12 col-sm-3 mt-2 mb-3">
                        <div class="card">
                            <?php if (isset($_SESSION['user'])): ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">
                                    Faça login
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                        data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modal_login">Faça login
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 mt-2 mb-3">
                        <div class="card">
                            <?php if (isset($_SESSION['user'])): ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">
                                    Selecione o que deseja (contratar, comprar, divulgar)
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                        data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modal_login">Selecione o
                                    que deseja (contratar, comprar, divulgar)
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script>
        $('#search_professional').on('change', function () {
            $('#select_profissional').show();
            $('#select_produto_servico').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'contratar-cuidador.php' ?>');
        });

        $('#search_product_service').on('change', function () {
            $('#select_produto_servico').show();
            $('#select_profissional').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'encontrar-produto-servico.php' ?>');
        });
    </script>

<?php require_once('footer.php'); ?>