<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['faq_category_name'])) {
        $valid = 0;
        $error_message .= "O nome da categoria de FAQ não pode estar vazio<br>";
    } else {
        // Duplicate Category checking
        $statement = $pdo->prepare("SELECT * FROM tbl_faq_category WHERE faq_category_name=?");
        $statement->execute([$_POST['faq_category_name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "O nome da categoria de FAQ já existe<br>";
        }
    }

    if ($valid == 1) {
        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_faq_category (faq_category_name) VALUES (?)");
        $statement->execute([$_POST['faq_category_name']]);

        $success_message = 'Categoria de perguntas frequentes adicionada com sucesso.';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar categoria de FAQ</h1>
        </div>
        <div class="content-header-right">
            <a href="faq-category.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="faq_category_name" class="col-sm-3 control-label text-end"><strong>Nome da
                                        categoria de FAQ <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="faq_category_name"
                                           name="faq_category_name" autocomplete="off">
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