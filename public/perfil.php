<?php

use App\Models\CategoryModel;
use App\Models\NewsModel;
use App\Models\PageModel;
use App\Models\SettingsModel;
use App\Services\Container;

ob_start();
include_once('../bootstrap.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 */
$container = new Container();
$pdo = $container->get('pdo');

$csrf = $container->get('csrf');
$csrf::setSession();

$settings = (new SettingsModel)->asArray();

$logo = $settings['logo'] ?? null;
$favicon = $settings['favicon'] ?? null;
$contact_email = $settings['contact_email'] ?? null;
$contact_phone = $settings['contact_phone'] ?? null;
$color_front_end = $settings['color_front_end'] ?? null;
$color_back_end = $settings['color_back_end'] ?? null;
$top_bar_phone = $settings['top_bar_phone'] ?? null;
$top_bar_email = $settings['top_bar_email'] ?? null;

$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_GET['codigo'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);
?>
    <!DOCTYPE html>
    <html class="no-js" lang="pt-br">

    <head>
        <!-- Meta Tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
        <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>

        <meta name="description" content="">
        <meta name="keywords" content="">
        <title><?= $user ? 'Perfil de ' . $user['name'] : '404' ?></title>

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

        <style>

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
                height: 40px !important;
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
                    font-size: 16px;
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
                    height: 20px !important;
                }

                .top-header a.nav-link {
                    font-size: 16px !important;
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
        </style>

    </head>

<body>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$user['id'] ?? null]);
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

    <audio id="background_music">
        <source src="<?= BASE_URL . 'assets/uploads/Areadoprofissional.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>

    <!--Top-Header Start-->
    <div class="top-header">
        <div class="container">

            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid px-0">
                    <a class="navbar-brand logo" href="<?= BASE_URL ?>">
                        <img src="<?= BASE_URL . 'assets/uploads/' . $logo ?>" alt="">
                    </a>
                    <form class="d-flex" role="search">
                        <button type="button" class="btn btn-lg btn-primary rounded-circle btnAudio"
                                style="width: 31px;"
                                onclick="executarAudio();">
                            <i class="fa fa-volume-up text-white"></i>
                        </button>
                    </form>
                </div>
            </nav>

        </div>
    </div>


<?php


$tab = $_GET['tab'] ?? '1';

$tab_references = 2;
$tab_access_data = 3;
$tab_photo_video = 4;
$tab_area_of_activity = 5;
$tab_specialties = 6;
$tab_course = 7;
$tab_experience = 8;
$tab_preference = 9;
$tab_restriction = 10;

$userId = $user['id'] ?? null;
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$userId]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

switch ($user['role'] ?? null) {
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
$search_photo = $row['search_photo'];
$color_front_end = $row['color_front_end'];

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
        'cmn' => 'Mandarin',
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
        '12' => 'Dezembro',
];
$optionMonths = '<option value="">Selecione...</option>' . "\n";
foreach ($months as $month => $monthName) {
    $optionMonths .= '<option value="' . $month . '">' . $monthName . '</option>' . "\n";
}


$statement = $pdo->prepare("SELECT a.*, b.city_name FROM tbl_user a LEFT JOIN tbl_cities b ON b.city_id = a.city_id WHERE a.id=?");
$statement->execute([$userId]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT a.* FROM tbl_curriculum_vitae a INNER JOIN tbl_user b ON b.id = a.user_id WHERE a.user_id=?");
$statement->execute([$userId]);
$curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_cv_professional_experience WHERE cv_user_id=?");
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionalExperience = [];
foreach ($result as $row) {
    $professionalExperience[] = [
            $row['company_name'],
            implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
            implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
            $row['actual_job'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
            $row['hide_for_companies'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_experience(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_experience(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
            $row['id']
    ];
}


$statement = $pdo->prepare("SELECT a.*, b.state_code, c.city_name,
                                             DATE_FORMAT(a.publication_date, '%d/%m/%Y') AS publication_date_de,
                                             (CASE a.status WHEN 1 THEN 'Aberta'
                                                            WHEN 2 THEN 'Fechada'
                                                            WHEN 3 THEN 'Processo seletivo'
                                                            WHEN 4 THEN 'Inativa'
                                                            END) AS status_label
                                      FROM tbl_job_exchanges a
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                      WHERE a.company_id=?");
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$jobExchanges = [];
foreach ($result as $row) {
    $jobExchanges[] = [
            $row['publication_date_de'],
            $row['requested_professional'],
            $row['state_code'],
            $row['city_name'],
            '<button class="btn btn-primary btn-sm" onclick="edit_job_exchange(' . $row['exchange_id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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

$statement = $pdo->prepare("SELECT * FROM tbl_cv_academic_training WHERE cv_user_id=?");
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$academicTraining = [];
foreach ($result as $row) {
    $academicTraining[] = [
            $row['institution_name'],
            $levelAcademicTraining[$row['level']] ?? null,
            implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
            implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
            $statusAcademicTraining[$row['status']] ?? null,
            '<button class="btn btn-primary btn-sm" onclick="edit_academic_training(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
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
$statement->execute([$userId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$language = [];
foreach ($result as $row) {
    $language[] = [
            $languageList[$row['language']] ?? null,
            $levelLanguage[$row['level']] ?? null,
            '<button class="btn btn-primary btn-sm" onclick="edit_language(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_language(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
            $row['id']
    ];
}


$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_knowledge_areas a 
                                     LEFT JOIN tbl_courses b ON b.knowledge_area_id = a.id
                                     WHERE CHAR_LENGTH(b.usual_value) > 0 AND b.usual_value > 0
                                     ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name');

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_knowledge_areas a 
                                     LEFT JOIN tbl_courses b ON b.knowledge_area_id = a.id
                                     WHERE CHAR_LENGTH(b.usual_value) = 0 OR b.usual_value = 0
                                     ORDER BY a.name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasListFree = array_column($result, 'name');

$cg_value = '';

$kw = $_REQUEST['kw'] ?? null;
$ka = $_REQUEST['ka'] ?? null;
$sp = $_REQUEST['sp'] ?? null;
$tp = $_REQUEST['tp'] ?? null;
$uf = $_REQUEST['uf'] ?? null;
$lc = $_REQUEST['lc'] ?? null;
$type = $_REQUEST['type'] ?? 'f';

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a 
                                     INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                     LEFT JOIN tbl_courses c ON c.knowledge_area_id = b.id
                                     WHERE b.name=?  AND (CHAR_LENGTH(c.usual_value) > 0 AND c.usual_value > 0)
                                     ORDER BY a.name ASC");
$statement->execute([$ka]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationsList = array_column($result, 'name');

$statement = $pdo->prepare("SELECT a.name FROM tbl_courses_specializations a 
                                     INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                     LEFT JOIN tbl_courses c ON c.knowledge_area_id = b.id
                                     WHERE b.name=? AND (CHAR_LENGTH(c.usual_value) = 0 OR c.usual_value = 0) 
                                     ORDER BY a.name ASC");
$statement->execute([$ka]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesSpecializationsListFree = array_column($result, 'name');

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
$coursesPage = $type === 'f' ? $_REQUEST['p'] : 1;
$coursesPage2 = $type === 'p' ? $_REQUEST['p'] : 1;


$statement = $pdo->prepare('SELECT a.state_id, a.state_code
                                     FROM tbl_states a
                                     ORDER BY a.state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');


if ($uf === '1') {
    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                FROM tbl_cities a
                                INNER JOIN tbl_user b ON b.city_id = a.city_id
                                INNER JOIN tbl_courses c ON c.company_id = b.id
                                ORDER BY a.city_name ASC');
    $statement->execute();
} else {
    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                          FROM tbl_cities a
                                          INNER JOIN tbl_states b ON b.state_id = a.state_id
                                          LEFT JOIN tbl_states c ON c.state_id = b.state_id AND c.state_capital_id = a.city_id
                                          WHERE b.state_id=?
                                          ORDER BY c.state_id DESC, a.city_name ASC');
    $statement->execute([$user['state_id'] ?? null]);
}
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');


$sql = "SELECT a.*, b.name AS ka, c.name AS sp, d.photo, e.id AS requested,
               DATE_FORMAT(a.course_load, '%H:%i') AS f_course_load
        FROM tbl_courses a 
        INNER JOIN tbl_user d ON d.id = a.company_id
        LEFT JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id 
        LEFT JOIN tbl_courses_specializations c ON c.id = a.specialization_id 
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '{$userId}'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('{$sp}') = 0) 
                AND (a.type=? OR CHAR_LENGTH('{$tp}') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('{$uf}') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('{$lc}') = 0)
                AND (CHAR_LENGTH(a.usual_value) = 0 OR a.usual_value = 0) 
        GROUP BY a.id
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$totalCoursesPages = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT {$limit}, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$courses = $statement->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT a.*, b.name AS ka, c.name AS sp, d.photo, e.id AS requested,
               DATE_FORMAT(a.course_load, '%H:%i') AS f_course_load
        FROM tbl_courses a 
        INNER JOIN tbl_user d ON d.id = a.company_id
        LEFT JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id 
        LEFT JOIN tbl_courses_specializations c ON c.id = a.specialization_id 
        LEFT JOIN tbl_courses_potential_customers e ON e.course_id = a.id AND e.user_id = '$userId'
        LEFT JOIN tbl_states f ON f.state_id = d.state_id
        LEFT JOIN tbl_cities g ON g.city_id = g.city_id
        WHERE a.keywords LIKE ? AND b.name=? 
                AND (c.name=? OR CHAR_LENGTH('{$sp}') = 0) 
                AND (a.type=? OR CHAR_LENGTH('{$tp}') = 0)
                AND (f.state_code=? OR CHAR_LENGTH('{$uf}') = 0)
                AND (g.city_name=? OR CHAR_LENGTH('{$lc}') = 0)
                AND (CHAR_LENGTH(a.usual_value) > 0 AND a.usual_value > 0) 
        GROUP BY a.id
        ORDER BY b.name ASC, c.name ASC";
$statement = $pdo->prepare($sql);
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$totalCoursesPages2 = ceil($statement->rowCount() / 10);
$statement = $pdo->prepare($sql . " LIMIT {$limit}, 10");
$statement->execute(['%' . $kw . '%', $ka, $sp, $tp, $uf, $lc]);
$courses2 = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_professional_services_provided 
                                  WHERE user_id=?");
$statement->execute([$userId]);
$professionalServicesProvidedResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalServicesProvided = [];
foreach ($professionalServicesProvidedResult as $professionalServiceProvidedResult) {
    $professionalServicesProvided[] = [
            $professionalServiceProvidedResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_service_provided(' . $professionalServiceProvidedResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_service_provided(' . $professionalServiceProvidedResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}


$statement = $pdo->prepare("SELECT * FROM tbl_professional_courses 
                                  WHERE user_id=? 
                                  ORDER BY course ASC");
$statement->execute([$userId]);
$professionalCoursesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalCourses = [];
foreach ($professionalCoursesResult as $professionalCourseResult) {
    $professionalCourses[] = [
            $professionalCourseResult['course'],
            $professionalCourseResult['year'],
            $professionalCourseResult['status'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_course(' . $professionalCourseResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_course(' . $professionalCourseResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_professional_experiences 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalExperiencesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalExperiences = [];
foreach ($professionalExperiencesResult as $professionalExperienceResult) {
    $professionalExperiences[] = [
            $professionalExperienceResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_experience(' . $professionalExperienceResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_experience(' . $professionalExperienceResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_professional_preferences 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalPreferencesResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalPreferences = [];
foreach ($professionalPreferencesResult as $professionalPreferenceResult) {
    $professionalPreferences[] = [
            $professionalPreferenceResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_preference(' . $professionalPreferenceResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_preference(' . $professionalPreferenceResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT * FROM tbl_professional_restrictions 
                                  WHERE user_id=? 
                                  ORDER BY description ASC");
$statement->execute([$userId]);
$professionalRestrictionsResult = $statement->fetchAll(PDO::FETCH_ASSOC);

$professionalRestrictions = [];
foreach ($professionalRestrictionsResult as $professionalRestrictionResult) {
    $professionalRestrictions[] = [
            $professionalRestrictionResult['description'],
            '<button class="btn btn-primary btn-sm" onclick="edit_professional_restriction(' . $professionalRestrictionResult['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_restriction(' . $professionalRestrictionResult['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
    ];
}

$statement = $pdo->prepare("SELECT a.id, a.name, b.service_id, c.family_id
                                  FROM tbl_service a 
                                  LEFT JOIN tbl_professional_services b ON b.service_id = a.id AND b.user_id = ?
                                  LEFT JOIN tbl_service c ON c.id = b.service_id
                                  WHERE a.category = 'Professional' AND a.status = 'Active'
                                  ORDER BY a.name ASC");
$statement->execute([$userId]);
$professionalServices = $statement->fetchAll(PDO::FETCH_ASSOC);
$seriveFamilyIds = array_filter(array_unique(array_column($professionalServices, 'family_id')));


$statement = $pdo->prepare("SELECT a.id, a.description, b.id AS checked 
                                            FROM tbl_specialties a 
                                    LEFT JOIN tbl_professional_specialties b ON b.specialty_id = a.id AND b.user_id = ?
                                    WHERE a.service_family_id IN (?)
                                    GROUP BY a.id, a.description
                                    ORDER BY a.description ASC");
$statement->execute([$userId, implode(', ', $seriveFamilyIds ?: [0])]);
$professionalSpecialties = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT investment_value, investment_value_company  FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch();
$investmentValue = '';
if (strlen($result['investment_value']) > 0) {
    $investmentValue = number_format($result['investment_value'], 2, ',', '.');
}
$investmentValueCompany = '';
if (strlen($result['investment_value_company']) > 0) {
    $investmentValueCompany = number_format($result['investment_value_company'], 2, ',', '.');
}


$statement = $pdo->prepare("SELECT * FROM tbl_professional_references WHERE user_id=?");
$statement->execute([$userId]);
$references = $statement->fetch();

$planName = empty($user['plan'] ?? '') ? 'Gratuito' : $user['plan'];

$statement = $pdo->prepare("SELECT name, 
                                        DATE_FORMAT(created_at, '%d/%m/%Y') as created_at,
                                        IF(plan > 0, plan, 'Gratuito') AS plan 
                                  FROM tbl_user 
                                  WHERE referral_affiliate_code=?
                                  ORDER BY created_at DESC");
$statement->execute([$userId]);
$affiliates = $statement->fetchAll();

?>

    <style>

        .table thead tr th,
        .card .card-body h5,
        .card .card-body h6 {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .bg-area {
            background-image: url('<?= BASE_URL . 'assets/uploads/pessoas2.jpg' ?>');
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

        .single-cv {
            border: 1px solid #ddd;
            background: #fff;
            padding: 5px;
        }

        table.dataTable thead {
            background: <?= '#' . $color_front_end ?>;
            color: #fff;
        }

        .text_perfil {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .table tbody i.fa {
            font-size: 15px;
        }

        .list-group-item {
            padding: .2rem 1.5rem;
            border: 0;
        }

        .h6, h6 {
            font-size: .9rem;
        }

        @media only screen and (max-width: 767px) {
            body {
                font-size: .8rem;
            }

            .list-group-item {
                padding: .2rem 1.5rem;
            }

            .modal-dialog {
                padding-left: 5px;
                padding-right: 5px;
            }

            .card .tab-content .tab-pane h4 {
                font-size: 1.25rem;
            }

            .h4, h4 {
                font-size: 1.3rem;
            }

            .h6, h6 {
                font-size: .8rem;
            }

            .btn-group-sm > .btn, .btn-sm {
                font-size: .8rem;
            }
        }

        .list-group-item.active {
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        div.single-cv small {
            font-size: 12px;
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
        }

        #title_plans,
        #title_plano_ouro,
        #individual_return_on_investment {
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

        #btn_collapse_1.collapsed i {
            transition: transform .35s ease;
            transform: rotate(180deg)
        }

        #btn_collapse_1:not(.collapsed) i {
            transition: transform .35s ease;
            transform: rotate(0deg)
        }

    </style>


    <div class="single-blog bg-area">
        <div class="container">

            <div class="row">
                <div class="col-12 col-sm-3">
                    <div class="single-cv">
                        <div class="d-block d-md-none">
                            <div class="row justify-content-around" style="font-size: 1.5rem;">
                                <a id="btn_collapse_1" href="#list-tab" data-bs-toggle="collapse" role="button"
                                   aria-expanded="false"
                                   aria-controls="list-tab"><i class="fa fa-caret-up"></i> <span
                                            class="fs-6">Menu</span></a>
                            </div>
                        </div>
                        <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                            <a id="id_tab_1" role="tab" aria-controls="tab_1"
                               class="list-group-item list-group-item-action<?= $tab === '1' ? ' active' : '' ?>"
                               href="#tab_1" data-bs-toggle="list">1. Dados pessoais</a>
                            <a id="id_tab_2" role="tab" aria-controls="tab_2"
                               class="list-group-item list-group-item-action<?= $tab === '2' ? ' active' : '' ?>"
                               href="#tab_2" data-bs-toggle="list">2. Referências pessoais</a>
                            <a id="id_tab_3" role="tab" aria-controls="tab_3"
                               class="list-group-item list-group-item-action<?= $tab === '3' ? ' active' : '' ?>"
                               href="#tab_3" data-bs-toggle="list">3. Área de Atuação</a>
                            <a id="id_tab_4" role="tab" aria-controls="tab_4"
                               class="list-group-item list-group-item-action<?= $tab === '4' ? ' active' : '' ?>"
                               href="#tab_4" data-bs-toggle="list">4. Especialidades</a>
                            <a id="id_tab_5" role="tab" aria-controls="tab_5"
                               class="list-group-item list-group-item-action<?= $tab === '5' ? ' active' : '' ?>"
                               href="#tab_5" data-bs-toggle="list">5. Cursos/Formação</a>
                            <a id="id_tab_6" role="tab" aria-controls="tab_6"
                               class="list-group-item list-group-item-action<?= $tab === '6' ? ' active' : '' ?>"
                               href="#tab_6" data-bs-toggle="list">6. Experiências/Vivências</a>
                            <a id="id_tab_7" role="tab" aria-controls="tab_7"
                               class="list-group-item list-group-item-action<?= $tab === '7' ? ' active' : '' ?>"
                               href="#tab_7" data-bs-toggle="list">7. Preferências</a>
                            <a id="id_tab_8" role="tab" aria-controls="tab_8"
                               class="list-group-item list-group-item-action<?= $tab === '8' ? ' active' : '' ?>"
                               href="#tab_8" data-bs-toggle="list">8. Restrições</a>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="col-12 col-sm-9">
                    <div class="card">
                        <div class="card-body">

                            <div class="tab-content">

                                <div class="tab-pane<?= $tab === '1' ? ' show active' : '' ?>" id="tab_1"
                                     role="tabpanel" aria-labelledby="id_tab_1">
                                    <form action="#" id="form_personal_data" class="form-horizontal" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 col-md mb-3">
                                                <label for="form_personal_data_name">Nome</label>
                                                <input type="text" id="form_personal_data_name" class="form-control"
                                                       name="name" value="<?= $user['name'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-auto mb-3">
                                                <label for="form_personal_data_id">Código do profissional</label>
                                                <input type="text" id="form_personal_data_id" name="id"
                                                       value="<?= $user['id'] ?? '' ?>"
                                                       class="form-control" readonly>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_personal_data_professional_registration">Registro
                                                    profissional</label>
                                                <input type="text" id="form_personal_data_professional_registration"
                                                       name="professional_registration" class="form-control"
                                                       value="<?= $user['professional_registration'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="form_personal_data_regulatory_body">Órgão
                                                    regulamentador</label>
                                                <select id="form_personal_data_regulatory_body" name="regulatory_body"
                                                        class="form-select">
                                                    <?php
                                                    $regulartoryBodies = [
                                                            '' => 'selecione...',
                                                            'COREN' => 'COREN',
                                                            'CRP' => 'CRP',
                                                            'CRO' => 'CRO',
                                                            'CRM' => 'CRM',
                                                            'CREFITO' => 'CREFITO',
                                                            'CRF' => 'CRF',
                                                    ];
                                                    foreach ($regulartoryBodies as $value => $name): ?>
                                                        <option value="<?= $value ?>"<?= $value == ($user['regulatory_body'] ?? '') ? ' selected' : '' ?>><?= $name ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto mb-3">
                                                <label for="form_personal_data_state_id">Estado</label>
                                                <select id="form_personal_data_state_id" name="state_id"
                                                        class="form-select" onchange="search_cities_personal_data();">
                                                    <option value=""<?= empty($user['state_id'] ?? '') ? ' selected' : '' ?>>
                                                        Estado
                                                    </option>
                                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                                        <option value="<?= $stateId ?>"<?= ($user['state_id'] ?? '') == $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col mb-3">
                                                <label for="form_personal_data_city_id">Cidade</label>
                                                <select id="form_personal_data_city_id" name="city_id"
                                                        class="form-select">
                                                    <option value=""<?= empty($user['city_id'] ?? '') ? ' selected' : '' ?>>
                                                        Cidade
                                                    </option>
                                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                                        <option value="<?= $cityId ?>"<?= ($user['city_id'] ?? '') == $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-auto mb-3">
                                                <label for="form_personal_data_phone">Telefone/WhatsApp</label>
                                                <input type="text" id="form_personal_data_phone"
                                                       class="form-control phone"
                                                       name="phone" value="<?= $user['phone'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col mb-3">
                                                <label for="form_personal_data_neighborhood">Bairro</label>
                                                <input type="text" id="form_personal_data_neighborhood"
                                                       name="neighborhood"
                                                       class="form-control"
                                                       value="<?= $user['neighborhood'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-4 mb-3">
                                                <label for="form_personal_data_zip_code">CEP</label>
                                                <input type="text" id="form_personal_data_zip_code" name="zip_code"
                                                       class="form-control zip_code"
                                                       value="<?= $user['zip_code'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '2' ? ' show active' : '' ?>" id="tab_2"
                                     role="tabpanel" aria-labelledby="id_tab_2">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Referências pessoais</h6>
                                        </div>
                                    </div>
                                    <form action="#" id="form_references" class="form-horizontal" autocomplete="off">
                                        <input type="hidden" name="id" value="<?= $references['id'] ?? '' ?>"/>
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_contact_name">Nome para contato</label>
                                                <input type="text" id="form_references_contact_name" name="contact_name"
                                                       class="form-control"
                                                       value="<?= $references['contact_name'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_phone">Telefone/WhatsApp</label>
                                                <input type="text" id="form_references_phone" name="phone"
                                                       class="form-control phone"
                                                       value="<?= $references['phone'] ?? '' ?>"
                                                       placeholder="(DDD) 9xxxx-xxxx">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_email">E-mail</label>
                                                <input type="text" id="form_references_email" name="email"
                                                       class="form-control" value="<?= $references['email'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_working_period">Período que
                                                    trabalhei</label>
                                                <input type="text" id="form_references_working_period"
                                                       name="working_period" class="form-control"
                                                       value="<?= $references['working_period'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="form_references_description_of_activities_carried_out">Descrição
                                                    das atividades que realizei</label>
                                                <textarea id="form_references_description_of_activities_carried_out"
                                                          name="description_of_activities_carried_out"
                                                          class="form-control"
                                                          rows="3"><?= $references['description_of_activities_carried_out'] ?? '' ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <hr style="border-width: .25rem;">
                                        <div class="row">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_reference_contact_name_2">Nome para contato</label>
                                                <input type="text" id="form_reference_contact_name_2"
                                                       name="contact_name_2" class="form-control"
                                                       value="<?= $references['contact_name_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_phone_2">Telefone/WhatsApp</label>
                                                <input type="text" id="form_references_phone_2" name="phone_2"
                                                       class="form-control phone"
                                                       value="<?= $references['phone_2'] ?? '' ?>"
                                                       placeholder="(DDD) 9xxxx-xxxx">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_email_2">E-mail</label>
                                                <input type="text" id="form_references_email_2" name="email_2"
                                                       class="form-control" value="<?= $references['email_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label for="form_references_working_period_2">Período de
                                                    trabalho</label>
                                                <input type="text" id="form_references_working_period_2"
                                                       name="working_period_2" class="form-control"
                                                       value="<?= $references['working_period_2'] ?? '' ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="form_references_description_of_activities_carried_out_2">Descrição
                                                    das atividades realizadas</label>
                                                <textarea id="form_references_description_of_activities_carried_out_2"
                                                          name="description_of_activities_carried_out_2"
                                                          class="form-control"
                                                          rows="3"><?= $references['description_of_activities_carried_out_2'] ?? '' ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane<?= $tab === '3' ? ' show active' : '' ?>" id="tab_3"
                                     role="tabpanel" aria-labelledby="id_tab_5">
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Minhas áreas de atuação</h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <ul style="list-style-type: disc;">
                                                        <?php foreach ($professionalServices as $professionalService): ?>
                                                            <?php if ($professionalService['service_id']): ?>
                                                                <li><?= $professionalService['name'] ?></li>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                            <br>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '4' ? ' show active' : '' ?>" id="tab_4"
                                     role="tabpanel" aria-labelledby="id_tab_6">
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="row justify-content-between">
                                                <div class="col">
                                                    <h6>Sou especialista em:</h6>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="table_professional_services_provided"
                                                       class="table table-striped table-sm"
                                                       style="width: 100%;">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Especialidades</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '5' ? ' show active' : '' ?>" id="tab_5"
                                     role="tabpanel" aria-labelledby="id_tab_7">
                                    <div class="row">
                                        <div class="col">
                                            <h6>Minha formação e meus cursos extras:</h6>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_courses"
                                               class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Nome</th>
                                                <th scope="col">Ano</th>
                                                <th scope="col">Status</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '6' ? ' show active' : '' ?>" id="tab_6"
                                     role="tabpanel" aria-labelledby="id_tab_8">

                                    <div class="col">
                                        <h5>Minhas experiências/vivências</h5>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_experiences"
                                               class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Sua lista de experiências</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '7' ? ' show active' : '' ?>" id="tab_7"
                                     role="tabpanel" aria-labelledby="id_tab_9">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h6>Clique no botão "+ Preferência" e informe a seus clientes suas
                                                preferências profissionais. Exemplo: cuidar de crianças, cuidar de
                                                senhoras...</h6>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_preferences" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Preferência</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane<?= $tab === '8' ? ' show active' : '' ?>" id="tab_8"
                                     role="tabpanel" aria-labelledby="id_tab_10">
                                    <div class="row">
                                        <div class="col">
                                            <h6>Tenho essas restrições profissionais</h6>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_restrictions" class="table table-striped table-sm"
                                               style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th scope="col">Restrição</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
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
        $('.cpf').inputmask({mask: '999.999.999-99', greedy: false});
        $('.zip_code').inputmask({mask: '99999999', clearIncomplete: false});
        $('.date').inputmask({
            alias: 'datetime',
            inputFormat: 'dd/mm/yyyy',
            placeholder: 'dd/mm/aaaa',
            showMaskOnHover: false,
            showMaskOnFocus: false
        });
        $('.year').inputmask({mask: '9999', greedy: false});
        $(".money").maskMoney({
            decimal: ',',
            thousands: '.'
        });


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


        function clear_search_course() {
            $('#form_course')[0].reset();
        }


        function filter_course_specialization(elem, form) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/filterCourseSpecialization' ?>',
                data: {'knowledge_area_id': elem.value},
                beforeSend: function () {
                    $(elem).prop('disabled', true);
                    $(form + ' [name="sp"]').prop('disabled', true);
                },
                success: function ({erro, specializations}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $(form + ' [name="sp"]').html(specializations);
                    }
                },
                complete: function () {
                    $(elem).prop('disabled', false);
                    $(form + ' [name="sp"]').prop('disabled', false);
                }
            });
        }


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


        $('#table_vacancy_job').dataTable({
            searching: false,
            data: <?= json_encode($professionalExperience) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                },
                {
                    className: 'text-center',
                    target: [1, 2, 3, 4]
                }
            ]
        });


        $('#table_job_exchanges').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: -1,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($jobExchanges) ?>,
            columnDefs: [
                {
                    className: 'text-center',
                    targets: [0, 2]
                },
                {
                    width: '50 % ',
                    targets: [1, 3]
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
                    targets: [1, 2, 3, 4]
                }
            ]
        });


        $('#table_product').dataTable({
            searching: false,
            data: <?= json_encode($language) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });


        $('#table_professional_services_provided').dataTable({
            info: false,
            searching: false,
            lengthChange: false,
            paging: false,
            data: <?= json_encode($professionalServicesProvided) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });


        $('#table_professional_courses').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalCourses) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });

        $('#table_professional_experiences').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalExperiences) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });


        $('#table_professional_preferences').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalPreferences) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });


        $('#table_professional_restrictions').dataTable({
            info: false,
            searching: false,
            paging: false,
            lengthChange: false,
            data: <?= json_encode($professionalRestrictions) ?>,
            columnDefs: [
                {
                    width: '100%',
                    targets: 0
                }
            ]
        });


        $(document).on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
        });


        function search_vacancies() {
            let kw = $('#kw').val();
            let lc = $('#lc').val();
            window.location.href = '<?= BASE_URL ?>' + 'search-result.php?kw=' + kw + '&lc=' + lc + '&ct=&cp=';
        }


        function search_cities_shifts() {
            let uf = $('#st2').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCitiesByName' ?>',
                type: 'GET',
                data: {uf: uf},
                beforeSend: function () {
                    $('#st2, #ct2').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#ct2').html(cities);
                },
                complete: function () {
                    $('#st2, #ct2').prop('disabled', false);
                }
            });
        }


        function search_exchanges() {
            let kw = $('#office2').val();
            let st = $('#st2').val();
            let ct = $('#ct2').val();
            let lc = $('#lc2').val();
            window.location.href = '<?= BASE_URL ?>' + 'search-exchange.php?kw=' + kw + '&st=' + st + '&ct=' + ct + '&lc=' + lc + '&p=1';
        }


        function edit_vacancy_job(id) {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/getProfessionalExperience' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_vacancy_job [name="' + key + '"]').is(':checkbox') === false) {
                                $('#form_vacancy_job [name="' + key + '"]').val(value);
                            } else {
                                $('#form_vacancy_job [name="' + key + '"]').prop('checked', value === '1');
                            }
                            $('#form_vacancy_job [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_vacancy_job').modal('show');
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
            $('#modal_job_exchange .modal-title').html('Adicionar plantão');
            $.ajax({
                url: '<?= BASE_URL . 'Company.php/getUser' ?>',
                data: {user_id: '<?= $userId ?>'},
                success: function ({erro, name, state_id, cities, city_id}) {
                    if (erro) {
                        alert(erro);
                    } else {
                        $('#form_job_exchange [name="contractor_name"]').val(name);
                        $('#form_job_exchange [name="state_id"]').val(state_id);
                        $('#form_job_exchange [name="city_id"]').html(cities).val(city_id);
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
                        $('#modal_job_exchange .modal-title').html('Editar plantão');
                        $('#modal_job_exchange').modal('show');
                    }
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


        function save_vacancy_job() {
            $.ajax({
                url: '<?= BASE_URL . 'UserCV.php/professionalExperience' ?>',
                data: $('#form_vacancy_job').serialize(),
                beforeSend: function () {
                    $('#form_vacancy_job .form-group').removeClass('has-error');
                    $('#form_vacancy_job span.help-block').text('');
                },
                success: function (json) {
                    if (json.result) {
                        $('#modal_vacancy_job').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_vacancy_job [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_vacancy_job [name="' + key + '"] ~ span.help-block').text(value);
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


        function delete_job_exchange(exchange_id) {
            if (confirm('Deseja excluir o plantão da lista?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Company.php/deleteJobExchange' ?>',
                    data: {exchange_id: exchange_id},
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
                url: '<?= BASE_URL . 'Professional.php/prepareCourseInformationRequest' ?>',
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
                url: '<?= BASE_URL . 'Professional.php/saveCourseInformationRequest' ?>',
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


        function filter_course_cities(elem, form) {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                data: {uf: elem.value},
                type: 'GET',
                beforeSend: function () {
                    $(form + ' [name="uf"]').prop('disabled', true);
                    $(form + ' [name="lc"]').prop('disabled', true);
                },
                success: function (json) {
                    $(form + ' [name="lc"]').html(json.cities);
                },
                complete: function () {
                    $(form + ' [name="uf"]').prop('disabled', false);
                    $(form + ' [name="lc"]').prop('disabled', false);
                }
            });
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
                success: function (json) {
                    $('#form_job_vacancy [name="city_id"]').html(json.cities);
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
                success: function (json) {
                    $('#form_job_exchange [name="city_id"]').html(json.cities);
                },
                complete: function () {
                    $('#form_job_exchange [name="state_id"], #form_job_exchange [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function search_cities_personal_data() {
            let id = $('#form_personal_data [name="state_id"]').val();
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: function () {
                    $('#form_personal_data [name="state_id"], #form_personal_data [name="city_id"]').prop('disabled', true);
                },
                success: function (json) {
                    $('#form_personal_data [name="city_id"]').html(json.cities);
                },
                complete: function () {
                    $('#form_personal_data [name="state_id"], #form_personal_data [name="city_id"]').prop('disabled', false);
                }
            });
        }


        function save_personal_data() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePersonalData' ?>',
                type: 'POST',
                data: $('#form_personal_data').serialize(),
                beforeSend: function () {
                    $('#btn_save_personal_data').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_personal_data [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_personal_data').prop('disabled', false);
                }
            });
        }


        function save_references() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/saveReferences' ?>',
                type: 'POST',
                data: $('#form_references').serialize(),
                beforeSend: function () {
                    $('#btn_save_references').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_references ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_references [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_access_data').prop('disabled', false);
                }
            });
        }


        function save_access_data() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/saveAccount' ?>',
                type: 'POST',
                data: $('#form_access_data').serialize(),
                beforeSend: function () {
                    $('#btn_save_access_data').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_access_data ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_access_data [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_access_data').prop('disabled', false);
                }
            });
        }


        function save_photo_video() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePhotoVideo' ?>',
                type: 'POST',
                dataType: 'json',
                data: new FormData($('#form_photo_video')[0]),
                enctype: 'multipart/form-data',
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function () {
                    $('#btn_save_photo_video').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_photo_video ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_photo_video [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_photo_video').prop('disabled', false);
                }
            });
        }


        $('#edit_password_access').on('change', function (e) {
            if (e.target.checked) {
                $('.password_access').attr('disabled', false).parent('div').children('label').append(' *');
            } else {
                setTimeout(function () {
                    $('.password_access').val(' ');
                }, 1);
                setTimeout(function () {
                    $('.password_access').val('');
                }, 1);
                $('.password_access').attr('disabled', true).parent('div').children('label').each(function (i, e) {
                    $(e).html($(e).html().replace(' *', ''));
                });
            }
        });


        function save_area_of_activity() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServices' ?>',
                type: 'POST',
                data: $('#form_professional_service').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_services').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_area_of_activity ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_service [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_services').prop('disabled', false);
                }
            });
        }


        function add_professional_service_provided() {
            $('#form_professional_service_provided')[0].reset();
            $('#form_professional_service_provided input[name="id"]').val('');
            $('#form_professional_service_provided span.help-block').text('');
            $('#modal_professional_service_provided .modal-title').html('Adicionar serviço prestado');
            $('#modal_professional_service_provided').modal('show');
        }


        function edit_professional_service_provided(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalServiceProvided' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_service_provided [name="' + key + '"]').val(value);
                            $('#form_professional_service_provided [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_service_provided .modal-title').html('Editar serviço prestado');
                        $('#modal_professional_service_provided').modal('show');
                    }
                }
            });
        }


        function save_specialties() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalServiceProvided' ?>',
                type: 'POST',
                data: $('#form_professional_service_provided').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_service_provided').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_service_provided').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_specialties ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_service_provided [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_service_provided').prop('disabled', false);
                }
            });
        }


        function delete_professional_service_provided(id) {
            if (confirm('Deseja excluir o serviço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalServiceProvided' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_area_of_activity ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function add_professional_course() {
            $('#form_professional_course')[0].reset();
            $('#form_professional_course input[name="id"]').val('');
            $('#form_professional_course span.help-block').text('');
            $('#modal_professional_course .modal-title').html('Adicionar curso/formação');
            $('#modal_professional_course').modal('show');
        }


        function edit_professional_course(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalCourse' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_course [name="' + key + '"]').val(value);
                            $('#form_professional_course [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_course .modal-title').html('Editar curso/formação');
                        $('#modal_professional_course').modal('show');
                    }
                }
            });
        }


        function save_professional_course() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalCourse' ?>',
                type: 'POST',
                data: $('#form_professional_course').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_course').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_course').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_course ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_course [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_course').prop('disabled', false);
                }
            });
        }


        function delete_professional_course(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalCourse' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_course ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function add_professional_experience() {
            $('#form_professional_experience')[0].reset();
            $('#form_professional_experience input[name="id"]').val('');
            $('#form_professional_experience span.help-block').text('');
            $('#modal_professional_experience .modal-title').html('Adicionar experiência/vivência');
            $('#modal_professional_experience').modal('show');
        }


        function edit_professional_experience(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalExperience' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_experience [name="' + key + '"]').val(value);
                            $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_experience .modal-title').html('Editar experiência/vivência');
                        $('#modal_professional_experience').modal('show');
                    }
                }
            });
        }


        function save_professional_experience() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalExperience' ?>',
                type: 'POST',
                data: $('#form_professional_experience').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_experience').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_experience').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_experience ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_experience [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_experience').prop('disabled', false);
                }
            });
        }


        function delete_professional_experience(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalExperience' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'about.php?tab=<?= $tab_experience ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function add_professional_preference() {
            $('#form_professional_preference')[0].reset();
            $('#form_professional_preference input[name="id"]').val('');
            $('#form_professional_preference span.help-block').text('');
            $('#modal_professional_preference .modal-title').html('Adicionar preferência');
            $('#modal_professional_preference').modal('show');
        }


        function edit_professional_preference(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalPreference' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_preference [name="' + key + '"]').val(value);
                            $('#form_professional_preference [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_preference .modal-title').html('Editar preferência');
                        $('#modal_professional_preference').modal('show');
                    }
                }
            });
        }


        function save_professional_preference() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalPreference' ?>',
                type: 'POST',
                data: $('#form_professional_preference').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_preference').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_preference').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_preference ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_preference [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_preference').prop('disabled', false);
                }
            });
        }


        function delete_professional_preference(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalPreference' ?>',
                    data: {id: id},
                    success: function ({status, erro}) {
                        if (status) {
                            location.href = 'about.php?tab=<?= $tab_preference ?>';
                        } else if (erro) {
                            alert(erro);
                        }
                    }
                });
            }
        }


        function save_professional_specialties() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalSpecialties' ?>',
                type: 'POST',
                data: $('#form_professional_specialties').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_specialties').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        location.href = 'about.php?tab=<?= $tab_experience ?>';
                    } else if (json.user_id !== undefined) {
                        alert(json.user_id);
                    }
                },
                complete: function () {
                    $('#btn_save_professional_specialties').prop('disabled', false);
                }
            });
        }


        function add_professional_restriction() {
            $('#form_professional_restriction')[0].reset();
            $('#form_professional_restriction input[name="id"]').val('');
            $('#form_professional_restriction span.help-block').text('');
            $('#modal_professional_restriction .modal-title').html('Adicionar restrição');
            $('#modal_professional_restriction').modal('show');
        }


        function edit_professional_restriction(id) {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/editProfessionalRestriction' ?>',
                data: {id: id},
                success: function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_restriction [name="' + key + '"]').val(value);
                            $('#form_professional_restriction [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_professional_restriction .modal-title').html('Editar restrição');
                        $('#modal_professional_restriction').modal('show');
                    }
                }
            });
        }


        function save_professional_restriction() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/saveProfessionalRestriction' ?>',
                type: 'POST',
                data: $('#form_professional_restriction').serialize(),
                beforeSend: function () {
                    $('#btn_save_professional_restriction').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        $('#modal_professional_restriction').modal('hide');
                        location.href = 'about.php?tab=<?= $tab_restriction ?>';
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_professional_restriction [name="' + key + '"]';
                            if (key === 'user_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_professional_restriction').prop('disabled', false);
                }
            });
        }


        function delete_professional_restriction(id) {
            if (confirm('Deseja excluir a serviço/preço?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'Professional.php/deleteProfessionalRestriction' ?>',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.href = 'about.php?tab=<?= $tab_restriction ?>';
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function contratarPlano() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/hirePlan' ?>',
                type: 'POST',
                data: $('#form_planos').serialize(),
                success: function () {
                    $('#modal_planos').modal('hide')
                }
            });
        }


        $('#average_value, #hours_per_month, #investment').on('change', function () {
            let average_value = parseInt($('#average_value').val());
            let hours_per_month = parseInt($('#hours_per_month').val());
            let monthly_revenue = average_value * hours_per_month;
            if (isNaN(monthly_revenue)) {
                monthly_revenue = null;
                $('#monthly_revenue').val('');
            } else {
                $('#monthly_revenue').val((monthly_revenue).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));
            }

            let investment = parseFloat($('#investment').val().replace('.', '').replace(',', '.'));
            let individual_return_on_investment = Math.max(0, monthly_revenue - investment);
            if (isNaN(individual_return_on_investment)) {
                individual_return_on_investment = null;
                $('#individual_return_on_investment').val('');
            } else {
                $('#individual_return_on_investment').html('R$ ' + (individual_return_on_investment).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));
            }
        });


        function ativarPlano() {
            $.ajax({
                url: '<?= BASE_URL . 'Professional.php/activatePlan' ?>',
                type: 'POST',
                data: $('#form_plano_ouro').serialize(),
                success: function () {
                    $('#modal_plano_ouro').modal('hide')
                }
            });
        }

        $('#modal_afiliado').on('show.bs.modal', function () {
            $('#affiliate_terms_and_conditions').prop('checked', false).trigger('change');
        });

        $('#affiliate_terms_and_conditions').on('change', function (e, i) {
            $('#btnSerUmAfiliado').prop('disabled', !e.currentTarget.checked);
        });

        function serUmAfiliado() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePersonalData' ?>',
                type: 'POST',
                data: {
                    name: $('#form_personal_data_name').val(),
                    wanna_be_an_affiliate: 1
                },
                success: function () {
                    $('#modal_afiliado').modal('hide');
                    alert('Pedido de afiliação enviado com sucesso!');
                    window.location.reload();
                }
            });
        }


        function salvarChavePix() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/savePixKey' ?>',
                type: 'POST',
                data: {pix_key: $('#chave_pix').val()},
                success: function () {
                    alert('Chave PIX salva com sucesso!');
                    window.location.reload();
                }
            });
        }


        function deixarDeSerUmAfiliado() {
            if (confirm('Tem certeza de que quer deixar de ser um afiliado?')) {
                $.ajax({
                    url: '<?= BASE_URL . 'User.php/stopBeingAnAffiliate' ?>',
                    type: 'POST',
                    success: function () {
                        alert('Pedido de desfiliação enviado com sucesso!');
                        window.location.reload();
                    }
                });
            }
        }

    </script>

<?php require_once('footer.php'); ?>