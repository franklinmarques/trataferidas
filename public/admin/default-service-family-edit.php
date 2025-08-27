<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

$roleNames = [
        'Admin' => 'Administador(a)',
        'Affiliate' => 'Afiliado(a)',
        'Contractor' => 'Contratante/Cliente/Comprador(a)',
        'Professional' => 'Profissional',
        'Product Company' => 'Fornecedor(a) de Produtos',
        'Service Company' => 'Fornecedor(a) de Serviços',
//    'Medical Center' => 'Centro médico',
//    'Medicine Station' => 'Posto de medicamento',
];

if (isset($_POST['form1'])) {
    $valid = 1;
    if (empty($name = trim($_POST['name']))) {
        $valid = 0;
        $error_message .= "O nome da família de serviço padrão não pode estar vazio<br>";
    }

    if (strlen($name) > 255) {
        $valid = 0;
        $error_message .= "O nome da família de serviço padrão não pode exceder 255 caracteres<br>";
    }

    $statement = $pdo->prepare("SELECT count(*) FROM tbl_default_service_families WHERE name=? AND id!=?");
    $statement->execute([$name, $_REQUEST['id']]);
    $result = $statement->fetchColumn();
    if ($result) {
        $valid = 0;
        $error_message .= "O nome da família de serviço padrão já existe<br>";
    }

    if ($valid == 1) {

        $role = $_POST['role'] ?? null;
        $professional = $_POST['professional'] ?? null;
        $product = $_POST['product'] ?? null;
        $service = $_POST['service'] ?? null;
        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_default_service_families SET name=?, role=?, professional=?, product=?, service=? WHERE id=?");
        $statement->execute([$name, $role, $professional, $product, $service, $_REQUEST['id']]);

        $success_message = 'A família de serviços padrão foi atualizada com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}
$name = $row['name'] ?? '';
$role = $row['role'] ?? '';
$professional = $row['professional'] ?? '';
$product = $row['product'] ?? '';
$service = $row['service'] ?? '';

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar família de serviços padrão</h1>
        </div>
        <div class="content-header-right">
            <a href="default-service-family.php" class="btn btn-primary btn-sm">Ver todas</a>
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
                                <label for="name" class="col-sm-3 control-label text-end"><strong>Tipo de serviço <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="name" name="name" value="<?= $name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="role" class="col-sm-3 control-label text-end"><strong>Perfil do
                                        usuário</strong></label>
                                <div class="col-sm-4">
                                    <select name="role" class="form-select" id="role">
                                        <option value="" selected>Nenhum</option>
                                        <?php foreach ($roleNames as $roleId => $roleName): ?>
                                            <option value="<?= $roleId ?>"<?= $role == $roleId ? ' selected' : '' ?>><?= $roleName ?></option>
                                        <?php endforeach; ?>
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="role" class="col-sm-3 control-label text-end"><strong>Válido
                                        para</strong></label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="professional"
                                               name="professional"<?= $professional ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="professional">
                                            Profissionais
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="product"
                                               name="product"<?= $product ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="product">
                                            Produtos
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="service"
                                               name="service"<?= $service ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="service">
                                            Serviços
                                        </label>
                                    </div>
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