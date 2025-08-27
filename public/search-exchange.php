<?php

/*if (!isset($_REQUEST['kw']) || !isset($_REQUEST['lc'])) {
    header('location: index.php');
    exit;
}*/

require_once('header.php');


//--------------------------------------------------------------------

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

$search_title = $result['search_title'];
$search_photo = $result['search_photo'];
$affiliate_id = $result['affiliate_id'];
$color_front_end = $result['color_front_end'];
$how_many_result_per_page = $result['how_many_result_per_page'];
$default_location = $result['default_location'];

//--------------------------------------------------------------------

$kw = $_REQUEST['kw'] ?? '';
$st = $_REQUEST['st'] ?? '';
$ct = $_REQUEST['ct'] ?? '';
$lc = $_REQUEST['lc'] ?? '';
$page = $_REQUEST['p'] ?? '1';

$url = [
    'kw' => $kw,
    'st' => $st,
    'ct' => $ct,
    'lc' => $lc,
    'p' => $page,
];
$uri = http_build_query(array_filter($url));

//--------------------------------------------------------------------

$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                     FROM tbl_cities a
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id
                                     WHERE b.state_code=? OR a.city_name=?');
$statement->execute(["%{$st}%", "%{$ct}%"]);
$locationUser = $statement->fetchAll();
$states = array_column($locationUser, 'state_id') + [0];
$cities = array_column($locationUser, 'city_id') + [0];

//--------------------------------------------------------------------

$limit = $page - 1;
$statement = $pdo->prepare("SELECT a.*, b.name AS professional_name, c.state_code, d.city_name 
                                     FROM tbl_caregiver_duties a
                                     LEFT JOIN tbl_user b ON b.id = a.user_id
                                     LEFT JOIN tbl_states c ON c.state_id = b.state_id
                                     LEFT JOIN tbl_cities d ON d.city_id = b.city_id
                                     WHERE (b.state_id IN (?) OR b.city_id IN (?) OR b.neighborhood=?) OR 
                                           a.keywords LIKE ?                           
                                     ORDER BY a.publication_date DESC, 
                                              a.desired_professional ASC
                                     LIMIT $limit, 10");
$statement->execute([implode(',', $states), implode(',', $cities), "%{$lc}%", "%{$kw}%"]);
$duties = $statement->fetchAll(PDO::FETCH_ASSOC);

$resultPages = intdiv(count($duties), 10);

//--------------------------------------------------------------------

$stateId = $st ?? $_SESSION['user']['state_id'] ?? null;
$cityId = $ct ?? $_SESSION['user']['city_id'] ?? null;
$neighborhood = $lc ?? $_SESSION['user']['neighborhood'] ?? null;

$statement = $pdo->prepare("SELECT a.* FROM tbl_advertisement a
                                     LEFT JOIN tbl_user b ON b.id = a.company_id
                                     WHERE a.adv_location LIKE 'Search Page%'
                                           AND ((a.state_id=? AND a.city_id=? AND b.id IS NULL) OR (b.state_id=? AND b.city_id=?) OR b.name = 'TrataFeridas')
                                            AND (b.neighborhood=? OR b.neighborhood IS NULL)
                                     ORDER BY RAND()");
$statement->execute([$stateId, $cityId, $stateId, $cityId, $neighborhood]);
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
$adv_top = $advs['Search Page (Top of Page)'] ?? [];
$adv_bottom = $advs['Search Page (Bottom of Page)'] ?? [];

?>

    <style>

        h1 {
            font-size: 2em !important;
        }

        #btn_vacancies,
        #btn_area {
            color: #fff;
            font-weight: bold;
            background-color: <?= '#' . $color_front_end; ?>;
            border-color: <?= '#' . $color_front_end; ?>;
            border-radius: 8px;
        }

        #btn_vacancies:hover, #btn_vacancies:focus,
        #btn_area:hover, #btn_area:focus {
            color: #fff;
            background-color: <?= '#' . $color_front_end; ?>;
            border-color: <?= '#' . $color_front_end; ?>;
        }

        .search-result .item .left .part {
            margin-bottom: 15px;
        }

        .search-result .item .left .part span {
            display: block;
            font-weight: bold;
            font-size: 16px;
        }

        @media only screen and (max-width: 767px) {
            #busca_oportunidades input::placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades select::placeholder,
            #busca_oportunidades select::-ms-input-placeholder,
            #busca_oportunidades select::-ms-input-placeholder, {
                font-size: 0.6rem !important;
            }
        }

    </style>

    <hr style="margin: 0; border: 2px solid <?= '#' . $color_front_end ?>">


    <!--<div class="banner-slider"
         style="background-image: url(<?php /*echo BASE_URL; */ ?>assets/uploads/<?php /*echo $search_photo; */ ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <div class="slider-area">
                    <div class="container">
                        <a href="<? /*= BASE_URL */ ?>privacy-policy.php<? /*= $uri ? '?' . $uri : '' */ ?>" id="btn_vacancies"
                           class="btn btn-outline-primary">
                            Pesquisar plantão
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>-->


    <div class="search-result">
        <div class="container">
            <div class="row ">
                <div class="col-md-12 align-self-end">
                    <div class="search-title-pos">
                        <div class="left">

                            <?php if ($kw != '' && $lc != ''): ?>
                                <h1>
                                    Plantão para: <?= strip_tags($kw); ?>
                                    <!--                                    , Local: --><?php //echo strip_tags($lc); ?>
                                </h1>
                            <?php endif; ?>

                            <?php if ($kw == '' && $lc != ''): ?>
                                <!--<h1>
                                    Local: <?php /*echo strip_tags($lc); */ ?>
                                </h1>-->
                            <?php endif; ?>

                            <?php if ($kw != '' && $lc == ''): ?>
                                <h1>
                                    Plantão para: <?= strip_tags($kw); ?>
                                </h1>
                            <?php endif; ?>

                            <?php if ($kw == '' || $lc == ''): ?>
                                <h1>
                                    Todos os plantões
                                </h1>
                            <?php endif; ?>

                        </div>
                        <div class="right">
                            <br>
                            <a href="<?= BASE_URL ?>privacy-policy.php<?= $uri ? '?' . $uri : '' ?>" id="btn_vacancies"
                               class="btn btn-primary"><<< Pesquisar novo plantão
                            </a>
                            <!--<button type="button" id="btn_vacancies" class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal_search_vacancies">
                                Nova busca
                            </button>-->

                            <?php

                            switch ($_SESSION['user']['role']) {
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

                            ?>
                            <?php if ($userPage): ?>
                                <!--<a id="btn_area" href="<? /*= BASE_URL . $userPage; */ ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-long-arrow-left"></i> Área <? /*= $userLabel; */ ?>
                                </a>-->
                            <?php else: ?>
                                <!--<h1>
                                    Página: <?php /*echo $page; */ ?>
                                </h1>-->
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

                <?php
                if (empty($duties)):
                    ?>
                    <div class="col-md-12" style="color: red;font-size: 18px;">
                        Nenhum resultado foi encontrado.
                    </div>
                <?php
                else:
                    ?>

                    <div class="col-md-12" style="margin-bottom:25px;">
                        <div class="banner-carousel owl-carousel" style="width: 920px; margin-left: 100px;">
                            <?php foreach ($adv_top as $adv): ?>
                                <div class="ad-full ">
                                    <?php
                                    if ($adv['type'] == 'Adsense Code') {
                                        echo $adv['adsense_code'];
                                    } else {
                                        if ($adv['url'] == '') {
                                            echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                        } else {
                                            echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                        }
                                    }
                                    ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="grid-view">
                            <div class="row">
                                <div class="col-md-12">


                                    <?php
                                    foreach ($duties as $duty) {
                                        ?>
                                        <div class="item">
                                            <div class="box">
                                                <div class="left">
                                                    <div class="part">
                                                        <span class="color-theme">Experiência requerida:</span>
                                                        <?= nl2br($duty['text_description']); ?>
                                                    </div>
                                                </div>
                                                <div class="right">

                                                    <?php if ($duty['user_id'] != ''): ?>
                                                        <div class="part">
                                                            <span class="color-theme">Nome do contato:</span>
                                                            <?= $duty['professional_name']; ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($duty['city_id'] or $duty['state_id']): ?>
                                                        <div class="part">
                                                            <span class="color-theme">Local do plantão:</span>
                                                            <?= implode(' - ', [$duty['city_name'], $duty['state_code']]); ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($duty['email'] != ''): ?>
                                                        <div class="part">
                                                            <span class="color-theme">E-mail:</span>
                                                            <a href="mailto:<?= $duty['email']; ?>"><u><?= $duty['email']; ?></u></a>
                                                        </div>
                                                    <?php endif; ?>

                                                </div>
                                                <div class="right">


                                                    <div class="part">
                                                        <span class="color-theme">Data de publicação:</span>
                                                        <?= date('d/m/Y', strtotime($duty['publication_date'])); ?>
                                                    </div>

                                                    <?php if ($duty['phone'] != ''): ?>
                                                        <div class="part">
                                                            <span class="color-theme">Telefone:</span>
                                                            <a href="tel:<?= $duty['phone']; ?>"><u><?= $duty['phone']; ?></u></a>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($duty['contact_people'] != ''): ?>
                                                        <div class="part">
                                                            <span class="color-theme">Contato:</span>
                                                            <?= $duty['contact_people']; ?>
                                                        </div>
                                                    <?php endif; ?>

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
                    <div class="col-md-12">
                        <div class="banner-carousel owl-carousel" style="width: 920px; margin-left: 100px;">
                            <?php foreach ($adv_bottom as $adv): ?>
                                <div class="ad-full ">
                                    <?php
                                    if ($adv['type'] == 'Adsense Code') {
                                        echo $adv['adsense_code'];
                                    } else {
                                        if ($adv['url'] == '') {
                                            echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                        } else {
                                            echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                        }
                                    }
                                    ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="pagination">

                            <?php if ($page > 1): ?>
                                <a href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $page - 1; ?>"
                                   style="margin-right:10px;">Anterior</a>
                            <?php endif; ?>

                            <?php
                            if ($resultPages <= 10) {
                                for ($i = 1; $i <= $resultPages; $i++) {
                                    ?><a
                                    href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $i; ?>"
                                    style="margin-right:10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }
                            } else {
                                if ($page <= 5) {

                                    for ($i = 1; $i <= 5; $i++) {
                                        ?><a
                                        href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $i; ?>"
                                        style="margin-right:10px;"><?php
                                        echo $i;
                                        ?></a><?php
                                    }
                                    echo ' ... ';
                                    ?><a
                                    href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $resultPages; ?>"
                                    style="margin-right:10px;"><?php
                                    echo $resultPages;
                                    ?></a><?php

                                } elseif ($page > ($resultPages - 5)) {


                                    ?><a
                                    href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=1"
                                    style="margin-right:10px;">1</a><?php
                                    echo ' ... ';

                                    $start_point = $resultPages - 5;

                                    for ($i = $start_point; $i <= $resultPages; $i++) {
                                        ?><a
                                        href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $i; ?>"
                                        style="margin-right:10px;"><?php
                                        echo $i;
                                        ?></a><?php
                                    }


                                } else {
                                    ?><a
                                    href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=1"
                                    style="margin-right:10px;">1</a><?php
                                    echo ' ... ';

                                    $start_point = $page - 3;

                                    $m = 0;
                                    for ($i = $start_point; ; $i++) {
                                        $m++;
                                        if ($m > 7) {
                                            break;
                                        }
                                        ?><a
                                        href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $i; ?>"
                                        style="margin-right:10px;"><?php
                                        echo $i;
                                        ?></a><?php
                                    }

                                    echo ' ... ';
                                    ?><a
                                    href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $resultPages; ?>"
                                    style="margin-right:10px;"><?= $resultPages; ?></a><?php
                                }
                            }
                            ?>

                            <?php if ($page < $resultPages): ?>
                                <a href="search-result.php?kw=<?= strip_tags($kw); ?>&lc=<?= strip_tags($lc); ?>&p=<?= $page + 1; ?>"
                                   style="margin-right:10px;">Próxima</a>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endif; ?>


            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>