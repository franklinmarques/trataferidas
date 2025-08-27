<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['faq_title'])) {
        $valid = 0;
        $error_message .= "O título da FAQ não pode estar vazio<br>";
    }

    if (empty($_POST['faq_content'])) {
        $valid = 0;
        $error_message .= "O conteúdo da FAQ não pode estar vazio<br>";
    }

    if ($valid == 1) {

        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_faq (faq_title,faq_content,faq_category_id) VALUES (?,?,?)");
        $statement->execute([$_POST['faq_title'], $_POST['faq_content'], $_POST['faq_category_id']]);

        $success_message = 'FAQ adicionada com sucesso.';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_faq_category ORDER BY faq_category_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar FAQ</h1>
        </div>
        <div class="content-header-right">
            <a href="faq.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="faq_title" class="col-sm-3 control-label text-end"><strong>Titulo da FAQ
                                        <span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="faq_title" name="faq_title">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-3 control-label text-end"><strong>Conteúdo da FAQ
                                        <span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" name="faq_content" id="editor1"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="faq_category_id" class="col-sm-3 control-label text-end"><strong>Categoria
                                        da FAQ <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <select class="form-select select2" id="faq_category_id" name="faq_category_id">
                                        <option value="">Selecione...</option>
                                        <?php foreach ($result as $row) : ?>
                                            <option value="<?= $row['faq_category_id'] ?>"><?= $row['faq_category_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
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