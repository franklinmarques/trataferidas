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
        // Duplicate checking
        // current name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_faq_category WHERE faq_category_id=?");
        $statement->execute([$_REQUEST['id']]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $current_faq_category_name = $row['faq_category_name'] ?? '';

        $statement = $pdo->prepare("SELECT * FROM tbl_faq_category WHERE faq_category_name=? and faq_category_name!=?");
        $statement->execute([$_POST['faq_category_name'], $current_faq_category_name]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'O nome da categoria de FAQ já existe<br>';
        }
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_faq_category SET faq_category_name=? WHERE faq_category_id=?");
        $statement->execute([$_POST['faq_category_name'], $_REQUEST['id']]);

        $success_message = 'A categoria de FAQ foi atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_faq_category WHERE faq_category_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$faq_category_name = $row['faq_category_name'] ?? '';

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar categoria de FAQ</h1>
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
                                           name="faq_category_name" value="<?= $faq_category_name ?>"
                                           autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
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

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>