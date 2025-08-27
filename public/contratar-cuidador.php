<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var string $color_front_end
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


$statement = $pdo->prepare('SELECT state_code FROM tbl_states WHERE state_id = ?');
$statement->execute([$_SESSION['user']['state_id'] ?? 'São Paulo']);
$uf = $statement->fetch(PDO::FETCH_ASSOC)['state_code'] ?? null;

$statement = $pdo->prepare('SELECT city_name FROM tbl_cities WHERE state_id = ? AND city_id = ?');
$statement->execute([$_SESSION['user']['state_id'] ?? 'São Paulo', $_SESSION['user']['city_id'] ?? 'São Paulo']);
$cidade = $statement->fetch(PDO::FETCH_ASSOC)['city_name'] ?? null;


$statement = $pdo->prepare('SELECT state_code FROM tbl_states ORDER BY state_code');
$statement->execute();
$rowsEstados = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaEstados = array_column($rowsEstados, 'state_code');


$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE category = 'Professional' ORDER BY name ASC");
$statement->execute();
$serviceResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaTipos = array_column($serviceResult, 'name', 'name');

$statement = $pdo->prepare("SELECT DISTINCT(name) FROM tbl_products WHERE category = 'Product' ORDER BY name");
$statement->execute();
$companyProductsResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaProdutos = array_column($companyProductsResult, 'name');

$statement = $pdo->prepare("SELECT DISTINCT(name) FROM tbl_products WHERE category = 'Service' ORDER BY name");
$statement->execute();
$companyServicesResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaServicos = array_column($companyServicesResult, 'name');

$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE category = 'Other' ORDER BY name ASC");
$statement->execute();
$serviceResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaOutros = array_column($serviceResult, 'name', 'name');

$cat = $_GET['cat'] ?? 'professional';
$prof = ($cat === 'professional' ? $_GET['prof'] ?? $_GET['kw'] ?? null : null);
$prod = ($cat === 'product' ? $_GET['prod'] ?? null : null);
$serv = ($cat === 'service' ? $_GET['serv'] ?? null : null);
$other = ($cat === 'other' ? $_GET['other'] ?? null : null);
$est = $_GET['est'] ?? $uf;
$cid = $_GET['cid'] ?? $cidade;
$lc = null;
$page = $cat == 'professional' ? ($_GET['p'] ?? 1) : 1;
$page2 = $cat == 'other' ? ($_GET['p'] ?? 1) : 1;
$minPage = $minPage2 = 1;
$maxPage = $maxPage2 = 1;
$totalPages = $totalPages2 = 1;
$queryString = http_build_query(array_filter(['prof' => $prof, 'prod' => $prod, 'serv' => $serv, 'other' => $other, 'est' => $est, 'cid' => $cid]));
$url = BASE_URL . implode('?', ['contratar-cuidador.php', $queryString]);


$statement = $pdo->prepare('SELECT a.city_name 
                                  FROM tbl_cities a
                                  INNER JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                  WHERE b.state_code=? 
                                  ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$est]);
$rowsCidades = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaCidades = array_column($rowsCidades, 'city_name');


$sqlProfessionals = $sqlOthers = "SELECT b.id, b.name, b.email, b.photo, d.state_code, e.city_name
                     FROM tbl_professional_services a
                     LEFT JOIN tbl_user b ON b.id = a.user_id
                     LEFT JOIN tbl_service c ON c.id = a.service_id
                     LEFT JOIN tbl_states d ON d.state_id = b.state_id
                     LEFT JOIN tbl_cities e ON e.city_id = b.city_id
                     WHERE c.category = ?";
$whereProfessionals = ['Professional'];
$whereOthers = ['Other'];
if ($est) {
    $sqlProfessionals .= " AND d.state_code = ?";
    $sqlOthers .= " AND d.state_code = ?";
    $whereProfessionals[] = $est;
    $whereOthers[] = $est;
}
if ($cid) {
    $sqlProfessionals .= " AND e.city_name = ?";
    $sqlOthers .= " AND e.city_name = ?";
    $whereProfessionals[] = $cid;
    $whereOthers[] = $cid;
}
if ($prof) {
    $sqlProfessionals .= " AND c.name LIKE ?";
    $whereProfessionals[] = '%' . $prof . '%';
}
if ($other) {
    $sqlOthers .= " AND c.name LIKE ?";
    $whereOthers[] = '%' . $other . '%';
}
if ($lc) {
    $sqlProfessionals .= " AND b.neighborhood LIKE ?";
    $sqlOthers .= " AND b.neighborhood LIKE ?";
    $whereProfessionals[] = '%' . $lc . '%';
    $whereOthers[] = '%' . $lc . '%';
}
$sqlProfessionals .= " GROUP BY b.id";
$sqlOthers .= " GROUP BY b.id";

$statement = $pdo->prepare($sqlProfessionals);
$statement->execute($whereProfessionals);
$totalProfessionals = $statement->rowCount();

$limit = 10;
$totalPages = ceil($totalProfessionals / $limit);
$minPage = max(1, $totalPages - 4);
$maxPage = min($page + 4, $totalPages);

$sqlProfessionals .= ' LIMIT 10 OFFSET ' . (($page - 1) * $limit);

$statement = $pdo->prepare($sqlProfessionals);
$statement->execute($whereProfessionals);
$rowsProfessionals = $statement->fetchAll(PDO::FETCH_ASSOC);

$idProfessionals = array_column($rowsProfessionals, 'id');
$indexesProfessionals = implode(',', $idProfessionals) ?: 0;


$statement = $pdo->prepare($sqlOthers);
$statement->execute($whereOthers);
$totalOthers = $statement->rowCount();

$limit2 = 10;
$totalPages2 = ceil($totalOthers / $limit2);
$minPage2 = max(1, $totalPages2 - 4);
$maxPage2 = min($page2 + 4, $totalPages2);

$sqlOthers .= ' LIMIT 10 OFFSET ' . (($page2 - 1) * $limit2);

$statement = $pdo->prepare($sqlOthers);
$statement->execute($whereOthers);
$rowsOthers = $statement->fetchAll(PDO::FETCH_ASSOC);

$idOthers = array_column($rowsOthers, 'id');
$indexesOthers = implode(',', $idOthers);


$sqlProfessionalServices = "SELECT a.user_id, c.name
                            FROM tbl_professional_services a
                            LEFT JOIN tbl_user b ON b.id = a.user_id
                            LEFT JOIN tbl_service c ON c.id = a.service_id
                            WHERE 1";
if ($idProfessionals) {
    $sqlProfessionalServices .= " AND b.id IN ($indexesProfessionals)";
}
$sqlProfessionalServices .= " GROUP BY a.id";
$statement = $pdo->prepare($sqlProfessionalServices);
$statement->execute();
$rowsProfessionalServices = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalServices = [];
foreach ($rowsProfessionalServices as $rowProfessionalService) {
    $professionalServices[$rowProfessionalService['user_id']][] = $rowProfessionalService['name'];
}


$sqlProfessionalExperiences = "SELECT a.user_id, a.description
                               FROM tbl_professional_experiences a
                               LEFT JOIN tbl_user b ON b.id = a.user_id
                               WHERE 1";

//$whereProfessionalExperiences = [1];
if ($idProfessionals) {
//    $whereProfessionalExperiences = array_merge($whereProfessionalExperiences, $idProfessionals);
    $sqlProfessionalExperiences .= " AND b.id IN ($indexesProfessionals)";
}
$sqlProfessionalExperiences .= " GROUP BY a.id LIMIT 2";
$statement = $pdo->prepare($sqlProfessionalExperiences);
$statement->execute();
$rowsProfessionalExperiences = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalExperiences = [];
foreach ($rowsProfessionalExperiences as $rowProfessionalExperience) {
    $professionalExperiences[$rowProfessionalExperience['user_id']][] = $rowProfessionalExperience['description'];
}

$availableProfessionals = [];
foreach ($rowsProfessionals as $rowProfessional) {
    $sevices = $professionalServices[$rowProfessional['id']] ?? [];
    $serviceLength = min(2, count($sevices) / 2 + (count($sevices) % 2));

    $experiences = $professionalExperiences[$rowProfessional['id']] ?? [];

    $availableProfessionals[$rowProfessional['id']] = [
        'name' => $rowProfessional['name'],
        'email' => $rowProfessional['email'],
        'photo' => $rowProfessional['photo'],
        'services1' => [$sevices[0] ?? null],
        'services2' => [$sevices[1] ?? null],
        'experiences' => $experiences,
    ];
}
if (count($availableProfessionals) % 2 == 1) {
    $availableProfessionals[] = [];
}


$availableOthers = [];
foreach ($rowsOthers as $rowOther) {
    $sevices = $professionalServices[$rowOther['id']];
    $serviceLength = min(2, count($sevices) / 2 + (count($sevices) % 2));

    $experiences = $professionalExperiences[$rowOther['id']] ?? [];

    $availableOthers[$rowOther['id']] = [
        'name' => $rowOther['name'],
        'email' => $rowOther['email'],
        'photo' => $rowOther['photo'],
        'services1' => [$sevices[0] ?? null],
        'services2' => [$sevices[1] ?? null],
        'experiences' => $experiences,
    ];
}
if (count($availableOthers) % 2 == 1) {
    $availableOthers[] = [];
}

// =============================================================
$page2 = $cat == 'product' ? ($_GET['p'] ?? 1) : 1;
$page3 = $cat == 'service' ? ($_GET['p'] ?? 1) : 1;

$sqlProviders = "SELECT b.id, a.name, b.name AS company, b.photo, b.company_url, b.phone, a.category,
                        b.address, b.address_number, b.complement, b.neighborhood, d.city_name, c.state_code
                     FROM tbl_products a
                     LEFT JOIN tbl_user b ON b.id = a.company_user_id
                     LEFT JOIN tbl_states c ON c.state_id = b.state_id
                     LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                     WHERE ?";
$whereProviders = [1];
if ($est) {
    $sqlProviders .= " AND c.state_code = ?";
    $whereProviders[] = $est;
}
if ($cid) {
    $sqlProviders .= " AND d.city_name = ?";
    $whereProviders[] = $cid;
}
if ($lc) {
    $sqlProviders .= " AND b.neighborhood LIKE ?";
    $whereProviders[] = '%' . $lc . '%';
}
$sqlServices = $sqlProviders;
$whereServices = $whereProviders;
if ($prod) {
    $sqlProviders .= " AND a.name LIKE ?";
    $whereProviders[] = '%' . $prod . '%';
}
if ($serv) {
    $sqlServices .= " AND a.name LIKE ?";
    $whereServices[] = '%' . $serv . '%';
}
$sqlProviders .= " AND a.category = 'Product' GROUP BY b.id";
$sqlServices .= " AND a.category = 'Service' GROUP BY b.id";

$statement = $pdo->prepare($sqlProviders);
$statement->execute($whereProviders);
$totalProviders = $statement->rowCount();
$limit2 = 10;
$totalPages2 = ceil($totalProviders / $limit2);
$minPage2 = max(1, $totalPages2 - 4);
$maxPage2 = min($page2 + 4, $totalPages2);
$sqlProviders .= ' LIMIT 10 OFFSET ' . (($page2 - 1) * $limit2);

$statement = $pdo->prepare($sqlServices);
$statement->execute($whereServices);
$totalServices = $statement->rowCount();
$limit3 = 10;
$totalPages3 = ceil($totalServices / $limit3);
$minPage3 = max(1, $totalPages3 - 4);
$maxPage3 = min($page3 + 4, $totalPages3);
$sqlServices .= ' LIMIT 10 OFFSET ' . (($page3 - 1) * $limit3);

$statement = $pdo->prepare($sqlProviders);
$statement->execute($whereProviders);
$rowsProviders = $statement->fetchAll(PDO::FETCH_ASSOC);

$idProviders = array_column($rowsProviders, 'id');
$indexesProviders = implode(',', $idProviders);

$availableProviders = [];
foreach ($rowsProviders as $rowProvider) {
    $availableProviders[$rowProvider['id']] = $rowProvider;
}
if (count($availableProviders) % 2 == 1) {
    $availableProviders[] = null;
}


$statement = $pdo->prepare($sqlServices);
$statement->execute($whereServices);
$rowsServices = $statement->fetchAll(PDO::FETCH_ASSOC);

$idServices = array_column($rowsServices, 'id');
$indexesServices = implode(',', $idServices);

$availableServices = [];
foreach ($rowsServices as $rowService) {
    $availableServices[$rowService['id']] = $rowService;
}
if (count($availableServices) % 2 == 1) {
    $availableServices[] = null;
}

$q = $pdo->prepare("SELECT a.* FROM tbl_partner a
                           LEFT JOIN tbl_cities b ON b.city_id = a.city_id
						   WHERE a.type = 3 AND a.is_active = 1 AND 
						         (a.is_standard = 1 OR (b.city_name = '$cid' OR CHAR_LENGTH('$cid') = 0))
						   ORDER BY a.is_standard ASC, id ASC
							");
$q->execute();
$advertisers = $q->fetchAll();

?>

    <style>

        p {
            margin-bottom: 0;
        }

        #busca_profissional label {
            margin-bottom: 0 !important;
        }

        .card.rounded {
            border-radius: .5rem !important;
        }

        .how_to_it_works_title {
            font-family: "Times New Roman";
            font-style: italic;
            font-weight: bold;
            font-size: 1.5rem !important;
            margin-bottom: 0;
            color: <?= '#' . $color_front_end ?>;
        }

        .card h5.card-title,
        #busca_profissional label {
            font-weight: bold;
        }

        .modal .card .list-group-item,
        #modal_view_profile .card-title,
        #modal_view_profile ul.nav li {
            color: <?= '#' . $color_front_end ?>;
        }

        #modal_view_profile ul.nav li {
            font-size: 1rem;
            font-weight: bold;
        }

        .card_professional,
        .card_provider {
            border-color: <?= '#' . $color_front_end ?>;
        }

        .card_professional h5,
        .card_provider h5 {
            font-size: 1rem;
        }

        .contact-area .container span {
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            width: 32px;
        }

        #busca_profissional label.input-group-text {
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
        }

        .contact-area .container input,
        .contact-area .container select {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            font-weight: bold;
        }

        .contact-area .container .btn {
            border-radius: 10px !important;
            font-weight: bold;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        .contact-area .card {
            background-color: transparent;
        }

        .contact-area .container .btn-outline-primary {
            color: <?= '#' . $color_front_end ?>;
            background-color: #fff;
            border-color: <?= '#' . $color_front_end ?>;
        }

        .form-control {
            font-size: 1rem !important;
        }

        .professional_experience {
            width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            -webkit-line-clamp: 3;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            white-space: normal
        }

        .product_description {
            width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            -webkit-line-clamp: 8;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            white-space: normal
        }

        #product_iframe iframe {
            border-width: 2px;
            border-style: solid;
            border-color: <?= ' #' . $color_front_end ?>
        }

        @media only screen and (max-width: 767px) {
            .advertiser-carousel {
                max-width: 80%;
            }

            .card_professional h5,
            .card_provider h5 {
                font-size: .9rem;
            }

            .banner-slider {
                height: 100px;
            }

            .banner-text h1 {
                font-size: 20px;
            }

            .how_to_it_works_title {
                font-size: .9rem !important;
            }

            #busca_profissional label {
                font-size: .8rem;
                margin-bottom: 0 !important;
            }

            /*.card_professional img,*/
            /*.card_provider img {
                max-width: 80%;
            }*/
            #modal_view_profile .modal-title,
            #modal_view_product .modal-title {
                font-size: 1rem;
            }

            .list_profissionais p,
            .list_outros p,
            .list_produtos p,
            .list_servicos p {
                font-size: .9rem !important;
            }

            #product_name {
                font-size: 1.3rem;
            }
        }

        @media only screen and (min-width: 768px) {
            .card_professional img,
            .card_provider img {
                margin-left: 5px;
            }
        }

        @media only screen and (min-width: 992px) {
            #busca_profissional label:not(.input-group-text) {
                font-size: 1.2rem;
            }
        }

        .card.card_professional .card-header,
        .card.card_provider .card-header {
            color: white;
            background-color: <?= '#' . $color_front_end ?>;
        }

        .card-body {
            padding: .5rem;
        }

        .h4, h4 {
            font-size: 1.2rem;
            font-weight: bold;
        }

        #product_list .nav-link {
            padding: .25rem 1rem;
            border-radius: 0;
            color: <?= '#' . $color_front_end ?>;
        }

        #product_list .nav-link.active {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
        }

        #product_content .card {
            border-width: 0;
        }

        #product_content .card-header {
            min-height: 125px;
            background-color: #ffffff;
            border-bottom-width: 0;
        }

        #product_list,
        #product_content .card-body {
            min-height: 200px;
        }

        #product_content .card-img-top {
            max-height: 100px;
        }

        #modal_view_profile .nav-link {
            padding: .5rem .7rem;
        }

        #modal_view_profile .modal-body {
            overflow: hidden;
            position: relative;
        }

        #modal_view_profile .modal-body div.img {
            background-image: url(images/Cuidador_de_idosos_5.png);
            opacity: .3;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center top;
        }

        .btn_solicitar_contato {
            background-image: url(images/SolicitarContato.png);
            background-color: transparent;
            background-size: contain;
            background-repeat: no-repeat;
            width: 165px;
            height: 58px;
        }

        .btn_solicitar_contato_sm {
            background-image: url(images/SolicitarContato.png);
            background-color: transparent;
            background-size: contain;
            background-repeat: no-repeat;
            width: 88px;
            height: 31px;
        }

    </style>

    <hr style="margin: 0; border: 1px solid <?= '#' . $color_front_end ?>;">
    <div class="container">

        <div class="row">
            <div class="col-12 text-center">
                <h6 class="d-block d-md-none py-2" style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                    Contratar ou comprar é simples e rápido!</h6>
                <h3 class="d-none d-md-block py-3" style="font-weight: bold; color: <?= '#' . $color_front_end ?>;">
                    Contratar ou comprar é simples e rápido!</h3>
            </div>
        </div>
    </div>

<?php if (count($advertisers) > 0): ?>
    <div class="advertiser py-0">
        <div class="container">
            <hr class="m-0" style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
            <div class="row">
                <div class="col">
                    <div class="advertiser-carousel owl-carousel">
                        <?php foreach ($advertisers as $adv): ?>
                            <div class="item">
                                <div class="photo">
                                    <?php if ($adv['url'] == ''): ?>
                                        <img src="<?= BASE_URL ?>assets/uploads/<?= $adv['photo'] ?>"
                                             alt="<?= $adv['name'] ?>">
                                    <?php else: ?>
                                        <a href="<?= $adv['url'] ?>" target="_blank"><img
                                                    src="<?= BASE_URL ?>assets/uploads/<?= $adv['photo'] ?>"
                                                    alt="<?= $adv['name'] ?>"></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

    <div class="contact-area">
        <div class="container">
            <form id="busca_profissional" class="form-horizontal" autocomplete="off">
                <div class="row justify-content-md-center mt-0 mb-2 searchbox">
                    <div class="col-12 text-center" style="font-size: 1.1rem;">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cat" id="search_professional"
                                   value="professional"<?= $cat == 'professional' ? ' checked' : '' ?>>
                            <label class="form-check-label" for="search_professional"><span
                                        class="d-none d-md-inline">Contratar profissionais</span>
                                <span class="d-inline d-md-none">Profissionais</span>
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cat" id="search_product"
                                   value="product"<?= $cat == 'product' ? ' checked' : '' ?>>
                            <label class="form-check-label" for="search_product">
                                <span class="d-none d-md-inline">Comprar produtos</span>
                                <span class="d-inline d-md-none">Produtos</span>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cat" id="search_service"
                                   value="service"<?= $cat == 'service' ? ' checked' : '' ?>>
                            <label class="form-check-label" for="search_service">
                                <span class="d-none d-md-inline">Contratar serviços</span>
                                <span class="d-inline d-md-none">Serviços</span>
                            </label>
                        </div>
                        <!--<div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cat" id="search_other"
                                   value="other"<?php /*= $cat == 'other' ? ' checked' : '' */ ?>>
                            <label class="form-check-label" for="search_other">
                                <span class="d-none d-md-inline">Contratar outros</span>
                                <span class="d-inline d-md-none">Outros</span>
                            </label>
                        </div>-->
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md">
                        <div id="select_profissional"
                             style="display: <?= $cat == 'professional' ? 'block' : 'none' ?>;">
                            <label for="tipo_profissional">Tipo de profissional desejado</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text" for="inputGroupSelect01">
                                    <i class="fa fa-user"></i>
                                </label>
                                <select name="prof" id="tipo_profissional" class="form-select">
                                    <option value=""<?= strlen($prof ?? '') == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaTipos as $buscaTipo): ?>
                                        <option value="<?= $buscaTipo ?>"<?= $prof === $buscaTipo ? ' selected' : '' ?>><?= $buscaTipo ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div id="select_produto" style="display: <?= $cat == 'product' ? 'block' : 'none' ?>;">
                            <label for="prod">Tipo de produto desejado</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text" for="inputGroupSelect02">
                                    <i class="fa fa-shopping-cart"></i>
                                </label>
                                <select name="prod" id="prod" class="form-select">
                                    <option value=""<?= strlen($prod ?? '') == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaProdutos as $buscaProduto): ?>
                                        <option value="<?= $buscaProduto ?>"<?= $buscaProduto === $prod ? ' selected' : '' ?>><?= $buscaProduto ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div id="select_servico" style="display: <?= $cat == 'service' ? 'block' : 'none' ?>;">
                            <label for="serv">Tipo de serviço desejado</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text" for="inputGroupSelect03">
                                    <i class="fa fa-briefcase"></i>
                                </label>
                                <select name="serv" id="serv" class="form-select">
                                    <option value=""<?= strlen($serv ?? '') == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaServicos as $buscaServico): ?>
                                        <option value="<?= $buscaServico ?>"<?= $buscaServico === $serv ? ' selected' : '' ?>><?= $buscaServico ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div id="select_outro" style="display: <?= $cat == 'other' ? 'block' : 'none' ?>;">
                            <label for="other">Hospitais, farmácias, UPAs, etc</label>
                            <div class="input-group input-group-sm">
                                <label class="input-group-text" for="inputGroupSelect04">
                                    <i class="fa fa-medkit"></i>
                                </label>
                                <select name="other" id="other" class="form-select">
                                    <option value=""<?= strlen($other ?? '') == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaOutros as $buscaOutro): ?>
                                        <option value="<?= $buscaOutro ?>"<?= $buscaOutro === $other ? ' selected' : '' ?>><?= $buscaOutro ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <label for="state_code">Estado</label>
                        <div class="input-group input-group-sm">
                            <label class="input-group-text" for="inputGroupSelect01">
                                <i class="fa fa-map-marker"></i>
                            </label>
                            <select name="est" id="state_code" class="form-select"
                                    onchange="search_cities_professionals();">
                                <option value=""<?= strlen($est ?? '') == 0 ? ' selected' : '' ?>>Todos</option>
                                <?php foreach ($buscaEstados as $buscaEstado): ?>
                                    <option value="<?= $buscaEstado ?>"<?= $est === $buscaEstado ? ' selected' : '' ?>><?= $buscaEstado ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="city_name">Cidade</label>
                                <div class="input-group input-group-sm">
                                    <label class="input-group-text" for="inputGroupSelect01">
                                        <i class="fa fa-map-marker"></i>
                                    </label>
                                    <select name="cid" id="city_name" class="form-select">
                                        <option value=""<?= strlen($cid ?? '') == 0 ? ' selected' : '' ?>>Todas</option>
                                        <?php foreach ($buscaCidades as $buscaCidade): ?>
                                            <option value="<?= $buscaCidade ?>"<?= $cid === $buscaCidade ? ' selected' : '' ?>><?= $buscaCidade ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-auto align-self-end mt-2">
                        <button type="submit" class="btn btn-sm btn-primary">
                            Procurar
                        </button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="fill_via_localization();"
                                title="Clique para preencher os campos com a sua localização atual">
                            <i class="fa fa-map-marker"></i>
                        </button>
                    </div>
                    <!--<div class="col-12 col-md-auto">
                    <div class="row">
                        <div class="col">
                            <label for="lc">Bairro de atuação</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-map-marker"></i>
                                </span>
                                </div>
                                <input autocomplete="off" type="text" id="lc" name="lc" class="form-control"
                                       value="<?php /* = $lc ?: $_SESSION['user']['neighborhood'] ?? '' */ ?>">
                            </div>
                        </div>
                        <div class="col-auto align-self-end">
                            <button type="submit" class="btn btn-sm btn-primary mb-1">Buscar</button>
                        </div>
                    </div>
                </div>-->
                </div>
            </form>

            <br>

            <div id="list_profissionais" style="display: <?= $cat == 'professional' ? 'block' : 'none' ?>;">
                <h4 class="how_to_it_works_title">Profissionais disponíveis</h4>

                <?php if ($availableProfessionals): ?>
                    <?php $indexesProfessionals = 0; ?>
                    <?php foreach ($availableProfessionals as $userId => $availableProfessional): ?>
                        <?php if ($indexesProfessionals % 2 == 0): ?>
                            <div class="row row-cols-1 row-cols-md-2">
                        <?php endif; ?>
                        <div class="col-12 d-flex">
                            <?php if ($availableProfessional): ?>
                                <div class="card flex-fill p-1 my-2 rounded card_professional"
                                     style="border-width: 5px;">
                                    <div class="card-header py-1">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-6 col-sm-8">
                                                <h5 class="d-block d-md-none card-title mb-1 text-truncate"><?= $availableProfessional['name'] ?></h5>
                                                <h4 class="d-none d-md-block card-title mb-1 text-truncate"><?= $availableProfessional['name'] ?></h4>
                                            </div>
                                            <div class="col-auto g-0">
                                                <button class="btn btn-outline-primary btn-sm text-nowrap"
                                                        onclick="get_available_professional(<?= $userId ?>)">
                                                    Ver perfil
                                                </button>
                                                <button class="btn btn_solicitar_contato_sm"
                                                        style="border-radius: 0 !important;"
                                                        title="Se deseja que o fornecedor te contate, acione este botão."
                                                        data-bs-toggle="tooltip" data-placement="bottom"
                                                        onclick="send_email_to_professional(<?= $userId ?>)">
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 col-md-3 my-2 text-center">
                                                <img src="assets/uploads/<?= $availableProfessional['photo'] ?? 'no-photo.jpg' ?>"
                                                     class="card-img rounded-circle border"
                                                     alt="assets/uploads/no-photo.jpg"
                                                     style="width: 100px; height: 100px; object-fit: cover; border-color: <?= '#' . $color_front_end ?> !important;">
                                            </div>
                                            <div class="col">
                                                <div class="row-cols-12">
                                                    <h5 class="card-title mb-0"
                                                        style="color: <?= '#' . $color_front_end ?>;">
                                                        <u>Especialidades</u>
                                                    </h5>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-12 col-md">
                                                        <div class="list-group list-group-flush">
                                                            <?php if (array_key_exists('services1', $availableProfessional)): ?>
                                                                <?php foreach ($availableProfessional['services1'] as $service): ?>
                                                                    <div class="list-group-item p-0">
                                                                        <div class="d-flex w-100 justify-content-between"
                                                                             style="word-break: break-all;">
                                                                            <p class="mb-0"><?= $service ?></p>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md px-3">
                                                        <div class="list-group list-group-flush">
                                                            <?php if (array_key_exists('services2', $availableProfessional)): ?>
                                                                <?php foreach ($availableProfessional['services2'] as $service): ?>
                                                                    <div class="list-group-item p-0">
                                                                        <div class="d-flex w-100 justify-content-between"
                                                                             style="word-break: break-all;">
                                                                            <p class="mb-0"><?= $service ?></p>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row-cols-12">
                                                    <h5 class="card-title mb-0"
                                                        style="color: <?= '#' . $color_front_end ?>;"><u>Vivências
                                                            do profissional</u></h5>
                                                </div>
                                                <div class="row-cols-12">
                                                    <div class="list-group list-group-flush">
                                                        <?php if (array_key_exists('experiences', $availableProfessional)): ?>
                                                            <?php foreach ($availableProfessional['experiences'] as $experience): ?>
                                                                <div class="list-group-item p-0">
                                                                    <div class="d-flex w-100 justify-content-between">
                                                                        <p class="professional_experience mb-0"><?= $experience ?></p>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="d-none d-md-block card flex-fill" style="border-width: 0;">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($indexesProfessionals % 2 == 1): ?>
                            </div>
                        <?php endif; ?>
                        <?php $indexesProfessionals++; ?>
                    <?php endforeach; ?>

                    <br>

                    <div class="row">
                        <div class="col text-end col-md-12">
                            <div class="pagination" style="margin-top: 0 !important;">

                                <?php if ($page > 1): ?>
                                    <a href="<?= $url ?>&p=<?= $page - 1 ?>" style="margin-right: 10px;">Anterior</a>
                                <?php endif; ?>

                                <?= $minPage > 1 ? ' ... ' : '' ?>

                                <?php for ($i = $minPage; $i < $page; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <a role="button" style="margin-right: 10px;"><?= $page ?></a>

                                <?php for ($i = $page + 1; $i <= $maxPage; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <?= $maxPage < $totalPages ? ' ... ' : '' ?>

                                <?php if ($page < $totalPages): ?>
                                    <a href="<?= $url ?>&p=<?= $page + 1 ?>" style="margin-right: 10px;">Próxima</a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <h5 class="text-center">Nenhum profissional próximo a esta localidade.</h5>
                <?php endif; ?>
            </div>

            <div id="list_produtos" style="display: <?= $cat == 'product' ? 'block' : 'none' ?>;">
                <h4 class="how_to_it_works_title">Fornecedores de produtos disponíveis</h4>

                <?php if ($availableProviders): ?>
                    <?php $indexesProviders = 0; ?>
                    <?php foreach ($availableProviders as $productId => $availableProvider): ?>
                        <?php if ($indexesProviders % 2 == 0): ?>
                            <div class="row row-cols-1 row-cols-md-2">
                        <?php endif; ?>
                        <div class="col d-flex">
                            <?php if (is_array($availableProvider)): ?>
                                <div class="card flex-fill p-1 my-2 rounded card_provider" style="border-width: 5px;">
                                    <div class="card-header py-1">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-6 col-sm-8">
                                                <h5 class="d-block d-md-none card-title mb-1 text-truncate"><?= $availableProvider['company'] ?></h5>
                                                <h4 class="d-none d-md-block card-title mb-1 text-truncate"><?= $availableProvider['company'] ?></h4>
                                            </div>
                                            <div class="col-auto g-0">
                                                <button class="btn btn-outline-primary btn-sm text-nowrap"
                                                        onclick="get_available_product_service(<?= $productId ?>)">
                                                    Produtos
                                                </button>
                                                <button class="btn btn_solicitar_contato_sm"
                                                        style="border-radius: 0 !important;"
                                                        title="Se deseja que o fornecedor te contate, acione este botão."
                                                        data-bs-toggle="tooltip" data-placement="bottom"
                                                        onclick="send_email_to_supplier(<?= $productId ?>)">
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto align-self-center">
                                                <?php if (is_file('assets/uploads/' . $availableProvider['photo'])): ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/' . $availableProvider['photo'] ?>"
                                                         width="100" alt="<?= $availableProvider['photo'] ?>">
                                                <?php else: ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>"
                                                         width="100" alt="No-photo">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col">
                                                <!--<div class="row">
                                                    <div class="col-12">
                                                        <h5 class="card-title mb-0"
                                                            style="color: <?php /*= '#' . $color_front_end */ ?>;"><u>Produtos
                                                                e serviços</u></h5>
                                                        <p class="mb-2"><?php /*= $availableProvider['name'] */ ?></p>
                                                    </div>
                                                </div>-->
                                                <div class="row">
                                                    <div class="col-12">
                                                        <?php if ($availableProvider['company_url']): ?>
                                                            <h5 class="card-title mb-0"
                                                                style="color: <?= '#' . $color_front_end ?>;">
                                                                <u>Dados para contato</u>
                                                            </h5>
                                                            <p class="product_description mb-0">
                                                                <strong>Site:</strong>
                                                                <a href="<?= $availableProvider['company_url'] ?>"
                                                                   target="_blank"><?= $availableProvider['company_url'] ?></a>
                                                            </p>
                                                        <?php endif; ?>
                                                        <?php if ($availableProvider['address']):
                                                            $address = implode(', ', array_filter([$availableProvider['address'], $availableProvider['address_number']]));
                                                            if ($availableProvider['complement']) {
                                                                $address .= " ({$availableProvider['complement']})";
                                                            }
                                                            $availableProvider['address'] = implode(' - ', array_filter([
                                                                $availableProvider['neighborhood'],
                                                                $availableProvider['city_name'],
                                                                $availableProvider['state_code']
                                                            ]));
                                                            ?>
                                                            <p class="product_description mb-0">
                                                                <strong>Endereço:</strong> <?= $address . '<br>' . $availableProvider['address'] ?>
                                                                <?php if ($availableProvider['phone']): ?>
                                                                    <br>
                                                                    <strong>Telefone:</strong> <?= $availableProvider['phone'] ?>
                                                                <?php endif; ?>
                                                            </p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($indexesProviders % 2 == 1): ?>
                            </div>
                        <?php endif; ?>
                        <?php $indexesProviders++; ?>
                    <?php endforeach; ?>

                    <br>

                    <div class="row">
                        <div class="col text-end col-md-12">
                            <div class="pagination" style="margin-top: 0 !important;">

                                <?php if ($page2 > 1): ?>
                                    <a href="<?= $url ?>&p=<?= $page2 - 1 ?>" style="margin-right: 10px;">Anterior</a>
                                <?php endif; ?>

                                <?= $minPage2 > 1 ? ' ... ' : '' ?>

                                <?php for ($i = $minPage2; $i < $page2; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <a role="button" style="margin-right: 10px;"><?= $page2 ?></a>

                                <?php for ($i = $page2 + 1; $i <= $maxPage2; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <?= $maxPage2 < $totalPages2 ? ' ... ' : '' ?>

                                <?php if ($page2 < $totalPages2): ?>
                                    <a href="<?= $url ?>&p=<?= $page2 + 1 ?>" style="margin-right: 10px;">Próxima</a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <h5 class="text-center">Nenhum fornecedor de produtos próximo a esta localidade.</h5>
                <?php endif; ?>
            </div>

            <div id="list_servicos" style="display: <?= $cat == 'service' ? 'block' : 'none' ?>;">
                <h4 class="how_to_it_works_title">Fornecedores de serviços disponíveis</h4>

                <?php if ($availableServices): ?>
                    <?php $indexesServices = 0; ?>
                    <?php foreach ($availableServices as $productId => $availableService): ?>
                        <?php if ($indexesServices % 2 == 0): ?>
                            <div class="row row-cols-1 row-cols-md-2">
                        <?php endif; ?>
                        <div class="col d-flex">
                            <?php if (is_array($availableService)): ?>
                                <div class="card flex-fill p-1 my-2 rounded card_provider" style="border-width: 5px;">
                                    <div class="card-header py-1">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col-6 col-sm-8">
                                                <h5 class="d-block d-md-none card-title mb-1 text-truncate"><?= $availableService['company'] ?></h5>
                                                <h4 class="d-none d-md-block card-title mb-1 text-truncate"><?= $availableService['company'] ?></h4>
                                            </div>
                                            <div class="col-auto g-0">
                                                <button class="btn btn-outline-primary btn-sm text-nowrap"
                                                        onclick="get_available_product_service(<?= $productId ?>)">
                                                    Serviços
                                                </button>
                                                <button class="btn btn_solicitar_contato_sm"
                                                        style="border-radius: 0 !important;"
                                                        title="Se deseja que o fornecedor te contate, acione este botão."
                                                        data-bs-toggle="tooltip" data-placement="bottom"
                                                        onclick="send_email_to_supplier(<?= $productId ?>)">
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-auto align-self-center">
                                                <?php if (is_file('assets/uploads/' . $availableService['photo'])): ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/' . $availableService['photo'] ?>"
                                                         width="100" alt="<?= $availableService['photo'] ?>">
                                                <?php else: ?>
                                                    <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>"
                                                         width="100" alt="No-photo">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col">
                                                <!--<div class="row">
                                                    <div class="col-12">
                                                        <h5 class="card-title mb-0"
                                                            style="color: <?php /*= '#' . $color_front_end */ ?>;"><u>Produtos
                                                                e serviços</u></h5>
                                                        <p class="mb-2"><?php /*= $availableService['name'] */ ?></p>
                                                    </div>
                                                </div>-->
                                                <div class="row">
                                                    <div class="col-12">
                                                        <?php if ($availableService['company_url']): ?>
                                                            <h5 class="card-title mb-0"
                                                                style="color: <?= '#' . $color_front_end ?>;">
                                                                <u>Dados para contato</u>
                                                            </h5>
                                                            <p class="product_description mb-0">
                                                                <strong>Site:</strong>
                                                                <a href="<?= $availableService['company_url'] ?>"
                                                                   target="_blank"><?= $availableService['company_url'] ?></a>
                                                            </p>
                                                        <?php endif; ?>
                                                        <?php if ($availableService['address']):
                                                            $address = implode(', ', array_filter([$availableService['address'], $availableService['address_number']]));
                                                            if ($availableService['complement']) {
                                                                $address .= " ({$availableService['complement']})";
                                                            }
                                                            $availableService['address'] = implode(' - ', array_filter([
                                                                $availableService['neighborhood'],
                                                                $availableService['city_name'],
                                                                $availableService['state_code']
                                                            ]));
                                                            ?>
                                                            <p class="product_description mb-0">
                                                                <strong>Endereço:</strong> <?= $address . '<br>' . $availableService['address'] ?>
                                                                <?php if ($availableService['phone']): ?>
                                                                    <br>
                                                                    <strong>Telefone:</strong> <?= $availableService['phone'] ?>
                                                                <?php endif; ?>
                                                            </p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($indexesServices % 2 == 1): ?>
                            </div>
                        <?php endif; ?>
                        <?php $indexesServices++; ?>
                    <?php endforeach; ?>

                    <br>

                    <div class="row">
                        <div class="col text-end col-md-12">
                            <div class="pagination" style="margin-top: 0 !important;">

                                <?php if ($page3 > 1): ?>
                                    <a href="<?= $url ?>&p=<?= $page3 - 1 ?>" style="margin-right: 10px;">Anterior</a>
                                <?php endif; ?>

                                <?= $minPage3 > 1 ? ' ... ' : '' ?>

                                <?php for ($i = $minPage3; $i < $page3; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <a role="button" style="margin-right: 10px;"><?= $page3 ?></a>

                                <?php for ($i = $page3 + 1; $i <= $maxPage3; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <?= $maxPage3 < $totalPages3 ? ' ... ' : '' ?>

                                <?php if ($page3 < $totalPages3): ?>
                                    <a href="<?= $url ?>&p=<?= $page3 + 1 ?>" style="margin-right: 10px;">Próxima</a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <h5 class="text-center">Nenhum fornecedor de serviços próximo a esta localidade.</h5>
                <?php endif; ?>
            </div>

            <div id="list_outros" style="display: <?= $cat == 'others' ? 'block' : 'none' ?>;">
                <h4 class="how_to_it_works_title">Hospitais, farmácias e UPAs disponíveis</h4>

                <?php if ($availableOthers): ?>
                    <?php $indexesOthers = 0; ?>
                    <?php foreach ($availableOthers as $userId => $availableOther): ?>
                        <?php if ($indexesOthers % 2 == 0): ?>
                            <div class="row row-cols-1 row-cols-md-2">
                        <?php endif; ?>
                        <div class="col-12 d-flex">
                            <?php if ($availableOther): ?>
                                <div class="card flex-fill p-1 my-2 rounded card_professional"
                                     style="border-width: 5px;">
                                    <div class="card-header py-1">
                                        <div class="row align-items-center no-gutters">
                                            <div class="col">
                                                <h5 class="d-block d-md-none card-title mb-1"><?= $availableOther['name'] ?></h5>
                                                <h4 class="d-none d-md-block card-title mb-1"><?= $availableOther['name'] ?></h4>
                                            </div>
                                            <div class="col-auto mx-1">
                                                <button class="btn btn-outline-primary btn-sm"
                                                        onclick="get_available_professional(<?= $userId ?>)">
                                                    Ver perfil
                                                </button>
                                            </div>
                                            <div class="col-auto">
                                                <button class="btn btn-outline-primary btn-sm"
                                                        title="Se deseja que o fornecedor te contate, acione este botão."
                                                        data-bs-toggle="tooltip" data-placement="bottom"
                                                        onclick="send_email_to_professional(<?= $userId ?>)">
                                                    Solicitar contato
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 col-md-3 my-2 text-center">
                                                <img src="assets/uploads/<?= $availableOther['photo'] ?? 'no-photo.jpg' ?>"
                                                     class="card-img rounded-circle border"
                                                     alt="assets/uploads/no-photo.jpg"
                                                     style="width: 100px; height: 100px; object-fit: cover; border-color: <?= '#' . $color_front_end ?> !important;">
                                            </div>
                                            <div class="col">
                                                <div class="row-cols-12">
                                                    <h5 class="card-title mb-0"
                                                        style="color: <?= '#' . $color_front_end ?>;">
                                                        <u>Especialidades</u>
                                                    </h5>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-12 col-md">
                                                        <div class="list-group list-group-flush">
                                                            <?php if (array_key_exists('services1', $availableOther)): ?>
                                                                <?php foreach ($availableOther['services1'] as $service): ?>
                                                                    <div class="list-group-item p-0">
                                                                        <div class="d-flex w-100 justify-content-between"
                                                                             style="word-break: break-all;">
                                                                            <p class="mb-0"><?= $service ?></p>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md px-3">
                                                        <div class="list-group list-group-flush">
                                                            <?php if (array_key_exists('services2', $availableOther)): ?>
                                                                <?php foreach ($availableOther['services2'] as $service): ?>
                                                                    <div class="list-group-item p-0">
                                                                        <div class="d-flex w-100 justify-content-between"
                                                                             style="word-break: break-all;">
                                                                            <p class="mb-0"><?= $service ?></p>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row-cols-12">
                                                    <h5 class="card-title mb-0"
                                                        style="color: <?= '#' . $color_front_end ?>;"><u>Vivências do
                                                            profissional</u></h5>
                                                </div>
                                                <div class="row-cols-12">
                                                    <div class="list-group list-group-flush">
                                                        <?php if (array_key_exists('experiences', $availableOther)): ?>
                                                            <?php foreach ($availableOther['experiences'] as $experience): ?>
                                                                <div class="list-group-item p-0">
                                                                    <div class="d-flex w-100 justify-content-between">
                                                                        <p class="professional_experience mb-0"><?= $experience ?></p>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="d-none d-md-block card flex-fill" style="border-width: 0;">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($indexesOthers % 2 == 1): ?>
                            </div>
                        <?php endif; ?>
                        <?php $indexesOthers++; ?>
                    <?php endforeach; ?>

                    <br>

                    <div class="row">
                        <div class="col text-end col-md-12">
                            <div class="pagination" style="margin-top: 0 !important;">

                                <?php if ($page2 > 1): ?>
                                    <a href="<?= $url ?>&p=<?= $page2 - 1 ?>" style="margin-right: 10px;">Anterior</a>
                                <?php endif; ?>

                                <?= $minPage2 > 1 ? ' ... ' : '' ?>

                                <?php for ($i = $minPage2; $i < $page2; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <a role="button" style="margin-right: 10px;"><?= $page2 ?></a>

                                <?php for ($i = $page2 + 1; $i <= $maxPage2; $i++): ?>
                                    <a href="<?= $url ?>&p=<?= $i ?>" style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                                <?= $maxPage2 < $totalPages2 ? ' ... ' : '' ?>

                                <?php if ($page2 < $totalPages2): ?>
                                    <a href="<?= $url ?>&p=<?= $page2 + 1 ?>" style="margin-right: 10px;">Próxima</a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <h5 class="text-center">Nenhum hospital, farmácia ou UPA próximo a esta localidade.</h5>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div id="modal_view_profile" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header pb-0">
                    <h4 class="modal-title w-100" style="font-weight: bold; color: <?= '#' . $color_front_end ?>;"><span
                                id="profile_name" class="profile_input"></span></h4>
                    <div class="col-auto g-0">
                        <button class="btn btn_solicitar_contato" style="border-radius: 0 !important; box-shadow: none;"
                                title="Se deseja que o fornecedor te contate, acione este botão."
                                data-bs-toggle="tooltip" data-placement="bottom"
                                onclick="send_email_to_professional(0)">
                        </button>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="img w-100 vh-100"></div>
                    <div class="d-none">
                        <div class="row">
                            <div class="col-auto">
                                <div class="nav flex-column nav-pills" id="myTab" role="tablist"
                                     aria-orientation="vertical">
                                    <button class="nav-link btn-primary text-white rounded-0 active" id="nav_photo_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_photo" type="button" role="tab"
                                            aria-controls="nav_photo" aria-selected="true">Foto
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_personal_data_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_personal_data" type="button"
                                            role="tab" aria-controls="nav_personal_data" aria-selected="false">Dados
                                        pessoais
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_contact_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_contact" type="button" role="tab"
                                            aria-controls="nav_contact" aria-selected="false">Contato
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_references_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_references" type="button"
                                            role="tab" aria-controls="nav_references" aria-selected="false">Referências
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_acting_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_acting" type="button" role="tab"
                                            aria-controls="nav_acting" aria-selected="false">Atuação
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_specialties_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_specialties" type="button"
                                            role="tab" aria-controls="nav_specialties" aria-selected="false">
                                        Especialidades
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_training_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_training" type="button"
                                            role="tab" aria-controls="nav_training" aria-selected="false">Formação
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_experiences_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_experiences" type="button"
                                            role="tab" aria-controls="nav_experiences" aria-selected="false">
                                        Experiências
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_preferences_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_preferences" type="button"
                                            role="tab" aria-controls="nav_preferences" aria-selected="false">
                                        Preferências
                                    </button>
                                    <button class="nav-link btn-primary text-white rounded-0" id="nav_restrictions_tab"
                                            data-bs-toggle="pill" data-bs-target="#nav_restrictions" type="button"
                                            role="tab" aria-controls="nav_restrictions" aria-selected="false">Restrições
                                    </button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="tab-content border" id="myTabContent"
                                     style="height: 400px; overflow-y: auto;">
                                    <div class="tab-pane fade show active" id="nav_photo" role="tabpanel"
                                         aria-labelledby="nav_photo_tab" tabindex="0">
                                        <div class="row">
                                            <div class="col">
                                                <div class="card border-0 text-center h-100 m-3 bg-transparent border-0">
                                                    <img src="assets/uploads/no-photo.jpg"
                                                         class="card-img m-auto rounded-circle border img-fluid"
                                                         alt="assets/uploads/no-photo.jpg"
                                                         style="width: 10rem; height: 10rem; object-fit: cover; border-color: #17435E !important;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_personal_data" role="tabpanel"
                                         aria-labelledby="nav_personal_data_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <div class="card-text"
                                                     style="word-break: break-all;">Registro profissional:
                                                    <span id="profile_professional_registration"
                                                          class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">Órgão
                                                    regulamentador:
                                                    <span id="profile_regulatory_body" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">Estado:
                                                    <span id="profile_state" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">Cidade:
                                                    <span id="profile_city" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">Bairro:
                                                    <span id="profile_neighborhood" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">CEP:
                                                    <span id="profile_zip_code" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">ID:
                                                    <span id="profile_id" class="profile_input"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_contact" role="tabpanel"
                                         aria-labelledby="nav_contact_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <div class="card-text" style="word-break: break-all;">Telefone
                                                    (WhatsApp):
                                                    <span id="profile_phone_2" class="profile_input"></span>
                                                </div>
                                                <br>
                                                <div class="card-text" style="word-break: break-all;">E-mail:
                                                    <span id="profile_email_2" class="profile_input"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_references" role="tabpanel"
                                         aria-labelledby="nav_references_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <div class="card-text mb-1" style="word-break: break-all;">Nome para
                                                    contato:
                                                    <span id="references_name" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">
                                                    Telefone/WhatsApp:
                                                    <span id="references_phone" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">E-mail:
                                                    <span id="references_email" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Período de
                                                    trabalho:
                                                    <span id="references_period" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Atividades
                                                    realizadas:
                                                    <span id="references_description" class="profile_input"></span>
                                                </div>
                                                <hr>
                                                <div class="card-text mb-1" style="word-break: break-all;">Nome para
                                                    contato:
                                                    <span id="references_name_2" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">
                                                    Telefone/WhatsApp:
                                                    <span id="references_phone_2" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">E-mail:
                                                    <span id="references_email_2" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Período de
                                                    trabalho:
                                                    <span id="references_period_2" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Atividades
                                                    realizadas:
                                                    <span id="references_description_2" class="profile_input"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_acting" role="tabpanel"
                                         aria-labelledby="nav_acting_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_acting"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_specialties" role="tabpanel"
                                         aria-labelledby="nav_specialties_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_specialties"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_training" role="tabpanel"
                                         aria-labelledby="nav_training_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_courses">Nossos entes
                                                    idosos merecem toda nossa atenção, carinho, cuidado e atenção.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_experiences" role="tabpanel"
                                         aria-labelledby="nav_experiences_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_experiences">Nossos entes
                                                    idosos merecem toda nossa atenção, carinho, cuidado e atenção.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_preferences" role="tabpanel"
                                         aria-labelledby="nav_preferences_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_preferences"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav_restrictions" role="tabpanel"
                                         aria-labelledby="nav_restrictions_tab" tabindex="0">
                                        <div class="card border-0 mb-3">
                                            <div class="card-body">
                                                <p class="card-text profile_input" id="profile_restrictions">Lorem ipsum
                                                    dolor sit amet, consectetur adipiscing elit. Praesent fringilla,
                                                    mauris
                                                    non hendrerit efficitur, leo justo tincidunt elit, vel vehicula
                                                    risus
                                                    leo at ipsum.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-block">
                        <div class="row">
                            <div class="col">
                                <div class="row row-cols-1">
                                    <div class="col-12 col-md-5 mt-3">
                                        <div class="card h-100 mb-3 bg-transparent border-0 align-items-center">
                                            <img src="assets/uploads/no-photo.jpg"
                                                 class="card-img rounded-circle border img-fluid"
                                                 alt="assets/uploads/no-photo.jpg"
                                                 style="width: 10rem; height: 10rem; object-fit: cover; border-color: #17435E !important;">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Dados pessoais</h5>
                                                <span class="card-text" style="word-break: break-all;">Registro profissional: <span
                                                            id="profile_professional_registration_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">Órgão regulamentador: <span
                                                            id="profile_regulatory_body_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">Estado: <span
                                                            id="profile_state_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">Cidade: <span
                                                            id="profile_city_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">Bairro: <span
                                                            id="profile_neighborhood_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">CEP: <span
                                                            id="profile_zip_code_2"
                                                            class="profile_input"></span>
                                            </span>
                                                <br>
                                                <span class="card-text" style="word-break: break-all;">ID: <span
                                                            id="profile_id_2"
                                                            class="profile_input"></span>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Contato</h5>
                                                <p class="card-text" style="word-break: break-all;">Fone/Whats: <span
                                                            id="profile_phone"
                                                            class="profile_input"></span>
                                                </p>
                                                <p class="card-text" style="word-break: break-all;">E-mail: <span
                                                            id="profile_email"
                                                            class="profile_input"></span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Referências</h5>
                                                <div class="card-text mb-1" style="word-break: break-all;">Nome para
                                                    contato:
                                                    <span id="references_name_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">
                                                    Telefone/WhatsApp:
                                                    <span id="references_phone_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">E-mail:
                                                    <span id="references_email_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Período de
                                                    trabalho:
                                                    <span id="references_period_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Atividades
                                                    realizadas:
                                                    <span id="references_description_sm" class="profile_input"></span>
                                                </div>
                                                <hr>
                                                <div class="card-text mb-1" style="word-break: break-all;">Nome para
                                                    contato:
                                                    <span id="references_name_2_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">
                                                    Telefone/WhatsApp:
                                                    <span id="references_phone_2_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">E-mail:
                                                    <span id="references_email_2_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Período de
                                                    trabalho:
                                                    <span id="references_period_2_sm" class="profile_input"></span>
                                                </div>
                                                <div class="card-text mb-1" style="word-break: break-all;">Atividades
                                                    realizadas:
                                                    <span id="references_description_2_sm" class="profile_input"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Atuação</h5>
                                                <p class="card-text profile_input" id="profile_acting_2"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Especialidades</h5>
                                                <p class="card-text profile_input" id="profile_specialties_2"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Formação</h5>
                                                <p class="card-text profile_input" id="profile_courses_2">Nossos entes
                                                    idosos merecem toda nossa atenção, carinho, cuidado e atenção.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Experiências</h5>
                                                <p class="card-text profile_input" id="profile_experiences_2">Nossos
                                                    entes idosos merecem toda nossa atenção, carinho, cuidado e
                                                    atenção.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card h-100 rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Preferências</h5>
                                                <p class="card-text profile_input" id="profile_preferences_2"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!--<div class="col-12 col-md-4">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="col-6 col-xs-offset-6 col-md-4 col-md-offset-0 pb-4">
                                            <img src="../assets/uploads/cuidador-adultos1.jpg" class="card-img"
                                                 alt="../assets/uploads/no-photo.jpg">
                                        </div>
                                        <div class="col profile_input mb-3" id="profile_video">
                                            <div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/=0"
                                                        allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Especialidades</h5>
                                                <div class="list-group list-group-flush profile_input" id="profile_services">
                                                    <div class="list-group-item">
                                                        <div class="d-flex w-100 justify-content-between">
                                                            <h6>Serviço 1</h6>
                                                        </div>
                                                    </div>
                                                    <div class="list-group-item">
                                                        <div class="d-flex w-100 justify-content-between">
                                                            <h6>Serviço 2</h6>
                                                        </div>
                                                    </div>
                                                    <div class="list-group-item">
                                                        <div class="d-flex w-100 justify-content-between">
                                                            <h6>Serviço 3</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>-->
                            <div class="col-12 col-md">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Restrições</h5>
                                                <p class="card-text profile_input" id="profile_restrictions_2">Lorem
                                                    ipsum
                                                    dolor sit amet, consectetur adipiscing elit. Praesent fringilla,
                                                    mauris
                                                    non hendrerit efficitur, leo justo tincidunt elit, vel vehicula
                                                    risus
                                                    leo at ipsum.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <!--<div class="col-12">
                                        <div class="card rounded mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title">Avaliações</h5>
                                                <p class="card-text profile_input" id="profile_assessments">Nossos entes idosos
                                                    merecem toda nossa atenção, carinho, cuidado e atenção.</p>
                                            </div>
                                        </div>
                                    </div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <!--                    <button type="button" class="btn btn-primary" onclick="send_email_to_professional(52)">Solicitar-->
                    <!--                        contato-->
                    <!--                    </button>-->
                    <button class="btn btn_solicitar_contato" style="border-radius: 0 !important; box-shadow: none;"
                            title="Se deseja que o fornecedor te contate, acione este botão."
                            data-bs-toggle="tooltip" data-placement="bottom"
                            onclick="send_email_to_professional(0)">
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div id="modal_view_product" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header pb-1">
                    <h4 class="modal-title" style="font-weight: bold; color: <?= '#' . $color_front_end ?>;"><span
                                id="product_company" class="profile_input"></span></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="row">
                        <div id="product_photo" class="col align-self-end">Produtos</div>
                        <div class="col text-end">
                            <button class="btn btn_solicitar_contato"
                                    style="border-radius: 0 !important; box-shadow: none;"
                                    title="Se deseja que o fornecedor te contate, acione este botão."
                                    data-bs-toggle="tooltip" data-placement="bottom"
                                    onclick="send_email_to_professional(0)">
                            </button>
                        </div>
                    </div>
                    <div class="row px-3 pb-3">
                        <div class="col mt-3 p-0 border rounded-lg">
                            <nav class="nav flex-column nav-pills" id="product_list"
                                 style="max-height: 768px; overflow-y: scroll;">
                            </nav>
                        </div>
                        <!--<div class="col-12 col-md mt-3 p-0">
                            <div class="tab-content" id="product_content">
                                <div class="tab-pane show active" id="v-pills-home" role="tabpanel"
                                     aria-labelledby="v-pills-home-tab">
                                </div>
                            </div>
                        </div>-->
                    </div>

                </div>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script>
        $('.date').inputmask({
            alias: 'datetime',
            inputFormat: 'dd/mm/yyyy',
            placeholder: 'dd/mm/aaaa',
            showMaskOnHover: false,
            showMaskOnFocus: false
        });

        $('#search_professional').on('change', function () {
            $('#select_profissional, #list_profissionais').show();
            $('#select_produto, #select_servico, #select_outro, #list_produtos, #list_servicos, #list_outros').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'contratar-cuidador.php' ?>');
        });

        $('#search_product').on('change', function () {
            $('#select_produto, #list_produtos').show();
            $('#select_profissional, #select_servico, #select_outro, #list_profissionais, #list_servicos, #list_outros').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'encontrar-produto-servico.php' ?>');
        });

        $('#search_service').on('change', function () {
            $('#select_servico, #list_servicos').show();
            $('#select_profissional, #select_produto, #select_outro, #list_profissionais, #list_produtos, #list_outros').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'encontrar-produto-servico.php' ?>');
        });

        $('#search_other').on('change', function () {
            $('#select_outro, #list_outros').show();
            $('#select_profissional, #select_produto, #select_servico, #list_profissionais, #list_produtos, #list_servicos').hide();
            $('#busca_oportunidades').prop('action', '<?= BASE_URL . 'contratar-cuidador.php' ?>');
        });


        function get_available_professional(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/getAvailableProfessional' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('.profile_input').html('');
                    $('#modal_view_profile .modal-body img').prop('src', '<?= BASE_URL . 'assets/uploads/no-photo.jpg'?>');
                },
                success: function (json) {
                    $('#profile_name').html(json.name);
                    $('#modal_view_profile .btn_solicitar_contato, #modal_view_product .btn_solicitar_contato').attr('onclick', 'send_email_to_professional(' + id + ')');

                    if (json.photo) {
                        $('#modal_view_profile .modal-body img').prop('src', '<?= BASE_URL . 'assets/uploads/'?>' + json.photo);
                    } else {
                        $('#modal_view_profile .modal-body img').prop('src', '<?= BASE_URL . 'assets/uploads/no-photo.jpg'?>');
                    }

                    if (json.video) {
                        $('#profile_video').html('<video width="100%" height="190" controls>' +
                            '<source src="assets/uploads/' + json.video + '">' +
                            'Your browser does not support the video tag.' +
                            '</video>');
                    } else {
                        $('#profile_video').html('<div class="embed-responsive embed-responsive-16by9">' +
                            '<iframe class="embed-responsive-item" src="https://www.youtube.com/embed/=0" allowfullscreen></iframe>' +
                            '</div>');
                    }

                    if (json.references) {
                        $('#references_name, #references_name_sm').html(json.references.name);
                        $('#references_phone, #references_phone_sm').html(json.references.phone);
                        $('#references_email, #references_email_sm').html(json.references.email);
                        $('#references_period, #references_period_sm').html(json.references.period);
                        $('#references_description, #references_description_sm').html(json.references.description);
                        $('#references_name_2, #references_name_2_sm').html(json.references.name_2);
                        $('#references_phone_2, #references_phone_2_sm').html(json.references.phone_2);
                        $('#references_email_2, #references_email_2_sm').html(json.references.email_2);
                        $('#references_period_2, #references_period_2_sm').html(json.references.period_2);
                        $('#references_description_2, #references_description_2_sm').html(json.references.description_2);
                    }

                    if (json.acting) {
                        $('#profile_acting, #profile_acting_2').html(json.acting);
                    } else {
                        $('#profile_acting, #profile_acting_2').html('<span class="text-muted">Não há atuações</span>');
                    }

                    if (json.specialties) {
                        $('#profile_specialties, #profile_specialties_2').html(json.specialties);
                    } else {
                        $('#profile_specialties, #profile_specialties_2').html('<span class="text-muted">Não há especialidades</span>');
                    }

                    // $.each(json.specialties, function (i, v) {
                    //     $('#profile_services, #profile_services_2').append('<div class="list-group-item py-0">' +
                    //         '<div class="d-flex w-100 justify-content-between" style="word-break: break-all;">' +
                    //         v.name +
                    //         '</div>' +
                    //         '</div>');
                    // });

                    if (json.courses) {
                        $('#profile_courses, #profile_courses_2').html(json.courses);
                    } else {
                        $('#profile_courses, #profile_courses_2').html('<span class="text-muted">Não há cursos/formações</span>');
                    }

                    if (json.experiences) {
                        $('#profile_experiences, #profile_experiences_2').html(json.experiences);
                    } else {
                        $('#profile_experiences, #profile_experiences_2').html('<span class="text-muted">Não há experiências/vivências</span>');
                    }

                    if (json.preferences) {
                        $('#profile_preferences, #profile_preferences_2').html(json.preferences);
                    } else {
                        $('#profile_preferences, #profile_preferences_2').html('<span class="text-muted">Não há preferências</span>');
                    }


                    $('#profile_phone, #profile_phone_2').html(json.phone);
                    $('#profile_email, #profile_email_2').html(json.email);
                    $('#profile_professional_registration, #profile_professional_registration_2').html(json.professional_registration);
                    $('#profile_regulatory_body, #profile_regulatory_body_2').html(json.regulatory_body);
                    $('#profile_city, #profile_city_2').html(json.city_name);
                    $('#profile_state, #profile_state_2').html(json.state_name);
                    $('#profile_neighborhood, #profile_neighborhood_2').html(json.neighborhood);
                    $('#profile_zip_code, #profile_zip_code_2').html(json.zip_code);
                    $('#profile_id, #profile_id_2').html(json.id);

                    if (json.restrictions) {
                        $('#profile_restrictions, #profile_restrictions_2').html(json.restrictions);
                    } else {
                        $('#profile_restrictions, #profile_restrictions_2').html('<span class="text-muted">Não há restrições</span>');
                    }

                    $('#modal_view_profile').modal('show');
                }
            });
        }


        function send_email_to_professional(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/sendEmailToProfessional' ?>',
                type: 'POST',
                data: {id: id},
                datatype: 'json',
                success: function (json) {
                    if (json.status) {
                        alert(json.message);
                    } else {
                        alert(json.message ? json.message : 'O e-mail não pôde ser enviado.');
                    }
                },
                error: function (event, jqxhr, settings, thrownError) {
                    alert("Erro AJAX:", thrownError, settings);
                    // alert('Erro ao enviar o e-mail.');
                }
            });
        }


        function send_email_to_supplier(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/sendEmailToSupplier' ?>',
                type: 'POST',
                data: {id: id},
                datatype: 'json',
                success: function ({status, error}) {
                    if (status) {
                        alert('Solicitação enviada com sucesso!');
                    } else {
                        alert(error ? error : 'A solicitação não pôde ser enviada.');
                    }
                },
                error: function (event, jqxhr, settings, thrownError) {
                    alert("Erro AJAX:", thrownError, settings);
                    // alert('Erro ao enviar o e-mail.');
                }
            });
        }


        function get_available_product_service(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/getAvailableProducts' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('.product_input').html('');
                    $('#modal_view_product .modal-body img').prop('src', '<?= BASE_URL . 'assets/uploads/no-photo.jpg'?>');
                },
                success: function (json) {
                    $('#product_company').html(json.company);
                    $('#product_list, #product_content').html('');
                    $('#product_company_id').attr({
                        onclick: (json.company_id === null ? 'javascript:void(0);' : 'send_email_to_supplier(' + json.company_id + ');'),
                        disabled: json.company_id === null
                    });
                    $.each(json.products, function (i, product) {
                        let photo = '<img src="' + '<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>' + '" alt="No-photo">';
                        if (json.photo) {
                            photo = '<img src="' + '<?= BASE_URL . 'assets/uploads/' ?>' + json.photo + '" alt="' + json.photo + '">';
                        }
                        let nav = '<a href="#" class="nav-link' + (i === 0 ? ' active' : '') + ' border-bottom border-2" id="v-pills-' + i + '-tab" data-bs-toggle="pill" data-bs-target="#v-pills-' + i + '" role="tab" aria-controls="v-pills-' + i + '" aria-selected="true">' + product.name + '</a>';
                        let content = '<div class="tab-pane' + (i === 0 ? ' show active' : '') + '" id="v-pills-' + i + '" role="tabpanel" aria-labelledby="v-pills-' + i + '-tab">' +
                            '<div class="card rounded-lg"><div class="card-header text-center">' +
                            '<img src="<?= BASE_URL ?>assets/uploads/' + product.photo + '" class="card-img-top w-auto" alt="Sem imagem">' +
                            '</div><div class="card-body p-3">' +
                            '<p class="card-text">' + (product.meta_description === null ? '<span class="text-muted">Sem descrição</span>' : product.meta_description) + '</p>' +
                            '</div>' +
                            '</div>' +
                            '</div>';
                        $('#product_photo').html(photo);
                        $('#product_list').append(nav);
                        $('#product_content').append(content);
                    })

                    $('#modal_view_product').modal('show');
                }
            });
        }


        function search_cities_professionals() {
            let uf = $('#state_code').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCitiesByName' ?>',
                type: 'GET',
                data: {uf: uf},
                beforeSend: function () {
                    $('#state_code, #city_name').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#city_name').html(cities);
                },
                complete: function () {
                    $('#state_code, #city_name').prop('disabled', false);
                }
            });
        }


        function fill_via_localization() {
            $.get('https://ipinfo.io/json', function (response) {
                $.ajax({
                    url: '<?= BASE_URL . 'User.php/getLocalization' ?>',
                    type: 'POST',
                    data: response,
                    beforeSend: function () {
                        $('#state_code, #city_name').prop('disabled', true);
                    },
                    success: function ({state_code, allCities, city_name}) {
                        $('#state_code').val(state_code);
                        $('#city_name').html(allCities).val(city_name);
                    },
                    complete: function () {
                        $('#state_code, #city_name').prop('disabled', false);
                    }
                });
            });
        }

    </script>

<?php require_once('footer.php'); ?>