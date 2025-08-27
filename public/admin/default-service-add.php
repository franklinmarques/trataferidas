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

    $statement = $pdo->prepare("SELECT count(*) FROM tbl_default_services WHERE name=?");
    $statement->execute([$name]);
    $result = $statement->fetchColumn();
    if ($result) {
        $valid = 0;
        $error_message .= "O nome do serviço padrão já existe<br>";
    }

    if ($valid == 1) {
        // Saving data into the main table tbl_deficiency
        $statement = $pdo->prepare("INSERT INTO tbl_default_services (name,family_id) VALUES (?,?)");
        $statement->execute([$name, $familyId]);

        $success_message = 'O serviço padrão foi adicionado com sucesso.';
    }
}

$statement = $pdo->prepare("SELECT id, name FROM tbl_default_service_families");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$families = array_column($result, 'name', 'id');

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar serviço padrão</h1>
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
                                            <option value="<?= $id ?>"><?= $value ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="name" class="col-sm-3 control-label text-end"><strong>Nome do serviço padrão
                                        *</strong></label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" id="name" name="name" rows="3"></textarea>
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