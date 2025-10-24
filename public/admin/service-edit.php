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

    if (empty($_POST['short_des'])) {
        $valid = 0;
        $error_message .= 'Descrição curta não pode estar vazia<br>';
    }

    if (empty($_POST['des'])) {
        $valid = 0;
        $error_message .= 'A descrição não pode estar vazia<br>';
    }


    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    $ai_id = $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    $path2 = $_FILES['modal_image_content']['name'];
    $path_tmp2 = $_FILES['modal_image_content']['tmp_name'];
    $ai_id2 = $ext2 = '';

    if ($path2 != '') {
        $ext2 = pathinfo($path2, PATHINFO_EXTENSION);
        $file_name2 = basename($path2, '.' . $ext);
        if ($ext2 != 'jpg' && $ext2 != 'png' && $ext2 != 'jpeg' && $ext2 != 'gif' && $ext2 != 'JPG' && $ext2 != 'PNG' && $ext2 != 'JPEG' && $ext2 != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if ($valid == 1) {

        $statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($path) {
            if (is_file('../assets/uploads/' . ($_POST['current_photo'] ?? ''))) {
                unlink('../assets/uploads/' . $_POST['current_photo']);
            }
            $final_name = 'service-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);
        } else {
            $final_name = $row['photo'] ?? null;
        }

        if ($path2) {
            if (is_file('../assets/uploads/' . ($_POST['modal_image_content'] ?? ''))) {
                unlink('../assets/uploads/' . $_POST['modal_image_content']);
            }
            $final_name2 = 'service-modal-' . $_REQUEST['id'] . '.' . $ext2;
            move_uploaded_file($path_tmp2, '../assets/uploads/' . $final_name2);
        } else {
            $final_name2 = $row['modal_image_content'] ?? null;
        }

        $statement = $pdo->prepare("UPDATE tbl_service SET name=?, category=?, family_id=?, status=?, short_des=?, des=?, photo=?, modal_image_content=? WHERE id=?");
        $statement->execute([$_POST['name'], $_POST['category'], $_POST['family_id'] ?: $row['family_id'] ?? null, $_POST['status'], $_POST['short_des'], $_POST['des'], $final_name, $final_name2, $_REQUEST['id']]);

        $success_message = 'Profissional atualizado com sucesso!';
    }
} elseif (isset($_POST['form_delete_photo'])) {
    $currentPhoto = $_POST['current_photo'];

    if ($currentPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_service SET photo=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $currentPhoto)) {
            unlink('../assets/uploads/' . $currentPhoto);
        }
    }

    $success_message = 'Profissional atualizado com sucesso!';

} elseif (isset($_POST['form_delete_modal_image_content'])) {
    $currentModalImageContent = $_POST['current_modal_image_content'];

    if ($currentModalImageContent) {
        $statement = $pdo->prepare("UPDATE tbl_service SET modal_image_content=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $currentModalImageContent)) {
            unlink('../assets/uploads/' . $currentModalImageContent);
        }
    }

    $success_message = 'Profissional atualizado com sucesso!';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$name = $row['name'] ?? '';
$category = $row['category'] ?? '';
$familyId = $row['family_id'] ?? '';
$status = $row['status'] ?? '';
$short_des = $row['short_des'] ?? '';
$des = $row['des'] ?? '';
$photo = $row['photo'] ?? '';
$modalImageContent = $row['modal_image_content'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families ORDER BY name ASC");
$statement->execute();
$services = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar profissional de produto/serviço</h1>
        </div>
        <div class="content-header-right">
            <a href="service.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                    <input type="hidden" name="current_modal_image_content" value="<?= $modalImageContent ?>">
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
                                <label for="family_id"
                                       class="col-sm-2 control-label text-end"><strong>Família</strong></label>
                                <div class="col-sm-auto">
                                    <select id="family_id" name="family_id" class="form-select">
                                        <option value=""<?= empty($familyId) ? ' selected' : '' ?>>Nenhum
                                        </option>
                                        <?php foreach ($services as $service): ?>
                                            <option value="<?= $service['id'] ?>"<?= $service['id'] == $familyId ? ' selected' : '' ?>><?= $service['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category" class="col-sm-2 control-label text-end"><strong>Categoria
                                        <span>*</span></strong></label>
                                <div class="col-auto">
                                    <select id="category" name="category" class="form-select">
                                        <option value="Affiliate"<?= $category == 'Affiliate' ? ' selected' : '' ?>>
                                            Afiliado
                                        </option>
                                        <option value="Product"<?= $category == 'Product' ? ' selected' : '' ?>>
                                            Produto
                                        </option>
                                        <option value="Professional"<?= $category == 'Professional' ? ' selected' : '' ?>>
                                            Profissional
                                        </option>
                                        <option value="Service"<?= $category == 'Service' ? ' selected' : '' ?>>
                                            Serviço
                                        </option>
                                    </select>
                                </div>
                                <label for="status"
                                       class="col-2 col-md-auto control-label text-end"><strong>Status</strong></label>
                                <div class="col-auto">
                                    <select id="status" name="status" class="form-select">
                                        <option value="Active"<?= $status == 'Active' ? ' selected' : '' ?>>
                                            Ativo
                                        </option>
                                        <option value="Inactive"<?= $status == 'Inactive' ? ' selected' : '' ?>>
                                            Inativo
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="short_des" class="col-sm-2 control-label text-end"><strong>Descrição curta
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="short_des" name="short_des"
                                              style="height: 120px;"><?= $short_des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Descrição
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="des" id="editor1"><?= $des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                        existente</strong></label>
                                <div class="col-sm-9" style="padding-top: 5px;">
                                    <?php if (is_file('../assets/uploads/' . $photo)) : ?>
                                        <img src="<?= BASE_URL . 'assets/uploads/' . $photo ?>" alt="Foto"
                                             style="width: 180px;">
                                    <?php else: ?>
                                        <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>" alt="Foto"
                                             style="width: 180px;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo"<?= strlen($photo) > 0 ? '' : ' disabled' ?>>
                                        Excluir foto existente
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto</strong></label>
                                <div class="col-sm-6" style="padding-top: 5px;">
                                    <input type="file" name="photo">(Somente jpg, jpeg, gif e png são permitidos)
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Modal
                                        existente</strong></label>
                                <div class="col-sm-9" style="padding-top: 5px;">
                                    <?php if (is_file('../assets/uploads/' . $modalImageContent)) : ?>
                                        <img src="<?= BASE_URL . 'assets/uploads/' . $modalImageContent ?>" alt="Modal"
                                             style="width: 180px;">
                                    <?php else: ?>
                                        <img src="<?= BASE_URL . 'assets/uploads/no-photo.jpg' ?>" alt="Modal"
                                             style="width: 180px;">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_modal_image_content"<?= strlen($modalImageContent) > 0 ? '' : ' disabled' ?>>
                                        Excluir modal existente
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Modal</strong></label>
                                <div class="col-sm-6" style="padding-top: 5px;">
                                    <input type="file" name="modal_image_content">(Somente jpg, jpeg, gif e png são
                                    permitidos)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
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

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>