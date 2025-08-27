<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

switch ($user['role']) {
    case 'Company':
        $userLabel = 'da empresa';
        $userPage = 'privacy-policy.php';
        break;
    case 'Professional':
        $userLabel = 'do profissional';
        $userPage = 'about.php';
        break;
    case 'Customer':
    case 'Purchaser':
        $userLabel = 'do comprador';
        $userPage = 'disclaimer.php';
        break;
    default:
        $userLabel = '';
        $userPage = '';
}


// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([7]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
//if ($status == 'Inactive') {
//    header('location: ' . BASE_URL);
//    exit;
//}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $result['color_front_end'];

?>

    <style>

        .headline {
            margin-top: -5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .headline h3 {
            margin-top: 5px;
        }

        .headline .btn-primary, form .btn-primary, form .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
            border-radius: 8px;
        }

        #btn_back, #btn_back_mobile {
            background-color: <?= '#' . $color_front_end ?> !important;
            border-color: <?= '#' . $color_front_end ?> !important;
            color: #fff;
            border-radius: 8px;
        }

        .banner-text h1 {
            font-size: 28px;
        }

        #title {
            color: <?= '#' . $color_front_end ?> !important;
        }

        @media only screen and (max-width: 767px) {
            .banner-text h1 {
                font-size: 18px;
            }

            #title {
                font-size: 12px;
            }
        }

        .categories ul li {
            margin: 5px 20px;
        }

        .categories ul li a.list_title {
            font-size: 1.1rem;
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        .categories ul li.list-item ul li a {
            font-size: .8rem;
            font-weight: bold;
        }

        .categories ul li a u {
            text-transform: lowercase;
        }
    </style>


    <!--Banner Start-->
    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/c2.jpg' ?>);">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1>"ATITUDE" é tudo que precisamos para assumir o controle de nossas vidas!</h1>
            </div>
        </div>
    </div>
    <!--Banner End-->


    <div class="about-area">
        <div class="container">
            <br>
            <div class="row headline">
                <div class="col text-end">
                    <?php if ($userPage): ?>
                        <a href="<?= BASE_URL . $userPage ?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-long-arrow-left"></i> Área <?= $userLabel ?>
                        </a>
                    <?php else: ?>
                        <a id="btn_back_mobile" class="btn btn-sm btn-primary" href="about.php"><i
                                    class="fa fa-long-arrow-left"></i> Área do profissional</a>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div class="d-block d-md-none">
                <div class="row justify-content-around">
                    <a id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse" role="button" aria-expanded="false"
                       aria-controls="list-tab" style="font-size: 1.5rem;"><i class="fa fa-caret-down"></i></a>
                    <a id="btn_collapse_2" href="#list-tab" data-bs-toggle="collapse" role="button" aria-expanded="false"
                       aria-controls="list-tab" style="font-size: 1.5rem;"><i class="fa fa-caret-up"></i></a>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-7">
                    <p>
                        Momentos de crise, de dificuldades são ruins e às vezes dolorosos para todo e qualquer ser
                        humano; porém milhares e milhares de pessoas descobriram, durante períodos de dificuldades, que
                        possuem muito potencial e mudaram suas vidas completamente e para melhor, tanto
                        profissionalmente quanto financeiramente e em termos de qualidade de vida.
                    </p>
                    <p>
                        Os links abaixo te levarão para páginas que te farão refletir sobre o seu potencial para
                        explorar novos caminhos para sua vida.
                    </p>
                    <p>
                        Enquanto não encontra uma nova colocação, dê uma chance para si de encontrar um novo caminho e
                        construir uma vida nova!
                    </p>
                    <div id="list-tab" class="collapse show single-widget categories">
                        <ul>
                            <li class="list-item">
                                <a class="list_title" href="#">TESTES VOCACIONAIS GRATUITOS</a>
                                <ul>
                                    <li>
                                        <a href="https://canaldoensino.com.br/blog/12-testes-vocacionais-gratis-para-fazer-online"><u>https://canaldoensino.com.br/blog/12-testes-vocacionais-gratis-para-fazer-online</u></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <a class="list_title" href="#">TORNE-SE UM MICRO EMPREENDEDOR</a>
                                <ul>
                                    <li><a href="https://www.sebrae.com.br/sites/PortalSebrae/cursosonline"><u>https://www.sebrae.com.br/sites/PortalSebrae/cursosonline</u></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <a class="list_title" href="#">TORNE-SE UM FRANQUEADO</a>
                                <ul>
                                    <li><a href="https://franquias.portaldofranchising.com.br/microfranquias/"><u>https://franquias.portaldofranchising.com.br/microfranquias/</u></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="list-item">
                                <a class="list_title" href="#">CURSOS GRATUITOS</a>
                                <ul>
                                    <li><a href="https://www.educamaisbrasil.com.br/cursos-gratuitos"><u>https://www.educamaisbrasil.com.br/cursos-gratuitos</u></a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <br>
                </div>
                <div class="col-12 col-md">
                    <h6><strong>CONSTRUA A ESTRADA DE SUA VIDA!</strong></h6>
                    <div class="row">
                        <div class="col text-end">
                            <img src="assets/uploads/caminho.jpg" alt="">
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