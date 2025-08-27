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
        // Saving data into the main table tbl_deficiency
        $statement = $pdo->prepare("INSERT INTO tbl_specialties (description, service_family_id) VALUES (?,?)");
        $statement->execute([$description, $_POST['service_family_id']]);

        $success_message = 'Experiência adicionada com sucesso.';
    }

}

$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families ORDER BY name ASC");
$statement->execute();
$serviceFamilies = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Adicionar experiência</h1>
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
                                        experiência *</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="service_family_id" class="col-sm-3 control-label text-end"><strong>Família
                                        de serviço</strong></label>
                                <div class="col-sm-4">
                                    <select id="service_family_id" name="service_family_id" class="form-select">
                                        <option value="">Nenhuma</option>
                                        <?php foreach ($serviceFamilies as $serviceFamily): ?>
                                            <option value="<?= $serviceFamily['id'] ?>"><?= $serviceFamily['name'] ?></option>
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