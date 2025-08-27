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
    } else {
        $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
    }

    if (empty($comment = $_POST['comment'])) {
        $valid = 0;
        $error_message .= 'O comentário não pode estar vazio<br>';
    }

    if ($valid == 1) {

        // getting auto increment id
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_testimonial'");
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $ai_id = $row[10];
        }

        $final_name = 'testimonial-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        $statement = $pdo->prepare("INSERT INTO tbl_testimonial (name,designation,company,photo,comment) VALUES (?,?,?,?,?)");
        $statement->execute([$_POST['name'], $_POST['designation'], $_POST['company'], $final_name, $_POST['comment']]);

        $success_message = 'Depoimento adicionado com sucesso!';

        unset($_POST['name']);
        unset($_POST['designation']);
        unset($_POST['company']);
        unset($_POST['comment']);
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar depoimento</h1>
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
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                        <span>*</span></strong></label>
                                <div class="col-sm-9" style="padding-top: 5px">
                                    <input type="file" name="photo">(Somente jpg, jpeg, gif e png são permitidos)
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comment" class="col-sm-2 control-label text-end"><strong>Comentário
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <textarea class="form-control" id="comment" name="comment"
                                              style="height: 200px;"><?= $comment ?></textarea>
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