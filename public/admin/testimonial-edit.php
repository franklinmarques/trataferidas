<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';
$name = $designation = $company = $comment = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($name = $_POST['name'])) {
        $valid = 0;
        $error_message .= 'O nome não pode estar vazio<br>';
    }

    if (empty($designation = $_POST['designation'])) {
        $valid = 0;
        $error_message .= 'A designação não pode estar vazia<br>';
    }

    if (empty($company = $_POST['company'])) {
        $valid = 0;
        $error_message .= 'O nome da empresa não pode estar vazio<br>';
    }


    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    $ai_id = $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de um arquivo jpg, jpeg, gif ou png<br>';
        }
    }

    if (empty($comment = $_POST['comment'])) {
        $valid = 0;
        $error_message .= 'O comentário não pode estar vazio<br>';
    }

    if ($valid == 1) {

        if ($path == '') {
            $statement = $pdo->prepare("UPDATE tbl_testimonial SET name=?, designation=?, company=?, comment=? WHERE id=?");
            $statement->execute([$_POST['name'], $_POST['designation'], $_POST['company'], $_POST['comment'], $_REQUEST['id']]);
        } else {

            if (is_file('../assets/uploads/' . ($_POST['current_photo'] ?? ''))) {
                unlink('../assets/uploads/' . $_POST['current_photo']);
            }

            $final_name = 'testimonial-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_testimonial SET name=?, designation=?, company=?, photo=?, comment=? WHERE id=?");
            $statement->execute([$_POST['name'], $_POST['designation'], $_POST['company'], $final_name, $_POST['comment'], $_REQUEST['id']]);
        }

        $success_message = 'Depoimento atualizado com sucesso!';
    }
} elseif (isset($_POST['form_delete_photo'])) {
    $currentPhoto = $_POST['current_photo'];

    if ($currentPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_testimonial SET photo=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $currentPhoto)) {
            unlink('../assets/uploads/' . $currentPhoto);
        }
    }

    $success_message = 'Depoimento atualizado com sucesso!';
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_testimonial WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_testimonial WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$name = $row['name'] ?? '';
$designation = $row['designation'] ?? '';
$company = $row['company'] ?? '';
$photo = $row['photo'] ?? '';
$comment = $row['comment'] ?? '';

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar depoimento</h1>
        </div>
        <div class="content-header-right">
            <a href="testimonial.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="designation" class="col-sm-2 control-label text-end"><strong>Designação
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="designation"
                                           name="designation" value="<?= $designation ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="company" class="col-sm-2 control-label text-end"><strong>Empresa
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="company"
                                           name="company" value="<?= $company ?>">
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                        existente</strong></label>
                                <div class="col-sm-9" style="padding-top: 5px">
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
                                            name="form_delete_photo"<?= strlen($photo) > 0 ? '' : ' disabled'; ?>>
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
                                <label for="comment" class="col-sm-2 control-label text-end"><strong>Comentário
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <textarea class="form-control" id="comment" name="comment"
                                              style="height: 140px;"><?= $comment ?></textarea>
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

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>