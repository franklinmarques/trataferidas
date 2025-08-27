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
        // Saving data into the main table tbl_job_category
        $statement = $pdo->prepare("INSERT INTO tbl_job_category (category_name,category_icon) VALUES (?,?)");
        $statement->execute([$_POST['category_name'], $_POST['category_icon']]);

        $success_message = 'Categoria de trabalho adicionada com sucesso.';
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar categoria de trabalho</h1>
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
                                        categoria *</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_name" name="category_name">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category_icon" class="col-sm-2 control-label text-end"><strong>Ícone de
                                        categoria *</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_icon" name="category_icon">
                                    (Insira o código do ícone Font Awesome aqui)<br>Ref: <a
                                            href="https://fontawesome.com/v4.7.0/icons/" target="_blank">https://fontawesome.com/v4.7.0/icons/</a>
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