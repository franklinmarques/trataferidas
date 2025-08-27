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
    } else {
        // Duplicate Category checking
        // current category name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $current_category_name = null;
        foreach ($result as $row) {
            $current_category_name = $row['category_name'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_name=? and category_name!=?");
        $statement->execute([$_POST['category_name'], $current_category_name]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'O nome da categoria já existe<br>';
        }
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_category SET category_name=?, meta_title=?, meta_keyword=?, meta_description=? WHERE category_id=?");
        $statement->execute([$_POST['category_name'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description'], $_REQUEST['id']]);

        $success_message = 'A categoria foi atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$category_name = $row['category_name'] ?? '';
$meta_title = $row['meta_title'] ?? '';
$meta_keyword = $row['meta_keyword'] ?? '';
$meta_description = $row['meta_description'] ?? '';
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar Categoria</h1>
        </div>
        <div class="content-header-right">
            <a href="category.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                            <h3 class="seo-info">Informações de SEO</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        título</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title"
                                           value="<?= $meta_title ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        palavras-chave</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_keyword" name="meta_keyword"
                                              style="height: 100px;"><?= $meta_keyword ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        descrição</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                              style="height: 100px;"><?= $meta_description ?></textarea>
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
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Excluir confirmação</h4>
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