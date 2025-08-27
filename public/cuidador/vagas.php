<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */

$tab = $_GET['tab'] ?? '1';

$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([1]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner = $row['banner'] ?? '';
$status = $row['status'] ?? '';


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_photo = $row['search_photo'] ?? '';
$color_front_end = $row['color_front_end'] ?? '';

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

$statement = $pdo->prepare("SELECT a.*, b.state_code, c.city_name,
                                             DATE_FORMAT(a.publication_date, '%d/%m/%Y') AS publication_date_de,
                                             (CASE a.status WHEN 1 THEN 'Aberta'
                                                            WHEN 2 THEN 'Fechada'
                                                            WHEN 3 THEN 'Processo seletivo'
                                                            WHEN 4 THEN 'Inativa'
                                                            END) AS status_label
                                      FROM tbl_job_vacancies a
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                      WHERE a.company_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobVacancies = [];
foreach ($result as $row) {
    $jobVacancies[] = [
        $row['publication_date_de'],
        $row['office'],
        '<button class="btn btn-info btn-sm" onclick="edit_job_vacancy(' . $row['vacancy_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_vacancy(' . $row['vacancy_id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>'
    ];
}


$statement = $pdo->prepare("SELECT a.*, c.city_name,
                                             DATE_FORMAT(a.publication_date, '%d/%m/%Y') AS publication_date_de,
                                             DATE_FORMAT(a.publication_date, '%d/%m') AS publication_day_month,
                                             (CASE a.status WHEN 1 THEN 'Aberta'
                                                            WHEN 2 THEN 'Fechada'
                                                            WHEN 3 THEN 'Processo seletivo'
                                                            WHEN 4 THEN 'Inativa'
                                                            END) AS status_label
                                      FROM tbl_job_exchanges a
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                      WHERE a.company_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobExchanges = [];
foreach ($result as $row) {
    $jobExchanges[] = [
        $row['publication_date_de'],
        $row['requested_professional'],
        $row['city_name'],
        '<button class="btn btn-info btn-sm" onclick="edit_job_exchange(' . $row['exchange_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_exchange(' . $row['exchange_id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>'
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

$statement = $pdo->prepare("SELECT a.*, b.offer_category_name,
                                            IF(a.product_type = 'Featured', IF(c.id, c.photo, NULL), a.photo) AS display_photo
                                      FROM tbl_offers a 
                                      LEFT JOIN tbl_offer_category b ON b.offer_category_id = a.offer_category_id
                                      LEFT JOIN tbl_offer_media c ON c.offer_id = a.id AND a.featured_media_type = 'Image'
                                      WHERE a.product_type = 'Offer' AND a.company_user_id=? 
                                      GROUP BY a.id");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobOffers = [];
foreach ($result as $row) {
    $jobOffers[] = [
        '<img src="assets/uploads/' . (strlen($row['display_photo']) > 0 ? $row['display_photo'] : 'no-photo.png') . '" height="42" width="42">',
        $row['product_name'],
        'R$ ' . number_format($row['usual_value'] ?? 0, 2, ',', '.'),
        'R$ ' . number_format($row['discount_value'] ?? 0, 2, ',', '.'),
        number_format($row['discount_percentage'] ?? 0, 1, ',', '.') . '%',
        '<button class="btn btn-info btn-sm" onclick="edit_job_offer(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_offer(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$statement = $pdo->prepare("SELECT a.*, b.offer_category_name,
                                            IF(a.featured_media_type = 'image', IF(c.id, c.photo, NULL), a.featured_thumb) AS display_photo
                                      FROM tbl_offers a 
                                      LEFT JOIN tbl_offer_category b ON b.offer_category_id = a.offer_category_id
                                      LEFT JOIN tbl_offer_media c ON c.offer_id = a.id AND a.featured_media_type = 'Image'
                                      WHERE a.product_type = 'Featured' AND a.company_user_id=? 
                                      GROUP BY a.id");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobOffersFeatured = [];
$productType = ['Featured' => 'Folheto/encarte', 'Offer' => 'Oferta'];
foreach ($result as $row) {
    $jobOffersFeatured[] = [
        '<img src="assets/uploads/' . (strlen($row['display_photo']) > 0 ? $row['display_photo'] : 'no-photo.png') . '" height="42" width="42">',
        $row['product_name'],
        $row['featured_publication_date'] ? date('d/m/Y', strtotime($row['featured_publication_date'])) : null,
        $row['featured_expiration_date'] ? date('d/m/Y', strtotime($row['featured_expiration_date'])) : null,
        '<button class="btn btn-info btn-sm" onclick="edit_job_offer(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_offer(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}

$statement = $pdo->prepare("SELECT a.*, b.offer_category_name,
                                            (CASE a.sponsored_media_type 
                                                  WHEN 'Banner' THEN a.sponsored_banner_1
                                                  WHEN 'Video' THEN a.sponsored_video_thumb
                                                  WHEN 'Url' THEN a.sponsored_url_thumb
                                                  END) AS display_photo
                                      FROM tbl_offers a 
                                      LEFT JOIN tbl_offer_category b ON b.offer_category_id = a.offer_category_id
                                      WHERE a.product_type = 'Sponsored' AND a.company_user_id=? 
                                      GROUP BY a.id");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobOffersSponsored = [];
foreach ($result as $row) {
    if ($row['sponsored_media_type'] == 'Video' and empty($row['sponsored_video_thumb'])) {
        $displayPhoto = 'https://i1.ytimg.com/vi' . strrchr($row['display_photo'], '/') . '/sddefault.jpg';
    } else {
        $displayPhoto = BASE_URL . 'assets/uploads/' . (strlen($row['display_photo']) > 0 ? $row['display_photo'] : 'no-photo.png');
    }
    $jobOffersSponsored[] = [
        '<img src="' . $displayPhoto . '" height="42" width="42">',
        $row['product_name'],
        $row['sponsored_publication_date'] ? date('d/m/Y', strtotime($row['sponsored_publication_date'])) : null,
        $row['sponsored_expiration_date'] ? date('d/m/Y', strtotime($row['sponsored_expiration_date'])) : null,
        '<button class="btn btn-info btn-sm" onclick="edit_job_offer(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_offer(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}

$statement = $pdo->prepare("SELECT adv_id, adv_photo,
                                            (CASE adv_type 
                                                  WHEN 'Image Advertisement' THEN 'Imagem anúncio'
                                                  WHEN 'Adsense Code' THEN 'Código adsense'
                                                  END) AS adv_type,
                                            (CASE adv_location
                                                  WHEN 'Home Page (Below What We Do)' THEN 'Home Page (abaixo do que fazemos)'
                                                  WHEN 'Home Page (Below Company Section)' THEN 'Home Page (abaixo da imagem da Home)'
                                                  WHEN 'Home Page (Below Category Section)' THEN 'Home Page (abaixo da seção da categoria)'
                                                  WHEN 'Search Page (Top of Page)' THEN 'Página de pesquisa (topo da página)'
                                                  WHEN 'Search Page (Bottom of Page)' THEN 'Página de pesquisa (parte inferior da página)'
                                                  END) AS adv_location
                                      FROM tbl_advertisement
                                      WHERE company_id=? AND company_id IS NOT NULL
                                      GROUP BY adv_id");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobOffersBanners = [];
foreach ($result as $row) {
    $jobOffersBanners[] = [
        '<img src="assets/uploads/' . (!empty($row['adv_photo']) ? $row['adv_photo'] : 'no-photo1.jpg') . '" height="42" width="42">',
        $row['adv_type'],
        $row['adv_location'],
        '<button class="btn btn-info btn-sm" onclick="edit_job_banner(' . $row['adv_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_job_banner(' . $row['adv_id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>'
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_offer_category  ORDER BY offer_category_name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobOffersCategoriesList = array_column($result, 'offer_category_name', 'offer_category_id');


$statement = $pdo->prepare("SELECT a.product_name,
                                             DATE_FORMAT(b.request_date, '%d/%m/%Y %H:%i') AS request_date,
                                             a.survey_status,
                                             b.id
                                      FROM tbl_budgets a
                                      INNER JOIN tbl_budget_requests b ON b.budgeting_id = a.id
                                      WHERE b.company_id=? ORDER BY b.request_date DESC");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$budgetRequests = [];
$surveyStatus = [
    'Requested' => 'Orçamento solicitado',
    'Available' => 'Orçamento disponível'
];
foreach ($result as $row) {
    $budgetRequests[] = [
        $row['product_name'],
        $row['request_date'],
        $surveyStatus[$row['survey_status']] ?? null,
        '<button class="btn btn-secondary btn-sm" onclick="view_budget_request(' . $row['id'] . ')">Ver solicitação</button>'
    ];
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


$statement = $pdo->prepare("SELECT a.*, b.name AS specialization_name 
                                      FROM tbl_courses a 
                                      LEFT JOIN tbl_courses_specializations b ON b.id = a.specialization_id
                                      WHERE a.company_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$courses = [];
foreach ($result as $row) {
    $courses[] = [
        $row['specialization_name'],
        $row['description'],
        'R$ ' . number_format($row['usual_value'] ?? 0, 2, ',', '.'),
        date('H:i', strtotime($row['course_load'])),
        $row['type'],
        '<button class="btn btn-info btn-sm" onclick="edit_course(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_course(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name', 'id');

$statement = $pdo->prepare("SELECT * FROM tbl_products WHERE company_user_id=? ORDER BY name ASC");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$productList = array_column($result, 'name', 'name');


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

$kw = $_GET['kw'] ?? '';

$statement = $pdo->prepare('SELECT state_code, state_id FROM tbl_states ORDER BY state_code');
$statement->execute();
$rowsEstados = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaEstados = array_column($rowsEstados, 'state_code', 'state_id');
$st = $_GET['st'] ?? (isset($_SESSION['user']['state_id']) ? $buscaEstados[$_SESSION['user']['state_id']] : '');


$statement = $pdo->prepare('SELECT a.city_name, a.city_id 
                                  FROM tbl_cities a
                                  INNER JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                  WHERE b.state_code=? 
                                  ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$st]);
$rowsCidades = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaCidades = array_column($rowsCidades, 'city_name', 'city_id');
$ct = $_GET['ct'] ?? (isset($_SESSION['user']['city_id']) ? $buscaCidades[$_SESSION['user']['city_id']] : '');

$lc = $_GET['lc'] ?? $_SESSION['user']['neighborhood'] ?? '';

$zipCode = $_SESSION['user']['zip_code'] ?? '';
$ch = curl_init();
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/{$zipCode}/json/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSLVERSION, 3);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
$resultZipCode = json_decode(curl_exec($ch));
curl_close($ch);


$statement = $pdo->prepare("SELECT a.state_id, b.city_id 
                                      FROM tbl_states a 
                                      INNER JOIN tbl_cities b ON b.state_id = a.state_id
                                      WHERE a.state_code=? AND b.city_name=?");
$statement->execute([$resultZipCode->uf ?? null, $resultZipCode->localidade ?? null]);
$result = $statement->fetch(PDO::FETCH_ASSOC);

$stateOptionId = $result['state_id'] ?? '';
$cityOptionId = $result['city_id'] ?? '';


$rowStates = $pdo->query('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC', PDO::FETCH_ASSOC)->fetchAll();
$states = array_column($rowStates, 'state_code', 'state_id');

$rowCities = $pdo->query("SELECT a.city_id, a.city_name 
                                    FROM tbl_cities a
                                    LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                    WHERE a.state_id = '{$stateOptionId}'
                                    ORDER BY b.state_id DESC, a.city_name ASC", PDO::FETCH_ASSOC)->fetchAll();
$cities = array_column($rowCities, 'city_name', 'city_id');
$cityDropdown = '';
foreach ($cities as $code => $value) {
    $cityDropdown .= addslashes('<option value="' . $code . '">' . $value . '</option>');
}

$rowOfficeses = $pdo->query('SELECT office FROM tbl_cv_professional_experience WHERE office IS NOT NULL ORDER BY office ASC', PDO::FETCH_ASSOC)->fetchAll();
$offices = array_column($rowOfficeses, 'office');

$statement = $pdo->prepare("SELECT * FROM tbl_segments WHERE segment_id=? AND (segment_name LIKE '%educação%' OR segment_name LIKE '%curso%')");
$statement->execute([$_SESSION['user']['segment_id'] ?? null]);
$hasSegmentCourse = $statement->rowCount() > 0;

?>

    <link rel="stylesheet" href="<?= BASE_URL ?>css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/typeaheadjs.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tagsinput.css">

    <style>
        .single-blog {
            padding-top: 0 !important;
            padding-bottom: 60px;
        }

        .form-control,
        .bootstrap-tagsinput {
            border: 1px solid<?= '#' . $color_front_end ?>;
            border-radius: .25rem !important;
        }

        .btn.btn-primary {
            border-radius: .25rem !important;
        }

        #search_service img {
            max-width: 60% !important;
        }

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/empresa2.jpg' ?>');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .headline h4 {
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: 600;
            /*border-bottom: 1px solid*/
        <?php //= '#' . $color_front_end ?> /*;*/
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
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a.free::before {
            position: absolute;
            content: '\47';
            font-family: Fontawesome, sans-serif
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?= '#' . $color_front_end ?>;
            padding: 0 8px;
        }

        div.list-group a.active::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome, sans-serif;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a::before {
            position: absolute;
            content: '\f155';
            font-family: Fontawesome, sans-serif;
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

        .btn-primary,
        .btn-primary:hover {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
            border-radius: 0;
        }

        .checkbox-inline input[type="checkbox"], .radio-inline input[type="radio"] {
            margin: -10px 0 0 -20px;
        }

        .form-group textarea {
            height: auto;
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
            padding: 0.25rem 0.5rem;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.25rem;
            }

            .modal-dialog {
                padding-left: 5px;
                padding-right: 5px;
            }
        }

        .plan, .plan a {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        #myTab li a .d-none {
            font-weight: bold;
            font-size: 1.25rem;
        }

        #myTab li a .d-block {
            font-weight: bold;
            font-size: 1.05rem;
        }

        #myTab li a.active {
            border-top: 1px solid;
            border-right: 1px solid;
            border-left: 1px solid;
        }

        #myTab li a:not(.active) {
            border-bottom: 1px solid;
        }

    </style>

    <audio id="background_music">
        <source src="<?= BASE_URL . 'media/OrientacoesCuidador.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>
    <br>


    <div class="single-blog">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4 class="color-theme fw-bold">
                        Central de Vagas
                    </h4>
                </div>
                <hr style="margin-top: 0; border: 1px solid <?= '#' . $color_front_end ?>">
                <div class="col-auto align-self-end text-end mb-2">
                    <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                            onclick="executarAudio();">
                        <i class="fa fa-volume-up text-white"></i></button>
                    <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                        <i class="fa fa-arrow-left"></i> Acompanhados
                    </a>
                </div>
            </div>
            <br>

            <!--<ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="search_service-tab" data-bs-toggle="tab" href="#search_service"
                       role="tab" aria-controls="search_service" aria-selected="true">
                        <span class="d-block d-sm-none">Procurar</span>
                        <span class="d-none d-sm-block">Procurar vagas</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="service-tab" data-bs-toggle="tab" href="#service" role="tab"
                       aria-controls="service" aria-selected="false">
                        <span class="d-block d-sm-none">Cadastrar</span>
                        <span class="d-none d-sm-block">Cadastrar vagas</span>
                    </a>
                </li>
            </ul>-->

            <!--            <div class="tab-content" id="myTabContent">-->

            <div class="tab-pane fade show active" id="search_service" role="tabpanel"
                 aria-labelledby="search_service-tab" tabindex="0">

                <div class="row">
                    <div class="col-12 col-md">
                        <div class="row">
                            <div class="col">
                                <label for="office">Digite sua atividade (cuidador, enfermeiro, dentista,
                                    médico...)</label>
                                <input autocomplete="off" type="text" id="office" class="form-control"
                                       placeholder="Todas" value="<?= $kw ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-auto align-self-end">
                                <button type="button" class="btn btn-default" onclick="fill_via_localization();"
                                        title="Clique para preencher os campos com a sua localização atual"
                                        style="border: 1px solid <?= '#' . $color_front_end ?>;">
                                    <i class="fa fa-map-marker"></i>
                                </button>
                            </div>
                            <div class="col-auto">
                                <label for="st">Estado</label>
                                <select id="st" class="form-select" onchange="search_cities_shifts();">
                                    <option value=""<?= strlen($st) == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($buscaEstados as $buscaEstado): ?>
                                        <option value="<?= $buscaEstado ?>"<?= $st === $buscaEstado ? ' selected' : '' ?>><?= $buscaEstado ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-sm">
                                <label for="ct">Cidade</label>
                                <select id="ct" class="form-select">
                                    <option value=""<?= strlen($ct) == 0 ? ' selected' : '' ?>>Todas</option>
                                    <?php foreach ($buscaCidades as $buscaCidade): ?>
                                        <option value="<?= $buscaCidade ?>"<?= $ct === $buscaCidade ? ' selected' : '' ?>><?= $buscaCidade ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <br>
                                <button type="button" class="btn btn-primary" onclick="search_vacancies_2();">
                                    Procurar vagas
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 text-center col-md d-none d-md-block">
                        <img src="<?= BASE_URL . 'assets/uploads/Vagas4.jpg' ?>" alt="">
                    </div>
                </div>
            </div>

            <!--<div class="tab-pane fade" id="service" role="tabpanel" aria-labelledby="service-tab" tabindex="0">

                    <div class="row">
                        <div class="col text-end">
                            <button type="button" class="btn btn-primary"
                                    onclick="add_job_exchange();">
                                <i class="fa fa-plus"></i> Adicionar vaga
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="table_job_exchanges" class="table table-striped table-sm"
                               style="width: 100%;">
                            <thead>
                            <tr>
                                <th scope="col" class="d-none d-md-block">Publicação</th>
                                <th scope="col">Profissional</th>
                                <th scope="col">Cidade</th>
                                <th scope="col">Ações</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <div id="modal_job_exchange" class="modal fade" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header text-end">
                                    <h4 class="modal-title">Adicionar vaga</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="form_job_exchange" class="form" action="#"
                                          method="post" autocomplete="off">
                                        <?php /*$csrf->echoInputField(); */ ?>
                                        <input type="hidden" name="exchange_id" value="">
                                        <input type="hidden" name="company_id"
                                               value="<?php /*= $_SESSION['user']['id'] ?? '' */ ?>">
                                        <div class="row">
                                            <div class="col-12 col-md-7">
                                                <label for="requested_professional">Profissional desejado *</label>
                                                <input type="text" class="form-control" name="requested_professional"
                                                       id="requested_professional" placeholder="Profissional desejado">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label for="publication_date">Data de publicação *</label>
                                                <input type="text" class="form-control text-center date"
                                                       name="publication_date" id="publication_date"
                                                       placeholder="dd/mm/aaaa">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="job_exchange_keywords">Palavras-chave (Cuidador, enfermeiro,
                                                    dentista, médico...)</label>
                                                <textarea id="job_exchange_keywords" type="text"
                                                          class="form-control tagsinput" data-role="tagsinput"
                                                          name="keywords"></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-7">
                                                <label for="contractor_name">Contratante *</label>
                                                <input type="text" class="form-control" name="contractor_name"
                                                       id="contractor_name" placeholder="Nome do contratante">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label for="contractor_type">Tipo de contratante *</label>
                                                <select name="contractor_type" id="contractor_type" class="form-select">
                                                    <option value="">selecione...</option>
                                                    <option value="1">Pessoa física</option>
                                                    <option value="2">Pessoa jurídica</option>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-2">
                                                <label for="contractor_status">Status *</label>
                                                <select name="status" id="contractor_status" class="form-select">
                                                    <option value="1">Aberta</option>
                                                    <option value="2">Fechada</option>
                                                    <option value="3">Proc. seletivo</option>
                                                    <option value="4">Inativa</option>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <label for="state_id">Estado</label>
                                                <select name="state_id" id="state_id" class="form-select"
                                                        onchange="search_job_exchange_cities();">
                                                    <option value="">selecione...</option>
                                                    <?php /*foreach ($states as $stateId => $stateCode): */ ?>
                                                        <option value="<?php /*= $stateId */ ?>"<?php /*= $stateId == '35' ? ' selected' : '' */ ?>><?php /*= $stateCode */ ?></option>
                                                    <?php /*endforeach; */ ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="city_id">Cidade</label>
                                                <select name="city_id" id="city_id" class="form-select">
                                                    <option value="">selecione...</option>
                                                    <?php /*foreach ($cities as $cityId => $cityName): */ ?>
                                                        <option value="<?php /*= $cityId */ ?>"><?php /*= $cityName */ ?></option>
                                                    <?php /*endforeach; */ ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label for="workday">Jornada de trabalho</label>
                                                <select name="workday" id="workday" class="form-select">
                                                    <option value="">selecione...</option>
                                                    <option value="1">Período integral</option>
                                                    <option value="2">Meio período</option>
                                                    <option value="3">Escala</option>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <label for="contact_email">E-mail para contato</label>
                                                <input type="text" class="form-control" name="contact_email"
                                                       id="contact_email" placeholder="E-mail para contato">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label for="contact_phone">Telefone para contato</label>
                                                <input type="text" class="form-control" name="contact_phone"
                                                       id="contact_phone" placeholder="Telefone para contato">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="contact_name">Pessoas de contato</label>
                                                <input type="text" class="form-control" name="contact_name"
                                                       id="contact_name" placeholder="Pessoas de contato">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <label for="description_of_activities">Descrição das atividades</label>
                                                <textarea type="text" class="form-control"
                                                          name="description_of_activities"
                                                          id="description_of_activities"></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <label for="practical_experience_required">Experiência prática
                                                    requerida</label>
                                                <textarea type="text" class="form-control"
                                                          name="practical_experience_required"
                                                          id="practical_experience_required"></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" onclick="save_job_exchange();">
                                        Salvar vaga
                                    </button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>-->


        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script src="<?= BASE_URL ?>js/rowReorder.dataTables.min.js"></script>
    <script src="<?= BASE_URL ?>js/typeahead.jquery.min.js"></script>
    <script src="<?= BASE_URL ?>js/inputmask.js"></script>
    <script src="<?= BASE_URL ?>js/inputmask.extensions.js"></script>
    <script src="<?= BASE_URL ?>js/inputmask.date.extensions.js"></script>
    <script src="<?= BASE_URL ?>js/jquery.maskMoney.min.js"></script>
    <script src="<?= BASE_URL ?>js/tagsinput.js"></script>
    <script src="<?= BASE_URL ?>js/pdf.js"></script>
    <script src="<?= BASE_URL ?>js/pdf.worker.js"></script>
    <script src="<?= BASE_URL ?>js/pdf-to-png.js"></script>

    <script>
        const product_name = ['teste'];
        const substringMatcher = function (strs) {
            return function findMatches(q, cb) {
                // an array that will be populated with substring matches
                const matches = [];

                // regex used to determine if a string contains the substring `q`
                const substrRegex = new RegExp(q, 'i');

                // iterate through the pool of strings and for any string that
                // contains the substring `q`, add it to the `matches` array
                $.each(strs, function (i, str) {
                    if (substrRegex.test(str)) {
                        matches.push(str);
                    }
                });

                cb(matches);
            };
        };

        const product_names = <?= json_encode($productList) ?>;

        function executarAudio() {
            const background_music = document.getElementById('background_music');
            if (background_music !== null) {
                if (!background_music.paused) {
                    background_music.pause();
                    $('.btnAudio i').removeClass('fa-volume-off').addClass('fa-volume-up');
                } else {
                    background_music.play();
                    $('.btnAudio i').removeClass('fa-volume-up').addClass('fa-volume-off');
                }
            }
        }

        $('.typeahead').typeahead({
                hint: true,
                highlight: true,
                minLength: 1
            },
            {
                name: 'product_names',
                source: substringMatcher(product_names)
            });

        $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
        $('.zip_code').inputmask({mask: '99999-999', clearIncomplete: false});
        $('.date').inputmask({
            alias: 'datetime',
            inputFormat: 'dd/mm/yyyy',
            placeholder: 'dd/mm/aaaa',
            showMaskOnHover: false,
            showMaskOnFocus: false
        });
        $('.year').inputmask({mask: '9999', greedy: false});
        $(".percent").maskMoney({
            allowZero: true,
            defaultZero: false,
            decimal: ',',
            thousands: '',
            precision: 1
        });
        $(".money").maskMoney({
            allowZero: true,
            defaultZero: false,
            decimal: ',',
            thousands: '.'
        });


        $('#job_vacancy_keywords, #job_offer_keywords, #course_keywords').tagsinput({trimValue: true});


        $('#form_job_offer select[name="product_type"]').on('change', function () {
            $('#form_job_offer input[name="discount_value"], #form_job_offer input[name="discount_percentage"]').prop('disabled', this.value === 'Featured');
            if (this.value === 'Sponsored') {
                $('#form_job_offer [name="product_name"]').parents('div.col').children('label').html('Nome do anúncio *');
                $('#form_job_offer_sponsored, #sponsored_video').show();
                $('#form_job_offer_offer, #form_job_offer_featured, #offer_address').hide();
                if ($('#sponsored_media_type_banner').is(':checked')) {
                    $('#offer_address').hide();
                } else {
                    $('#offer_address').show();
                }
            } else if (this.value === 'Featured') {
                $('#form_job_offer_offer, #form_job_offer_sponsored').hide();
                $('#form_job_offer_featured, #offer_address').show();
                $('#form_job_offer [name="product_name"]').parents('div.col').children('label').html('Nome do folheto/encarte *');
            } else if (this.value === 'Offer') {
                $('#form_job_offer_offer, #offer_address').show();
                $('#form_job_offer_featured, #form_job_offer_sponsored').hide();
                $('#form_job_offer [name="product_name"]').parents('div.col').children('label').html('Nome do produto (máximo 70 caracteres) *');
            }
        });


        $('#form_job_offer .featured_media_type').on('change', function () {
            if ($('#form_job_offer [name="id"]').val().length > 0) {
                if (this.value === 'pdf') {
                    $('#featured_media_image').hide();
                    $('#featured_media_pdf').show();
                } else {
                    $('#featured_media_image').show();
                    $('#featured_media_pdf').hide();
                }
            } else {
                $('#featured_media_pdf').hide();
                if (this.value === 'pdf') {
                    $('#featured_media_pdf').show();
                } else {
                    $('#featured_media_pdf').hide();
                }
            }
        });


        $('#form_job_offer .sponsored_media_type').on('change', function () {
            if ($('#sponsored_media_type_url').is(':checked')) {
                $('#sponsored_url, #offer_address').show();
                $('#sponsored_video, #sponsored_banner').hide();
            } else if ($('#sponsored_media_type_banner').is(':checked')) {
                $('#sponsored_banner').show();
                $('#sponsored_video, #sponsored_url, #offer_address').hide();
            } else {
                $('#sponsored_video, #offer_address').show();
                $('#sponsored_url, #sponsored_banner').hide();
            }
        });


        function find_zip_code() {
            const zip_code = $('#tab_4 input[name="zip_code"]').val();
            if (zip_code.length === 0) {
                $('#tab_4 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                $('#tab_4 form [name="zip_code"] + span.help-block').html('O CEP é obrigatório');
                return false;
            }
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/findZipCode' ?>',
                data: {zip_code: zip_code},
                type: 'GET',
                beforeSend: function () {
                    $('#btn_find_zip_code, #btn_find_zip_code_2').html('<i class="fa fa-search"></i> Buscando...').prop('disabled', true);
                },
                success: function (json) {
                    if (json.erro) {
                        $('#tab_4 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                        $('#tab_4 form [name="zip_code"] + span.help-block').html(json.erro);
                    } else {
                        $('#zip_code_help').html('');
                        $.each(json, function (key, value) {
                            $('#tab_4 form [name="' + key + '"]').parent('.form-group').removeClass('has-error');
                            $('#tab_4 form [name="' + key + '"] ~ span.help-block').text('');
                            $('#tab_4 form [name="' + key + '"]').val(value);
                        });
                    }
                },
                'complete': function () {
                    $('#btn_find_zip_code, #btn_find_zip_code_2').html('<i class="fa fa-search"></i> Buscar CEP').prop('disabled', false);
                }
            });
        }


        $('#table_job_vacancies').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobVacancies) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: [1]
                },
                {
                    className: 'text-center',
                    targets: [0]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $('#table_job_exchanges').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            paging: false,
            searching: false,
            data: <?= json_encode($jobExchanges) ?>,
            columnDefs: [
                {
                    className: 'text-center',
                    targets: [0, 1]
                },
                {
                    className: 'd-block d-md-none',
                    targets: [0]
                },
                {
                    width: '40%',
                    targets: [1, 2]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $(document).on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
        });


        function create_professional_view() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/createProfessionalView' ?>',
                data: $('#form_professionals').serialize(),
                beforeSend: function () {
                    $('#form_professionals .form-group').removeClass('has-error');
                    $('#form_professionals span.help-block').text('');
                },
                success: function (json) {
                    if (json.status) {
                        table_professionals_views.ajax.reload(null, false);
                        $('#form_professionals')[0].reset();
                        $('#form_professionals_collapse').removeClass('show');
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professionals [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_professionals [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function delete_professional_view(id) {
            if (confirm('Deseja excluir a pesquisa da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteProfessionalView' ?>',
                    data: {id: id},
                    success: function ({erro}) {
                        if (erro) {
                            alert(erro);
                        } else {
                            table_professionals_views.ajax.reload(null, false);
                            check_professionals('');
                        }
                    }
                });
            }
        }


        const table_professionals_views = $('#table_professionals_views').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: '<?= BASE_URL . 'Company.php/getAllProfessionalsViews' ?>',
                type: 'POST',
                data: function (d) {
                    d.company_id = '<?= $_SESSION['user']['id'] ?? null ?>';
                    return d;
                }
            },
            columnDefs: [
                {
                    width: '50%',
                    targets: [0, 1]
                },
                {
                    width: 'text-center',
                    targets: [2]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        let profressional_view_id = null;

        const table_professionals = $('#table_professionals').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            processing: true,
            serverSide: true,
            searching: false,
            ajax: {
                url: '<?= BASE_URL . 'Company.php/getAllProfessionals' ?>',
                type: 'POST',
                data: function (d) {
                    d.id = profressional_view_id;
                    return d;
                }
            },
            columnDefs: [
                {
                    width: '40%',
                    targets: [0]
                },
                {
                    visible: false,
                    targets: [1, 2]
                },
                {
                    width: '30%',
                    targets: [3, 4]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        function check_professionals(id) {
            profressional_view_id = id;
            table_professionals.ajax.reload(null, false);
        }


        $('#table_job_offers').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobOffers) ?>,
            columnDefs: [
                {
                    width: '80%',
                    targets: [1]
                },
                {
                    orderable: false,
                    targets: [0]
                },
                {
                    className: 'text-center',
                    targets: [2, 3, 4]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $('#table_job_featured').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobOffersFeatured) ?>,
            columnDefs: [
                {
                    orderable: false,
                    targets: [0]
                },
                {
                    width: '80%',
                    targets: [1]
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


        $('#table_job_sponsored').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobOffersSponsored) ?>,
            columnDefs: [
                {
                    orderable: false,
                    targets: [0]
                },
                {
                    width: '80%',
                    targets: [1]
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


        $('#table_job_banners').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobOffersBanners) ?>,
            columnDefs: [
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [0, -1]
                },
                {
                    width: '80%',
                    targets: [2]
                }
            ]
        });


        const table_job_offer_media = $('#table_job_offers_media').DataTable({
            info: false,
            searching: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            data: [],
            rowReorder: {
                selector: 'td.reorder',
                update: false
            },
            createdRow: function (row) {
                $(row).find('td:eq(0)').attr('scope', 'row');
            },
            columnDefs: [
                {
                    className: 'reorder',
                    targets: [0]
                },
                {
                    orderable: false,
                    className: 'text-center',
                    targets: [1]
                },
                {
                    width: '100%',
                    targets: [2]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        }).on('row-reorder', function (e, diff) {
            if (diff.length > 1) {
                const colunas = [];
                let i = 0, ien = diff.length;
                for (; i < ien; i++) {
                    colunas[i] = {oldData: diff[i].oldData, newData: diff[i].newData};
                }

                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/reorderJobOfferMedia/' ?>',
                    type: 'POST',
                    data: {
                        offer_id: $('#form_job_offer [name="id"]').val(),
                        'table-dnd': colunas
                    },
                    success: function (json) {
                        e.preventDefault();
                        reload_job_offer_media(json.media);
                    }
                });
            }
        });


        $('#table_budget_requests').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($budgetRequests) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: [0]
                },
                {
                    className: 'text-center',
                    targets: [1, 2]
                },
                {
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: [-1]
                }
            ]
        });


        $('#table_courses').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($courses) ?>,
            columnDefs: [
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


        function delete_professional(id) {
            table_professionals.ajax.reload(null, false);
        }


        $('#table_products').dataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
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


        function search_vacancies_2() {
            let kw = $('#office').val();
            let st = $('#st').val();
            let ct = $('#ct').val();
            window.location.href = '<?= BASE_URL ?>' + 'search-result.php?kw=' + kw + '&st=' + st + '&ct=' + ct + '&lc=&p=1';
        }


        function add_job_vacancy() {
            $('#form_job_vacancy')[0].reset();
            $('#job_vacancy_keywords').tagsinput('removeAll');
            $('#form_job_vacancy span.help-block').text('');
            $('#form_job_vacancy input[name="id"]').val('');
            $('#form_job_vacancy input[name="publication_date"]').val('<?= date('d/m/Y') ?>');
            $('#form_job_vacancy input[name="state"]').val(35);
            $('#modal_job_vacancy .modal-title').html('Adicionar vaga');
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getUser' ?>',
                data: {user_id: '<?= $_SESSION['user']['id'] ?? null ?>'},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_vacancy [name="contractor_name"]').val(json.name);
                        $('#form_job_vacancy [name="state_id"]').val(json.state_id);
                        $('#form_job_vacancy [name="city_id"]').html(json.cities).val(json.city_id);
                        $('#modal_job_vacancy').modal('show');
                    }
                }
            });
        }


        function edit_job_vacancy(vacancy_id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getJobVacancy' ?>',
                data: {vacancy_id: vacancy_id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_vacancy [name="city_id"]').html(json.cities);
                        $.each(json, function (key, value) {
                            if (key !== 'cities') {
                                $('#form_job_vacancy [name="' + key + '"]').val(value);
                                $('#form_job_vacancy [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#job_vacancy_keywords').tagsinput('removeAll');
                        json.keywords.split(',').forEach(function (v) {
                            $('#job_vacancy_keywords').tagsinput('add', v);
                        })
                        $('#modal_job_vacancy .modal-title').html('Editar vaga');
                        $('#modal_job_vacancy').modal('show');
                    }
                }
            });
        }


        function add_job_exchange() {
            $('#form_job_exchange')[0].reset();
            $('#job_exchange_keywords').tagsinput('removeAll');
            $('#form_job_exchange span.help-block').text('');
            $('#form_job_exchange input[name="id"]').val('');
            $('#form_job_exchange input[name="publication_date"]').val('<?= date('d/m/Y') ?>');
            $('#form_job_exchange input[name="state"]').val(35);
            $('#modal_job_exchange .modal-title').html('Adicionar vaga');
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getUser' ?>',
                data: {user_id: '<?= $_SESSION['user']['id'] ?? null ?>'},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_exchange [name="contractor_name"]').val(json.name);
                        $('#form_job_exchange [name="state_id"]').val(json.state_id);
                        $('#form_job_exchange [name="city_id"]').html(json.cities).val(json.city_id);
                        $('#modal_job_exchange').modal('show');
                    }
                }
            });
        }


        function edit_job_exchange(exchange_id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getJobExchange' ?>',
                data: {exchange_id: exchange_id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_exchange [name="city_id"]').html(json.cities);
                        $.each(json, function (key, value) {
                            if (key !== 'cities') {
                                $('#form_job_exchange [name="' + key + '"]').val(value);
                                $('#form_job_exchange [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#job_exchange_keywords').tagsinput('removeAll');
                        json.keywords.split(',').forEach(function (v) {
                            $('#job_exchange_keywords').tagsinput('add', v);
                        })
                        $('#modal_job_exchange .modal-title').html('Editar vaga');
                        $('#modal_job_exchange').modal('show');
                    }
                }
            });
        }


        function add_job_offer() {
            $('#form_job_offer')[0].reset();
            $('#form_job_offer select[name="product_type"]').trigger('change');
            $('#job_offer_keywords').tagsinput('removeAll');
            $('#form_job_offer [name="url"]').val('<?= $_SESSION['user']['company_url'] ?? null ?>');
            $('#form_job_offer [name="zip_code"]').val('<?= $_SESSION['user']['zip_code'] ?? null ?>');
            $('#form_job_offer [name="phone"]').val('<?= $_SESSION['user']['phone'] ?? null ?>');
            $('#form_job_offer [name="email"]').val('<?= $_SESSION['user']['email'] ?? null ?>');
            $('#form_job_offer [name="state_id"]').val('<?= $stateOptionId ?>');
            $('#form_job_offer [name="city_id"]').html('<?= $cityDropdown ?>').val('<?= $cityOptionId ?>');
            $('#form_job_offer [name="photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="second_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="third_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="fourth_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="fifth_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="sixth_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="seventh_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="eighth_photo"]').next('label.custom-file-label').html('');
            $('#form_job_offer [name="featured_photo"]').next('label.custom-file-label').html('');
            $('#job_offer_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_photo').next('figcaption').html('');
            $('#job_offer_second_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_second_photo').next('figcaption').html('');
            $('#job_offer_third_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_third_photo').next('figcaption').html('');
            $('#job_offer_fourth_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_fourth_photo').next('figcaption').html('');
            $('#job_offer_fifth_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_fifth_photo').next('figcaption').html('');
            $('#job_offer_sixth_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_sixth_photo').next('figcaption').html('');
            $('#job_offer_seventh_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_seventh_photo').next('figcaption').html('');
            $('#job_offer_eighth_photo').prop({
                src: '/assets/uploads/no-photo.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_eighth_photo').next('figcaption').html('');

            $('#job_offer_featured_photo').prop({
                src: '/assets/uploads/no-photo1.jpg',
                alt: 'Sem imagem'
            });
            $('#job_offer_featured_photo').next('figcaption').html('');
            $('.delete_offer_photo, .delete_offer_banner').prop('disabled', true);

            $('#job_offer_sponsored_video_thumb').prop({
                src: 'https://i1.ytimg.com/vi/',
                alt: 'Sem vídeo'
            });
            $('#job_offer_sponsored_video_thumb').next('figcaption').html('');

            $('#job_offer_sponsored_banner_1, #job_offer_sponsored_banner_2, #job_offer_sponsored_banner_3').next('figcaption').html('');
            $('#job_offer_sponsored_banner_1, #job_offer_sponsored_banner_2, #job_offer_sponsored_banner_3').prop({
                src: '/assets/uploads/no-photo1.jpg',
                alt: 'Sem imagem'
            });

            $('#form_job_offer select[name="product_type"]').trigger('change');
            $('#modal_job_offer .modal-title').html('Adicionar novo produto/oferta/anúncio');

            $('#featured_media_image, #featured_media_pdf').hide();
            $('#sponsored_video, #sponsored_banner, #sponsored_url').hide();

            $('#modal_job_offer').modal('show');
        }


        function edit_job_offer(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getJobOffer' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_job_offer [name="city_id"]').html(json.cities);
                        $.each(json, function (key, value) {
                            if (key !== 'photo' && key !== 'second_photo' && key !== 'third_photo' &&
                                key !== 'fourth_photo' && key !== 'fifth_photo' && key !== 'sixth_photo' &&
                                key !== 'seventh_photo' && key !== 'eighth_photo' &&
                                key !== 'featured_thumb' && key !== 'sponsored_video_thumb' && key !== 'sponsored_url_thumb' &&
                                key !== 'sponsored_banner_1' && key !== 'sponsored_banner_2' && key !== 'sponsored_banner_3' &&
                                key !== 'featured_photo' && key !== 'featured_media_type' && key !== 'sponsored_media_type') {
                                $('#form_job_offer [name="' + key + '"]').val(value);
                                $('#form_job_offer [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });
                        $('#form_job_offer select[name="product_type"]').trigger('change');
                        $('#form_job_offer input[name="featured_media_type"][value="' + (json.featured_media_type !== null ? json.featured_media_type : 'image') + '"]').prop('checked', true).trigger('change');
                        $('#form_job_offer input[name="sponsored_media_type"][value="' + (json.sponsored_media_type !== null ? json.sponsored_media_type : 'Video') + '"]').prop('checked', true).trigger('change');

                        $('#job_offer_keywords').tagsinput('removeAll');
                        json.keywords.split(',').forEach(function (v) {
                            $('#job_offer_keywords').tagsinput('add', v);
                        })

                        if (json.photo) {
                            $('#form_job_offer [name="photo"]').next('label.custom-file-label').html(json.photo);
                            $('#job_offer_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.photo);
                            $('#job_offer_photo').next('figcaption').html(json.photo);
                        } else {
                            $('#job_offer_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.second_photo) {
                            $('#form_job_offer [name="second_photo"]').next('label.custom-file-label').html(json.second_photo);
                            $('#job_offer_second_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.second_photo);
                            $('#job_offer_second_photo').next('figcaption').html(json.second_photo);
                        } else {
                            $('#job_offer_second_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.third_photo) {
                            $('#form_job_offer [name="third_photo"]').next('label.custom-file-label').html(json.third_photo);
                            $('#job_offer_third_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.third_photo);
                            $('#job_offer_third_photo').next('figcaption').html(json.third_photo);
                        } else {
                            $('#job_offer_third_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.fourth_photo) {
                            $('#form_job_offer [name="fourth_photo"]').next('label.custom-file-label').html(json.fourth_photo);
                            $('#job_offer_fourth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.fourth_photo);
                            $('#job_offer_fourth_photo').next('figcaption').html(json.fourth_photo);
                        } else {
                            $('#job_offer_fourth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.fifth_photo) {
                            $('#form_job_offer [name="fifth_photo"]').next('label.custom-file-label').html(json.fifth_photo);
                            $('#job_offer_fifth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.fifth_photo);
                            $('#job_offer_fifth_photo').next('figcaption').html(json.fifth_photo);
                        } else {
                            $('#job_offer_fifth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.sixth_photo) {
                            $('#form_job_offer [name="sixth_photo"]').next('label.custom-file-label').html(json.sixth_photo);
                            $('#job_offer_sixth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sixth_photo);
                            $('#job_offer_sixth_photo').next('figcaption').html(json.sixth_photo);
                        } else {
                            $('#job_offer_sixth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.seventh_photo) {
                            $('#form_job_offer [name="seventh_photo"]').next('label.custom-file-label').html(json.seventh_photo);
                            $('#job_offer_seventh_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.seventh_photo);
                            $('#job_offer_seventh_photo').next('figcaption').html(json.seventh_photo);
                        } else {
                            $('#job_offer_seventh_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.eighth_photo) {
                            $('#form_job_offer [name="eighth_photo"]').next('label.custom-file-label').html(json.eighth_photo);
                            $('#job_offer_eighth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.eighth_photo);
                            $('#job_offer_eighth_photo').next('figcaption').html(json.eighth_photo);
                        } else {
                            $('#job_offer_eighth_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.featured_photo) {
                            $('#form_job_offer [name="featured_photo"]').next('label.custom-file-label').html(json.featured_photo);
                            if (json.featured_media_type == 'pdf') {
                                $('#form_job_offer [name="featured_thumb"]').next('label.custom-file-label').html(json.featured_thumb);
                                $('#job_offer_featured_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.featured_thumb);
                                $('#job_offer_featured_photo').next('figcaption').html(json.featured_thumb);
                            } else {
                                $('#job_offer_featured_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.featured_photo);
                                $('#job_offer_featured_photo').next('figcaption').html(json.featured_photo);
                            }
                        } else {
                            $('#job_offer_featured_photo').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo1.jpg');
                        }


                        if (json.sponsored_video) {
                            $('#form_job_offer [name="sponsored_video"]').next('label.custom-file-label').html(json.sponsored_video);
                            $('#form_job_offer [name="sponsored_video_thumb"]').next('label.custom-file-label').html(json.sponsored_video_thumb);
                            $('#job_offer_sponsored_video iframe').prop({
                                'src': json.sponsored_video,
                                'alt': 'Sem video'
                            });
                            $('#job_offer_sponsored_video_thumb').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sponsored_video_thumb);
                            $('#job_offer_sponsored_video').next('figcaption').html(json.sponsored_video);
                            $('#job_offer_sponsored_video_thumb').next('figcaption').html(json.sponsored_video_thumb);
                        } else {
                            $('#job_offer_sponsored_video').prop({
                                'src': 'https://i1.ytimg.com/vi',
                                'alt': 'Sem vídeo'
                            });
                            $('#job_offer_sponsored_video_thumb').prop({
                                'src': '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg',
                                'alt': 'Sem vídeo'
                            });
                        }

                        if (json.sponsored_banner_1) {
                            $('#form_job_offer [name="sponsored_banner_1"]').next('label.custom-file-label').html(json.sponsored_banner_1);
                            $('#job_offer_sponsored_banner_1').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sponsored_banner_1);
                            $('#job_offer_sponsored_banner_1').next('figcaption').html(json.sponsored_banner_1);
                        } else {
                            $('#job_offer_sponsored_banner_1').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.sponsored_banner_2) {
                            $('#form_job_offer [name="sponsored_banner_2"]').next('label.custom-file-label').html(json.sponsored_banner_2);
                            $('#job_offer_sponsored_banner_2').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sponsored_banner_2);
                            $('#job_offer_sponsored_banner_2').next('figcaption').html(json.sponsored_banner_2);
                        } else {
                            $('#job_offer_sponsored_banner_2').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.sponsored_banner_3) {
                            $('#form_job_offer [name="sponsored_banner_3"]').next('label.custom-file-label').html(json.sponsored_banner_3);
                            $('#job_offer_sponsored_banner_3').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sponsored_banner_3);
                            $('#job_offer_sponsored_banner_3').next('figcaption').html(json.sponsored_banner_3);
                        } else {
                            $('#job_offer_sponsored_banner_3').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        if (json.sponsored_url) {
                            $('#form_job_offer [name="sponsored_url"]').next('label.custom-file-label').html(json.sponsored_url);
                            $('#form_job_offer [name="sponsored_url_thumb"]').next('label.custom-file-label').html(json.sponsored_url_thumb);
                            $('#job_offer_sponsored_url_thumb').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.sponsored_url_thumb);
                            $('#job_offer_sponsored_url_thumb').next('figcaption').html(json.sponsored_url_thumb);
                        } else {
                            $('#job_offer_sponsored_url_thumb').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo1.jpg');
                        }

                        $('.delete_offer_photo:eq(0)').prop('disabled', json.photo === null);
                        $('.delete_offer_photo:eq(1)').prop('disabled', json.second_photo === null);
                        $('.delete_offer_photo:eq(2)').prop('disabled', json.third_photo === null);
                        $('.delete_offer_photo:eq(3)').prop('disabled', json.fourth_photo === null);
                        $('.delete_offer_photo:eq(4)').prop('disabled', json.fifth_photo === null);
                        $('.delete_offer_photo:eq(5)').prop('disabled', json.sixth_photo === null);
                        $('.delete_offer_photo:eq(6)').prop('disabled', json.seventh_photo === null);
                        $('.delete_offer_photo:eq(7)').prop('disabled', json.eighth_photo === null);
                        $('.delete_offer_photo:eq(8)').prop('disabled', json.featured_photo === null);

                        $('.delete_offer_banner:eq(0)').prop('disabled', json.sponsored_banner_1 === null);
                        $('.delete_offer_banner:eq(1)').prop('disabled', json.sponsored_banner_2 === null);
                        $('.delete_offer_banner:eq(2)').prop('disabled', json.sponsored_banner_3 === null);

                        $('#modal_job_offer .modal-title').html('Editar novo produto/oferta/anúncio');
                        $('#form_job_offer select[name="product_type"]').trigger('change');
                        if (json.sponsored_media_type === null) {
                            $('#form_job_offer input[name="sponsored_media_type"][value="Video"]').trigger('change');
                        } else {
                            $('#form_job_offer input[name="sponsored_media_type"][value="' + json.sponsored_media_type + '"]').trigger('change');
                        }

                        cancel_job_offer_media();
                        reload_job_offer_media(json.media);

                        $('#modal_job_offer').modal('show');
                    }
                }
            });
        }


        function add_job_offer_media() {
            $('#btnSaveJobOfferMedia, #btnCancelJobOfferMedia, #form_featured_media_image').show();
            $('#featured_media_image [name="media_id"]').val('');
            $('#featured_media_image [name="media_number"]').val('');
            $('#featured_media_image [name="media_photo"]').val('');
            $('#featured_media_image [name="media_photo"]').next('label.custom-file-label').html('');
            $('#featured_media_image [name="media_description"]').val('');
        }


        function cancel_job_offer_media() {
            $('#btnSaveJobOfferMedia, #btnCancelJobOfferMedia, #form_featured_media_image').hide();
        }


        function edit_job_offer_media(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/editJobOfferMedia' ?>',
                data: {id: id},
                success: function ({erro, id, number, photo, description}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        add_job_offer_media();
                        $('#featured_media_image [name="media_id"]').val(id);
                        $('#featured_media_image [name="media_number"]').val(number);
                        $('#featured_media_image [name="media_photo"]').next('label.custom-file-label').html(photo);
                        $('#featured_media_image [name="media_description"]').val(description);
                    }
                }
            });
        }


        function reload_job_offer_media(data = []) {
            table_job_offer_media.clear();
            table_job_offer_media.rows.add(data).draw();
        }


        function save_job_offer_media() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveJobOfferMedia' ?>',
                data: new FormData($('#form_job_offer')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#featured_media_image .form-group').removeClass('has-error');
                    $('#featured_media_image span.help-block').text('');
                },
                success: function ({erro, media}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        reload_job_offer_media(media);
                        cancel_job_offer_media();
                    }
                }
            });
        }


        function delete_job_offer_media(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/deleteJobOfferMedia' ?>',
                data: {id: id},
                success: function ({erro, media}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        reload_job_offer_media(media);
                    }
                }
            });
        }


        function add_job_banner() {
            $('#form_job_banner')[0].reset();
            $('#form_job_banner [name="adv_id"]').val('');
            $('#job_offer_banner_3').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
            $('#modal_job_banner').modal('show');
        }


        function edit_job_banner(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/editJobBanner' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if (key !== 'adv_photo') {
                                $('#form_job_banner [name="' + key + '"]').val(value);
                            }
                        });

                        if (json.adv_photo) {
                            $('#form_job_banner [name="adv_photo"]').next('label.custom-file-label').html(json.adv_photo);
                            $('#job_offer_banner').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/' + json.adv_photo);
                            $('#job_offer_banner').next('figcaption').html(json.adv_photo);
                        } else {
                            $('#job_offer_banner').prop('src', '<?= BASE_URL ?>' + 'assets/uploads/no-photo.jpg');
                        }

                        $('#modal_job_banner').modal('show');
                    }
                }
            });
        }


        function save_job_banner() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/saveJobBanner' ?>',
                data: new FormData($('#form_job_banner')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#form_job_banner .form-group').removeClass('has-error');
                    $('#form_job_banner span.help-block').text('');
                },
                success: function ({erro}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#modal_job_banner').modal('hide');
                        location.reload();
                    }
                }
            });
        }


        function delete_job_banner(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/deleteJobBanner' ?>',
                data: {id: id},
                success: function ({erro}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        location.reload();
                    }
                }
            });
        }


        function view_budget_request(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/viewBudgetRequest' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#budget_request_' + key).html(value);
                        });
                        $('#modal_budget_request').modal('show');
                    }
                }
            });
        }


        let letter_offer = null;

        $('#category_offer').on('change', function () {
            $('.letter_offer').prop('checked', false);
            $('#letter_offer').find('label.active').removeClass('active').focusout();
            letter_offer = null;

            search_products();
        });


        $('.letter_offer').on('click', function () {
            $('#letter_offer label').removeClass('btn-success').addClass('btn-primary');
            if (this === letter_offer) {
                $(this).prop('checked', false);
                $('#letter_offer').find('label.active').removeClass('active').focusout();
                letter_offer = null;
            } else {
                $('#letter_offer').find('label.active').addClass('btn-success').removeClass('btn-primary');
                letter_offer = this;
            }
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
                success: function ({cities}) {
                    $('#form_budgeting select[name="city_id"]').html(cities);
                },
                complete: function () {
                    $('#form_budgeting select[name="state_id"], #form_budgeting select[name="city_id"], .btn_offer').prop('disabled', false);
                }
            });
        }


        function add_course() {
            $('#form_course')[0].reset();
            $('#course_keywords').tagsinput('removeAll');
            $('#form_course select[name="specialization_id"]').html('<option value="">Selecione...</option>');
            $('#modal_course .modal-title').html('Adicionar curso');
            $('#modal_course').modal('show');
        }


        function edit_course(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getCourse' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_course select[name="specialization_id"]').html(json.specializations);
                        $.each(json, function (key, value) {
                            if (key !== 'specializations') {
                                $('#form_course [name="' + key + '"]').val(value);
                                $('#form_course [name="' + key + '"] ~ span.help-block').text('');
                            }
                        });

                        $('#course_keywords').tagsinput('removeAll');
                        json.keywords.split(',').forEach(function (v) {
                            $('#course_keywords').tagsinput('add', v);
                        })


                        $('#modal_course .modal-title').html('Editar curso');
                        $('#modal_course .modal-title').html('Editar curso');
                        $('#form_course select[name="product_type"]').trigger('change');

                        $('#modal_course').modal('show');
                    }
                }
            });
        }


        function filter_course_specialization(elem) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/filterCourseSpecialization' ?>',
                data: {knowledge_area_id: elem.value},
                beforeSend: function () {
                    $(elem).prop('disabled', true);
                    $('#form_course [name="specialization_id"]').prop('disabled', true);
                },
                success: function ({erro, specializations}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_course [name="specialization_id"]').html(specializations);
                    }
                },
                complete: function () {
                    $(elem).prop('disabled', false);
                    $('#form_course [name="specialization_id"]').prop('disabled', false);
                }
            });
        }


        function get_locale_by_zip_code() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getLocaleByZipCode' ?>',
                data: {zip_code: $('#form_job_offer [name="zip_code"]').val()},
                success: function ({erro, state_id, cities, city_id}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_job_offer [name="state_id"]').val(state_id);
                        $('#form_job_offer [name="city_id"]').html(cities).val(city_id);
                    }
                }
            });
        }


        function search_professional_cities() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/searchCities' ?>',
                data: {state_id: $('#form_professionals [name="state_id"]').val()},
                success: function ({erro, cities, offices}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_professionals [name="city_id"]').html(cities);
                        $('#form_professionals [name="office"]').html(offices);
                    }
                }
            });
        }


        function search_offices() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/searchOffices' ?>',
                data: {
                    state_id: $('#form_professionals [name="state_id"]').val(),
                    city_id: $('#form_professionals [name="city_id"]').val()
                },
                success: function ({erro, offices}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_professionals [name="office"]').html(offices);
                    }
                }
            });
        }


        function clear_search_professional() {
            $('#form_professionals [name="state"]').val('35');
            const p = new Promise((resolve) => {
                resolve(search_professional_cities());
                $('#form_professionals_collapse').removeClass('show');
            });

            p.then(table_professionals.ajax.reload(null, false));
        }


        function filter_cities(elem) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/filterCities' ?>',
                data: {state_id: elem.value},
                success: function ({erro, cities}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_job_offer [name="city_id"]').html(cities);
                    }
                }
            });
        }


        function filter_cities_2(elem) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/filterCities' ?>',
                data: {state_id: elem.value},
                success: function ({erro, cities}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_job_offer [name="city_id_2"]').html(cities);
                    }
                }
            });
        }


        function check_professional(user_id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getProfessional' ?>',
                data: {id: user_id},
                success: function ({erro, name, last_name, age, marital_status, photo}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#modal_professional_name').val([name, last_name].join(' '));
                        $('#modal_professional_age').val(age);
                        $('#modal_professional_marital_status').val(marital_status);
                        $('#modal_professional_photo').prop('src', 'assets/uploads/' + photo);

                        $('#modal_professional').modal('show');
                    }
                }
            });
        }


        $('#form_job_offer [name="usual_value"], #form_job_offer [name="discount_value"]').on('change', function () {
            let usual_value = parseFloat($('#form_job_offer [name="usual_value"]').val().replace('.', '').replace(',', '.'));
            let discount_value = parseFloat($('#form_job_offer [name="discount_value"]').val().replace('.', '').replace(',', '.'));
            if (isNaN(usual_value)) {
                usual_value = 0;
            }
            if (isNaN(discount_value)) {
                discount_value = 0;
            }

            const discount_percentage = (usual_value > 0 ? (discount_value / usual_value * 100) : 0).toFixed(1);

            $('#form_job_offer [name="discount_percentage"]').val(discount_percentage.toString().replace(',', '').replace('.', ','));
        });


        function edit_product(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getProduct' ?>',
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
                url: '<?= BASE_URL . 'Company.php/identification' ?>',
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
                url: '<?= BASE_URL . 'Company.php/localization' ?>',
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


        function save_job_vacancy() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/jobVacancy' ?>',
                data: $('#form_job_vacancy').serialize(),
                beforeSend: function () {
                    $('#form_job_vacancy .form-group').removeClass('has-error');
                    $('#form_job_vacancy span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_job_vacancy').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_vacancy [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_job_vacancy [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_job_exchange() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/jobExchange' ?>',
                data: $('#form_job_exchange').serialize(),
                beforeSend: function () {
                    $('#form_job_exchange .form-group').removeClass('has-error');
                    $('#form_job_exchange span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_job_exchange').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_job_exchange [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_job_exchange [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_job_offer() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/jobOffer' ?>',
                data: new FormData($('#form_job_offer')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#form_job_offer .form-group').removeClass('has-error');
                    $('#form_job_offer span.help-block').text('');
                    $('.delete_offer_photo, #btn_save_job_offer').prop('disabled', true);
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
                },
                complete: function () {
                    $('.delete_offer_photo, #btn_save_job_offer').prop('disabled', false);
                }
            });
        }


        function delete_offer_photo(field) {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/deleteOfferPhoto' ?>',
                data: {
                    id: $('#form_job_offer input[name="id"]').val(),
                    field: field
                },
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#form_job_offer .form-group').removeClass('has-error');
                    $('#form_job_offer span.help-block').text('');
                    $('.delete_offer_photo, #btn_save_job_offer').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_job_offer').modal('hide');
                        location.reload();
                    }
                },
                complete: function () {
                    $('.delete_offer_photo, #btn_save_job_offer').prop('disabled', false);
                }
            });
        }


        function save_product() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/product' ?>',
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
                url: '<?= BASE_URL . 'Company.php/professionalGoals' ?>',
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
                url: '<?= BASE_URL . 'Company.php/socialMedia' ?>',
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
                url: '<?= BASE_URL . 'Company.php/additionalInformation' ?>',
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


        function delete_job_vacancy(vacancy_id) {
            if (confirm('Deseja excluir a vaga de emprego da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobVacancy' ?>',
                    data: {vacancy_id: vacancy_id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.reload();
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function delete_job_exchange(exchange_id) {
            if (confirm('Deseja excluir o vaga da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobExchange' ?>',
                    data: {exchange_id: exchange_id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.reload();
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function delete_course(id) {
            if (confirm('Deseja excluir o curso da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteCourse' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.reload();
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function delete_job_offer(id) {
            if (confirm('Deseja excluir a oferta de emprego da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobOffer' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.reload();
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function save_course() {
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/course' ?>',
                data: $('#form_course').serialize(),
                dataType: 'json',
                type: 'POST',
                beforeSend: function () {
                    $('#form_course .form-group').removeClass('has-error');
                    $('#form_course span.help-block').text('');
                    $('#btn_save_course').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_course').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_course [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_course [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_course').prop('disabled', false);
                }
            });
        }


        function delete_product(id) {
            if (confirm('Deseja excluir o produto da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteProduct' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.reload();
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }

        function search_job_vacancy_cities() {
            let id = $('#form_job_vacancy [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#fform_job_vacancy[name="state_id"], #form_job_vacancy [name="city_id"]').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#form_job_vacancy [name="city_id"]').html(cities);
                },
                complete: function () {
                    $('#form_job_vacancy [name="state_id"], #form_job_vacancy [name="city_id"]').prop('disabled', false);
                }
            });
        }

        function search_job_exchange_cities() {
            let id = $('#form_job_exchange [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#fform_job_exchange[name="state_id"], #form_job_exchange [name="city_id"]').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#form_job_exchange [name="city_id"]').html(cities);
                },
                complete: function () {
                    $('#form_job_exchange [name="state_id"], #form_job_exchange [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function search_cities_shifts() {
            let uf = $('#st').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCitiesByName' ?>',
                type: 'GET',
                data: {uf: uf},
                beforeSend: function () {
                    $('#st, #ct').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#ct').html(cities);
                },
                complete: function () {
                    $('#st, #ct').prop('disabled', false);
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
                        $('#st, #ct').prop('disabled', true);
                    },
                    success: function ({state_code, allCities, city_name}) {
                        $('#st').val(state_code);
                        $('#ct').html(allCities).val(city_name);
                    },
                    complete: function () {
                        $('#st, #ct').prop('disabled', false);
                    }
                });
            });
        }

    </script>

<?php require_once('footer.php'); ?>