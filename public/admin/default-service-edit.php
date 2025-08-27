<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($familyId = $_POST['family_id'])) {
        $valid = 0;
        $error_message .= "A família de serviços padrão não pode estar vazia<br>";
    }

    if (empty($name = trim($_POST['name']))) {
        $valid = 0;
        $error_message .= "O nome do serviço padrão não pode estar vazio<br>";
    }

    if (strlen($name) > 255) {
        $valid = 0;
        $error_message .= "O nome do serviço padrão não pode exceder 255 caracteres<br>";
    }

    $statement = $pdo->prepare("SELECT count(*) FROM tbl_default_services WHERE name=? AND id!=?");
    $statement->execute([$name, $_REQUEST['id']]);
    $result = $statement->fetchColumn();
    if ($result) {
        $valid = 0;
        $error_message .= "O nome do serviço padrão já existe<br>";
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_default_services SET name=?, family_id=? WHERE id=?");
        $statement->execute([$name, $familyId, $_REQUEST['id']]);

        $success_message = 'O serviço padrão foi atualizado com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_default_services WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$name = $row['name'] ?? '';
$familyId = $row['family_id'] ?? '';

$statement = $pdo->prepare("SELECT id, name FROM tbl_default_service_families");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$families = array_column($result, 'name', 'id');

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar serviço padrão</h1>
        </div>
        <div class="content-header-right">
            <a href="default-service.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="family_id" class="col-sm-3 control-label text-end"><strong>Família de
                                        serviços padrão *</strong></label>
                                <div class="col-sm-auto">
                                    <select id="family_id" name="family_id" class="form-select">
                                        <option value="">selecione...</option>
                                        <?php foreach ($families as $id => $value): ?>
                                            <option value="<?= $id ?>"<?= $id === $familyId ? ' selected' : '' ?>><?= $value ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-sm-3 control-label text-end"><strong>Nome do serviço padrão
                                        <span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" id="name" name="name"
                                              rows="3"><?= $name ?></textarea>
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

    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-sm">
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