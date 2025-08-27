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
        // Saving data into the main table tbl_segments
        $statement = $pdo->prepare("INSERT INTO tbl_segments (segment_name) VALUES (?)");
        $statement->execute([$_POST['segment_name']]);
        $success_message = 'Segmento adicionado com sucesso.';
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar segmento</h1>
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
                                <label for="segment_name" class="col-sm-2 control-label">Nome do segmento *</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="segment_name" name="segment_name">
                                </div>
                            </div>
                            <div class="form-group">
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