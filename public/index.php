<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $total_recent_news_home_page = $row['total_recent_news_home_page'];
    $search_title = $row['search_title'];
    $search_transition = $row['search_transition'] == 'fade' ? 'slide carousel-fade' : $row['search_transition'];
    $search_photo = $row['search_photo'];
    $duration_photo = $row['duration_photo'];
    $search_second_photo = $row['search_second_photo'];
    $duration_second_photo = $row['duration_second_photo'];
    $search_third_photo = $row['search_third_photo'];
    $duration_third_photo = $row['duration_third_photo'];
    $search_background_image = $row['search_background_image'];
    $enable_background_image = $row['enable_background_image'];
    $testimonial_title = $row['testimonial_title'];
    $testimonial_photo = $row['testimonial_photo'];
    $testimonial_status = $row['testimonial_status'];
    $what_we_do_title = $row['what_we_do_title'];
    $what_we_do_title_2 = $row['what_we_do_title_2'];
    $what_we_do_title_3 = $row['what_we_do_title_3'];
    $what_we_do_status = $row['what_we_do_status'];
    $job_by_company_title = $row['job_by_company_title'];
    $job_by_company_status = $row['job_by_company_status'];
    $job_by_category_title = $row['job_by_category_title'];
    $job_by_category_status = $row['job_by_category_status'];
    $latest_news_title = $row['latest_news_title'];
    $latest_news_status = $row['latest_news_status'];
    $partner_title = $row['partner_title'];
    $partner_status = $row['partner_status'];
    $color_front_end = $row['color_front_end'];
    $color_back_end = $row['color_back_end'];
    $how_many_result_per_page = $row['how_many_result_per_page'];
    $default_location = $row['default_location'];
    $portal_mission = $row['portal_mission'];
    $background_music = $row['background_music'];
    $background_music_2 = $row['background_music_2'];
    $login_site_bg = $row['login_site_bg'];
    $login_cuidador_bg = $row['login_cuidador_bg'];
    $ai_enabled = $row['ai_enabled'];
    $ai_element_code = $row['ai_element_code'];
}

if (isset($_SESSION['user']['state_id']) and isset($_SESSION['user']['city_id'])) {
    $statement = $pdo->prepare("SELECT a.city_name, b.state_code 
                                              FROM tbl_cities a
                                              INNER JOIN tbl_states b ON b.state_id = a.state_id
                                              WHERE b.state_id=? AND a.city_id=?");
    $statement->execute([$_SESSION['user']['state_id'], $_SESSION['user']['city_id']]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    $uf = $result['state_code'] ?? '';
    $lc = $result['city_name'] ?? '';
} else {
    $uf = '';
    $lc = '';
}

if (!((isset($_REQUEST['uf']) and isset($_REQUEST['uf'])) or ($uf and $lc))) {
    $statement = $pdo->prepare("SELECT zip_code FROM tbl_user WHERE id=?");
    $statement->execute([$_SESSION['user']['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    $ch = curl_init();
    if (!empty($result['zip_code'])) {
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/{$result['zip_code']}/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $resultCh = json_decode(curl_exec($ch));
        curl_close($ch);

        $uf = $resultCh->uf ?? null;
        $lc = $resultCh->localidade ?? null;
    } else {
        curl_setopt($ch, CURLOPT_URL, 'http://ipinfo.io/' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') . '/json');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $ipInfo = json_decode(curl_exec($ch));
        curl_close($ch);

        $statement = $pdo->prepare("SELECT a.city_name, b.state_code 
                                              FROM tbl_cities a
                                              INNER JOIN tbl_states b ON b.state_id = a.state_id
                                              WHERE a.city_name=? AND b.state_name=?");
        $statement->execute([$ipInfo->city ?? null, $ipInfo->region ?? null]);
        $resultCh = $statement->fetch(PDO::FETCH_ASSOC);

        $uf = $resultCh['state_code'] ?? '';
        $lc = $resultCh['city_name'] ?? '';
    }
}

$page = $_REQUEST['p'] ?? 1;

$searchedProduct = strip_tags(html_entity_decode($_REQUEST['product'] ?? ''));
$searchedService = strip_tags(html_entity_decode($_REQUEST['service'] ?? ''));
$kw_value = strip_tags($_REQUEST['kw'] ?? '');
$cg_value = strip_tags($_REQUEST['cg'] ?? '');
$lt_value = strip_tags(html_entity_decode($_REQUEST['id'] ?? ''));
$uf_value = strip_tags($_REQUEST['uf'] ?? $uf);
$lc_value = strip_tags($_REQUEST['lc'] ?? $lc);
$activeLetterProduct = strip_tags($_REQUEST['letter']['p'] ?? 'A');
$activeLetterService = strip_tags($_REQUEST['letter']['s'] ?? 'A');
$cat = $_REQUEST['cat'] ?? 'professionals';
$fam = $_REQUEST['fam'] ?? [];
$famProduct = $fam['p'] ?? '';
if (strlen($famProduct) == 0) {
    $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families
                                       WHERE role = 'Product Company' ORDER BY name ASC LIMIT 1");
    $statement->execute();
    $famProduct = $statement->fetch()['name'] ?? null;
}
$famService = $fam['s'] ?? '';
if (strlen($famService) == 0) {
    $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families
                                       WHERE role = 'Service Company' ORDER BY name ASC LIMIT 1");
    $statement->execute();
    $famService = $statement->fetch()['name'] ?? null;
}

$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      WHERE b.state_code=? AND a.city_name=?');
$statement->execute([$uf_value, $lc_value]);
$locationUser = $statement->fetch();
$stateId = $locationUser['state_id'] ?? $_SESSION['user']['state_id'] ?? null;
$cityId = $locationUser['city_id'] ?? $_SESSION['user']['city_id'] ?? null;
$userId = $_SESSION['user']['city_id'] ?? null;

$statement = $pdo->prepare("SELECT a.* FROM tbl_advertisement a 
                                     LEFT JOIN tbl_user b ON b.id = a.company_id
                                     WHERE a.adv_location LIKE 'Home Page%'
                                           AND ((a.state_id=? AND a.city_id=? AND b.id = ?) OR (b.state_id=? AND b.city_id=?) OR b.name = 'TrataFeridas')
                                     ORDER BY RAND()");
$statement->execute([$stateId, $cityId, $userId, $stateId, $cityId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$advs = [];
foreach ($result as $k => $row) {
    $advs[$row['adv_location']][] = [
            'type' => $row['adv_type'],
            'photo' => $row['adv_photo'],
            'url' => $row['adv_url'],
            'adsense_code' => $row['adv_adsense_code'],
    ];
}


$adv_home = $advs['Home Page (Below What We Do)'] ?? [];
$adv_offers = $advs['Home Page (Below Company Section)'] ?? [];
$adv_vacancies = $advs['Home Page (Below Category Section)'] ?? [];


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
                                          AND s.product_name REGEXP ?
                                          AND (t.offer_category_name = ? OR CHAR_LENGTH('{$cg_value}') = 0)
                                    GROUP BY s.product_name
                                    ORDER BY s.product_name ASC");
$statement->execute(['^' . ($lt_value === '#' ? '\W' : $lt_value), $cg_value]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$productOffers = array_column($result, 'product_name');


$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_code');


if ($uf_value === '1') {
    $statement = $pdo->prepare('SELECT city_name 
                                FROM tbl_cities
                                ORDER BY city_name ASC');
    $statement->execute();
} else {
    $statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                          FROM tbl_cities a
                                          INNER JOIN tbl_states b ON b.state_id = a.state_id
                                          LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                          WHERE b.state_code=?
                                          ORDER BY c.state_id DESC, a.city_name ASC');
    $statement->execute([$uf_value]);
}
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_name');

if (is_file("images/$login_cuidador_bg")) {
    $bg = BASE_URL . "images/$login_cuidador_bg";
} else {
    $bg = null;
}

?>

<link rel="stylesheet" href="<?= BASE_URL ?>css/typeaheadjs.css">

<style>

    #background {
        background-image: url('<?= $bg ?>');
        position: relative;
        top: 0;
        opacity: .3;
        z-index: 0;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center top;
    }

    #background > div {
        opacity: 1 !important;
        z-index: 2 !important;
    }

    a {
        text-decoration: none;
    }

    .job-company {
        padding-top: 20px;
        padding-bottom: 10px;
        overflow: hidden;
    }

    .job-company .form-group .form-control {
        height: 32px;
        font-size: 0.9rem;
    }

    #letter_offer label.btn {
        margin-bottom: 4px;
    }

    #letter_offer label.btn-primary {
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
    }

    #carousel-index img {
        min-height: 100%;
        min-width: 100%;
        height: auto;
        width: auto;
        margin-top: auto;
        margin-bottom: auto;
        object-fit: cover;
    }

    .service-item {
        margin: 0 !important;
        border: 0 !important;
        /*background: transparent !important;*/
    }

    .slider-item {
        padding: 60px 0 !important;
    }

    .job1 {
        width: 100%;
        height: auto;
        padding: 20px 0 50px 0;
    }

    .job-company .card .card-header,
    .btn_check_offer {
        padding: .5rem 1.25rem;
        background-color: <?= '#' . $color_front_end ?> !important;
        border-color: <?= '#' . $color_front_end ?>;
    }

    #modal_offer .modal-dialog {
        padding-left: 14px !important;
        padding-right: 14px !important;
    }

    #modal_offer .modal-content .modal-header {
        background-color: <?= '#' . $color_front_end ?>;
        color: #ffffff;
        border-radius: 0;
        padding: 0.5rem 1rem;
    }

    #modal_offer .modal-body h4,
    #modal_offer .modal-body h5 {
        color: <?= '#' . $color_front_end ?>;
    }

    #addon_search_offer {
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
    }

    #menu-box .btn {
        color: #fff;
        margin: 2px auto;
        padding: 4px 8px !important;
        border-color: rgba(127, 127, 127, 0.51);
        font-size: 16px;
        font-weight: 600;
        line-height: 1.3333333;
    }

    #menu-box .btn:hover,
    #menu-box .dropdown-menu > li:hover {
        background: #fff !important;
        color: <?= '#' . $color_front_end ?>;
    }

    #menu-box .btn-primary {
        background: <?= '#' . $color_front_end ?> !important;
    }

    #menu-box a.btn {
        border-top-left-radius: 8px !important;
        border-bottom-left-radius: 8px !important;
    }

    #btn_vagas,
    #btn_funcao {
        background-color: #fff;
        color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
        border-radius: 8px;
        font-weight: bold;
    }

    #menu-box button.btn {
        border-top-right-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
    }

    #menu-box .dropdown-menu {
        background: <?= '#' . $color_front_end ?>
    }

    #menu-box .dropdown-menu > li > a {
        color: #fff;
    }

    #menu-box .dropdown-menu > li:hover > a {
        color: <?= '#' . $color_front_end ?>;
    }

    .card .card-body p.small {
        line-height: 1.3;
    }

    .card .card-body .carousel img {
        padding: 5px 30px 25px 30px;
        /*padding: 5px 40px 35px 40px;*/
        height: 180px;
    }

    .card .card-title h4,
    .card .card-title h6,
    .card h5.text-left {
        color: <?= '#' . $color_front_end ?>;
        font-weight: bold;
    }

    .carousel-control-prev-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23<?= $color_front_end ?>' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath d='M5.25 0l-4 4 4 4 1.5-1.5L4.25 4l2.5-2.5L5.25 0z'/%3e%3c/svg%3e");
    }

    .carousel-control-next-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23<?= $color_front_end ?>' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath d='M2.75 0l-1.5 1.5L3.75 4l-2.5 2.5L2.75 8l4-4-4-4z'/%3e%3c/svg%3e");
    }

    .carousel-indicators li {
        background-color: <?= '#' . $color_front_end ?>;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .service-item .title h2 {
        font-size: 16px;
        padding: 0 10px;
        margin-bottom: 0;
    }

    .service-item .icon img {
        width: 135px;
        border-radius: 50%;
    }

    #slider_header span {
        font-size: 1.7rem;
    }

    @media only screen and (max-width: 767px) {
        #menu-box {
            width: 100%;
            margin: 0 auto;
            border-radius: 12px;
            position: relative;
            top: 20px;
            padding: 30px 0 0 0 !important;
            z-index: 1;
        }

        .form-check-inline {
            font-size: .8rem;
        }

        .service-item .title h2 {
            font-size: 12px;
            padding: 0 8px;
        }

        #btn_search_offer,
        #btn_search_offer_2 {
            font-size: .8rem;
        }

        #btn_vagas,
        #btn_funcao {
            font-size: 0.7rem;
        }

        #menu-box .btn {
            font-size: 10px;
        }

        #search_opportunities label {
            margin-bottom: 0;
        }

        .form-group label {
            font-weight: normal;
            margin-bottom: 0;
            font-size: .8rem;
        }

        .slider-item {
            padding: 10px !important;
        }

        #slider_header span {
            font-size: 1.1rem;
        }

        .service-item .icon img {
            width: 120px;
        }

        .slider-item .container .row {
            padding: 5px 0 6px !important;
        }

        .headline h2 {
            font-size: 25px !important;
        }

        .headline-icon {
            display: none !important;
        }

        #letter_offer label.btn {
            padding: .125rem .25rem;
        }

        .ad-full img {
            min-height: 80px;
        }

        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities input::-webkit-input-placeholder,
        #search_opportunities input::-moz-placeholder {
            font-size: 10px;
        }
    }

    #search_opportunities .input-group-sm > .custom-select,
    #search_opportunities .input-group-sm > .form-control,
    #search_opportunities .input-group-sm > .input-group-append > .btn,
    #search_opportunities .input-group-sm > .input-group-append > .input-group-text,
    #search_opportunities .input-group-sm > .input-group-prepend > .btn,
    #search_opportunities .input-group-sm > .input-group-prepend > .input-group-text {
        border: 2px solid;
    }

    #search_opportunities .btn-group-sm > .btn,
    #search_opportunities .btn-sm {
        border-width: 2px;
        line-height: 1.4;
    }

    @media only screen and (min-width: 768px) {
        #search_opportunities .input-group-sm > .custom-select,
        #search_opportunities .input-group-sm > .form-control:not(textarea) {
            height: calc(2em + .5rem + 2px);
        }

        #search_opportunities .input-group-sm > .custom-select,
        #search_opportunities .input-group-sm > .form-control,
        #search_opportunities .input-group-sm > .input-group-append > .btn,
        #search_opportunities .input-group-sm > .input-group-append > .input-group-text,
        #search_opportunities .input-group-sm > .input-group-prepend > .btn,
        #search_opportunities .input-group-sm > .input-group-prepend > .input-group-text {
            padding: .25rem .5rem;
            font-size: 1rem;
            border: 3px solid;
            /*font-size: .975rem;*/
            line-height: 2;
            /*border-radius: .2rem;*/
        }

        #search_opportunities .btn-group-sm > .btn,
        #search_opportunities .btn-sm {
            padding: .25rem .5rem;
            font-size: 1rem;
            /*font-size: .975rem;*/
            line-height: 1.8;
            border-radius: .2rem;
            border-width: 3px
        }

        /*------------------------------------------------*/
        #menu-box {
            width: 700px;
            margin: 0 auto;
            border-radius: 12px;
            position: relative;
            top: 180px;
            padding: 30px 0 0 0 !important;
            z-index: 1;
        }

        .slider-area .container {
            max-width: 36%;
        }

        #slider_header {
            padding-bottom: 20px;
        }


        .card.border-secondary {
            border: 3px solid <?= '#' . $color_front_end ?> !important;
        }

        .card.border-secondary ul li a {
            font-size: 1.2rem;
        }
    }

    .slider-area form input,
    .slider-area form select {
        font-size: 0.9rem;
    }

    .slider-area .container .slider-text h1 {
        color: #ff0;
        font-weight: bold;
        text-shadow: 0 1px 2px<?= '#' . $color_front_end ?>;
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

    #geolocalization_menu {
        position: absolute;
        top: 260px;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    #geolocalization_menu label.geolocalization_menu-toggle {
        cursor: pointer;
        -webkit-box-shadow: 0 5px 11px 0 rgba(0, 0, 0, 0.18), 0 4px 15px 0 rgba(0, 0, 0, 0.15);
        box-shadow: 0 5px 11px 0 rgba(0, 0, 0, 0.18), 0 4px 15px 0 rgba(0, 0, 0, 0.15);
    }

    #geolocalization_menu label:focus {
        outline: none;
    }

    #geolocalization_menu .geolocalization_menu {
        position: absolute;
        top: 0;
        left: 0;
        background: #fff;
        max-width: 300px;
        width: calc(100% - 50px);
        height: auto;
        z-index: 1000;
        transform: translate3d(-100%, 0, 0);
        transition: transform 0.35s;
        -webkit-box-shadow: 0 5px 11px 0 rgba(0, 0, 0, 0.18), 0 4px 15px 0 rgba(0, 0, 0, 0.15);
        box-shadow: 0 5px 11px 0 rgba(0, 0, 0, 0.18), 0 4px 15px 0 rgba(0, 0, 0, 0.15);
    }

    #geolocalization_menu .geolocalization_menu label.geolocalization_menu-toggle {
        position: absolute;
        top: 30%;
        right: -50px;
        width: 50px;
        height: 50px;
        line-height: 0px;
        display: block;
        padding: 0;
        text-indent: -9999px;
        background: #fff url(<?= BASE_URL . 'assets/uploads/target.png' ?>) 50% 50%/25px 25px no-repeat;
    }

    /* hide inputs */
    #geolocalization_menu .geolocalization_menu-checkbox {
        display: none;
    }

    /* hide navigation icon for sublabels */
    #geolocalization_menu .geolocalization_menu .geolocalization_menu label.geolocalization_menu-toggle {
        background: none;
    }

    /* fade in checked menu */
    #geolocalization_menu .geolocalization_menu-checkbox:checked + .geolocalization_menu {
        transform: translate3d(0, 0, 0);
    }

    #modal_geolocalization .btn {
        border-radius: 4px;
    }

    .slider-area .container {
        padding-top: 10px;
        padding-bottom: 10px;
    }

    #search_opportunities label {
        margin-bottom: 0;
        font-weight: bold;;
        */ font-size: 1.3rem;
    }

    .link_label {
        margin-bottom: 0;
        font-weight: bold;;
        */ font-size: 1.2rem;
    }

    input.category + label {
        font-size: 1.2rem;
    }

    @media only screen and (max-width: 767px) {
        #search_opportunities input::placeholder,
        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities select::placeholder,
        #search_opportunities select::-ms-input-placeholder,
        #search_opportunities select::-ms-input-placeholder {
            font-size: 0.6rem !important;
        }

        .slider-area .container {
            padding-top: 10px;
        }

        #btn_url_exchange {
            padding-top: 24px;
        }

        #search_opportunities label {
            font-size: .8rem;
        }

        .link_label {
            font-size: .8rem;
        }

        input.category + label {
            font-size: 1.1rem;
        }
    }

    #search_opportunities .input-group-text,
    #search_opportunities .form-control {
        color: <?= '#' . $color_front_end ?>;
    }

    .slider-area .card {
        background-color: #fffc;
        border-radius: 10px;
        box-shadow: 1px 2px 5px 0 rgba(0, 0, 0, 0.07), 1px 4px 11px 0 rgba(0, 0, 0, 0.3);
    }

    .service {
        padding-top: 0;
        padding-bottom: 0 !important;
    }

    .custom-control-label::before {
        border-color: <?= '#' . $color_front_end ?>;
    }

</style>

<?php

$kw = $_REQUEST['kw'] ?? null;
$lc = $_REQUEST['lc'] ?? null;
$ct = $_REQUEST['ct'] ?? null;
$cp = $_REQUEST['cp'] ?? null;

if (($_SESSION['user']['role'] ?? '') == 'Professional') {
    $btn_url_exchange = '<a href="about.php/#tab_8" class="btn btn-sm btn-outline-primary text-nowrap">
                                Plantões | Cadastrar/Encontrar
                            </a>';
} elseif (($_SESSION['user']['role'] ?? '') == 'Company') {
    $btn_url_exchange = '<a href="privacy-policy.php/#tab_9" class="btn btn-sm btn-outline-primary text-nowrap">
                                Plantões | Cadastrar/Encontrar
                            </a>';
} else {
    $btn_url_exchange = '<button type="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized" class="btn btn-sm btn-outline-primary text-nowrap">
                                Plantões | Cadastrar/Encontrar
                            </button>';
}


$buscaTipos = [
        'Cuidador de adultos',
        'Cuidador de crianças',
        'Cuidador de gestantes',
        'Cuidador de idosos',
        'Cuidador para pós-cirúrgico',
        'Cuidador para Diabéticos',
        'Cuidador para Doença de Alzheimer',
        'Cuidador para Doença de Parkinson',
        'Cuidador para Limitações físicas',
        'Cuidador para Necessidades especiais',
        'Cuidador para Portadores de artrite',
        'Cuidador para Pós-parto',
        'Cuidador para Recém-nascidos',
//    'Cuidador para Recuperação de cirurgia',
        'Cuidador para Recuperação de saúde',
        'Cuidador para Solidão',
        'Enfermeiro',
        'Auxiliar de Enfermagem',
        'Fisioterapeuta',
];

$letter_indexes = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',];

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

    .contact-area {
        padding-bottom: 0;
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

    #search_opportunities h3,
    #search_opportunities h4 {
        font-weight: bold;
        color: <?= '#' . $color_front_end ?>;
    }

    #search_opportunities label {
        margin-bottom: 0;
    }

    @media only screen and (min-width: 768px) {
        #search_opportunities .input-group-sm > .custom-select,
        #search_opportunities .input-group-sm > .form-control:not(textarea) {
            height: calc(2em + .5rem + 2px);
        }

        #search_opportunities .input-group-sm > .custom-select,
        #search_opportunities .input-group-sm > .form-control,
        #search_opportunities .input-group-sm > .input-group-append > .btn,
        #search_opportunities .input-group-sm > .input-group-append > .input-group-text,
        #search_opportunities .input-group-sm > .input-group-prepend > .btn,
        #search_opportunities .input-group-sm > .input-group-prepend > .input-group-text {
            padding: .25rem .5rem;
            font-size: .975rem;
            line-height: 2;
        }

        #search_opportunities .btn-group-sm > .btn,
        #search_opportunities .btn-sm {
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

        .contact-area h3 {
            font-size: 2.5rem !important;
        }

        .headline.headline-white h2,
        .headline.headline-primary h2 {
            font-size: 40px;
        }


    }

    .headline.headline-primary h2,
    .testimonial-text,
    .testimonial-area .testimonial-gallery .owl-dots .owl-dot.active {
        color: <?= '#' . $color_back_end ?> !important;
    }

    @media only screen and (max-width: 767px) {
        .contact-area {
            padding-top: 0;
        }

        .contact-area h3 {
            font-size: 1.2rem;
        }

        .how_to_it_works_title,
        #how_to_hire_or_buy {
            font-size: 1.2rem;
        }

        .banner-text h1 {
            font-size: 20px;
        }

        .searchbox {
            margin-top: 10px;
        }

        #search_opportunities h4 {
            margin-bottom: 0;
        }

        h4.text-info {
            font-size: .8rem !important;
            line-height: 1
        }

        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities input::-webkit-input-placeholder,
        #search_opportunities input::-moz-placeholder {
            font-size: 10px;
        }

        #search_opportunities input::placeholder,
        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities input::-ms-input-placeholder,
        #search_opportunities select::placeholder,
        #search_opportunities select::-ms-input-placeholder,
        #search_opportunities select::-ms-input-placeholder {
            font-size: 0.6rem !important;
        }

        #search_opportunities label {
            margin-bottom: 0;
            font-size: .8rem;
        }

        #search_opportunities h4 {
            font-size: 1rem;
        }

        .service-item .desc {
            padding: 0 15px;
        }

        .service-item .desc p {
            margin-bottom: 0;
        }

        .h3, h3 {
            font-size: 1.3rem;
            margin-bottom: 0;
        }

        .top-header a {
            font-weight: bold;
        }

        .headline h2 {
            font-size: 20px;
        }
    }

    #search_opportunities .input-group-text,
    #search_opportunities .form-control {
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

    .nav-pills .nav-link {
        padding: .2rem .4rem;
    }

    .text_strong {
        font-size: .9rem;
        font-weight: bold;
    }

    #search_opportunities label {
        box-sizing: content-box;
    }

    #search_opportunities label i {
        background-size: cover;
        background-repeat: no-repeat;
        display: inline-block;
        vertical-align: -.125em;
        width: 1em;
        height: 1em;
        border-radius: 50%;
    }

    .category {
        font-size: 1.25rem;
        border-width: 1px !important;
    }

    .nav-link2 {
        width: 100%;
        border-radius: var(--bs-nav-pills-border-radius);
        display: block;
        padding: var(--bs-nav-link-padding-y) var(--bs-nav-link-padding-x);
        font-weight: var(--bs-nav-link-font-weight);
        color: var(--bs-nav-link-color);
        text-decoration: none;
        background: 0 0;
        transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out;
    }

    .bg-image {
        background-size: cover;
        background-position-x: center;
        background-position-y: top;
        display: inline-block;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .btn_whatsapp_index {
        background-image: url(images/SolicitarContato.png);
        background-color: transparent;
        background-size: contain;
        background-repeat: no-repeat;
        width: 234px;
        height: 82px;
        box-shadow: none;
        border-radius: 0 !important;
    }

    @media only screen and (max-width: 767px) {
        .category {
            font-size: 0.85rem;
        }

        .bg-image {
            width: 12px;
            height: 12px;
            border-radius: 0 !important;
        }

        .btn_whatsapp_index {
            width: 175px;
            height: 61px;
        }
    }

    .professional_icon {
        background-image: url(images/ICONEPROFISSIONAIS.png);
    }

    .product_icon {
        background-image: url(images/ICONEPRODUTOS.png);
    }

    .service_icon {
        background-image: url(images/ICONESERVICOS.png);
    }

    #login_site_bg {
        position: relative;
    }

    #login_site_bg:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url(<?= BASE_URL . 'images/' . $login_site_bg ?>);
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        opacity: .3;
        z-index: -1;
    }

</style>

<?php if ($ai_enabled) : ?>
    <div><?= $ai_element_code ?></div>
<?php endif; ?>

<audio id="background_music">
    <source src="<?= $background_music ? BASE_URL . 'assets/uploads/' . $background_music : '' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<audio id="background_music_2">
    <source src="<?= $background_music_2 ? BASE_URL . 'assets/uploads/' . $background_music_2 : '' ?>"
            type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<audio id="background_music_3">
    <source src="<?= BASE_URL . 'assets/uploads/Afiliados.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<audio id="background_audio_home_procura">
    <source src="<?= BASE_URL . 'media/Home-Procura.mp3' ?>" type="audio/mpeg">
    Seu navegador não suporta o elemento de áudio.
</audio>

<?php

$q = $pdo->prepare("SELECT * FROM tbl_partner 
						   WHERE type = 2 AND is_active = 1 AND 
						         (is_standard = 1 OR (city_id = '$cityId' OR CHAR_LENGTH('$cityId') = 0))
						   ORDER BY is_standard ASC, id ASC
							");
$q->execute();
$advertisers = $q->fetchAll();

?>

<?php if (count($advertisers) > 0): ?>
    <div class="advertiser py-0">
        <div class="container">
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
            <hr class="m-1" style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
        </div>
    </div>
<?php endif; ?>


<div id="login_site_bg">
    <div class="contact-area">
        <div class="container text-center">

            <h3 class="text-primary mb-0 py-3" style="font-weight: bold;"><?= $portal_mission ?></h3>

            <?php if (($_SESSION['user']['role'] ?? null) === 'Contractor') : ?>
                <div class="col-12 col-sm-auto">
                    <button type="button" class="btn btn-primary rounded-circle ml-3 btnAudioHomeProcura"
                            onclick="executarAudioHomeProcura();" style="width: 38px;">
                        <i class="fa fa-volume-up text-white"></i>
                    </button>
                </div>
            <?php endif; ?>

        </div>
    </div>


    <?php
    $category = ucfirst(substr($cat, 0, -1));

    $q = $pdo->prepare("
                        SELECT a.*, b.name AS family_name FROM tbl_service a
                        LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        WHERE a.category = 'Professional' AND a.status = 'Active'
                        ORDER BY a.name ASC
                    ");
    $q->execute();
    $res1 = $q->fetchAll();
    $q = $pdo->prepare("
                        SELECT a.*, b.name AS family_name FROM tbl_service a
                        LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        WHERE a.category = 'Service' AND a.status = 'Active'
                        ORDER BY a.name ASC
                    ");
    $q->execute();
    $res1x = $q->fetchAll();


    $q = $pdo->prepare("
                        SELECT a.*, b.name AS family_name FROM tbl_service a
                        LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        WHERE a.category = 'Product' AND a.status = 'Active'
                        ORDER BY a.name ASC
                    ");
    $q->execute();
    $res1b = $q->fetchAll();

    $q = $pdo->prepare("
                        SELECT a.*, b.name AS family_name FROM tbl_service a
                        LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        WHERE a.category = 'Service' AND a.status = 'Active'
                        ORDER BY a.name ASC
                    ");
    $q->execute();
    $res1c = $q->fetchAll();


    $q = $pdo->prepare("
                        SELECT a.*, b.name AS family_name FROM tbl_service a
                        LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        WHERE a.category = 'Other' AND a.status = 'Active'
                        ORDER BY a.name ASC
                    ");
    $q->execute();
    $res1d = $q->fetchAll();


    $resTitle = [
            '1' => 'Profissionais',
            '2' => 'Todos',
            '3' => 'Empresas',
    ];

    $arrLikeSearchProducts = [];
    foreach (explode(' ', $searchedProduct) as $searchP) {
        $arrLikeSearchProducts[] = "s.default_name LIKE '%$searchP%'";
    }
    $likeSearchProducts = implode(' OR ', $arrLikeSearchProducts);
    $q = $pdo->prepare("
                        SELECT s.default_name, s.family_name FROM (
                            SELECT a.name AS default_name, b.name AS family_name 
                            FROM tbl_default_products a 
                            LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                            UNION
                            SELECT a.name AS default_name, a.family_name
                            FROM tbl_products a
                            LEFT JOIN tbl_user b ON b.id = a.company_user_id AND (b.city_id = '$cityId' OR CHAR_LENGTH('$cityId') = 0 OR b.city_id IS NULL)
                            WHERE a.category = 'Product' AND a.default_id IS NULL) s
                        WHERE ($likeSearchProducts OR CHAR_LENGTH('$searchedProduct') = 0)
                        GROUP BY s.default_name
                        ORDER BY s.default_name ASC
                    ");
    $q->execute();
    $res2 = $q->fetchAll();


    $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE product = 1 ORDER BY name ASC");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $productFamilies = array_column($result, 'name');
    if ($cat == 'products' and strlen($famProduct) == 0) {
        $famProduct = $productFamilies[0] ?? '';
    }

    $arrLikeSearchServices = [];
    foreach (explode(' ', $searchedService) as $searchS) {
        $arrLikeSearchServices[] = "s.default_name LIKE '%$searchS%'";
    }
    $likeSearchServices = implode(' OR ', $arrLikeSearchServices);
    $q = $pdo->prepare("
                        SELECT s.default_name, s.family_name FROM 
                            (SELECT a.name AS default_name, b.name AS family_name 
                             FROM tbl_default_services a 
                             LEFT JOIN tbl_default_service_families b ON b.id = a.family_id
                        UNION
                            SELECT a.name AS default_name, a.family_name
                            FROM tbl_products a
                            LEFT JOIN tbl_user b ON b.id = a.company_user_id AND (b.city_id = '$cityId' OR CHAR_LENGTH('$cityId') = 0 OR b.city_id IS NULL)
                            WHERE a.category = 'Service' AND a.default_id IS NULL) s
                        WHERE ($likeSearchServices OR CHAR_LENGTH('$searchedService') = 0)
                        GROUP BY s.default_name
                        ORDER BY s.default_name ASC
                    ");
    $q->execute();
    $res3 = $q->fetchAll();


    $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE service = 1 ORDER BY name ASC");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    $serviceFamilies = array_column($result, 'name');

    if ($cat == 'services' and strlen($famService) == 0) {
        $famService = $serviceFamilies[0] ?? '';
    }

    $submenu_index = [];
    $submenuAbout = [];
    $submenuDisclaimer = [];
    $submenuPrivacy = [];

    foreach ($submenuAbout as $k => $submenu) {
        $submenu_index[0][] = $submenu;
    }

    foreach ($submenuDisclaimer as $k => $submenu) {
        $submenu_index[1][] = $submenu;
    }

    foreach ($submenuPrivacy as $k => $submenu) {
        $submenu_index[2][] = $submenu;
    }

    ?>

    <div id="background2">

        <?php //if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? null == 'Contractor')): ?>
        <div class="row justify-content-center">
            <div class="col-auto">
                <ul class="nav nav-pills nav-fill" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link2 px-3 py-1 fw-bold category btn btn-outline-primary rounded-pill<?= $category != 'Professional' ? '' : ' active' ?>"
                                id="pills-professionals-tab" data-bs-toggle="pill" data-bs-target="#pills-professionals"
                                type="button" role="tab" aria-controls="pills-professionals"
                                aria-selected="<?= $category != 'Professional' ? 'false' : 'true' ?>">Nossas
                            Especialidades
                        </button>
                    </li>
                    <li class="nav-item mx-2" role="presentation">
                        <button class="nav-link2 px-3 py-1 fw-bold category btn btn-outline-primary rounded-pill<?= $category == 'Product' ? ' active' : '' ?>"
                                id="pills-products-tab"
                                data-bs-toggle="pill" data-bs-target="#pills-products" type="button" role="tab"
                                aria-controls="pills-products"
                                aria-selected="<?= $category == 'Product' ? 'true' : 'false' ?>">Nossos Tratamentos
                        </button>
                    </li>
                </ul>
            </div>
        </div>
        <?php //endif; ?>

        <?php if ($what_we_do_status == 'Show'): ?>
            <div class="service">
                <div class="py-3 container">

                    <div class="row justify-content-center">
                        <div class="col col-md-10">
                            <div class="banner-carousel owl-carousel">
                                <?php foreach ($adv_home as $adv): ?>
                                    <div class="ad-full">
                                        <?php
                                        if ($adv['type'] == 'Adsense Code') {
                                            echo $adv['adsense_code'];
                                        } else {
                                            if ($adv['url'] == '') {
                                                echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                            } else {
                                                echo '<a href="' . (!str_contains($adv['url'], 'http') ? (!empty($_SERVER['HTTPS']) ? 'https://' : 'http://') : '') . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                            }
                                        }
                                        ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <hr class="m-1" style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane<?= $category != 'Professional' ? '' : ' show active' ?>"
                             id="pills-professionals" role="tabpanel" aria-labelledby="pills-professionals-tab"
                             tabindex="0">
                            <?php if ($what_we_do_title != ''): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="headline headline-primary">
                                            <h2><?= $what_we_do_title ?></h2>
                                            <div class="headline-icon"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <?php
                                    $link = 'role="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized" data-redirect="contratar-cuidador.php?cat=professional" style="cursor: pointer;"';
                                    foreach ($res1 as $row) {
                                        if (isset($_SESSION['user'])) {
                                            $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=professional&prof=' . str_replace(' ', '+', $row['name'] ?? '') . '"';
                                        }
                                        ?>
                                        <div class="col-4 col-md-2">
                                            <a role="button" onclick="mostrarConteudoModalOstomia('<?= $row['id'] ?>')">
                                                <div class="service-item">
                                                    <div class="icon"><img
                                                                src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                                alt="<?= $row['name'] ?>"></div>
                                                    <div class="title">
                                                        <h2><strong><?= $row['name'] ?></strong></h2>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane<?= $category == 'Product' ? ' show active' : '' ?>" id="pills-products"
                             role="tabpanel" aria-labelledby="pills-products-tab"
                             tabindex="0">
                            <?php if ($what_we_do_title_2 != ''): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="headline hadline-primary">
                                            <h2><?= $what_we_do_title_2 ?></h2>
                                            <div class="headline-icon"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <?php
                                    $link = 'role="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized" data-redirect="contratar-cuidador.php?cat=professional" style="cursor: pointer;"';
                                    foreach ($res1x as $rowx) {
                                        if (isset($_SESSION['user'])) {
                                            $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=professional&prof=' . str_replace(' ', '+', $rowx['name'] ?? '') . '"';
                                            $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=professional&prof=' . str_replace(' ', '+', $rowx['name'] ?? '') . '"';
                                        }
                                        ?>
                                        <div class="col-4 col-md-2">
                                            <a role="button"
                                               onclick="mostrarConteudoModalOstomia('<?= $rowx['id'] ?>')">
                                                <div class="service-item">
                                                    <div class="icon"><img
                                                                src="<?= BASE_URL . 'assets/uploads/' . $rowx['photo'] ?>"
                                                                alt="<?= $rowx['name'] ?>"></div>
                                                    <div class="title">
                                                        <h2><strong><?= $rowx['name'] ?></strong></h2>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>


                        <!--<div class="tab-pane<?php /*= $category == 'Product' ? ' show active' : '' */ ?>" id="pills-products"
                             role="tabpanel" aria-labelledby="pills-products-tab"
                             tabindex="0">
                            <?php /*if ($what_we_do_title_2 != ''): */ ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="headline">
                                            <h2><?php /*= $what_we_do_title_2 */ ?></h2>
                                        </div>
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <?php /*foreach ($res1b as $row): */ ?>
                                        <div class="col-4 col-md-2">
                                            <a role="button"
                                               class="family_link<?php /*= ($row['family_name'] === $famProduct ? ' active' : '') */ ?>"
                                               data-family="<?php /*= str_replace(' ', '+', $row['family_name'] ?? '') */ ?>">
                                                <div class="service-item">
                                                    <div class="icon"><img
                                                                src="<?php /*= BASE_URL . 'assets/uploads/' . $row['photo'] */ ?>"
                                                                alt="<?php /*= $row['name'] */ ?>"></div>
                                                    <div class="title text-center">
                                                        <h2>
                                                            <strong><?php /*= $row['name'] */ ?></strong>
                                                        </h2>
                                                        <?php /*if ($row['family_name'] === $famProduct): */ ?>
                                                            <span class="badge rounded-circle text-bg-success p-1">
                                                            <i class="fa fa-check"></i>
                                                        </span>
                                                        <?php /*endif; */ ?>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php /*endforeach; */ ?>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <ul class="nav nav-pills justify-content-center mt-2 fw-bold">
                                            <?php
                        /*                                            $rows1 = [];
                                                                    foreach ($letter_indexes as $k => $letter):
                                                                        $rows1[$k] = array_filter($res2, function ($item) use ($letter) {
                                                                            $str = mb_strtoupper(mb_substr($item['default_name'], 0, 1));
                                                                            if (in_array($str, ['Á', 'À', 'Ã', 'Â', 'Ä'])) {
                                                                                $str = 'A';
                                                                            } elseif (in_array($str, ['É', 'È', 'Ê', 'Ë'])) {
                                                                                $str = 'E';
                                                                            } elseif (in_array($str, ['Í', 'Ì', 'Î', 'Ï'])) {
                                                                                $str = 'I';
                                                                            } elseif (in_array($str, ['Ó', 'Ò', 'Õ', 'Ô', 'Ö'])) {
                                                                                $str = 'O';
                                                                            } elseif (in_array($str, ['Ú', 'Ù', 'Û', 'Ü'])) {
                                                                                $str = 'U';
                                                                            }
                                                                            return $str === mb_strtoupper($letter);
                                                                        });
                                                                        if (!$rows1[$k]) {
                                                                            if ($letter == $activeLetterProduct) {
                                                                                $activeLetterProduct = null;
                                                                            }
                                                                            continue;
                                                                        }
                                                                        if (is_null($activeLetterProduct)) {
                                                                            $activeLetterProduct = $letter;
                                                                        }
                                                                        */ ?>
                                                <li class="nav-item">
                                                    <a class="nav_product nav-link<?php /*= ($letter == $activeLetterProduct ? ' active' : '') */ ?> text_strong"
                                                       id="nav_product_<?php /*= $k */ ?>_tab" data-bs-toggle="pill"
                                                       data-bs-target="#pills_product_<?php /*= $k */ ?>" type="button"
                                                       role="tab"
                                                       aria-controls="pills_product_<?php /*= $k */ ?>"
                                                       aria-selected="true"><?php /*= $letter */ ?></a>
                                                </li>
                                            <?php /*endforeach; */ ?>
                                        </ul>


                                        <div class="tab-content mt-2 fw-bold">
                                            <?php
                        /*                                            $link = 'role="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized" data-redirect="contratar-cuidador.php?cat=product" style="cursor: pointer;"';
                                                                    foreach ($letter_indexes as $k => $letter): */ ?>
                                                <div id="pills_product_<?php /*= $k */ ?>"
                                                     class="tab-pane<?php /*= $letter == $activeLetterProduct ? ' show active' : '' */ ?>"
                                                     role="tabpanel" aria-labelledby="pills_product_<?php /*= $k */ ?>_tab">
                                                    <div class="row">
                                                        <div class="col col-md-8 offset-md-2">
                                                            <div class="card border-secondary text-center"
                                                                 style="border-radius: 4px;">
                                                                <ul class="list-group list-group-flush"
                                                                    style="max-height: 382px; overflow-y: scroll;">
                                                                    <li class="list-group-item text-muted"
                                                                        style="display: <?php /*= $rows1[$k] ? 'none' : 'block' */ ?>; padding: .25rem 1.25rem; font-size: 1.2rem;">
                                                                        Nenhum produto encontrado
                                                                    </li>
                                                                    <?php /*if ($rows1[$k]): */ ?>
                                                                        <?php /*foreach ($rows1[$k] as $row1):
                                                                            if (isset($_SESSION['user'])) {
                                                                                $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=product&prod=' . str_replace(' ', '+', $row1['default_name'] ?? '') . '"';
                                                                            }
                                                                            */ ?>
                                                                            <li class="list-group-item"
                                                                                style="padding: .25rem 1.25rem;"
                                                                                data-family="<?php /*= str_replace(' ', '+', $row1['family_name'] ?? '') */ ?>">
                                                                                <a class="text-primary" <?php /*= $link */ ?>><?php /*= $row1['default_name']; */ ?></a>
                                                                            </li>
                                                                        <?php /*endforeach; */ ?>
                                                                    <?php /*endif; */ ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php /*endforeach; */ ?>
                                            <?php /*if (!array_filter($rows1)): */ ?>
                                                <div class="row">
                                                    <div class="col col-md-8 offset-md-2">
                                                        <div class="card border-secondary text-center"
                                                             style="border-radius: 4px;">
                                                            <ul class="list-group list-group-flush"
                                                                style="max-height: 382px; overflow-y: scroll;">
                                                                <li class="list-group-item text-muted"
                                                                    style="padding: .25rem 1.25rem; font-size: 1.2rem;">
                                                                    Nenhum produto encontrado
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php /*endif; */ ?>
                                        </div>
                                    </div>
                                </div>
                            <?php /*endif; */ ?>
                        </div>-->
                        <div class="tab-pane<?= $category == 'Service' ? ' show active' : '' ?>" id="pills-services"
                             role="tabpanel" aria-labelledby="pills-services-tab"
                             tabindex="0">
                            <?php if ($what_we_do_title_3 != ''): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="headline headline-primary">
                                            <h2><?= $what_we_do_title_3 ?></h2>
                                            <div class="headline-icon"></div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row justify-content-center">
                                    <?php foreach ($res1c as $row): ?>
                                        <div class="col-4 col-md-2">
                                            <a role="button"
                                               class="family_link<?= ($row['family_name'] === $famService ? ' active' : '') ?>"
                                               data-family="<?= str_replace(' ', '+', $row['family_name'] ?? '') ?>">
                                                <div class="service-item">
                                                    <div class="icon"><img
                                                                src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                                alt="<?= $row['name'] ?>">
                                                    </div>
                                                    <div class="title text-center">
                                                        <h2>
                                                            <strong><?= $row['name'] ?></strong>
                                                        </h2>
                                                        <?php if ($row['family_name'] === $famService): ?>
                                                            <span class="badge rounded-circle text-bg-success p-1">
                                                            <i class="fa fa-check"></i>
                                                        </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="row">
                                    <div class="col mb-3">
                                        <div class="row justify-content-center">
                                            <div class="col-auto mb-2">
                                                <ul class="nav nav-pills justify-content-center mt-2 fw-bold">
                                                    <?php
                                                    $rows2 = [];
                                                    foreach ($letter_indexes as $k => $letter):
                                                        $rows2[$k] = array_filter($res3, function ($item) use ($letter) {
                                                            $str = mb_strtoupper(mb_substr($item['default_name'], 0, 1));
                                                            if (in_array($str, ['Á', 'À', 'Ã', 'Â', 'Ä'])) {
                                                                $str = 'A';
                                                            } elseif (in_array($str, ['É', 'È', 'Ê', 'Ë'])) {
                                                                $str = 'E';
                                                            } elseif (in_array($str, ['Í', 'Ì', 'Î', 'Ï'])) {
                                                                $str = 'I';
                                                            } elseif (in_array($str, ['Ó', 'Ò', 'Õ', 'Ô', 'Ö'])) {
                                                                $str = 'O';
                                                            } elseif (in_array($str, ['Ú', 'Ù', 'Û', 'Ü'])) {
                                                                $str = 'U';
                                                            }
                                                            return $str === mb_strtoupper($letter);
                                                        });
                                                        if (!$rows2[$k]) {
                                                            if ($letter == $activeLetterService) {
                                                                $activeLetterService = null;
                                                            }
                                                            continue;
                                                        }
                                                        if (is_null($activeLetterService)) {
                                                            $activeLetterService = $letter;
                                                        }
                                                        ?>
                                                        <li class="nav-item">
                                                            <a class="nav_service nav-link<?= ($letter == $activeLetterService ? ' active' : '') ?> text_strong"
                                                               id="nav_service_<?= $k ?>_tab" data-bs-toggle="pill"
                                                               data-bs-target="#pills_service_<?= $k ?>" type="button"
                                                               role="tab"
                                                               aria-controls="pills_service_<?= $k ?>"
                                                               aria-selected="true"><?= $letter ?></a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="tab-content mt-2 fw-bold">
                                            <?php
                                            $link = 'role="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized" data-redirect="contratar-cuidador.php?cat=service" style="cursor: pointer;"';
                                            foreach ($letter_indexes as $k => $letter): ?>
                                                <div id="pills_service_<?= $k ?>"
                                                     class="tab-pane<?= $letter == $activeLetterService ? ' show active' : '' ?>"
                                                     role="tabpanel" aria-labelledby="pills_service_<?= $k ?>_tab">
                                                    <div class="row">
                                                        <div class="col col-md-8 offset-md-2">
                                                            <div class="card border-secondary text-center"
                                                                 style="border-radius: 4px;">
                                                                <ul class="list-group list-group-flush"
                                                                    style="max-height: 382px; overflow-y: scroll;">
                                                                    <li class="list-group-item text-muted"
                                                                        style="display: <?= $rows2[$k] ? 'none' : 'block' ?>; padding: .25rem 1.25rem; font-size: 1.2rem;">
                                                                        Nenhum serviço encontrado
                                                                    </li>
                                                                    <?php if ($rows2[$k]): ?>
                                                                        <?php foreach ($rows2[$k] as $row2):
                                                                            if (isset($_SESSION['user'])) {
                                                                                $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=service&prod=' . str_replace(' ', '+', $row2['default_name'] ?? '') . '"';
                                                                            }
                                                                            ?>
                                                                            <li class="list-group-item"
                                                                                style="padding: .25rem 1.25rem;"
                                                                                data-family="<?= str_replace(' ', '+', $row2['family_name'] ?? '') ?>">
                                                                                <a class="text-primary" <?= $link ?>><?= $row2['default_name']; ?></a>
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    <?php endif; ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (!array_filter($rows2)): ?>
                                                <div class="row">
                                                    <div class="col col-md-8 offset-md-2">
                                                        <div class="card border-secondary text-center"
                                                             style="border-radius: 4px;">
                                                            <ul class="list-group list-group-flush"
                                                                style="max-height: 382px; overflow-y: scroll;">
                                                                <li class="list-group-item text-muted"
                                                                    style="padding: .25rem 1.25rem; font-size: 1.2rem;">
                                                                    Nenhum serviço encontrado
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane<?= $category == 'Other' ? ' show active' : '' ?>" id="pills-others"
                             role="tabpanel" aria-labelledby="pills-others-tab"
                             tabindex="0">
                            <?php if ($what_we_do_title != ''): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="headline headline-primary">
                                            <h2><?= $what_we_do_title ?></h2>
                                            <div class="headline-icon"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <?php
                                    $link = 'role="button" data-bs-toggle="modal" data-bs-target="#modal_unauthorized"
                       data-redirect="contratar-cuidador.php?cat=other" style="cursor: pointer;"';
                                    foreach ($res1d as $row) {
                                        if (isset($_SESSION['user'])) {
                                            $link = 'href="' . BASE_URL . 'contratar-cuidador.php?cat=other&prof=' . str_replace(' ', '+', $row['name'] ?? '') . '"';
                                        }
                                        ?>
                                        <div class="col-4 col-md-2">
                                            <a <?= $link ?>>
                                                <div class="service-item">
                                                    <div class="icon"><img
                                                                src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                                alt="<?= $row['name'] ?>"></div>
                                                    <div class="title"><h2><strong><?= $row['name'] ?></strong></h2>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>


<div class="container" id="whatsapp_logo">
    <div class="row justify-content-center">
        <div class="col-auto align-self-center">
            <a class="btn btn_whatsapp_index mt-1"
               title="Se deseja que o fornecedor te contate, acione este botão."
               data-bs-toggle="tooltip" data-placement="bottom"
               href="https://wa.me/5545991088423?text=Ol%C3%A1,%20eu%20gostaria%20de%20saber%20mais%20sobre%20os%20servi%C3%A7os%20do%20Trata%20Feridas">
            </a>
        </div>
    </div>
</div>


<?php if ($job_by_company_status === 'Show' or false): ?>
    <div class="job-company" style="padding-top: 1px !important;">
        <div class="container">

            <?php
            $limit = 12;
            $offset = ($page - 1) * $limit;
            $q = $pdo->prepare("
						SELECT a.*, c.photo AS featured_image
						FROM tbl_offers a
						LEFT JOIN tbl_cities b ON b.city_id = a.city_id
						LEFT JOIN tbl_offer_media c ON c.offer_id = a.id AND a.featured_media_type = 'image'
						WHERE (a.product_name LIKE ? OR a.keywords LIKE ? OR CHAR_LENGTH(?) = 0)
						      AND (b.city_name LIKE ? OR CHAR_LENGTH(?) = 0)
						GROUP BY a.id
						ORDER BY a.discount_percentage DESC, a.usual_value DESC
						LIMIT $limit OFFSET $offset");
            $q->execute(["%$kw_value%", "%$kw_value%", $kw_value, "%$lc_value%", $lc_value]);
            $res = $q->fetchAll();
            $pageOffers = intdiv(max(count($res), $limit), $limit);

            ?>

            <div id="area_vagas" class="row justify-content-center">
                <div class="col col-md-10">
                    <div class="banner-carousel owl-carousel">
                        <?php foreach ($adv_offers as $adv): ?>
                            <div class="ad-full">
                                <?php
                                if ($adv['type'] == 'Adsense Code') {
                                    echo $adv['adsense_code'];
                                } else {
                                    if ($adv['url'] == '') {
                                        echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                    } else {
                                        echo '<a href="' . (strstr($adv['url'], 'http') === false ? (!empty($_SERVER['HTTPS']) ? 'https://' : 'http://') : '') . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>


<?php if ($job_by_category_status == 'Show'): ?>
    <div class="job1 bg-gray">
        <div class="container">

            <?php if ($job_by_category_title != ''): ?>
                <div class="row">
                    <div class="col">
                        <div class="headline headline-primary">
                            <h2><?= $job_by_category_title ?></h2>
                            <div class="headline-icon"></div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <?php if (isset($_SESSION['user']['role'])): ?>
                            <?php if ($_SESSION['user']['role'] == 'Company'): ?>
                                <a id="btn_funcao" class="btn btn-sm btn-secondary" href="privacy-policy.php">Área da
                                    empresa</a>
                            <?php elseif (in_array($_SESSION['user']['role'], ['Purchaser', 'Customer'])): ?>
                                <a id="btn_funcao" class="btn btn-sm btn-secondary" href="disclaimer.php">Área da
                                    contratante</a>
                            <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                                <a id="btn_funcao" class="btn btn-sm btn-secondary" href="about.php">Área do
                                    profissional</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row row-cols-2 row-cols-md-6" style="padding-top: 25px;">
                <?php
                $q = $pdo->prepare("
						SELECT * 
						FROM tbl_job_category
						ORDER BY category_name ASC
					");
                $q->execute();
                $res = $q->fetchAll();
                foreach ($res as $row) {
                    ?>
                    <div class="col">
                        <div class="item">
                            <div class="icon"><i class="<?= $row['category_icon'] ?>"></i></div>
                            <h3><?= $row['category_name'] ?></h3>
                            <div class="full">
                                <a href="<?= BASE_URL ?>contratar-cuidador.php?kw=<?= $row['category_name'] ?>&lc=&ct=&cp="></a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="row justify-content-center">
                <div class="col col-md-10">
                    <div class="banner-carousel owl-carousel">
                        <?php foreach ($adv_vacancies as $adv): ?>
                            <div class="ad-full ">
                                <?php
                                if ($adv['type'] == 'Adsense Code') {
                                    echo $adv['adsense_code'];
                                } else {
                                    if ($adv['url'] == '') {
                                        echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                    } else {
                                        echo '<a href="' . (strstr($adv['url'], 'http') === false ? (!empty($_SERVER['HTTPS']) ? 'https://' : 'http://') : '') . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if ($testimonial_status == 'Show'): ?>
    <div class="testimonial-area"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $testimonial_photo ?>)">
        <div class="container">
            <div class="bg-2" style="background-color: #bfbfbf;"></div>
            <div class="row">

                <?php if ($testimonial_title != ''): ?>
                    <div class="headline headline-primary">
                        <h2><?= $testimonial_title ?></h2>
                        <div class="headline-icon"></div>
                    </div>
                <?php endif; ?>

                <div class="testimonial-gallery owl-carousel">
                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_testimonial");
                    $statement->execute();
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($result as $row) {
                        ?>
                        <div class="testimonial-item">
                            <div class="testimonial-photo"
                                 style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>)"></div>
                            <div class="testimonial-text">
                                <h2><?= $row['name'] ?></h2>
                                <h3><?= $row['designation'] . '(' . $row['company'] . ')' ?></h3>
                                <div class="testimonial-pra">
                                    <p>
                                        <?= $row['comment'] ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if ($latest_news_status == 'Show'): ?>
    <div class="latest-news bg-gray">
        <div class="container">
            <hr class="m-1" style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
            <div class="row">
                <div class="col">
                    <div class="headline headline-primary">
                        <h2><?= $latest_news_title ?></h2>
                        <div class="headline-icon"></div>
                    </div>
                </div>
            </div>
            <div class="latest-gallery owl-carousel">
                <?php
                $i = 0;
                $statement = $pdo->prepare("SELECT
								   t1.news_id,
								   t1.news_title,
		                           t1.news_content,
		                           t1.news_date,
		                           t1.media_type,
		                           t1.photo,
		                           t1.video_url,
		                           t1.category_id,

		                           t2.category_id,
		                           t2.category_name
		                           FROM tbl_news t1
		                           JOIN tbl_category t2
		                           ON t1.category_id = t2.category_id 		                           
		                           ORDER BY t1.news_id DESC");
                $statement->execute();
                $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                foreach ($result as $row) {
                    $i++;
                    if ($i > $total_recent_news_home_page) {
                        break;
                    }
                    ?>
                    <div class="latest-item">
                        <?php if ($row['media_type'] === 'Video'): ?>
                            <div class="embed-responsive embed-responsive-4by3">
                                <iframe class="embed-responsive-item" src="<?= $row['video_url'] ?>"
                                        allowfullscreen></iframe>
                            </div>
                        <?php elseif ($row['media_type'] === 'Image'): ?>
                            <div class="latest-photo"
                                 style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>)"></div>
                        <?php endif; ?>
                        <div class="latest-text">
                            <h2><?= $row['news_title']; ?></h2>
                            <ul>
                                <li>Categoria: <a
                                            href="<?= BASE_URL . 'category.php?id=' . $row['category_id']; ?>"><?= $row['category_name']; ?></a>
                                </li>
                                <li>Data: <?= str_replace('-', '/', $row['news_date'] ?? ''); ?></li>
                            </ul>
                            <div class="latest-pra">
                                <?= mb_substr($row['news_content'], 0, 120) . ' ...'; ?>
                                <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id']; ?>">Leia
                                    mais</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if ($partner_status == 'Show'): ?>
    <div class="partner py-0">
        <div class="container">
            <hr class="m-1" style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
            <div class="row">
                <div class="col">
                    <div class="headline headline-primary">
                        <h2><?= $partner_title; ?></h2>
                        <div class="headline-icon"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="partner-carousel owl-carousel">
                        <?php

                        $q = $pdo->prepare("
								SELECT * 
								FROM tbl_partner 
								WHERE type = 1 AND is_active = 1 AND 
								      (is_standard = 1 OR  (city_id = '$cityId' OR CHAR_LENGTH('$cityId') = 0))
								ORDER BY is_standard ASC, id ASC
							");
                        $q->execute();
                        $res = $q->fetchAll();
                        foreach ($res as $row) {
                            ?>
                            <div class="item">
                                <div class="photo">
                                    <?php if ($row['url'] == ''): ?>
                                        <img src="<?= BASE_URL; ?>assets/uploads/<?= $row['photo']; ?>"
                                             alt="<?= $row['name']; ?>">
                                    <?php else: ?>
                                        <a href="<?= $row['url']; ?>" target="_blank"><img
                                                    src="<?= BASE_URL; ?>assets/uploads/<?= $row['photo']; ?>"
                                                    alt="<?= $row['name']; ?>"></a>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div id="modal_boas_vindas" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button class="btn btn-primary rounded-circle ml-3 btnAudioBoasVindas"
                        onclick="executarAudioBoasVindas();" style="width: 38px;">
                    <i class="fa fa-volume-up text-white"></i>
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-primary font-weight-bold text-center">O que é TrataFeridas?</h4>
                <p>TrataFeridas é um portal de profissionais e fornecedores de produtos e serviços das áreas da saúde e
                    de
                    cuidados especiais localizados próximos a você.</p>
                <h5 class="text-primary py-3 font-weight-bold text-center">Buscar profissionais, produtos e serviços é
                    gratuito!</h5>
                <h4 class="text-primary font-weight-bold text-center">Como funciona o TrataFeridas?</h4>
                <p>Para utilizar os serviços gratuitos do TrataFeridas é muito simples, basta seguir os três passos
                    abaixo.</p>
            </div>

            <div class="d-grid gap-2 px-4 pb-4">
                <button class="btn btn-primary" type="button">1. Crie uma conta gratuita (utilize o botão "Me
                    cadastrar")
                </button>
                <button class="btn btn-primary" type="button">2. Entrar no portal (utilize o botão "Entrar")
                </button>
                <button class="btn btn-primary" type="button">3. Agora basta selecionar o que deseja: contratar
                    profissionais, comprar produtos, encontrar serviços
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_divulgacao" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button class="btn btn-primary rounded-circle ml-3 btnAudioDivulgacao"
                        onclick="executarAudioDivulgacao();"
                        style="width: 38px;">
                    <i class="fa fa-volume-up text-white"></i>
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-primary font-weight-bold text-center">Divulgue-se gratuitamente</h4>
                <p>Olá, visitante!</p>
                <p>Você quer ser visto por mais potenciais clientes e fechar mais negócios?</p>
                <p>No portal TrataFeridas, você divulga os seus serviços e produtos para um público segmentado, pronto
                    para contratar o que você oferece!</p>
                <p>Cadastre-se, preencha a sua ficha de qualificação e aproveite serviços exclusivos e gratuitos!</p>
                <h4 class="text-primary font-weight-bold">TrataFeridas</h4>
                <h4 class="text-primary font-weight-bold">Conecta você com potenciais compradores!</h4>
            </div>
        </div>
    </div>
</div>

<div id="modal_afiliados" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button class="btn btn-primary rounded-circle ml-3 btnAudioAfiliados"
                        onclick="executarAudioAfiliados();" style="width: 38px;">
                    <i class="fa fa-volume-up text-white"></i>
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="text-primary font-weight-bold text-center">Torne-se um afiliado TrataFeridas</h4>
                <p>Olá, visitante!</p>
                <p>Você sabia que pode aumentar a sua renda mensal se tornando um afiliado TrataFeridas?</p>
                <p>Ao se associar à plataforma TrataFeridas, toda vez que você indicar um novo usuário, profissional ou
                    fornecedor de produtos ou serviços, você passa a receber mensalmente parte da mensalidade do mesmo
                    enquanto ele estiver ativo na plataforma?</p>
                <p>Valorize sua rede de contatos, cadastre-se, indique novos usuários para a TrataFeridas e conquiste
                    uma
                    renda extra com todos os benefícios que a TrataFeridas tem para você.</p>
                <p></p>
                <h4 class="text-primary font-weight-bold">TrataFeridas – Sua chance de uma renda extra de forma
                    inteligente e prática!</h4>
            </div>
        </div>
    </div>
</div>


<div id="modal_ostomia" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: #fff;">
            <div class="modal-body text-center pb-0">
                <img src="" alt="Ostomia">
            </div>
            <div class="modal-footer pt-1">
                <button type="button" class="btn" data-bs-dismiss="modal">Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<?php
require_once('scripts_js.php');
?>

<script>

    function exibirModalBoasVindas() {
        $('#modal_boas_vindas').modal('show');
    }

    function exibirModalDivulgacao() {
        $('#modal_divulgacao').modal('show');
    }

    function exibirModalAfiliados() {
        $('#modal_afiliados').modal('show');
    }


    function executarAudioBoasVindas() {
        const background_music = document.getElementById('background_music');
        if (background_music !== null) {
            if (!background_music.paused) {
                background_music.pause();
                $('.btnAudioBoasVindas i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_music.play();
                $('.btnAudioBoasVindas i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    function executarAudioDivulgacao() {
        const background_music = document.getElementById('background_music_2');
        if (background_music !== null) {
            if (!background_music.paused) {
                background_music.pause();
                $('.btnAudioDivulgacao i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_music.play();
                $('.btnAudioDivulgacao i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    function executarAudioAfiliados() {
        const background_music = document.getElementById('background_music_3');
        if (background_music !== null) {
            if (!background_music.paused) {
                background_music.pause();
                $('.btnAudioAfiliados i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_music.play();
                $('.btnAudioAfiliados i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    function executarAudioHomeProcura() {
        const background_audio_home_procura = document.getElementById('background_audio_home_procura');
        if (background_audio_home_procura !== null) {
            if (!background_audio_home_procura.paused) {
                background_audio_home_procura.pause();
                $('.btnAudioHomeProcura i').removeClass('fa-volume-off').addClass('fa-volume-up');
            } else {
                background_audio_home_procura.play();
                $('.btnAudioHomeProcura i').removeClass('fa-volume-up').addClass('fa-volume-off');
            }
        }
    }


    $('.category, .nav_product, .nav_service').on('click', function () {
        atualizarUrl();
    });


    $('#pills-products .family_link').on('click', function (e) {
        const hasActive = e.currentTarget.classList.contains('active');
        $('#pills-products .family_link').removeClass('active');
        $('#pills-products .family_link span').remove();
        if (!hasActive) {
            e.currentTarget.classList.add('active');
            $(e.currentTarget).find('.title').append('<span class="badge rounded-circle text-bg-success p-1"><i class="fa fa-check"></i></span>');
        }
        $('#pills-products .nav_product').show();
        $('#pills-products .list-group-item').show();
        $('#pills-products .list-group-item.text-muted').hide();
        if (e.currentTarget.classList.contains('active')) {
            $('#pills-products .list-group-item:not([data-family="' + e.currentTarget.dataset.family + '"])').hide();
        }
        if ($('#pills-products .family_link.active').length) {
            $('#pills-products .tab-content ul').each(function (i, ul) {
                const visibleItems = $(ul).find('[data-family="' + e.currentTarget.dataset.family + '"]').length;
                if (!visibleItems) {
                    $('#nav_product_' + i + '_tab').hide();
                    $('#pills_product_' + i + ' .list-group-item.text-muted').show();
                }
            });
        }
        const active_element = $('.nav_product.active')[0];
        if (!active_element.visible) {
            const first_visible_element = $('.nav_product:visible').first()[0];
            if (first_visible_element) {
                $('#' + active_element.id).removeClass('active');
                $(active_element.dataset.bsTarget).removeClass('active show');
                $('#' + first_visible_element.id).addClass('active');
                $(first_visible_element.dataset.bsTarget).addClass('active show');
            }
        }
    });


    $('#pills-services .family_link').on('click', function (e) {
        const hasActive = e.currentTarget.classList.contains('active');
        $('#pills-services .family_link').removeClass('active');
        $('#pills-services .family_link span').remove();
        if (!hasActive) {
            e.currentTarget.classList.add('active');
            $(e.currentTarget).find('.title').append('<span class="badge rounded-circle text-bg-success p-1"><i class="fa fa-check"></i></span>');
        }
        $('#pills-services .nav_service').show();
        $('#pills-services .list-group-item').show();
        $('#pills-services .list-group-item.text-muted').hide();
        if (e.currentTarget.classList.contains('active')) {
            $('#pills-services .list-group-item:not([data-family="' + e.currentTarget.dataset.family + '"])').hide();
        }
        if ($('#pills-services .family_link.active').length) {
            $('#pills-services .tab-content ul').each(function (i, ul) {
                const visibleItems = $(ul).find('[data-family="' + e.currentTarget.dataset.family + '"]').length;
                if (!visibleItems) {
                    $('#nav_service_' + i + '_tab').hide();
                    $('#pills_service_' + i + ' .list-group-item.text-muted').show();
                }
            });
        }
        const active_element = $('.nav_service.active')[0];
        if (!active_element.visible) {
            const first_visible_element = $('.nav_service:visible').first()[0];
            if (first_visible_element) {
                $('#' + active_element.id).removeClass('active');
                $(active_element.dataset.bsTarget).removeClass('active show');
                $('#' + first_visible_element.id).addClass('active');
                $(first_visible_element.dataset.bsTarget).addClass('active show');
            }
        }
    });


    function atualizarUrl() {
        const q = [];
        const category = document.querySelector('.category.active').id.replace('pills-', '').replace('-tab', '');
        if (category.length > 0) {
            q.push('cat=' + category);
        }
        const family_product = document.querySelector('#pills-products .family_link.active')?.dataset?.family;
        if (family_product) {
            q.push('fam[p]=' + family_product);
        }
        const family_service = document.querySelector('#pills-services .family_link.active')?.dataset?.family;
        if (family_service) {
            q.push('fam[s]=' + family_service);
        }
        const letter_product = document.querySelector('#pills-products .nav_product.active')?.innerHTML;
        if (letter_product) {
            q.push('letter[p]=' + letter_product);
        }
        const letter_service = document.querySelector('#pills-services .nav_service.active')?.innerHTML;
        if (letter_service) {
            q.push('letter[s]=' + letter_service);
        }
        history.replaceState({}, null, encodeURI(window.location.origin + window.location.pathname + (q.length > 0 ? '?' + q.join('&') : '')));
    }


    /*$('.cep').inputmask({'mask': '99999-999', 'greedy': false});

    $('input.category').on('change', function () {
        window.location.href = '<?php // BASE_URL . '?cat='; ?>' + this.value;
    });*/

    /*$('#search_product_family').on('change', function () {
        searchProductValues();
    });


    $('#btn_search_product').on('click', function () {
        searchProductValues();
    });

    function searchProductValues() {
        const values = [];
        if (window.location.href.includes('cat=')) {
            values.push('cat=' + $('input.category:checked').val());
        }
        const letter = $('.nav_product.active').html();
        if (letter.length > 0) {
            values.push('letter=' + letter);
        }
        const fam = $('#search_product_family').val();
        if (fam.length > 0) {
            values.push('fam=' + fam);
        }
        window.location.href = '<?php //= BASE_URL ?>' + (values ? '?' + values.join('&') : '');
    }

    $('#search_service_family').on('change', function () {
        searchServiceValues();
    });


    $('#btn_search_service').on('click', function () {
        searchServiceValues();
    });

    function searchServiceValues() {
        const values = [];
        if (window.location.href.includes('cat=')) {
            values.push('cat=' + $('input.category:checked').val());
        }
        const letter = $('.nav_service.active').html();
        if (letter.length > 0) {
            values.push('letter=' + letter);
        }
        const fam = $('#search_service_family').val();
        if (fam.length > 0) {
            values.push('fam=' + fam);
        }
        window.location.href = '<?php //= BASE_URL ?>' + (values ? '?' + values.join('&') : '');
    }*/

    $('#hire_professionals, #publicize_my_profile').on('change', function () {
        $('#select_professional').show();
        $('#select_product').hide();
        $('#search_opportunities').prop('action', '<?= BASE_URL . 'contratar-cuidador.php?cat=professional'; ?>');
    });

    $('#buy_products').on('change', function () {
        $('#select_product').show();
        $('#select_professional').hide();
        $('#search_opportunities').prop('action', '<?= BASE_URL . 'contratar-cuidador.php?cat=product'; ?>');
    });

    $('#publicize_my_profile').on('change', function () {
        $('#select_professional').show();
        $('#select_product').hide();
        $('#search_opportunities').prop('action', '<?= BASE_URL . 'quero-ser-cuidador.php?cat=profile'; ?>');
    });

    $('#promote_my_products').on('change', function () {
        $('#select_product').show();
        $('#select_professional').hide();
        $('#search_opportunities').prop('action', '<?= BASE_URL . 'quero-ser-cuidador.php?cat=disclosure'; ?>');
    });

    $("#btn_vagas").click(function () {
        $("html, body").animate({
            scrollTop: $('#area_vagas').offset().top
        }, 550)
    });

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


    function search_products() {
        const lt = $('.letter_offer:checked').val();
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/searchProducts'; ?>',
            'data': {
                'cg': $('#category_offer').val(),
                'lt': (lt === undefined ? null : lt)
            },
            'type': 'GET',
            'beforeSend': function () {
                $('#letter_offer, #product_offer, #kw, .btn_offer').prop('disabled', true);
            },
            'success': function (json) {
                $('#product_offer').html(json.products).val(json.product);
                $('#kw').val($('#product_offer').val());
            },
            'complete': function () {
                $('#letter_offer, #product_offer, #kw, .btn_offer').prop('disabled', false);
            }
        });
    }


    function search_cities() {
        $.ajax({
            'url': '<?= BASE_URL . 'User.php/searchCities'; ?>',
            'data': {
                'uf': $('#state_offer').val()
            },
            'type': 'GET',
            'beforeSend': function () {
                $('#state_offer, #city_offer, .btn_offer').prop('disabled', true);
            },
            'success': function (json) {
                $('#city_offer').html(json.cities);
            },
            'complete': function () {
                $('#state_offer, #city_offer, .btn_offer').prop('disabled', false);
            }
        });
    }


    function search_offer() {
        window.location.href = '<?= BASE_URL . 'search-result.php?kw='; ?>' + $('#offer_name').val() + '&lc=&ct=&cp=';
    }


    function check_offer(id) {
        if (<?= isset($_SESSION['user']['id']) ? 'false' : 'true'; ?>) {
            $('#modal_unauthorized').modal('show');
            return false;
        }

        $.ajax({
            'url': '<?= BASE_URL . 'User.php/checkOffer'; ?>',
            'data': {'id': id},
            'type': 'GET',
            'beforeSend': function () {
                $('#state_offer, #city_offer, .btn_offer').prop('disabled', true);
            },
            'success': function (json) {
                $('#modal_offer .modal-content .modal-header .modal-title').html(json.discount_percentage);
                if (json.photo) {
                    $('.carousel_modal_offer_0').addClass('carousel-item');
                    $('ol.carousel-indicators li:eq(0)').show();
                    $('#modal_offer_photo').prop('src', json.photo);
                } else {
                    $('.carousel_modal_offer_0').removeClass('carousel-item');
                    $('ol.carousel-indicators li:eq(0)').hide();
                }
                if (json.second_photo) {
                    $('.carousel_modal_offer_1').addClass('carousel-item');
                    $('ol.carousel-indicators li:eq(1)').show();
                    $('#modal_offer_second_photo').prop('src', json.second_photo);
                } else {
                    $('.carousel_modal_offer_1').removeClass('carousel-item');
                    $('ol.carousel-indicators li:eq(1)').hide();
                }
                if (json.third_photo) {
                    $('.carousel_modal_offer_2').addClass('carousel-item');
                    $('ol.carousel-indicators li:eq(2)').show();
                    $('#modal_offer_third_photo').prop('src', json.third_photo);
                } else {
                    $('.carousel_modal_offer_2').removeClass('carousel-item');
                    $('ol.carousel-indicators li:eq(2)').hide();
                }
                $('#modal_offer_usual_value').html(json.usual_value);
                $('#modal_offer_discounted_value').html(json.discounted_value);
                $('#modal_offer_product_name').html(json.product_name);
                $('#modal_offer_comments').html(json.comments);
                $('#modal_offer_text_contact').html(json.text_contact);

                $('#modal_offer').modal('show');
            },
            'complete': function () {
                $('#state_offer, #city_offer, .btn_offer').prop('disabled', false);
            }
        });
    }


    function procurar_oportunidades() {
        if (<?= isset($_SESSION['user']['id']) ? 'true' : 'false'; ?>) {
            $('#search_opportunities').submit();
        } else {
            $('#modal_unauthorized').modal('show');
        }
    }


    function mostrarConteudoModalOstomia(id) {
        $.ajax({
            url: '<?= BASE_URL . 'User.php/getServiceModalImageContent'; ?>',
            data: {id: id},
            type: 'GET',
            success: function ({url}) {
                setTimeout(function () {
                    $('#modal_ostomia img').prop('src', url);
                }, 1)
                $('#modal_ostomia').modal('show');
            }
        });
    }
</script>

<?php
require_once('footer.php');
?>
