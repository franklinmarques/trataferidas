<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */

if (empty($_SESSION['user']['id'])) {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id']]);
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


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_photo = $row['search_photo'] ?? '';
$color_front_end = $row['color_front_end'] ?? '000';

$languageList = [
    'af' => 'Africâner',
    'ar' => 'Arábico',
    'az' => 'Azerbaijano',
    'bg' => 'Búlgaro',
    'bn' => 'Bengali',
    'bs' => 'Bósnio',
    'ca' => 'Catalão',
    'cs' => 'Tcheco',
    'cy' => 'Galês',
    'da' => 'Dinamarquês',
    'de' => 'Alemão',
    'el' => 'Grego',
    'en' => 'Inglês',
    'eo' => 'Esperanto',
    'es' => 'Espanhol',
    'et' => 'Estoniano',
    'eu' => 'Basco',
    'fa' => 'Persa',
    'fi' => 'Finlandês',
    'fo' => 'Faroês',
    'fr' => 'Francês',
    'gl' => 'Galego',
    'gn' => 'Guarani',
    'gu' => 'Guzerate',
    'he' => 'Hebraico',
    'hi' => 'Hindi',
    'hr' => 'Croata',
    'hu' => 'Húngaro',
    'id' => 'Indonésio',
    'is' => 'Islandês',
    'it' => 'Italiano',
    'ja' => 'Japonês',
    'ka' => 'Georgiano',
    'km' => 'Khmer',
    'ko' => 'Coreano',
    'ku' => 'Curdo',
    'la' => 'Latin',
    'lt' => 'Lituano',
    'lv' => 'Letão',
    'mk' => 'Macedônio',
    'mn' => 'Mongol',
    'ms' => 'Malaio',
    'nl' => 'Flamengo',
    'no' => 'Norueguês',
    'oc' => 'Occitano',
    'pl' => 'Polonês',
    'pt' => 'Português',
    'ro' => 'Romeno',
    'ru' => 'Russo',
    'si' => 'Cingalês',
    'sk' => 'Eslovaco',
    'sl' => 'Esloveno',
    'sq' => 'Albanês',
    'sr' => 'Sérvio',
    'sv' => 'Sueco',
    'th' => 'Tailandês',
    'tr' => 'Turco',
    'tt' => 'Tártaro',
    'ug' => 'Uigur',
    'uk' => 'Ucraniano',
    'uz' => 'Uzbeque',
    'vi' => 'Vietnamita',
    'zh' => 'Chinês',
    'cmn' => 'Mandarin'
];
sort($languageList);

$months = [
    '01' => 'Janeiro',
    '02' => 'Fevereiro',
    '03' => 'Março',
    '04' => 'Abril',
    '05' => 'Maio',
    '06' => 'Junho',
    '07' => 'Julho',
    '08' => 'Agosto',
    '09' => 'Setembro',
    '10' => 'Outubro',
    '11' => 'Novembro',
    '12' => 'Dezembro'
];
$optionMonths = '<option value="">Selecione...</option>' . "\n";
foreach ($months as $month => $monthName) {
    $optionMonths .= '<option value="' . $month . '">' . $monthName . '</option>' . "\n";
}


$statement = $pdo->prepare('SELECT offer_category_name FROM tbl_offer_category ORDER BY offer_category_name ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$categoryOffers = array_column($result, 'offer_category_name');


$statement = $pdo->prepare("SELECT s.product_name
                                    FROM (SELECT offer_category_id, product_name
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(keywords, ',', 1) AS product_name
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 2), ',', -1) AS product_name
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 3), ',', -1) AS product_name
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 4), ',', -1) AS product_name
                                          FROM tbl_offers) s
                                    LEFT JOIN tbl_offer_category t ON t.offer_category_id = s.offer_category_id
                                    WHERE s.product_name IS NOT NULL
                                    GROUP BY s.product_name
                                    ORDER BY s.product_name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$productOffers = array_column($result, 'product_name');

$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = ['' => 'U.F.'] + array_column($result, 'state_code', 'state_code');


$statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$_SESSION['user']['state_id']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = ['' => 'Cidade'] + array_column($result, 'city_name', 'city_name');


$statement = $pdo->prepare("SELECT * FROM tbl_curriculum_vitae WHERE user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT id, product_category, product_name, survey_status,
                                             DATE_FORMAT(request_date, '%d/%m/%Y') AS request_date
                                      FROM tbl_budgets 
                                      WHERE purchaser_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$budgets = [];
$surveyStatus = [
    'Requested' => 'Orçamento solicitado',
    'Available' => 'Orçamento disponível'
];
foreach ($result as $row) {
    $budgets[] = [
        $row['product_category'],
        $row['product_name'],
        $row['request_date'],
        $surveyStatus[$row['survey_status']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_budgeting(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm" onclick="delete_budgeting(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>'
    ];
}


$levelAcademicTraining = [
    '0' => 'Fundamental',
    '1' => 'Médio',
    '2' => 'Superior',
    '3' => 'Pós-Graduação',
    '4' => 'Mestrado',
    '5' => 'Doutorado'
];

$statusAcademicTraining = [
    '0' => 'Cursando',
    '1' => 'Concluído',
    '-1' => 'Trancado'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_academic_training WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$academicTraining = [];
foreach ($result as $row) {
    $academicTraining[] = [
        $row['institution_name'],
        $levelAcademicTraining[$row['level']] ?? null,
        implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
        implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
        $statusAcademicTraining[$row['status']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_academic_training(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_academic_training(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$levelLanguage = [
    '0' => 'Básico',
    '1' => 'Intermediário',
    '2' => 'Avançado',
    '3' => 'Fluente'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_languages WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$language = [];
foreach ($result as $row) {
    $language[] = [
        $languageList[$row['language']] ?? null,
        $levelLanguage[$row['level']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_language(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_language(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$statement = $pdo->prepare("SELECT name FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name');


$cg_value = '';

$kw = $_REQUEST['kw'] ?? null;
$ka = $_REQUEST['ka'] ?? null;
$sp = $_REQUEST['sp'] ?? null;
$tp = $_REQUEST['tp'] ?? null;

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a 
                                      INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                      WHERE b.name=? ORDER BY a.name ASC");
$statement->execute([$ka]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationsList = array_column($result, 'name');


if (!isset($_REQUEST['ka'])) {
    $_REQUEST['ka'] = '';
}
if (!isset($_REQUEST['sp'])) {
    $_REQUEST['sp'] = '';
}
if (!isset($_REQUEST['tp'])) {
    $_REQUEST['tp'] = '';
}
if (!isset($_REQUEST['kw'])) {
    $_REQUEST['kw'] = '';
}
if (!isset($_REQUEST['p'])) {
    $_REQUEST['p'] = 1;
}
$limit = ($_REQUEST['p'] - 1) * 10;
$coursesPage = $_REQUEST['p'];


$sql = "SELECT a.*, b.name AS ka, c.name AS sp, d.photo, e.id AS requested,
               DATE_FORMAT(a.course_load, '%H:%i') AS f_course_load
        FROM tbl_courses a 
        INNER JOIN tbl_user d ON d.id = a.company_id
        LEFT JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id 
        LEFT JOIN tbl_courses_specializations c ON c.id = a.specialization_id 
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '{$_SESSION['user']['id']}'
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('{$sp}') = 0) 
                AND (a.type=? OR CHAR_LENGTH('{$tp}') = 0)
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp]);
$totalCoursesPages = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT {$limit}, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp]);
$courses = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <style>

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/compras2.jpg' ?>');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .headline {
            margin-top: -5px;
            margin-bottom: 20px;
            font-weight: 500;
            border-bottom: 1px solid #c5c5c5;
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

        #letter_offer label.btn-success {
            border-radius: 0;
        }

        .single-cv {
            border: 1px solid #ddd;
            background: #fff;
            padding: 5px;
        }

        table.dataTable thead {
            background: <?= '#' . $color_front_end ?>;
            color: #fff;
        }

        .table tbody i.fa {
            font-size: 15px;
        }

        .list-group-item {
            padding: .4rem 1.5rem;
            border: 0;
        }

        .list-group-item.active {
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        div.list-group a.free.active::before {
            position: absolute;
            content: '\47';
            font-family: Fontawesome sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a.free::before {
            position: absolute;
            content: '\47';
            font-family: Fontawesome sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?= '#' . $color_front_end ?>;
            padding: 0 8px;
        }

        div.list-group a.active::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?= '#' . $color_front_end ?>;
            padding: 0 8px;
        }

        div.single-cv small {
            font-size: 12px;
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        .tab-pane h2 {
            margin-top: 10px;
            margin-bottom: 30px;
        }

        form .btn-primary, form .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-radius: 0;
        }

        .checkbox-inline input[type="checkbox"], .radio-inline input[type="radio"] {
            margin: -10px 0 0 -20px;
        }

        .form-group textarea {
            height: auto;
        }

        .btn-default {
            -webkit-transition: all 0.4s ease;
            transition: all 0.4s ease;
            border-radius: 0;
            padding: 10px 20px;
        }

        .input-group-addon:first-child {
            border-radius: 0;
        }

        .table-responsive {
            margin-top: 15px;
            padding: 5px 0 15px;
        }

        #letter_offer label.btn {
            margin-bottom: 4px;
            padding: 0.25rem 0.5rem;;
        }

        #letter_offer label.btn-primary {
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.17rem;
            }

            .modal-dialog {
                padding-left: 5px;
                padding-right: 5px;
            }
        }

    </style>


    <div class="single-blog bg-area">
        <div class="container">
            <div class="row headline">
                <div class="col-12 col-sm">
                    <h3>Área do comprador</h3>
                </div>
                <div class="col-12 col-sm text-end">
                    <?php if ($userPage): ?>
                        <a href="<?= BASE_URL . $userPage ?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-long-arrow-left"></i> Área <?= $userLabel ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="single-cv">
                        <div class="d-block d-md-none">
                            <div class="row justify-content-around" style="font-size: 1.5rem;">
                                <a id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse" role="button"
                                   aria-expanded="false" aria-controls="list-tab"><i class="fa fa-caret-down"></i></a>
                                <small class="form-text">Serviço: G - Gratuito; $ - Pago</small>
                                <a id="btn_collapse_2" href="#list-tab" data-bs-toggle="collapse" role="button"
                                   aria-expanded="false" aria-controls="list-tab"><i class="fa fa-caret-up"></i></a>
                            </div>
                        </div>
                        <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                            <a id="id_tab_1" role="tab" aria-controls="tab_1"
                               class="list-group-item list-group-item-action free active" href="#tab_1"
                               data-bs-toggle="list">Solicitar cotação/orçamento</a>
                        </div>
                        <div class="text-center d-none d-md-block">
                            <small class="form-text">Serviço: G - Gratuito; $ - Pago</small>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="col-sm-9">
                    <div class="card">
                        <div class="card-body">

                            <div class="tab-content">

                                <div class="tab-pane active" id="tab_1">
                                    <div class="row justify-content-between">
                                        <h4 class="col-9 col-md text-nowrap">Cotações produtos</h4>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_budgeting();">
                                                <span class="d-none d-sm-block"><i class="fa fa-plus"></i> Cotar novo produto</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_budgets" class="table table-striped table-sm" width="100%">
                                            <thead>
                                            <tr>
                                                <th scope="col">Categoria</th>
                                                <th scope="col">Produto cotado</th>
                                                <th scope="col" nowrap>Data de solicitação</th>
                                                <th scope="col" nowrap>Status da pesquisa</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_budgeting" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Cotação de produto</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_budgeting" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="purchaser_id"
                                                        <input type="hidden" name="request_number"
                                                               value="<?= $_SESSION['user']['id'] ?? null ?>">
                                                        <div class="row">
                                                            <div class="col-12 col-md form-group">
                                                                <label for="category_offer">Selecione a categoria do
                                                                    produto desejado</label>
                                                                <select id="category_offer" name="product_category"
                                                                        class="form-select"
                                                                        onchange="search_products();">
                                                                    <option value="">Selecione a categoria</option>
                                                                    <?php foreach ($categoryOffers as $category): ?>
                                                                        <option value="<?= $category ?>"<?= $category === $cg_value ? ' selected' : '' ?>><?= $category ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-12 col-md align-self-center">
                                                                <label><strong>Como deseja receber os
                                                                        orçamentos?</strong></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                           name="form_of_receipt"
                                                                           id="form_of_receipt_email" value="Email"
                                                                           checked>
                                                                    <label class="form-check-label"
                                                                           for="form_of_receipt_email">Receber orçamento
                                                                        por e-mail</label>
                                                                    <label for="email_receipt"></label>
                                                                    <input type="text"
                                                                           class="form-control form-control-sm"
                                                                           name="email_receipt" id="email_receipt"
                                                                           placeholder="E-mail para receber proposta">
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio"
                                                                           name="form_of_receipt"
                                                                           id="form_of_receipt_contact" value="Contact">
                                                                    <label class="form-check-label"
                                                                           for="form_of_receipt_contact">Receber contato
                                                                        dos fornecedores</label>
                                                                    <label for="phone_receipt"></label>
                                                                    <input type="text"
                                                                           class="form-control form-control-sm"
                                                                           name="phone_receipt" id="phone_receipt"
                                                                           placeholder="Telefone para receber proposta">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-auto form-group">
                                                                <label>Primeira letra do nome do produto</label>
                                                                <div id="letter_offer"
                                                                     class="btn-toolbar btn-group-toggle"
                                                                     data-bs-toggle="buttons">
                                                                    <?php
                                                                    $letters = array_merge(['#'], range('A', 'Z'));
                                                                    foreach ($letters as $k => $letter): ?>
                                                                        <input type="radio"
                                                                               class="btn-check letter_offer" name="id"
                                                                               id="id_<?= $k ?>" autocomplete="off"
                                                                               value="<?= $letter ?>">
                                                                        <label class="btn btn-primary me-1"
                                                                               for="id_<?= $k ?>"><?= $letter ?></label>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md form-group">
                                                                <label for="product_offer"></label>
                                                                <select id="product_offer" class="form-select"
                                                                        name="product_name"
                                                                        onchange="$('#kw').val(this.value);">
                                                                    <option value="">Selecione o produto/palavra-chave
                                                                    </option>
                                                                    <?php foreach ($productOffers as $product): ?>
                                                                        <option value="<?= $product ?>"<?= $product === $kw ? ' selected' : '' ?>><?= $product ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-12 col-md form-group">
                                                                <label for="product_name_2"></label>
                                                                <input type="text" class="form-control"
                                                                       name="product_name_2"
                                                                       id="product_name_2"
                                                                       placeholder="Ou digite aqui o nome do produto">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md-2">
                                                                <label for="state_id">Estado</label>
                                                                <select name="state_id" id="state_id"
                                                                        class="form-select" onchange="search_cities();">
                                                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                                                        <option value="<?= $stateId ?>"<?= $_SESSION['user']['state_id'] === $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-10">
                                                                <label for="city_id">Cidade</label>
                                                                <select name="city_id" id="city_id" class="form-select">
                                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                                        <option value="<?= $cityId ?>"<?= $_SESSION['user']['city_id'] === $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="row">
                                                            <div class="col-12 col-md">
                                                                <label for="product_quantity">Quantidade de
                                                                    produtos</label>
                                                                <input type="text" class="form-control number"
                                                                       name="product_quantity" id="product_quantity"
                                                                       placeholder="Somente números">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md">
                                                                <label for="delivery_time">Prazo de entrega</label>
                                                                <input type="text" class="form-control text-center date"
                                                                       name="delivery_time" id="delivery_time"
                                                                       placeholder="dd/mm/aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md">
                                                                <label for="payment_conditions">Forma de
                                                                    pagamento</label>
                                                                <select name="payment_conditions"
                                                                        id="payment_conditions" class="form-select">
                                                                    <option value="Dinheiro">Dinheiro</option>
                                                                    <option value="Débito">Débito</option>
                                                                    <option value="Crédito">Crédito</option>
                                                                    <option value="Boleto (à vista)">Boleto (à vista)
                                                                    </option>
                                                                    <option value="Boleto (parcelas)">Boleto
                                                                        (parcelas)
                                                                    </option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-auto">
                                                                <label for="funds_available_for_purchase">Verba
                                                                    disponível para aquisição (opcional)</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text">$</span>
                                                                    </div>
                                                                    <input type="text" class="form-control money"
                                                                           name="funds_available_for_purchase"
                                                                           id="funds_available_for_purchase"
                                                                           maxlength="12">
                                                                </div>
                                                                <span class="help-block text-danger"></span><br>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="product_details"></label>
                                                                <textarea class="form-control" name="product_details"
                                                                          id="product_details"
                                                                          placeholder="Detalhes do produto desejado"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_budgeting();">
                                                        Adicionar à lista
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="tab_2">
                                    <div class="row">
                                        <h4 class="col">Encontre ofertas</h4>
                                    </div>
                                    <br>
                                    <form id="form_localization" class="form" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id'] ?? null ?>">
                                        <div class="row">
                                            <div class="col col-sm-2">
                                                <label for="zip_code">CEP*</label>
                                                <input type="text" class="form-control zip_code" name="zip_code"
                                                       id="zip_code"
                                                       value="<?= $curriculumVitae['zip_code'] ?? ($user['zip_code'] ?? '') ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col col-sm-3">
                                                <br>
                                                <button id="btn_find_zip_code" type="button"
                                                        class="btn btn-primary"
                                                        onclick="find_zip_code()"><i class="fa fa-search"></i> Buscar
                                                    CEP
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label for="address">Endereço*</label>
                                                <input type="text" class="form-control" name="address" id="address"
                                                       value="<?= $curriculumVitae['address'] ?? '' ?>"
                                                       placeholder="Logradouro (rua, avenida, travessa, etc)">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-2">
                                                <label for="number">Número</label>
                                                <input type="text" class="form-control number" name="number" id="number"
                                                       value="<?= $curriculumVitae['number'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-4">
                                                <label for="complement">Complemento</label>
                                                <input type="text" class="form-control" name="complement"
                                                       id="complement"
                                                       value="<?= $curriculumVitae['complement'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label for="district">Bairro</label>
                                                <input type="text" class="form-control" name="district" id="district"
                                                       value="<?= $curriculumVitae['district'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-6">
                                                <label for="city">Cidade*</label>
                                                <input type="text" class="form-control" name="city" id="city"
                                                       value="<?= $curriculumVitae['city'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label for="state">Estado*</label>
                                                <input type="text" class="form-control" name="state" id="state"
                                                       value="<?= $curriculumVitae['state'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-6">
                                                <label for="country">País*</label>
                                                <input type="text" class="form-control" name="country" id="country"
                                                       value="<?= $curriculumVitae['country'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4">
                                                <label for="phone_number">Telefone</label>
                                                <input type="text" class="form-control" name="phone_number"
                                                       id="phone_number"
                                                       value="<?= $curriculumVitae['phone_number'] ?? ($user['phone'] ?? '') ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-4">
                                                <label for="cell_phone_number">Celular</label>
                                                <input type="text" class="form-control" name="cell_phone_number"
                                                       id="cell_phone_number"
                                                       value="<?= $curriculumVitae['cell_phone_number'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-4 align-self-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="whatsapp_notifications" id="whatsapp_notifications"
                                                           value="1"
                                                        <?= !empty($curriculumVitae['whatsapp_notifications']) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="whatsapp_notifications">
                                                        Notificações via WhatsApp
                                                    </label>
                                                </div>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_localization();">Salvar alterações
                                                </button>
                                            </div>
                                        </div>

                                    </form>
                                </div>

                                <div class="tab-pane" id="tab_4">
                                    <div class="row justify-content-between">
                                        <h4 class="col">Encontre serviços</h4>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#modal_job_offer"><i class="fa fa-plus"></i>
                                                Adicionar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_job_offer" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Instituição</th>
                                                <th scope="col">Nível</th>
                                                <th scope="col">Início</th>
                                                <th scope="col">Término</th>
                                                <th scope="col">Cursando</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_job_offer" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Adicionar oferta</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_job_offer" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="cv_user_id"
                                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id'] ?? null ?>">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="institution_name">Instituição</label>
                                                                <input type="text" class="form-control"
                                                                       name="institution_name" id="institution_name"
                                                                       placeholder="Nome da instituição">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <label for="level">Nível</label>
                                                                <input type="text" class="form-control" name="level"
                                                                       id="level" placeholder="Nível">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-6">
                                                                <label for="course">Curso</label>
                                                                <input type="text" class="form-control" name="course"
                                                                       id="course" placeholder="Nome do curso">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <label for="country2">País</label>
                                                                <input type="text" class="form-control" name="country"
                                                                       id="country2">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-4">
                                                                <label for="state2">Estado</label>
                                                                <input type="text" class="form-control" name="state"
                                                                       id="state2">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-4">
                                                                <label for="city2">Cidade</label>
                                                                <input type="text" class="form-control" name="city"
                                                                       id="city">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="start_month">Mês de início</label>
                                                                <select class="form-select" name="start_month"
                                                                        id="start_month">
                                                                    <?= $optionMonths ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col">
                                                                <label for="start_year">Ano de início</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="start_year" id="start_year"
                                                                       placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col">
                                                                <label for="end_month">Mês de término</label>
                                                                <select class="form-select" name="end_month"
                                                                        id="end_month">
                                                                    <?= $optionMonths ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col">
                                                                <label for="end_year">Ano de término</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="end_year" id="end_year" placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col">
                                                                <label for="status">Status</label>
                                                                <select name="status" id="status" class="form-select">
                                                                    <option value="0">Cursando</option>
                                                                    <option value="1">Concluído</option>
                                                                    <option value="-1">Trancado</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_job_offer();">
                                                        Adicionar à lista
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="tab_5">
                                    <div class="row">
                                        <h4 class="col">Aprimore seu perfil</h4>
                                    </div>
                                    <br>
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <form id="form_course" class="form align-items-end" action="" method="get"
                                                  autocomplete="on">
                                                <div class="row">
                                                    <div class="col-12 col-md form-group">
                                                        <label>
                                                            <select name="ka" class="form-select form-select-sm"
                                                                    onchange="filter_course_specialization(this);">
                                                                <option value="" <?= strlen($ka) == 0 ? 'selected' : ''; ?>>
                                                                    Selecione a área de conhecimento
                                                                </option>
                                                                <?php foreach ($coursesKnowledgeAreasList as $knowledgeArea): ?>
                                                                    <option value="<?= $knowledgeArea ?>"<?= $knowledgeArea === $ka ? ' selected' : '' ?>><?= $knowledgeArea ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </label>
                                                    </div>
                                                    <div class="col-12 col-md form-group">
                                                        <label>
                                                            <select name="sp" class="form-select form-select-sm">
                                                                <option value="" <?= strlen($sp) == 0 ? 'selected' : ''; ?>>
                                                                    Selecione o curso/especialização
                                                                </option>
                                                                <?php foreach ($coursesSpecializationsList as $specialization): ?>
                                                                    <option value="<?= $specialization ?>"<?= $specialization === $sp ? ' selected' : '' ?>><?= $specialization ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-md-4 form-group">
                                                        <label>
                                                            <select name="tp" class="form-select form-select-sm">
                                                                <option value="">Todas as modalidades</option>
                                                                <option value="Presencial">Presencial</option>
                                                                <option value="À distancia (EAD)">À distancia (EAD)
                                                                </option>
                                                                <option value="Semi-presencial">Semi-presencial</option>
                                                            </select>
                                                        </label>
                                                    </div>
                                                    <div class="col-12 col-md form-group">
                                                        <label>
                                                            <input type="text" name="kw"
                                                                   class="form-control form-control-sm"
                                                                   value="<?= $kw ?>"
                                                                   placeholder="Digite a palavra-chave ou nome">
                                                        </label>
                                                    </div>
                                                    <div class="col-12 col-md-auto form-group text-center">
                                                        <button id="btn_search_offer" class="btn btn-sm btn-secondary"
                                                                type="submit">
                                                            <i class="fa fa-search"></i> Procurar
                                                        </button>
                                                        <a class="btn btn-sm btn-secondary" href="?"><i
                                                                    class="fa fa-remove"></i> Limpar</a>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                    <br>


                                    <div class="row">
                                        <?php if ($courses == ''): ?>
                                            <div class="col-md-12" style="color: red;font-size: 18px;">
                                                Desculpe! Nenhum resultado foi encontrado.
                                            </div>
                                        <?php else: ?>
                                            <div class="col-md-12">

                                                <div class="grid-view">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <?php foreach ($courses as $course): ?>
                                                                <div class="card mb-2">
                                                                    <div class="row no-gutters">
                                                                        <div class="col-2">
                                                                            <?php if ($course['photo']): ?>
                                                                                <img src="assets/uploads/<?= $course['photo'] ?>"
                                                                                     class="card-img p-2 pt-4"
                                                                                     alt="...">
                                                                            <?php else: ?>
                                                                                <img src="assets/uploads/no-photo.jpg"
                                                                                     class="card-img p-2 pt-4"
                                                                                     alt="Sem imagem">
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        <div class="col-10">
                                                                            <div class="card-body">
                                                                                <div class="row justify-content-between">
                                                                                    <div class="col">
                                                                                        <h5 class="card-title"><?= $course['ka'] . ' - ' . $course['sp'] ?></h5>
                                                                                        <p class="card-text"><?= $course['description'] ?></p>
                                                                                        <div class="row justify-content-between">
                                                                                            <p class="card-text">Carga
                                                                                                horária: <?= $course['f_course_load'] ?>
                                                                                                h</p>
                                                                                            <p class="card-text">
                                                                                                Modalidade: <?= $course['type'] ?></p>
                                                                                            <p class="card-text">
                                                                                                Valor:
                                                                                                R$ <?= number_format($course['usual_value'], 2, ',', '.') ?></p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-auto">
                                                                                        <button class="btn btn-sm btn-outline-primary"
                                                                                                onclick="prepare_course_information_request(<?= $course['id'] ?>);">
                                                                                            <?php if ($course['requested']): ?>
                                                                                                <i class="fa fa-check text-success"></i>
                                                                                            <?php endif; ?>
                                                                                            Solicitar informações
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>


                                            <div class="col-md-12">
                                                <div class="pagination">

                                                    <?php if ($coursesPage > 1): ?>
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $coursesPage - 1 ?>"
                                                           style="margin-right:10px;">Anterior</a>
                                                    <?php endif; ?>


                                                    <?php if ($totalCoursesPages <= 10): ?>
                                                        <?php for ($i = 1; $i <= $totalCoursesPages; $i++): ?>
                                                            <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $i ?>"
                                                               style="margin-right: 10px;">
                                                                <?= $i ?>
                                                            </a>
                                                        <?php endfor; ?>
                                                    <?php elseif ($coursesPage <= 5): ?>
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $i ?>"
                                                               style="margin-right: 10px;">
                                                                <?= $i ?>
                                                            </a>
                                                        <?php endfor; ?>
                                                        ...
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $totalCoursesPages ?>"
                                                           style="margin-right: 10px;">
                                                            <?= $totalCoursesPages ?>
                                                        </a>
                                                    <?php elseif ($coursesPage > ($totalCoursesPages - 5)): ?>
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=1"
                                                           style="margin-right: 10px;">
                                                            1
                                                        </a>...
                                                        <?php $start_point = $totalCoursesPages - 5;
                                                        for ($i = $start_point; $i <= $totalCoursesPages; $i++): ?>
                                                            <a href="search-result.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $i ?>"
                                                               style="margin-right: 10px;">
                                                                <?= $i ?>
                                                            </a>
                                                        <?php endfor; ?>
                                                    <?php else: ?>
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=1"
                                                           style="margin-right: 10px;">
                                                            1
                                                        </a>...
                                                        <?php $m = 0;
                                                        $start_point = $coursesPage - 3;
                                                        for ($i = $start_point; ; $i++):
                                                            $m++;
                                                            if ($m > 7) {
                                                                break;
                                                            } ?>
                                                            <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $i ?>"
                                                               style="margin-right: 10px;">
                                                                <?= $i ?>
                                                            </a>...
                                                        <?php endfor; ?>
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $totalCoursesPages ?>"
                                                           style="margin-right: 10px;">
                                                            <?= $totalCoursesPages ?>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if ($coursesPage != $totalCoursesPages): ?>
                                                        <a href="about.php?ka=<?= strip_tags($_REQUEST['ka']) ?>&sp=<?= strip_tags($_REQUEST['sp']) ?>&tp=<?= strip_tags($_REQUEST['tp']) ?>&kw=<?= $_REQUEST['kw'] ?>&p=<?= $coursesPage + 1 ?>"
                                                           style="margin-right:10px;">Próxima</a>
                                                    <?php endif; ?>

                                                </div>
                                            </div>
                                        <?php endif; ?>


                                    </div>


                                    <div id="modal_course_information_request" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Quero informações e me matricular</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_course_information_request" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="course_id" value="">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="">Nome</label>
                                                                <input type="text" class="form-control" name="name">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="last_name">Sobrenome</label>
                                                                <input type="text" class="form-control"
                                                                       name="last_name" id="last_name">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="phone">Telefone/WhatsApp</label>
                                                                <input type="text" class="form-control" name="phone"
                                                                       id="phone">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="email">E-mail</label>
                                                                <input type="text" class="form-control" name="email"
                                                                       id="email">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-md--4">
                                                                <label for="zip_code2">CEP</label>
                                                                <input type="text" class="form-control zip_code"
                                                                       name="zip_code" id="zip_code2">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-md-5">
                                                                <label for="contact_type">Desejo ser contatado
                                                                    por</label>
                                                                <select class="form-select" name="contact_type"
                                                                        id="contact_type">
                                                                    <option value="">Indiferente</option>
                                                                    <option value="Phone">Telefone</option>
                                                                    <option value="Email">E-mail</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_course_information_request();">Enviar
                                                    </button>
                                                    <button type="button" class="btn btn-default"
                                                            data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script src="<?= BASE_URL ?>js/inputmask.js"></script>
    <script src="<?= BASE_URL ?>js/jquery.maskMoney.min.js"></script>

    <script>
        $(document).ready(function () {
            const search = document.location.search;
            if (search) {
                const tab = document.getElementById(search.replace('/#tab=', 'id_tab_'));
                if (tab) {
                    tab.click();
                }
            }
        });
    </script>

    <script>
        $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
        $('.zip_code').inputmask({mask: '99999-999', clearIncomplete: false});
        $('.date').inputmask({
            alias: 'datetime',
            inputFormat: 'dd/mm/yyyy',
            placeholder: 'dd/mm/aaaa',
            showMaskOnHover: false,
            showMaskOnFocus: false
        });
        $('.number').inputmask({mask: '999999999999', greedy: false, placeholder: ''});
        $('.year').inputmask({mask: '9999', greedy: false});
        $('.money').maskMoney({
            decimal: ',',
            thousands: '.'
        });
        $('#form_budgeting .money').maskMoney({
            allowZero: true,
            decimal: ',',
            thousands: '.'
        });


        function find_zip_code() {
            const zip_code = $('#tab_2 input[name="zip_code"]').val();
            if (zip_code.length === 0) {
                $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                $('#tab_2 form [name="zip_code"] + span.help-block').html('O CEP é obrigatório');
                return false;
            }
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/findZipCode' ?>',
                data: {zip_code: zip_code},
                type: 'GET',
                beforeSend: function () {
                    $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscando...').prop('disabled', true);
                },
                success: function (json) {
                    if (json.erro) {
                        $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                        $('#tab_2 form [name="zip_code"] + span.help-block').html(json.erro);
                    } else {
                        $('#zip_code_help').html('');
                        $.each(json, function (key, value) {
                            $('#tab_2 form [name="' + key + '"]').parent('.form-group').removeClass('has-error');
                            $('#tab_2 form [name="' + key + '"] ~ span.help-block').text('');
                            $('#tab_2 form [name="' + key + '"]').val(value);
                        });
                    }
                },
                complete: function () {
                    $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscar CEP').prop('disabled', false);
                }
            });
        }


        $('#table_budgets').DataTable({
            info: false,
            searching: false,
            data: <?= json_encode($budgets) ?>,
            columnDefs: [
                {
                    visible: false,
                    targets: [0, 3]
                },
                {
                    width: '50%',
                    targets: [0, 1]
                },
                {
                    className: 'text-center',
                    targets: [2, 3]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $('#table_job_offer').dataTable({
            searching: false,
            data: <?= json_encode($academicTraining) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center',
                    target: [1, 2, 3, 4]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });


        $('#table_product').dataTable({
            searching: false,
            data: <?= json_encode($language) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: [0]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        function add_budgeting() {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/newBudgeting' ?>',
                beforeSend: function () {
                    $('#form_budgeting')[0].reset();
                    $('#form_budgeting input[name="id"]').val('');
                    $('#form_budgeting span.help-block').text('');
                },
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_budgeting [name="request_number"]').val(json.request_number);
                        $('#form_budgeting [name="state_id"]').html(json.states).val(json.state_id);
                        $('#form_budgeting [name="city_id"]').html(json.cities).val(json.city_id);
                        $('#form_budgeting [name="form_of_receipt"][value="Email"]').prop('checked', true).trigger('change');
                        $("#form_budgeting .money").val('0,00');
                        $('#modal_budgeting').modal('show');
                    }
                }
            });
        }


        function edit_budgeting(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/getBudgeting' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_budgeting [name="state_id"]').html(json.states);
                        $('#form_budgeting [name="city_id"]').html(json.cities);
                        $.each(json, function (key, value) {
                            if ($('#form_budgeting [name="' + key + '"]').is(':checkbox') === false) {
                                $('#form_budgeting [name="' + key + '"]').val(value);
                            } else {
                                $('#form_budgeting [name="' + key + '"]').prop('checked', value === '1');
                            }
                            $('#form_budgeting [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#form_budgeting [name="form_of_receipt"]').trigger('change');
                        $('#modal_budgeting').modal('show');
                    }
                }
            });
        }


        let letter_offer = null;

        $('#category_offer').on('change', function () {
            $('.letter_offer').prop('checked', false);
            $('.letter_offer + label').removeClass('btn-success').addClass('btn-primary');
            // $('#letter_offer').find('label.active').removeClass('active').focusout();
            letter_offer = null;

            search_products();
        });


        $('.letter_offer').on('click', function () {
            $('.letter_offer + label').removeClass('btn-success').addClass('btn-primary');
            $('.letter_offer:checked + label').removeClass('btn-primary').addClass('btn-success');
            // $('#letter_offer label').removeClass('btn-success').addClass('btn-primary');
            // if (this === letter_offer) {
            //     $(this).prop('checked', false);
            //
            //     $('#letter_offer').find('label.active').removeClass('active').focusout();
            //     letter_offer = null;
            // } else {
            //     $('#letter_offer').find('label.active').addClass('btn-success').removeClass('btn-primary');
            //     letter_offer = this;
            // }
            search_products();
        });

        $('#form_budgeting [name="form_of_receipt"]').on('change', function () {
            $('#form_budgeting input[name="email_receipt"]').prop('disabled', this.value !== 'Email');
            $('#form_budgeting input[name="phone_receipt"]').prop('disabled', this.value !== 'Contact');
        });


        function search_products() {
            const lt = $('.letter_offer:checked').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchProducts' ?>',
                data: {
                    cg: $('#category_offer').val(),
                    lt: (lt === undefined ? null : lt)
                },
                type: 'GET',
                beforeSend: function () {
                    $('#letter_offer, #product_offer, #form_budgeting input[name="product_name"], .btn_offer').prop('disabled', true);
                },
                success: function (json) {
                    $('#product_offer').html(json.products).val(json.product);
                    $('#form_budgeting input[name="product_name"]').val($('#product_offer').val());
                },
                complete: function () {
                    $('#letter_offer, #product_offer, #form_budgeting input[name="product_name"], .btn_offer').prop('disabled', false);
                }
            });
        }


        function search_cities() {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/searchCities' ?>',
                data: {
                    uf: $('#form_budgeting select[name="state_id"]').val()
                },
                type: 'GET',
                beforeSend: function () {
                    $('#form_budgeting select[name="state_id"], #form_budgeting select[name="city_id"], .btn_offer').prop('disabled', true);
                },
                success: function (json) {
                    $('#form_budgeting select[name="city_id"]').html(json.cities);
                },
                complete: function () {
                    $('#form_budgeting select[name="state_id"], #form_budgeting select[name="city_id"], .btn_offer').prop('disabled', false);
                }
            });
        }


        function edit_job_offer(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getAcademicTraining' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_offer [name="' + key + '"]').val(value);
                            $('#form_job_offer [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_job_offer').modal('show');
                    }
                }
            });
        }


        function edit_product(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getLanguage' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_product [name="' + key + '"]').val(value);
                            $('#form_product [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_product').modal('show');
                    }
                }
            });
        }


        function save_identification() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/identification' ?>',
                data: $('#form_identification').serialize(),
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#form_identification .form-group').removeClass('has-error');
                    $('#form_identification span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_identification [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_identification [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }

        function save_localization() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/localization' ?>',
                data: $('#form_localization').serialize(),
                beforeSend: function () {
                    $('#form_localization .form-group').removeClass('has-error');
                    $('#form_localization span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_localization [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_localization [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_budgeting() {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/saveBudgeting' ?>',
                data: $('#form_budgeting').serialize(),
                beforeSend: function () {
                    $('#form_budgeting .form-group').removeClass('has-error');
                    $('#form_budgeting span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        if (json.status) {
                            alert(json.status);
                        }
                        $('#modal_budgeting').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_budgeting [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_budgeting [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_job_offer() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/academicTraining' ?>',
                data: $('#form_job_offer').serialize(),
                beforeSend: function () {
                    $('#form_job_offer .form-group').removeClass('has-error');
                    $('#form_job_offer span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_job_offer').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_offer [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_job_offer [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_product() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/language' ?>',
                data: $('#form_product').serialize(),
                beforeSend: function () {
                    $('#form_product .form-group').removeClass('has-error');
                    $('#form_product span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_product').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_product [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_product [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_professional_goals() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/professionalGoals' ?>',
                data: $('#form_professional_goals').serialize(),
                beforeSend: function () {
                    $('#form_professional_goals .form-group').removeClass('has-error');
                    $('#form_professional_goals span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_goals [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_professional_goals [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_social_media() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/socialMedia' ?>',
                data: $('#form_social_media').serialize(),
                beforeSend: function () {
                    $('#form_social_media .form-group').removeClass('has-error');
                    $('#form_social_media span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_social_media [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_social_media [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_additional_information() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/additionalInformation' ?>',
                data: $('#form_additional_information').serialize(),
                beforeSend: function () {
                    $('#form_additional_information .form-group').removeClass('has-error');
                    $('#form_additional_information span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_additional_information [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_additional_information [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function delete_vacancy_job(id) {
            if (confirm('Deseja excluir a experiência profissional da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteProfessionalExperience' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_budgeting(id) {
            if (confirm('Deseja excluir o orçamento solicitado da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Purchaser.php/deleteBudgeting' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_job_offer(id) {
            if (confirm('Deseja excluir o nível acadêmico da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteAcademicTraining' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_product(id) {
            if (confirm('Deseja excluir o idioma da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'UserCV.php/deleteLanguage' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function prepare_course_information_request(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/prepareCourseInformationRequest' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_course_information_request [name="' + key + '"]').val(value);
                            $('#form_course_information_request [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_course_information_request').modal('show');
                    }
                }
            });
        }


        function save_course_information_request() {
            $.ajax({
                url: '<?= BASE_URL . 'Purchaser.php/saveCourseInformationRequest' ?>',
                data: $('#form_course_information_request').serialize(),
                success: function (json) {
                    if (json.status) {
                        $('#modal_course_information_request').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_course_information_request [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_course_information_request [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function clear_search_course() {
            $('#form_course')[0].reset();
        }


        function filter_course_specialization(elem) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/filterCourseSpecialization' ?>',
                data: {'knowledge_area_id': elem.value},
                beforeSend: function () {
                    $(elem).prop('disabled', true);
                    $('#form_course [name="sp"]').prop('disabled', true);
                },
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_course [name="sp"]').html(json.specializations);
                    }
                },
                complete: function () {
                    $(elem).prop('disabled', false);
                    $('#form_course [name="sp"]').prop('disabled', false);
                }
            });
        }

    </script>

<?php require_once('footer.php'); ?>