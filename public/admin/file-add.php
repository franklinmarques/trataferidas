<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['file_title'])) {
        $valid = 0;
        $error_message .= "O título do arquivo não pode estar vazio<br>";
    }

    $path = $_FILES['file']['name'];
    $path_tmp = $_FILES['file']['tmp_name'];
    $ext = '';

    if ($path == '') {
        $valid = 0;
        $error_message .= "Você deve selecionar um arquivo<br>";
    } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'pdf' && $ext != 'doc' && $ext != 'docx' && $ext != 'ppt' && $ext != 'pptx' && $ext != 'xls' && $ext != 'xlsx' && $ext != 'zip' && $ext != 'rar') {
            $valid = 0;
            $error_message .= 'Somente estes arquivos são permitidos: jpg, jpeg, gif, png, pdf, doc, docx, ppt, pptx, xls, xlsx, zip, rar<br>';
        }
    }

    if ($valid == 1) {
        // getting auto increment id for file renaming
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_file'");
        $statement->execute();
        $row = $statement->fetch();
        $ai_id = $row[10] ?? '';

        // uploading the file into the main location and giving it a final name
        $final_name = 'file-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_file (file_title,file_name) VALUES (?,?)");
        $statement->execute([$_POST['file_title'], $final_name]);

        $success_message = 'Arquivo adicionado com sucesso.';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar arquivo</h1>
        </div>
        <div class="content-header-right">
            <a href="file.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="file_title" class="col-sm-3 control-label text-end"><strong>Título do
                                        arquivo <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="file_title" name="file_title">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label text-end"><strong>Carregar arquivo
                                        <span>*</span></strong></label>
                                <div class="col-sm-4" style="padding-top: 6px;">
                                    <input type="file" name="file">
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

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>