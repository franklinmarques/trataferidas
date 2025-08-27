<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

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

            $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_photo,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
            $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], '', '', $_POST['adv_adsense_code'], $_POST['adv_status']]);
        } else {
            if ($path == '') {
                // adding into the database
                $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
                $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $_POST['adv_url'], '', $_POST['adv_status']]);
            } else {
                $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_advertisement'");
                $statement->execute();
                $result = $statement->fetch();

                $final_name = 'ad-' . $result['Auto_increment'] . '.' . $ext;
                move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

                // adding into the database
                $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_photo,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
                $statement->execute([$_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $final_name, $_POST['adv_url'], '', $_POST['adv_status']]);
            }
        }

        $success_message = 'Anúncio adicionado com sucesso.';
    }
}

$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$states = $statement->fetchAll();

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar anúncio</h1>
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
                                            <option value="<?= $location ?>"><?= $locationName ?></option>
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
                                        <option value="Image Advertisement">Anúncio de imagem</option>
                                        <option value="Adsense Code">Código Adsense</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-3 control-label text-end"><strong>Estado</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-select"
                                            onchange="change_adv_companies()">
                                        <option value="">Nenhum</option>
                                        <?php foreach ($states as $state): ?>
                                            <option value="<?= $state['state_id'] ?>"><?= $state['state_code'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-sm-1 control-label text-end"><strong>Cidade</strong></label>
                                <div class="col-sm-5">
                                    <select id="city_id" name="city_id" class="form-select"
                                            onchange="change_adv_companies()">
                                        <option value="">Nenhuma</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="company_id" class="col-sm-3 control-label text-end"><strong>Empresa
                                        anunciante</strong></label>
                                <div class="col-sm-6">
                                    <select id="company_id" name="company_id" class="form-select">
                                        <option value="">Nenhum</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-end"><strong>Nova foto<br><span
                                                style="font-size: 12px; font-weight: normal;">(Largura recomendada: 1170 píxeis; Altura: qualquer tamanho)</span></strong></label>
                                <div class="col-sm-5" style="padding-top: 5px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_url"
                                       class="col-sm-3 control-label text-end"><strong>URL</strong></label>
                                <div class="col-sm-5">
                                    <input type="text" id="adv_url" name="adv_url" class="form-control" value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_adsense_code" class="col-sm-3 control-label text-end"><strong>Códogo
                                        Adsense</strong></label>
                                <div class="col-sm-8">
                                        <textarea id="adv_adsense_code" name="adv_adsense_code" class="form-control"
                                                  cols="30" rows="10" style="height: 280px;"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adv_status"
                                       class="col-sm-3 control-label text-end"><strong>Status</strong></label>
                                <div class="col-sm-2">
                                    <select id="adv_status" name="adv_status" class="form-select">
                                        <option value="Active">Ativo</option>
                                        <option value="Inactive">Inativo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Salvar</button>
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