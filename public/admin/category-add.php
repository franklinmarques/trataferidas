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
        $statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_name=?");
        $statement->execute([$_POST['category_name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "O nome da categoria já existe<br>";
        }
    }

    if ($valid == 1) {

        // Getting auto increment id for this category
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_category'");
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $ai_id = $row[10];
        }


        // Saving data into the main table tbl_category
        $statement = $pdo->prepare("INSERT INTO tbl_category (category_name,meta_title,meta_keyword,meta_description) VALUES (?,?,?,?)");
        $statement->execute([$_POST['category_name'], $_POST['meta_title'], $_POST['meta_keyword'], $_POST['meta_description']]);

        $success_message = 'A categoria foi adicionada com sucesso.';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar categoria</h1>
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
                                        categoria
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_name" name="category_name"
                                           placeholder="Exemplo: Dicas de saúde">
                                </div>
                            </div>
                            <h3 class="seo-info">Informações de SEO</h3>
                            <div class="form-group row">
                                <label for="meta_title" class="col-sm-2 control-label text-end"><strong>Meta
                                        título</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="meta_title" name="meta_title">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_keyword" class="col-sm-2 control-label text-end"><strong>Meta
                                        palavras-chave</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_keyword" name="meta_keyword"
                                              style="height: 100px;"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="meta_description" class="col-sm-2 control-label text-end"><strong>Meta
                                        descrição</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="meta_description" name="meta_description"
                                              style="height: 100px;"></textarea>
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