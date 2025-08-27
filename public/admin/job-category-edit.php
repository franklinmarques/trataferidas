<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['category_name'])) {
        $valid = 0;
        $error_message .= "O nome da categoria não pode estar vazio<br>";
    }

    if (empty($_POST['category_icon'])) {
        $valid = 0;
        $error_message .= "O ícone da categoria não pode estar vazio<br>";
    }

    if ($valid == 1) {
        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_job_category SET category_name=?, category_icon=? WHERE category_id=?");
        $statement->execute([$_POST['category_name'], $_POST['category_icon'], $_REQUEST['id']]);

        $success_message = 'Categoria de trabalho atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_job_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$category_name = $row['category_name'] ?? '';
$category_icon = $row['category_icon'] ?? '';

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar categoria de trabalho</h1>
        </div>
        <div class="content-header-right">
            <a href="job-category.php" class="btn btn-primary btn-sm">Ver todas</a>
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

                <form class="form-horizontal" action="" method="post">

                    <div class="box box-info">

                        <div class="box-body">
                            <div class="form-group row">
                                <label for="category_name" class="col-sm-2 control-label text-end"><strong>Nome da
                                        categoria <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_name" name="category_name"
                                           value="<?= $category_name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Ícone de
                                        visualização</strong></label>
                                <div class="col-sm-4">
                                    <i class="<?= $category_icon ?>" style="font-size: 30px;"></i>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category_icon" class="col-sm-2 control-label text-end"><strong>Ícone de
                                        categoria <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_icon" name="category_icon"
                                           value="<?= $category_icon ?>"> (Insira o código do ícone Font Awesome
                                    aqui)<br>Ref: <a href="https://fontawesome.com/v4.7.0/icons/" target="_blank">https://fontawesome.com/v4.7.0/icons/</a>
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

    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Confirmação de Exclusão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Tem certeza de que deseja excluir este item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                    <a class="btn btn-danger btn-ok">Excluir</a>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>