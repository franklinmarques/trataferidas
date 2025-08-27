<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;
    $path = $path_tmp = $ext = '';

    if (empty($_POST['company_name'])) {
        $valid = 0;
        $error_message .= 'O nome da empresa não pode estar vazio<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'Você deve fazer upload de uma foto jpg, jpeg, gif ou png<br>';
        }
    } else {
        $valid = 0;
        $error_message .= 'Você deve selecionar uma foto<br>';
    }


    if ($valid == 1) {

        // getting auto increment id for photo renaming
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_company'");
        $statement->execute();
        $row = $statement->fetch();
        $ai_id = $row[10];


        // uploading the photo into the main location and giving it a final name
        $final_name = 'company-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        $statement = $pdo->prepare("INSERT INTO tbl_company (company_name,company_logo) VALUES (?,?)");
        $statement->execute([$_POST['company_name'], $final_name]);

        $success_message = 'Empresa adicionada com sucesso!';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar empresa</h1>
        </div>
        <div class="content-header-right">
            <a href="company.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="company_name" class="col-sm-2 control-label text-end"><strong>Nome da
                                        empresa
                                        *</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="company_name" name="company_name">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Logo da empresa *</strong></label>
                                <div class="col-sm-6" style="padding-top: 6px;">
                                    <input type="file" name="photo">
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