<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;
    $path = $path_tmp = $ext = '';
    if ($_POST['adv_type'] == 'Image Advertisement') {
        $path = $_FILES['photo']['name'];
        $path_tmp = $_FILES['photo']['tmp_name'];
        if ($path != '') {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $file_name = basename($path, '.' . $ext);
            if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
                $valid = 0;
                $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
            }
        }
    } else {
        if (empty($_POST['adv_adsense_code'])) {
            $valid = 0;
            $error_message .= 'Você deve fornecer um código do AdSense<br>';
        }
    }

    if (strlen($_POST['state_id']) == 0) {
        $_POST['state_id'] = null;
    }
    if (strlen($_POST['city_id']) == 0) {
        $_POST['city_id'] = null;
    }
    if (strlen($_POST['company_id']) == 0) {
        $_POST['company_id'] = null;
    }

    if ($valid == 1) {
        if ($_POST['adv_type'] == 'Adsense Code') {

            if (is_file('../assets/uploads/' . ($_POST['previous_photo'] ?? ''))) {
                unlink('../assets/uploads/' . $_POST['previous_photo']);
            }

            $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?,adv_type=?, state_id=?, city_id=?, company_id=?, adv_photo=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
            $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], '', '', $_POST['adv_adsense_code'], $_REQUEST['id']]);
        } else {
            if ($path == '') {
                // updating into the database
                $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?,adv_type=?, state_id=?, city_id=?, company_id=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
                $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $_POST['adv_url'], '', $_REQUEST['id']]);
            } else {
                if (is_file('../assets/uploads/' . ($_POST['previous_photo'] ?? ''))) {
                    unlink('../assets/uploads/' . $_POST['previous_photo']);
                }

                $final_name = 'ad-' . $_REQUEST['id'] . '.' . $ext;
                move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

                // updating into the database
                $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?, adv_type=?, state_id=?, city_id=?, company_id=?, adv_photo=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
                $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $final_name, $_POST['adv_url'], '', $_REQUEST['id']]);
            }
        }

        $success_message = 'O anúncio foi atualizado com sucesso.';
    }

} elseif (isset($_POST['form_delete_photo'])) {
    $previousPhoto = $_POST['previous_photo'];

    if ($previousPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_photo=null WHERE adv_id=?");
        $statement->execute([$_REQUEST['id']]);
        if (is_file('../assets/uploads/' . $previousPhoto)) {
            unlink('../assets/uploads/' . $previousPhoto);
        }
    }

    $success_message = 'O anúncio foi atualizado com sucesso.';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$adv_location = $row['adv_location'] ?? '';
$adv_type = $row['adv_type'] ?? '';
$state_id = $row['state_id'] ?? '';
$city_id = $row['city_id'] ?? '';
$company_id = $row['company_id'] ?? '';
$adv_photo = $row['adv_photo'] ?? '';
$adv_url = $row['adv_url'] ?? '';
$adv_adsense_code = $row['adv_adsense_code'] ?? '';
$adv_status = $row['adv_status'] ?? '';

$locations = [
        'Home Page (Below What We Do)' => 'Página inicial (abaixo do que fazemos)',
        'Home Page (Below Company Section)' => 'Página inicial (abaixo da seção Super Ofertas)',
        'Home Page (Below Category Section)' => 'Página inicial (abaixo da seção Vagas por categoria)',
        'Search Page (Top of Page)' => 'Página de pesquisa (topo da página)',
        'Search Page (Bottom of Page)' => 'Página de pesquisa (parte inferior da página)',
//    'Home Page (Below What We Do)' => 'Home Page (Below What We Do)',
//    'Home Page (Below Company Section)' => 'Home Page (Below Super Offers Section)',
//    'Home Page (Below Category Section)' => 'Home Page (Below Vacancies by Category Section)',
//    'Search Page (Top of Page)' => 'Search Page (Top of Page)',
//    'Search Page (Bottom of Page)' => 'Search Page (Bottom of Page)'
];

$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare('SELECT a.city_id, a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$state_id]);
$cities = $statement->fetchAll();

$statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role = 'Company' AND state_id=? AND city_id=? ORDER BY name ASC");
$statement->execute([$state_id, $city_id]);
$companies = $statement->fetchAll();

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar anúncio</h1>
        </div>
        <div class="content-header-right">
            <a href="advertisement.php" class="btn btn-primary btn-sm">Ver todos</a>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">

                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p><?= $error_message ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?= $success_message ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="adv_location"
                                       class="col-sm-3 control-label text-end"><strong>Localização</strong></label>
                                <div class="col-sm-6" style="width: auto;">
                                    <select id="adv_location" name="adv_location" class="form-select">
                                        <?php foreach ($locations as $location => $locationName): ?>
                                            <option value="<?= $location ?>"<?= $location === $adv_location ? ' selected' : '' ?>><?= $locationName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_type"
                                       class="col-sm-3 control-label text-end"><strong>Tipo</strong></label>
                                <div class="col-sm-6" style="width: auto;">
                                    <select id="adv_type" name="adv_type" class="form-select"
                                            onchange="funcTab4(this)">
                                        <?php if ($adv_type == 'Image Advertisement'): ?>
                                            <option value="Image Advertisement" selected>Anúncio de imagem</option>
                                            <option value="Adsense Code">Código Adsense</option>
                                        <?php else: ?>
                                            <option value="Image Advertisement">Anúncio de imagem</option>
                                            <option value="Adsense Code" selected>Código Adsense</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-3 control-label text-end"><strong>Estado</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-select"
                                            onchange="change_adv_companies()">
                                        <option value=""<?= strlen($state_id) == 0 ? ' selected' : '' ?>>Nenhum
                                        </option>
                                        <?php foreach ($states as $state): ?>
                                            <option value="<?= $state['state_id'] ?>"<?= $state['state_id'] === $state_id ? ' selected' : '' ?>><?= $state['state_code'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-sm-1 control-label text-end"><strong>Cidade</strong></label>
                                <div class="col-sm-5">
                                    <select id="city_id" name="city_id" class="form-select"
                                            onchange="change_adv_companies()">
                                        <option value=""<?= strlen($city_id) == 0 ? ' selected' : '' ?>>Nenhuma
                                        </option>
                                        <?php foreach ($cities as $city): ?>
                                            <option value="<?= $city['city_id'] ?>"<?= $city['city_id'] === $city_id ? ' selected' : '' ?>><?= $city['city_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="company_id" class="col-sm-3 control-label text-end"><strong>Empresa
                                        anunciante</strong></label>
                                <div class="col-sm-6">
                                    <select id="company_id" name="company_id" class="form-select">
                                        <option value=""<?= strlen($company_id) == 0 ? ' selected' : '' ?>>Nenhuma
                                        </option>
                                        <?php foreach ($companies as $company): ?>
                                            <option value="<?= $company['id'] ?>"<?= $company['id'] === $company_id ? ' selected' : '' ?>><?= $company['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <?php if ($adv_type == 'Image Advertisement'): ?>
                                <div class="form-group row mb-2">
                                    <label class="col-sm-3 control-label text-end"><strong>Foto
                                            existente</strong></label>
                                    <div class="col-sm-5" style="padding-top: 5px;">
                                        <?php if ($adv_photo): ?>
                                            <img src="../assets/uploads/<?= $adv_photo ?>" style="width: 400px;" alt="">
                                        <?php else: ?>
                                            <img src="../assets/uploads/no-photo.jpg" style="width: 400px;" alt="">
                                        <?php endif; ?>
                                        <input type="hidden" name="previous_photo" value="<?= $adv_photo ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col offset-3">
                                        <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                name="form_delete_photo" <?= strlen($adv_photo) > 0 ? '' : 'disabled' ?>>
                                            Excluir foto existente
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-end"><strong>Nova fhoto<br><span
                                                style="font-size: 12px; font-weight: normal;">(Largura recomendada: 1170 píxeis; Altura: qualquer tamanho)</span></strong></label>
                                <div class="col-sm-5" style="padding-top: 5px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_url"
                                       class="col-sm-3 control-label text-end"><strong>URL</strong></label>
                                <div class="col-sm-5">
                                    <input type="text" id="adv_url" name="adv_url" class="form-control"
                                           value="<?= $adv_url ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_adsense_code" class="col-sm-3 control-label text-end"><strong>Código
                                        Adsense</strong></label>
                                <div class="col-sm-8">
                                        <textarea id="adv_adsense_code" name="adv_adsense_code" class="form-control"
                                                  cols="30" rows="10"
                                                  style="height: 280px;"><?= $adv_adsense_code ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_status"
                                       class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                <div class="col-sm-2">
                                    <select id="adv_status" name="adv_status" class="form-select">
                                        <?php if ($adv_status == 'Inactive'): ?>
                                            <option value="Active">Ativo</option>
                                            <option value="Inactive" selected>Inativo</option>
                                        <?php else: ?>
                                            <option value="Active" selected>Ativo</option>
                                            <option value="Inactive">Inativo</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Atualizar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>

    </section>

<?php require_once('scripts_js.php'); ?>

    <script>
        function change_adv_companies() {
            const state_text = $('#state_id option:selected').text();

            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/searchAdvCompanies' ?>',
                data: {
                    uf: $('#state_id').val(),
                    city: $('#city_id').val(),
                    company: $('#company_id').val()
                },
                type: 'GET',
                dataType: 'json',
                beforeSend: () => {
                    $('#state_id, #city_id, #company_id').prop('disabled', true).find('option:selected').text('Wait...');
                },
                success: ({cities, companies}) => {
                    $('#city_id').html(cities);
                    $('#company_id').html(companies);
                },
                complete: () => {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id, #company_id').prop('disabled', false);
                }
            });
        }
    </script>

<?php require_once('footer.php'); ?>