<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$res = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($res as $row) {
    $search_title = $row['search_title'];
    $search_photo = $row['search_photo'];
    $affiliate_id = $row['affiliate_id'];
    $how_many_result_per_page = $row['how_many_result_per_page'];
    $default_location = $row['default_location'];
}


$uf = '';
$lc = '';
if (!(isset($_REQUEST['uf']) and isset($_REQUEST['uf']))) {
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

$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      WHERE b.state_code=? AND a.city_name=?');
$statement->execute([$uf, $lc]);
$locationUser = $statement->fetch();
$stateId = $locationUser['state_id'] ?? null;
$cityId = $locationUser['city_id'] ?? null;

$statement = $pdo->prepare("SELECT * FROM tbl_advertisement 
                                      WHERE adv_location LIKE 'Search Page%'
                                            AND (state_id=? OR CHAR_LENGTH('{$stateId}') = 0)
                                            AND (city_id=? OR CHAR_LENGTH('{$cityId}') = 0)
                                      ORDER BY RAND()");
$statement->execute([$stateId, $cityId]);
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
//$statement = $pdo->prepare("SELECT * FROM tbl_advertisement");
//$statement->execute();
//$res = $statement->fetchAll(PDO::FETCH_ASSOC);
//foreach ($res as $row) {
//    $adv_type[] = $row['adv_type'];
//    $adv_photo[] = $row['adv_photo'];
//    $adv_url[] = $row['adv_url'];
//    $adv_adsense_code[] = $row['adv_adsense_code'];
//}
?>

<?php require_once "Careerjet_API.php"; ?>

<?php
$api = new Careerjet_API('pt_BR');

if (!isset($_REQUEST['kw']) || !isset($_REQUEST['lc']) || !isset($_REQUEST['ct']) || !isset($_REQUEST['cp'])) {
    header('location: index.php');
    exit;
}

if (!isset($_REQUEST['p'])) {
    $page = 1;
    $_REQUEST['p'] = 1;
} else {
    $page = $_REQUEST['p'];
}

if ($_REQUEST['kw'] == '') {
    $kw_value = '';
} else {
    $kw_value = strip_tags($_REQUEST['kw']);
}

if ($_REQUEST['lc'] == '') {
    $lc_value = $default_location;
} else {
    $lc_value = strip_tags($_REQUEST['lc']);
}

if ($_REQUEST['ct'] == '') {
    $ct_value = 'none';
} else {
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
}

if ($_REQUEST['cp'] == '') {
    $cp_value = 'none';
} else {
    $cp_value = '';
    if ($_REQUEST['cp'] == 'Full Time') {
        $cp_value = 'f';
    }
    if ($_REQUEST['cp'] == 'Part Time') {
        $cp_value = 'p';
    }
}

$statement = $pdo->prepare("SELECT a.office AS title, 
                                             a.description_of_activities AS description, 
                                             NULL AS url, 
                                             a.contractor_name AS company, 
                                             CONCAT_WS(' - ', d.city_name, c.state_code) AS locations, 
                                             FORMAT(a.salary, 2, 'de_DE') AS salary,
                                             DATE_FORMAT(a.publication_date, '%d/%m/%Y') AS date
                                      FROM tbl_job_vacancies a
                                      INNER JOIN tbl_user b ON b.id = a.company_id
                                      LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                      LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                      WHERE a.vacancy_id = ?");
$statement->execute([$_REQUEST['id']]);
$job = $statement->fetch();

?>

    <style>
        .slider-area form input,
        .slider-area form select {
            font-size: 0.9rem;
        }

        .slider-area form ::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
            color: red !important;
            opacity: 1 !important; /* Firefox */
        }

        .slider-area form :-ms-input-placeholder { /* Internet Explorer 10-11 */
            color: red;
        }

        .slider-area form ::-ms-input-placeholder { /* Microsoft Edge */
            color: red;
        }
    </style>

    <div class="slider-area" style="">
        <div class="slider-item"
             style="padding-top:90px;padding-bottom:90px;background-image: url(<?= BASE_URL . 'assets/uploads/' . $search_photo ?>)">
            <div class="bg-3" style="opacity:0.6;"></div>
            <div class="container">
                <div class="row">
                    <div class="slider-text">
                        <h1><?= $search_title ?></h1>
                    </div>
                </div>
                <form action="<?= BASE_URL . 'search-result.php' ?>" method="get">
                    <div class="row searchbox">
                        <div class="col-md-auto col-sm-6">
                            <input autocomplete="off" type="text" name="kw" class="form-control"
                                   placeholder="Segmento, cargo/função, palavras-chave"
                                   value="<?= $_REQUEST['kw'] ?>">
                        </div>
                        <div class="col-md-auto col-sm-6">
                            <input autocomplete="off" type="text" name="lc" class="form-control"
                                   placeholder="Estado, cidade, bairro"
                                   value="<?= $_REQUEST['lc'] ?>">
                        </div>
                        <div class="col-md-auto col-sm-6">
                            <select name="ct" class="form-select">
                                <option value="">Tipo de colocação</option>
                                <option value="Permanent" <?php if ($_REQUEST['ct'] == 'Permanent') {
                                    echo 'selected';
                                } ?>>Emprego permanente
                                </option>
                                <option value="Contract" <?php if ($_REQUEST['ct'] == 'Contract') {
                                    echo 'selected';
                                } ?>>Contrato de trabalho
                                </option>
                                <option value="Temporary" <?php if ($_REQUEST['ct'] == 'Temporary') {
                                    echo 'selected';
                                } ?>>Emprego temporário
                                </option>
                                <option value="Training" <?php if ($_REQUEST['ct'] == 'Training') {
                                    echo 'selected';
                                } ?>>Estágio
                                </option>
                                <option value="Voluntary" <?php if ($_REQUEST['ct'] == 'Voluntary') {
                                    echo 'selected';
                                } ?>>Trabalho voluntário
                                </option>
                            </select>
                        </div>
                        <div class="col-md-auto col-sm-6">
                            <select name="cp" class="form-select">
                                <option value="Diurnal" <?php if ($_REQUEST['cp'] == 'Diurnal') {
                                    echo 'selected';
                                } ?>>Diurno
                                </option>
                                <option value="Nocturnal" <?php if ($_REQUEST['cp'] == 'Nocturnal') {
                                    echo 'selected';
                                } ?>>Noturno
                                </option>
                                <option value="Scale" <?php if ($_REQUEST['cp'] == 'Scale') {
                                    echo 'selected';
                                } ?>>Escala
                                </option>
                                <option value="Part Time" <?php if ($_REQUEST['cp'] == 'Part Time') {
                                    echo 'selected';
                                } ?>>Meio período
                                </option>
                                <option value="Full Time" <?php if ($_REQUEST['cp'] == 'Full Time') {
                                    echo 'selected';
                                } ?>>Tempo integral
                                </option>
                                <option value="Flexible Schedule" <?php if ($_REQUEST['cp'] == 'Flexible Schedule') {
                                    echo 'selected';
                                } ?>>Horário flexível
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <input type="submit" value="Procurar vaga">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="single-blog bg-area">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="single-blog-item">
                        <div class="single-blog-text">
                            <h2><?= $job['title'] ?></h2>
                            <hr>
                            <ul>
                                <li>Data de publicação: <?= $job['date'] ?></li>
                            </ul>
                            <div class="single-blog-pra">
                                <p>
                                    <?= $job['description'] ?>
                                </p>
                            </div>
                            <br>
                            <div class="single-blog-pra">
                                <?php if ($job['company'] != ''): ?>
                                    <div class="part">
                                        <span><strong>Empresa:</strong></span>
                                        <?= $job['company']; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($job['locations'] != ''): ?>
                                    <div class="part">
                                        <span><strong>Localização:</strong></span>
                                        <?= $job['locations']; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($job['salary'] != ''): ?>
                                    <div class="part">
                                        <span><strong>Salário:</strong></span>
                                        <?= str_replace('per month', 'por mês', $job['salary']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <hr>
                            <h3>Compartilhar isso</h3>
                            <div class="sharethis-inline-share-buttons"></div>
                        </div>

                    </div>
                </div>
                <div class="col-md-3">
                    <div class="single-sidebar">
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
                                        <img src="<?= BASE_URL; ?>assets/uploads/<?= $row['photo']; ?>"
                                             alt="<?= $row['name']; ?>">
                                    <?php else: ?>
                                        <a href="<?= $row['url']; ?>" target="_blank"><img
                                                    src="<?= BASE_URL; ?>assets/uploads/<?= $row['photo']; ?>"
                                                    alt="<?= $row['name']; ?>"></a>
                                    <?php endif; ?>

                                </div>
                            </div>
                            <br>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>