<?php

require_once('header.php');

/**
 * @var PDO $pdo
 * @var string $color_front_end
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$search_title = $row['search_title'] ?? '';
$search_photo = $row['search_photo'] ?? '';
$affiliate_id = $row['affiliate_id'] ?? '';
$how_many_result_per_page = $row['how_many_result_per_page'] ?? '';
$default_location = $row['default_location'] ?? '';

$kw = $_REQUEST['kw'] ?? '';
$st = $_REQUEST['st'] ?? '';
$ct = $_REQUEST['ct'] ?? '';
$lc = '';
$uf = '';
$stateName = $st;
if (!(isset($_REQUEST['uf']) and isset($_REQUEST['lc']))) {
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

        $statement = $pdo->prepare("SELECT a.city_name, b.state_code, b.state_name 
                                              FROM tbl_cities a
                                              INNER JOIN tbl_states b ON b.state_id = a.state_id
                                              WHERE a.city_name=? OR b.state_name=?");
        $statement->execute([$ipInfo->city ?? null, $ipInfo->region ?? null]);
        $resultCh = $statement->fetch(PDO::FETCH_ASSOC);

        $uf = $resultCh['state_code'] ?? '';
        $lc = $resultCh['city_name'] ?? '';
        $stateName = $resultCh['state_name'] ?? $st;
    }
}

$url = [
    'kw' => $kw,
    'st' => $st,
    'ct' => $ct,
];
$uri = http_build_query(array_filter($url));

$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      WHERE b.state_code=? OR a.city_name=?');
$statement->execute([$lc, $lc]);
$locationUser = $statement->fetch();
$stateId = $locationUser['state_id'] ?? null;
$cityId = $locationUser['city_id'] ?? null;

$statement = $pdo->prepare("SELECT a.* FROM tbl_advertisement a
                                     LEFT JOIN tbl_user b ON b.id = a.company_id
                                     WHERE a.adv_location LIKE 'Search Page%'
                                           AND (((a.state_id=? OR a.city_id=?) AND b.id IS NULL) OR (b.state_id=? OR b.city_id=?) OR b.name = 'TrataFeridas')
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
$adv_top = $advs['Search Page (Top of Page)'] ?? [];
$adv_bottom = $advs['Search Page (Bottom of Page)'] ?? [];

require_once "Careerjet_API.php";

$api = new Careerjet_API('pt_BR');

if (!isset($_REQUEST['kw']) || !isset($_REQUEST['st'])) {
    header('location: index.php');
    exit;
}

if (!isset($_REQUEST['p'])) {
    $page = 1;
    $_REQUEST['p'] = 1;
} else {
    $page = $_REQUEST['p'];
}

$kw = $_REQUEST['kw'] ?? null;
if (!empty($_REQUEST['kw']) == false) {
    $kw_value = '';
} else {
    $kw_value = strip_tags($_REQUEST['kw']);
}

if ($_REQUEST['ct'] == '') {
    $lc_value = $default_location;
} else {
    $lc_value = strip_tags($_REQUEST['ct']);
}

if (!empty($_REQUEST['ct'])) {
    $ct_value = '';
    if ($_REQUEST['ct'] == 'Permanent') {
        $ct_value = 'p';
    }
    if ($_REQUEST['ct'] == 'Contract') {
        $ct_value = 'c';
    }
    if ($_REQUEST['ct'] == 'Temporary') {
        $ct_value = 't';
    }
    if ($_REQUEST['ct'] == 'Training') {
        $ct_value = 'i';
    }
    if ($_REQUEST['ct'] == 'Voluntary') {
        $ct_value = 'v';
    }
} else {
    $ct_value = 'none';
}

if (!empty($_REQUEST['cp'])) {
    $cp_value = '';
    if ($_REQUEST['cp'] == 'Full Time') {
        $cp_value = 'f';
    }
    if ($_REQUEST['cp'] == 'Part Time') {
        $cp_value = 'p';
    }
} else {
    $cp_value = 'none';
}

$statement = $pdo->prepare("SELECT a.office AS title, 
                                             a.description_of_activities AS description, 
                                             CONCAT('job-view.php/?', '{$_SERVER['QUERY_STRING']}', '&id=', a.vacancy_id) AS url, 
                                             a.contractor_name AS company, 
                                             CONCAT_WS(' - ', d.city_name, c.state_code) AS locations, 
                                             FORMAT(a.salary, 2, 'de_DE') AS salary,
                                             a.publication_date AS date
                                      FROM tbl_job_vacancies a
                                      INNER JOIN tbl_user b ON b.id = a.company_id
                                      LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                      LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                      WHERE (a.office = ? OR a.keywords LIKE ? OR CHAR_LENGTH('{$_REQUEST['kw']}') = 0)
                                            AND (c.state_code = ? OR CHAR_LENGTH('{$_REQUEST['st']}') = 0)
                                            AND (d.city_name = ? OR CHAR_LENGTH('{$_REQUEST['ct']}') = 0)
                                      ");
$statement->execute([$_REQUEST['kw'], '%' . $_REQUEST['kw'] . '%', $_REQUEST['st'], $_REQUEST['ct']]);
$result = $statement->fetchAll(PDO::FETCH_CLASS);

$jobs = '';
if ($result) {
    $jobs = $result;
}

$result = $api->search([
    'keywords' => $kw_value,
    'location' => $st ? $lc_value . ' - ' . $st : $stateName,
    'page' => $page,
    'pagesize' => $how_many_result_per_page,
    'affid' => $affiliate_id,
    'contracttype' => $ct_value,
    'contractperiod' => $cp_value,
]);

if (property_exists($result, 'jobs')) {
    if ($jobs) {
        $jobs = (object)array_merge((array)$jobs, (array)$result->jobs);
    } else {
        $jobs = $result->jobs;
    }
} else {
    $jobs = '';
}

?>

    <style>

        #btn_vacancies,
        #btn_area {
            color: #fff;
            font-weight: bold;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
            border-radius: 8px;
        }

        #btn_vacancies:hover, #btn_vacancies:focus,
        #btn_area:hover, #btn_area:focus {
            color: #fff;
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>;
        }

        .banner-text {
            vertical-align: bottom;
            padding-bottom: 30px;
        }

        .slider-item {
            padding: 200px 0;
        }

        @media only screen and (min-width: 768px) {
            .slider-area .container {
                max-width: 70%;
            }
        }

        .slider-area form input,
        .slider-area form select {
            font-size: 0.9rem;
        }

        .slider-area .container {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .slider-area .container .slider-text h1 {
            color: #ff0;
            font-weight: bold;
            text-shadow: 0 1px 2px<?= '#' . $color_front_end ?>;
        }

        .slider-area .container .btn,
        .slider-area .container select {
            border-radius: 10px !important;
            font-weight: bold;
        }

        .slider-area .container input {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            font-weight: bold;
        }

        .slider-area .container span {
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            width: 32px;
        }

        .slider-area .container .slider-text h1 {
            color: #ff0;
            font-weight: bold;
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

        @media only screen and (max-width: 767px) {
            #busca_oportunidades input::placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades input::-ms-input-placeholder,
            #busca_oportunidades select::placeholder,
            #busca_oportunidades select::-ms-input-placeholder,
            #busca_oportunidades select::-ms-input-placeholder, {
                font-size: 0.6rem !important;
            }

            .slider-item .container .row {
                padding: 5px 0 6px !important;
            }

            .slider-area .container {
                padding-top: 50px;
                padding-bottom: 5px;
            }

            #btn_url_exchange {
                padding-top: 24px;
            }
        }

        .slider-area .card {
            background-color: #ffffffee;
            border-radius: 10px;
            box-shadow: 1px 2px 5px 0 rgba(0, 0, 0, 0.07), 1px 4px 11px 0 rgba(0, 0, 0, 0.3);
        }

        .search-result {
            padding: 10px 0 30px 0;
        }

        .search-result h1 {
            font-size: 16px !important;
        }

    </style>


    <div class="search-result">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="search-title-pos">
                        <div class="left">

                            <?php if ($_REQUEST['kw'] != '' && $_REQUEST['lc'] != '' && $_REQUEST['lc'] != 'undefined'): ?>
                                <h1>
                                    Segmento: <?= strip_tags($_REQUEST['kw']) ?><br>
                                    Local: <?= strip_tags($_REQUEST['lc']) ?>
                                </h1>
                            <?php endif; ?>

                            <?php if ($_REQUEST['kw'] == '' && $_REQUEST['lc'] != '' && $_REQUEST['lc'] != 'undefined'): ?>
                                <h1>
                                    Local.: <?= strip_tags($_REQUEST['lc']) ?>
                                </h1>
                            <?php endif; ?>

                            <?php if ($_REQUEST['kw'] != '' && $_REQUEST['lc'] == ''): ?>
                                <h1>
                                    Segmento: <?= strip_tags($_REQUEST['kw']) ?>
                                </h1>
                            <?php endif; ?>

                            <?php if ($_REQUEST['kw'] == '' && $_REQUEST['lc'] == ''): ?>
                                <h1>
                                    Todos os trabalhos
                                </h1>
                            <?php endif; ?>

                        </div>
                        <div class="right">
                            <br>
                            <a href="<?= BASE_URL ?>central-vagas.php<?= $uri ? '?' . $uri : '' ?>" id="btn_vacancies"
                               class="btn btn-primary"><<< Pesquisar nova vaga
                            </a>
                        </div>

                    </div>
                </div>

                <?php if ($jobs == ''): ?>
                    <div class="col-md-12" style="color: red; font-size: 18px;">
                        Desculpe! Nenhum resultado foi encontrado.
                    </div>
                <?php else: ?>

                    <div class="col-md-12" style="margin-bottom: 25px;">
                        <div class="banner-carousel owl-carousel">
                            <?php foreach ($adv_top as $adv): ?>
                                <div class="ad-full ">
                                    <?php if ($adv['type'] == 'Adsense Code'):
                                        echo $adv['adsense_code'];
                                    elseif ($adv['url'] == ''): ?>
                                        <img src="assets/uploads/<?= $adv['photo'] ?>" alt="Anúncio">
                                    <?php else: ?>
                                        <a href="http://<?= $adv['url'] ?>" target="_blank">
                                            <img src="assets/uploads/<?= $adv['photo'] ?>" alt="Anúncio">
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="grid-view">
                            <div class="row">
                                <div class="col-md-12">


                                    <?php foreach ($jobs as $job): ?>
                                        <div class="item">
                                            <div class="box">
                                                <div class="left">
                                                    <h2><?= $job->title ?></h2>
                                                    <p>
                                                        <?= str_replace(['  ', '   '], ['<p style="margin: 0;"></p>', '<p style="margin-bottom: 5px;"></p>>'], $job->description) ?>
                                                    </p>
                                                    <div class="apply">
                                                        <a href="<?= $job->url ?>"
                                                           target="_blank">Ver detalhes/candidatar-se</a>
                                                    </div>
                                                </div>
                                                <div class="right">

                                                    <?php if ($job->company != ''): ?>
                                                        <div class="part">
                                                            <span>Empresa:</span>
                                                            <?= $job->company ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($job->locations != ''): ?>
                                                        <div class="part">
                                                            <span>Localização:</span>
                                                            <?= $job->locations ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($job->salary != ''): ?>
                                                        <div class="part">
                                                            <span>Salário:</span>
                                                            <?= str_replace('per month', 'por mês', $job->salary) ?>
                                                        </div>
                                                    <?php endif; ?>

                                                </div>
                                                <div class="right">


                                                    <div class="part">
                                                        <span>Data de publicação:</span>
                                                        <?= date('d/m/Y', strtotime($job->date)) ?>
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
                        <div class="banner-carousel owl-carousel">
                            <?php foreach ($adv_bottom as $adv): ?>
                                <div class="ad-full ">
                                    <?php if ($adv['type'] == 'Adsense Code'):
                                        echo $adv['adsense_code'];
                                    elseif ($adv['url'] == ''): ?>
                                        <img src="assets/uploads/<?= $adv['photo'] ?>" alt="Anúncio">
                                    <?php else: ?>
                                        <a href="http://<?= $adv['url'] ?>" target="_blank">
                                            <img src="assets/uploads/<?= $adv['photo'] ?>" alt="Anúncio">
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="pagination">

                            <?php if ($_REQUEST['p'] > 1): ?>
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $_REQUEST['p'] - 1 ?>"
                                   style="margin-right: 10px;">Anterior</a>
                            <?php endif; ?>


                            <?php if ($result->pages <= 10): ?>
                                <?php for ($i = 1; $i <= $result->pages; $i++): ?>
                                    <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $i ?>"
                                       style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                            <?php elseif ($_REQUEST['p'] <= 5): ?>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $i ?>"
                                       style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>
                                ...
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $result->pages ?>"
                                   style="margin-right: 10px;"><?= $result->pages ?></a>

                            <?php elseif ($_REQUEST['p'] > ($result->pages - 5)): ?>
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=1"
                                   style="margin-right: 10px;">1</a>
                                ...
                                <?php $start_point = $result->pages - 5;
                                for ($i = $start_point; $i <= $result->pages; $i++): ?>
                                    <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $i ?>"
                                       style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>

                            <?php else: ?>
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=1"
                                   style="margin-right: 10px;">1</a>
                                ...
                                <?php $start_point = $_REQUEST['p'] - 3;
                                for ($i = $start_point; $i < ($start_point + 7); $i++): ?>
                                    <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $i ?>"
                                       style="margin-right: 10px;"><?= $i ?></a>
                                <?php endfor; ?>
                                ...
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $result->pages ?>"
                                   style="margin-right: 10px;"><?= $result->pages ?></a>

                            <?php endif; ?>


                            <?php if ($_REQUEST['p'] != $result->pages): ?>
                                <a href="search-result.php?kw=<?= strip_tags($_REQUEST['kw']) ?>&lc=<?= strip_tags($_REQUEST['lc']) ?>&ct=<?= $_REQUEST['ct'] ?>&cp=<?= $_REQUEST['cp'] ?? '' ?>&p=<?= $_REQUEST['p'] + 1 ?>"
                                   style="margin-right: 10px;">Próxima</a>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endif; ?>


            </div>
        </div>
    </div>

<?php require_once('scripts_js.php'); ?>

    <script>
        function procurar_oportunidades() {
            if (<?= isset($_SESSION['user']['id']) ? 'true' : 'false' ?>) {
                $('#busca_oportunidades').submit();
            } else {
                $('#modal_unauthorized').modal('show');
            }
        }
    </script>

<?php require_once('footer.php'); ?>