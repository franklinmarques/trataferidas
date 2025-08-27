<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['segment_name'])) {
        $valid = 0;
        $error_message .= "O nome do segmento não pode estar vazio<br>";
    }

    if (strlen($_POST['segment_name']) > 255) {
        $valid = 0;
        $error_message .= "O nome do segmento não pode exceder 255 caracteres<br>";
    }

    if ($valid == 1) {
        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_segments SET segment_name=? WHERE segment_id=?");
        $statement->execute([$_POST['segment_name'], $_REQUEST['id']]);
        $success_message = 'Segmento atualizado com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_segments WHERE segment_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$segment_name = $row['segment_name'] ?? '';

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar segmento</h1>
        </div>
        <div class="content-header-right">
            <a href="segment.php" class="btn btn-primary btn-sm">Ver todos</a>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col-md-12">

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
                            <div class="form-group">
                                <label for="segment_name" class="col-sm-2 control-label">Nome do segmento
                                    <span>*</span></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="segment_name" name="segment_name"
                                           value="<?= $segment_name ?>">
                                </div>
                            </div>
                            <div class="form-group">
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