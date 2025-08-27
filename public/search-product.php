<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$total_recent_news_home_page = $row['total_recent_news_home_page'] ?? '';
$search_title = $row['search_title'] ?? '';
$search_transition = $row['search_transition'] == 'fade' ? 'slide carousel-fade' : $row['search_transition'] ?? '';
$search_photo = $row['search_photo'] ?? '';
$duration_photo = $row['duration_photo'] ?? '';
$search_second_photo = $row['search_second_photo'] ?? '';
$duration_second_photo = $row['duration_second_photo'] ?? '';
$search_third_photo = $row['search_third_photo'] ?? '';
$duration_third_photo = $row['duration_third_photo'] ?? '';
$testimonial_title = $row['testimonial_title'] ?? '';
$testimonial_photo = $row['testimonial_photo'] ?? '';
$testimonial_status = $row['testimonial_status'] ?? '';
$what_we_do_title = $row['what_we_do_title'] ?? '';
$what_we_do_status = $row['what_we_do_status'] ?? '';
$job_by_company_title = $row['job_by_company_title'] ?? '';
$job_by_company_status = $row['job_by_company_status'] ?? '';
$job_by_category_title = $row['job_by_category_title'] ?? '';
$job_by_category_status = $row['job_by_category_status'] ?? '';
$latest_news_title = $row['latest_news_title'] ?? '';
$latest_news_status = $row['latest_news_status'] ?? '';
$partner_title = $row['partner_title'] ?? '';
$partner_status = $row['partner_status'] ?? '';
$color_front_end = $row['color_front_end'] ?? '';
$how_many_result_per_page = $row['how_many_result_per_page'] ?? '';
$default_location = $row['default_location'] ?? '';

$uf = '';
$lc = '';
if (!(isset($_REQUEST['uf']) and isset($_REQUEST['lc']))) {
    $statement = $pdo->prepare("SELECT zip_code FROM tbl_user WHERE id=?");
    $statement->execute([$_SESSION['user']['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if (!empty($result['zip_code'])) {
        $ch = curl_init();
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
        $ch = curl_init();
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
$kw_value = strip_tags($_REQUEST['kw'] ?? '');
$cg_value = strip_tags($_REQUEST['cg'] ?? '');
$lt_value = strip_tags(html_entity_decode($_REQUEST['id'] ?? ''));
$uf_value = strip_tags($_REQUEST['uf'] ?? $uf);
$lc_value = strip_tags($_REQUEST['lc'] ?? $lc);


$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      WHERE b.state_code=? AND a.city_name=?');
$statement->execute([$uf, $lc]);
$locationUser = $statement->fetch();
$stateId = $locationUser['state_id'] ?? null;
$cityId = $locationUser['city_id'] ?? null;

$statement = $pdo->prepare("SELECT a.* FROM tbl_advertisement a
                                     LEFT JOIN tbl_user b ON b.id = a.company_id
                                     WHERE a.adv_location LIKE 'Search Page%'
                                           AND ((a.state_id=? AND a.city_id=? AND b.id IS NULL) OR (b.state_id=? AND b.city_id=?) OR b.name = 'TrataFeridas')
                                     ORDER BY RAND()");
$statement->execute([$stateId, $cityId, $stateId, $cityId]);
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
                                    FROM (SELECT offer_category_id, product_name, product_type, product_type_2
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(keywords, ',', 1) AS product_name, product_type, product_type_2
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 2), ',', -1) AS product_name, product_type, product_type_2
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 3), ',', -1) AS product_name, product_type, product_type_2
                                          FROM tbl_offers
                                          UNION
                                          SELECT offer_category_id, SUBSTRING_INDEX(SUBSTRING_INDEX(keywords, ',', 4), ',', -1) AS product_name, product_type, product_type_2
                                          FROM tbl_offers) s
                                    LEFT JOIN tbl_offer_category t ON t.offer_category_id = s.offer_category_id
                                    WHERE s.product_name IS NOT NULL
                                          AND s.product_type = 'Featured'
                                          AND s.product_type_2 IN ('Product', 'Mixed')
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

?>

    <link rel="stylesheet" href="<?= BASE_URL ?>css/typeaheadjs.css">

    <style>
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

        .service-item {
            margin: 0 !important;
            border: 0 !important;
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

            .form-group label {
                font-weight: normal;
                margin-bottom: 0;
                font-size: .8rem;
            }

            .headline h2 {
                font-size: 16px;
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
        }

        @media only screen and (min-width: 768px) {
            #menu-box {
                width: 700px;
                margin: 0 auto;
                border-radius: 12px;
                position: relative;
                top: 180px;
                padding: 30px 0 0 0 !important;
                z-index: 1;
            }
        }
    </style>


    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/page-banner-3.jpg' ?>);">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1></h1>
            </div>
        </div>
    </div>

<?php if ($what_we_do_status == 'Show'): ?>
    <div class="service bg-gray">
        <div class="container">

            <?php if ($what_we_do_title != ''): ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="headline">
                            <h2><?= $what_we_do_title ?></h2>
                            <div class="headline-icon"></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php
                foreach ($res as $row) {
                    ?>
                    <div class="col-md-4">
                        <div class="service-item">
                            <div class="icon"><img
                                        src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                        alt="<?= $row['name'] ?>"></div>
                            <div class="title"><h2><strong><?= $row['name'] ?></strong></h2></div>
                            <div class="desc"><p><?= $row['short_des'] ?></p></div>
                            <div class="more"><a href="<?= BASE_URL . 'service.php?id=' . $row['id'] ?>">Leia
                                    mais</a></div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            <div class="row">
                <div class="col-md-12">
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
                                        echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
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


<?php if ($job_by_company_status == 'Show'): ?>
    <div class="job-company" style="padding-top: 10px !important;">
        <div class="container">

            <?php if ($job_by_company_title != ''): ?>
                <div class="row">
                    <div class="col">
                        <div class="headline">
                            <h2 style="font-size: 28px;">ENCONTRE AQUI OS MELHORES PRODUTOS</h2>
                            <div class="headline-icon"></div>
                        </div>
                    </div>
                </div>
                <form class="form align-items-end" action="" method="get" autocomplete="on">
                    <div class="row mx-auto">
                        <div class="col px-1 px-sm-2 form-group">
                            <label>Categoria</label>
                            <select id="category_offer" name="cg" class="form-select">
                                <option value="" <?= $cg_value === '' ? 'selected' : '' ?>>Selecione a categoria
                                </option>
                                <?php
                                foreach ($categoryOffers as $category) {
                                    $selected = $category === $cg_value ? ' selected' : '';
                                    echo '<option value="' . $category . '"' . $selected . '>' . $category . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-auto px-1 px-sm-2 form-group">
                            <label>Primeira letra do tipo de produto</label>
                            <div id="letter_offer" class="btn-toolbar btn-group-toggle" data-bs-toggle="buttons">
                                <?php
                                $letters = array_merge(['#'], range('A', 'Z'));
                                foreach ($letters as $letter) {
                                    $active = $letter === $lt_value ? 'btn-success active' : 'btn-primary';
                                    $checked = $letter === $lt_value ? ' checked' : '';
                                    echo '<label class="btn btn-sm ' . $active . '">';
                                    echo '<input type="radio" name="id" class="letter_offer" value="' . $letter . '"' . $checked . '>' . $letter;
                                    echo '</label>&nbsp;<br>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto">
                        <div class="col-12 col-md px-1 px-sm-2 form-group">
                            <select id="product_offer" class="form-select" onchange="$('#kw').val(this.value);">
                                <option value="" <?= $kw_value === '' ? 'selected' : '' ?>>Selecione o produto desejado
                                    ou palavra-chave
                                </option>
                                <?php
                                foreach ($productOffers as $product) {
                                    $selected = $product === $kw_value ? ' selected' : '';
                                    echo '<option value="' . $product . '"' . $selected . '>' . $product . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md px-1 px-sm-2 form-group d-none d-sm-block">
                            <input type="text" id="kw" name="kw" value="<?= $kw_value ?>" class="form-control"
                                   placeholder="Ou digite aqui o nome do produto">
                        </div>
                    </div>
                    <div class="row mx-auto align-items-end">
                        <div class="col-auto px-1 px-sm-2 form-group">
                            <select id="state_offer" name="uf" class="form-select" onchange="search_cities();">
                                <option value="" <?= $uf_value === '' ? 'selected' : '' ?>><span class="text-danger">U.F.</span>
                                <option value="1" <?= $uf_value === '1' ? 'selected' : '' ?>><span class="text-danger">Todos</span>
                                </option>
                                <?php
                                foreach ($states as $code) {
                                    $selected = $code === $uf_value ? ' selected' : '';
                                    echo '<option value="' . $code . '"' . $selected . '>' . $code . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col px-1 px-sm-2 form-group">
                            <select id="city_offer" name="lc" class="form-select"
                                    onchange="$('#btn_search_offer').trigger('click');">
                                <option value="" <?= $lc_value === '' ? 'selected' : '' ?>>Todas as cidades</option>
                                <?php
                                foreach ($cities as $name) {
                                    $selected = $name === $lc_value ? ' selected' : '';
                                    echo '<option value="' . $name . '"' . $selected . '>' . $name . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-auto form-group text-center d-none d-md-block">
                            <button id="btn_search_offer" class="btn btn-sm btn-secondary btn_offer" type="submit">
                                <i class="fa fa-search"></i> Procurar produtos
                            </button>
                        </div>
                    </div>

                </form>
            <?php endif; ?>

            <?php
            $limit = 12;
            $offset = ($page - 1) * $limit;
            $q = $pdo->prepare("
						SELECT a.* 
						FROM tbl_offers a
						LEFT JOIN tbl_cities b ON b.city_id = a.city_id
						WHERE a.product_type = 'Featured'
						      AND a.product_type_2 IN ('Product', 'Mixed') 
						      AND (a.product_name LIKE '%{$kw_value}%' OR a.keywords LIKE '%{$kw_value}%' OR CHAR_LENGTH('{$kw_value}') = 0)
						      AND (b.city_name LIKE '%{$lc_value}%' OR CHAR_LENGTH('{$lc_value}') = 0)
						ORDER BY a.discount_percentage DESC, a.usual_value DESC
						LIMIT {$limit} OFFSET {$offset}
					");
            $q->execute();
            $res = $q->fetchAll();
            $pageOffers = intdiv(max(count($res), $limit), $limit);

            ?>

            <div class="row justify-content-between">
                <div class="col-auto form-group d-md-none">
                    <button id="btn_search_offer_2" class="btn btn-sm btn-secondary btn_offer" type="button"
                            onclick="$('#btn_search_offer').trigger('click');">
                        <i class="fa fa-search"></i> Procurar produtos
                    </button>
                </div>
                <div class="col text-end col-md-12">
                    <div class="pagination" style="margin-top: 0 !important;">
                        <?php if ($page > 1): ?>
                            <a href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $page - 1 ?>"
                               style="margin-right: 10px;">Anterior</a>
                        <?php endif; ?>

                        <?php
                        if ($pageOffers <= 10) {
                            for ($i = 1; $i <= $pageOffers; $i++) {
                                ?><a
                                href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $i ?>"
                                style="margin-right: 10px;"><?= $i ?></a><?php
                            }
                        } else {
                            if ($page <= 5) {

                                for ($i = 1; $i <= 5; $i++) {
                                    ?><a
                                    href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $i ?>"
                                    style="margin-right: 10px;"><?= $i ?></a><?php
                                }
                                echo ' ... ';
                                ?><a
                                href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $pageOffers ?>"
                                style="margin-right: 10px;"><?= $pageOffers ?></a><?php

                            } elseif ($page > ($pageOffers - 5)) {


                                ?><a
                                href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=1"
                                style="margin-right: 10px;">1</a><?php
                                echo ' ... ';

                                $start_point = $pageOffers - 5;

                                for ($i = $start_point; $i <= $pageOffers; $i++) {
                                    ?><a
                                    href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $i ?>"
                                    style="margin-right: 10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }


                            } else {
                                ?><a
                                href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=1"
                                style="margin-right: 10px;">1</a><?php
                                echo ' ... ';

                                $start_point = $page - 3;

                                $m = 0;
                                for ($i = $start_point; ; $i++) {
                                    $m++;
                                    if ($m > 7) {
                                        break;
                                    }
                                    ?><a
                                    href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $i ?>"
                                    style="margin-right: 10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }

                                echo ' ... ';
                                ?><a
                                href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $pageOffers ?>"
                                style="margin-right: 10px;"><?= $pageOffers ?></a><?php
                            }
                        }
                        ?>

                        <?php if ($page != $pageOffers): ?>
                            <a href="index.php?kw=<?= $kw_value ?>&lc=<?= $lc_value ?>&p=<?= $page + 1 ?>"
                               style="margin-right: 10px;">Próxima</a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 5px;">
                <?php if (empty($res)) {
                    ?>
                    <div class="col-12 text-center" style="color: red; font-size: 18px;">
                        Não existem produtos cadastrados!
                        <br>
                        <br>
                        <br>
                    </div>
                    <?php
                } else {
                    foreach ($res as $key => $row) {
                        ?>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3  mb-4">
                            <div class="card wow fadeInUp job-company-item text-center h-100">
                                <div class="card-body">
                                    <div class="photo">
                                        <div id="carousel_offer_<?= $key ?>" class="carousel slide"
                                             data-ride="carousel" data-interval="false">
                                            <ol class="carousel-indicators">
                                                <li data-bs-target="#carousel_offer_<?= $key ?>" data-slide-to="0"
                                                    class="active"></li>
                                                <?php if ($row['second_photo']): ?>
                                                    <li data-bs-target="#carousel_offer_<?= $key ?>"
                                                        data-slide-to="1"></li>
                                                <?php endif; ?>
                                                <?php if ($row['third_photo']): ?>
                                                    <li data-bs-target="#carousel_offer_<?= $key ?>"
                                                        data-slide-to="2"></li>
                                                <?php endif; ?>
                                            </ol>
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <img src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>">
                                                </div>
                                                <?php if ($row['second_photo']): ?>
                                                    <div class="carousel-item">
                                                        <img src="<?= BASE_URL . 'assets/uploads/' . $row['second_photo'] ?>">
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($row['third_photo']): ?>
                                                    <div class="carousel-item">
                                                        <img src="<?= BASE_URL . 'assets/uploads/' . $row['third_photo'] ?>">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <a class="carousel-control-prev" href="#carousel_offer_<?= $key ?>"
                                               role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Anterior</span>
                                            </a>
                                            <a class="carousel-control-next" href="#carousel_offer_<?= $key ?>"
                                               role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Próximo</span>
                                            </a>
                                        </div>
                                    </div>
                                    <p>
                                        <strong>De:
                                            <del>R$ <?= number_format($row['usual_value'], 2, ',', '.') ?></del>
                                        </strong>
                                        <br>
                                        <strong>Por:
                                            R$ <?= number_format($row['usual_value'] - $row['discount_value'], 2, ',', '.') ?></strong>
                                    </p>
                                    <h5 class="text-left"><?= $row['product_name'] ?></h5>
                                    <p class="text-left small"><?= mb_strimwidth($row['comments'], 0, 100, '...') ?></p>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-sm btn-secondary btn-block text-center"
                                            onclick="check_offer('<?= $row['id'] ?>')">Detalhes do produto
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php

                    }
                }
                ?>
            </div>
            <br>

            <div id="modal_offer" class="modal fade" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header justify-content-center">
                            <h4 class="modal-title">Detalhes do produto</h4>
                        </div>
                        <div class="modal-body ">
                            <div class="photo text-center">

                                <div id="carousel_modal_offer" class="carousel slide"
                                     data-ride="carousel" data-interval="false">
                                    <ol class="carousel-indicators">
                                        <li data-bs-target="#carousel_modal_offer" data-slide-to="0" class="active"></li>
                                        <li data-bs-target="#carousel_modal_offer" data-slide-to="1"></li>
                                        <li data-bs-target="#carousel_modal_offer" data-slide-to="2"></li>
                                    </ol>
                                    <div class="carousel-inner">
                                        <div class="carousel-item carousel_modal_offer_0 active">
                                            <img id="modal_offer_photo" style="height: 200px;" src="">
                                        </div>
                                        <div class="carousel-item carousel_modal_offer_1">
                                            <img id="modal_offer_second_photo" style="height: 200px;" src="">
                                        </div>
                                        <div class="carousel-item carousel_modal_offer_2">
                                            <img id="modal_offer_third_photo" style="height: 200px;" src="">
                                        </div>
                                    </div>
                                    <a class="carousel-control-prev" href="#carousel_modal_offer"
                                       role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Anterior</span>
                                    </a>
                                    <a class="carousel-control-next" href="#carousel_modal_offer"
                                       role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Próximo</span>
                                    </a>
                                </div>

                            </div>
                            <p class="text-center" style="font-size: 16px;">
                                <strong>De:
                                    <del>R$ <span id="modal_offer_usual_value"></span></del>
                                </strong>
                                <br>
                                <strong>Por: R$ <span id="modal_offer_discounted_value"></span></strong>
                            </p>
                            <hr>
                            <div class="row">
                                <div class="col">
                                    <h4 id="modal_offer_product_name"></h4>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Fechar
                                    </button>
                                </div>
                            </div>
                            <p id="modal_offer_comments"></p>
                            <hr>
                            <h5>Dados do vendedor</h5>
                            <p class="text-center">
                                <span id="modal_offer_text_contact" class="justify-content-center"></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div id="area_vagas" class="row">
                <div class="col">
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
                                        echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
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
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $testimonial_photo ?>);">
        <div class="bg-2" style="background-color: #333;"></div>
        <div class="container">
            <div class="row">

                <?php if ($testimonial_title != ''): ?>
                    <div class="headline headline-white">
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
                                 style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>);"></div>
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
            <div class="row">
                <div class="col">
                    <div class="headline">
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
                                 style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>);"></div>
                        <?php endif; ?>
                        <div class="latest-text">
                            <h2><?= $row['news_title'] ?></h2>
                            <ul>
                                <li>Segmento: <a
                                            href="<?= BASE_URL . 'category.php?id=' . $row['category_id'] ?>"><?= $row['category_name'] ?></a>
                                </li>
                                <li>Data: <?= str_replace('-', '/', $row['news_date']) ?></li>
                            </ul>
                            <div class="latest-pra">
                                <p>
                                    <?= substr($row['news_content'], 0, 120) . ' ...' ?>
                                </p>
                                <a href="<?= BASE_URL . 'news-single.php?id=' . $row['news_id'] ?>">Leia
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
    </div>
<?php endif; ?>


<?php if ($partner_status == 'Show'): ?>
    <div class="partner">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="headline">
                        <h2><?= $partner_title ?></h2>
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
								ORDER BY id ASC
							");
                        $q->execute();
                        $res = $q->fetchAll();
                        foreach ($res as $row) {
                            ?>
                            <div class="item">
                                <div class="photo">
                                    <?php if ($row['url'] == ''): ?>
                                        <img src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                             alt="<?= $row['name'] ?>">
                                    <?php else: ?>
                                        <a href="<?= $row['url'] ?>" target="_blank"><img
                                                    src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                    alt="<?= $row['name'] ?>"></a>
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


<?php require_once('scripts_js.php'); ?>

    <script>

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
                url: '<?= BASE_URL . 'User.php/searchProducts' ?>',
                data: {
                    cg: $('#category_offer').val(),
                    lt: (lt === undefined ? null : lt)
                },
                type: 'GET',
                beforeSend: function () {
                    $('#letter_offer, #product_offer, #kw, .btn_offer').prop('disabled', true);
                },
                success: function (json) {
                    $('#product_offer').html(json.products).val(json.product);
                    $('#kw').val($('#product_offer').val());
                },
                complete: function () {
                    $('#letter_offer, #product_offer, #kw, .btn_offer').prop('disabled', false);
                }
            });
        }


        function search_cities() {
            $.ajax({
                url: '<?= BASE_URL . 'User.php/searchCities' ?>',
                data: {
                    uf: $('#state_offer').val()
                },
                type: 'GET',
                beforeSend: function () {
                    $('#state_offer, #city_offer, .btn_offer').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#city_offer').html(cities);
                },
                complete: function () {
                    $('#state_offer, #city_offer, .btn_offer').prop('disabled', false);
                }
            });
        }


        function search_offer() {
            window.location.href = '<?= BASE_URL . 'search-result.php?kw=' ?>' + $('#offer_name').val() + '&lc=&ct=&cp=';
        }


        function check_offer(id) {
            if (<?= isset($_SESSION['user']['id']) ? 'false' : 'true' ?>) {
                $('#modal_unauthorized').modal('show');
                return false;
            }

            $.ajax({
                url: '<?= BASE_URL . 'User.php/checkOffer' ?>',
                data: {id: id},
                type: 'GET',
                beforeSend: function () {
                    $('#state_offer, #city_offer, .btn_offer').prop('disabled', true);
                },
                success: function (json) {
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
                complete: function () {
                    $('#state_offer, #city_offer, .btn_offer').prop('disabled', false);
                }
            });
        }
    </script>

<?php require_once('footer.php'); ?>