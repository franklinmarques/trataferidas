<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= 'O nome não pode estar vazio<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {
        $type = $_POST['type'];
        if (strlen($type ?? '') == 0) {
            $type = null;
        }

        $stateId = $_POST['state_id'];
        if (strlen($stateId ?? '') == 0) {
            $stateId = null;
        }

        $cityId = $_POST['city_id'];
        if (strlen($cityId ?? '') == 0) {
            $cityId = null;
        }

        $isStandard = $_POST['is_standard'] ?? null;

        if ($path == '') {
            $statement = $pdo->prepare("UPDATE tbl_partner SET name=?, url=?, type=?, state_id=?, city_id=?, is_standard=?, is_active=? WHERE id=?");
            $statement->execute([$_POST['name'], $_POST['url'], $type, $stateId, $cityId, $isStandard, $_POST['is_active'] ?? 0, $_REQUEST['id']]);
        } else {
            if (is_file('../assets/uploads/' . $_POST['current_photo'])) {
                unlink('../assets/uploads/' . $_POST['current_photo']);
            }

            $final_name = 'partner-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_partner SET name=?, url=?, type=?, state_id=?, city_id=?, photo=?, is_standard=?, is_active=? WHERE id=?");
            $statement->execute([$_POST['name'], $_POST['url'], $type, $stateId, $cityId, $final_name, $isStandard, $_POST['is_active'] ?? 0, $_REQUEST['id']]);
        }

        $success_message = 'Parceiro atualizado com sucesso!';
    }

//    header('Location: ' . $_SERVER['HTTP_REFERER']);
} elseif (isset($_POST['form_delete_photo'])) {
    $currentPhoto = $_POST['current_photo'];

    if ($currentPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_partner SET photo=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $currentPhoto)) {
            unlink('../assets/uploads/' . $currentPhoto);
        }
    }

    $success_message = 'Parceiro atualizado com sucesso!';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_partner WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_partner WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$name = $row['name'] ?? '';
$url = $row['url'] ?? '';
$type = $row['type'] ?? '';
$stateId = $row['state_id'] ?? '';
$cityId = $row['city_id'] ?? '';
$photo = $row['photo'] ?? '';
$isStandard = $row['is_standard'] ?? '';
$types = ['1' => 'Parceiro', '2' => 'Anunciante Página Inicial', '3' => 'Anunciante Página de Pesquisa'];
$isActive = $row['is_active'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_states ORDER BY state_code ASC");
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name ASC");
$statement->execute([$stateId]);
$cities = $statement->fetchAll();

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar parceiro</h1>
        </div>
        <div class="content-header-right">
            <a href="partner.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                    <input type="hidden" name="current_photo" value="<?= $photo ?>">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="name" class="col-sm-2 control-label text-end"><strong>Nome
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="name" name="name"
                                           value="<?= $name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="url" class="col-sm-2 control-label text-end"><strong>URL</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="url" name="url"
                                           value="<?= $url ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="type" class="col-2 control-label text-end"><strong>Tipo</strong></label>
                                <div class="col-sm-3">
                                    <select id="type" name="type" class="form-select">
                                        <option value=""<?= $cityId === '' ? ' selected' : '' ?>>Nenhum</option>
                                        <?php foreach ($types as $typeValue => $typeName): ?>
                                            <option value="<?= $typeValue ?>"<?= $typeValue == $type ? ' selected' : '' ?>><?= $typeName ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-2 control-label text-end"><strong>Estado</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-select"
                                            onchange="change_cities();">
                                        <option value=""<?= $stateId === '' ? ' selected' : '' ?>>Nenhum</option>
                                        <?php foreach ($states as $row): ?>
                                            <option value="<?= $row['state_id'] ?>"<?= $row['state_id'] == $stateId ? ' selected' : '' ?>><?= $row['state_code'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-1 control-label text-end"><strong>Cidade</strong></label>
                                <div class="col-sm-4">
                                    <select id="city_id" name="city_id" class="form-select">
                                        <option value=""<?= $cityId === '' ? ' selected' : '' ?>>Nenhum</option>
                                        <?php foreach ($cities as $row): ?>
                                            <option value="<?= $row['city_id'] ?>"<?= $row['city_id'] == $cityId ? ' selected' : '' ?>><?= $row['city_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="form-check col-auto offset-2">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_standard"
                                           id="is_standard" <?= strlen($isStandard ?? '') > 0 ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_standard">
                                        Parceiro padrão
                                    </label>
                                </div>
                                <div class="form-check col">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_active"
                                           id="is_active"<?= $isActive ? ' checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">
                                        Ativo
                                    </label>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                        existente</strong></label>
                                <div class="col-sm-7" style="padding-top: 5px">
                                    <img id="current_photo" src="<?= BASE_URL . 'assets/uploads/' . $photo ?>"
                                         alt="Slider Photo" style="width: 180px;">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo" <?= strlen($photo) > 0 ? '' : 'disabled' ?>>
                                        Excluir foto existente
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto</strong></label>
                                <div class="col-sm-6" style="padding-top: 5px">
                                    <input type="file" name="photo">(Somente jpg, jpeg, gif e png são permitidos)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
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

    <script>

        function change_cities() {
            const state_text = $('#state_id option:selected').text();

            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/searchCities' ?>',
                data: {
                    uf: $('#state_id').val(),
                    city: $('#city_id').val()
                },
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
                },
                success: function ({cities}) {
                    $('#city_id').html(cities);
                },
                complete: function () {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }
    </script>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>