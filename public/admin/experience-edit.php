<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($description = trim($_POST['description']))) {
        $valid = 0;
        $error_message .= "A descrição da experiência não pode estar vazia<br>";
    }

    if (strlen($description) > 255) {
        $valid = 0;
        $error_message .= "A descrição da experiência não pode exceder 255 caracteres<br>";
    }

    $statement = $pdo->prepare("SELECT count(*) FROM tbl_specialties WHERE description=? AND service_family_id=?");
    $statement->execute([$description, $_POST['service_family_id']]);
    $result = $statement->fetchColumn();
    if ($result) {
        $valid = 0;
        $error_message .= "A descrição da experiência já existe com este serviço<br>";
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_specialties SET description=?, service_family_id=? WHERE id=?");
        $statement->execute([$description, $_POST['service_family_id'], $_REQUEST['id']]);

        $success_message = 'A experiência foi atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_specialties WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$description = $row['description'] ?? '';
$serviceFamilyId = $row['service_family_id'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families ORDER BY name ASC");
$statement->execute();
$serviceFamilies = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar experiência</h1>
        </div>
        <div class="content-header-right">
            <a href="<?= ADMIN_URL ?>experience.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="description" class="col-sm-3 control-label text-end"><strong>Descrição da
                                        experiência <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="description" name="description"
                                           value="<?= $description ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="service_family_id" class="col-sm-3 control-label text-end"><strong>Família
                                        de serviço</strong></label>
                                <div class="col-sm-4">
                                    <select id="service_family_id" name="service_family_id" class="form-select">
                                        <option value=""<?= $serviceFamilyId == '' ? ' selected' : '' ?>>Nenhuma
                                        </option>
                                        <?php foreach ($serviceFamilies as $serviceFamily): ?>
                                            <option value="<?= $serviceFamily['id'] ?>"<?= $serviceFamilyId == $serviceFamily['id'] ? ' selected' : '' ?>><?= $serviceFamily['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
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