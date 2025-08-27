<?php

/**
 * @var PDO $pdo
 */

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
$statement->execute(["%$st%", "%$ct%"]);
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

    <div class="search-result">
        <div class="container">
            <div class="row">
                <div class="col">
                    <?php if ($kw != ''): ?>
                        <h4 class="patient_name color-theme fw-bold">
                            Plantão para: <?= strip_tags($kw); ?>
                        </h4>
                    <?php else: ?>
                        <h4 class="patient_name color-theme fw-bold">
                            Todos os plantões
                        </h4>
                    <?php endif; ?>
                </div>
                <div class="col-auto align-self-end text-end mb-2">
                    <a href="<?= APP_CUIDADOR_URL ?>plantoes.php<?= $uri ? '?' . $uri : '' ?>"
                       class="btn btn-sm btn-primary">
                        <i class="fa fa-arrow-left"></i> Plantões
                    </a>
                </div>
            </div>


            <div class="row ">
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
                                                    <!--<div class="part">
                                                        <span class="color-theme">Experiência requerida:</span>
                                                        <h2><?php /*= $duty['desired_professional']; */ ?></h2>
                                                    </div>-->
                                                    <div class="part">
                                                        <span class="color-theme">Experiência requerida:</span>
                                                        <?= nl2br($duty['text_description']); ?>
                                                    </div>
                                                    <!--                                                    <p>-->
                                                    <!--                                                        --><?php //= nl2br($duty['required_training']); ?>
                                                    <!--                                                    </p>-->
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

                                                    <!--                                                    --><?php //if ($duty['salary'] != ''): ?>
                                                    <!--                                                        <div class="part">-->
                                                    <!--                                                            <span>Salário:</span>-->
                                                    <!--                                                            --><?php //= number_format($duty['salary'], 2, ',', '.'); ?>
                                                    <!--                                                        </div>-->
                                                    <!--                                                    --><?php //endif; ?>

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