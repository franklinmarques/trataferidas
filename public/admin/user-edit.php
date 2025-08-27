<?php

/**
 * @var PDO $pdo
 */

require_once('header.php');

$error_message = $success_message = '';

$months = [
        '01' => 'Janeiro',
        '02' => 'Fevereiro',
        '03' => 'Março',
        '04' => 'Abril',
        '05' => 'Maio',
        '06' => 'Junho',
        '07' => 'Julho',
        '08' => 'Agosto',
        '09' => 'Setembro',
        '10' => 'Outubro',
        '11' => 'Novembro',
        '12' => 'Dezembro',
];

$roleNames = [
        'Professional' => 'Profissional',
        'Contractor' => 'Contratante',
        'Product Company' => 'Fornecedor de Produtos',
        'Service Company' => 'Fornecedor de Serviços',
];

if (isset($_POST['form_profile'])) {
    $name = $_POST['name'] ?? null;
    $role = $_POST['role'] ?? null;
    $familyOrService = $_POST['family_or_service'] ?? null;
    $status = $_POST['status'] ?? null;
    $wannaBeAnAffiliate = $_POST['wanna_be_an_affiliate'] ?? null;
    $referralAffiliateCode = $_POST['referral_affiliate_code'] ?? null;
    $pixKey = $_POST['pix_key'] ?? null;
    $plan = strlen($_POST['plan'] ?? '') > 0 ? $_POST['plan'] : null;
    $photo = $_FILES['photo']['name'] ?? null;

    $valid = 1;

    if (strlen($name ?? '') == 0) {
        $valid = 0;
        $error_message .= "O nome não pode estar vazio<br>";
    } elseif (strlen($name ?? '') > 255) {
        $valid = 0;
        $error_message .= "O nome deve conter até 255 caracteres<br>";
    }

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif'])) {
            $valid = 0;
            $error_message .= "Você deve enviar arquivos jpg, jpeg, gif ou png<br>";
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_user WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $result['photo'] ?? null;
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo) === false) {
            $valid = 0;
            $error_message .= "Erro ao salvar a imagem<br>";
        }
    }

    if ($valid == 1) {
        $statement = $pdo->prepare("UPDATE tbl_user SET name=?, role=?, family_or_service=?, plan=?, status=?, photo=?, wanna_be_an_affiliate=?, referral_affiliate_code=?, pix_key=? WHERE id=?");
        $statement->execute([$name, $role, $familyOrService, $plan, $status, $photo, $wannaBeAnAffiliate, $referralAffiliateCode, $pixKey, $_REQUEST['id']]);
        $success_message = 'O perfil do usuário foi atualizado com sucesso.';
    }
}


if (isset($_POST['form_info'])) {
    $statement = $pdo->prepare("SELECT role FROM tbl_user WHERE id=?");
    $statement->execute([$_REQUEST['id']]);
    $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

    $role = $actualUser['role'];
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $cpf = $_POST['cpf'] ?? null;
    $cnpj = $_POST['cnpj'] ?? null;
    $rg = $_POST['rg'] ?? null;
    $office = $_POST['office'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $companyName = $_POST['company_name'] ?? null;
    $segmentId = $_POST['segment_id'] ?? null;
    $deficiencyId = $_POST['deficiency_id'] ?? 0;
    $companyURL = $_POST['company_url'] ?? 0;
    $contactName = $_POST['contact_name'] ?? 0;
    $contactRole = $_POST['contact_role'] ?? 0;
    $contactRemuneration = $_POST['contact_remuneration'] ?? 0;
    $productCategories = $_POST['product_categories'] ?? 0;

    $valid = 1;

    if (strlen($office ?? '') == 0) {
        $office = null;
    }

    if (strlen($segmentId ?? '') == 0) {
        $segmentId = null;
    }

    if (strlen($phone ?? '') > 50) {
        $valid = 0;
        $error_message .= "O telefone deve conter até 50 caracteres<br>";
    }

    if ($valid == 1) {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

        $data = [
                $zipCode,
                $phone,
                in_array($role, ['Professional', 'Purchaser']) ? $cpf : $actualUser['cpf'],
                in_array($role, ['Professional', 'Purchaser']) ? $rg : $actualUser['rg'],
                in_array($role, ['Professional', 'Purchaser']) ? $office : $actualUser['office'],
                in_array($role, ['Company', 'Customer']) ? $cnpj : $actualUser['cnpj'],
                in_array($role, ['Company', 'Customer']) ? $companyName : $actualUser['company_name'],
                $segmentId,
                in_array($role, ['Professional', 'Purchaser']) ? $deficiencyId : $actualUser['deficiency_id'],
                in_array($role, ['Company', 'Customer']) ? $companyURL : $actualUser['company_url'],
                in_array($role, ['Company', 'Customer']) ? $contactName : $actualUser['contact_name'],
                in_array($role, ['Company', 'Customer']) ? $productCategories : $actualUser['product_categories'],
                in_array($role, ['Professional', 'Purchaser']) ? $contactRole : $actualUser['contact_role'],
                in_array($role, ['Professional', 'Purchaser']) ? $contactRemuneration : $actualUser['contact_remuneration'],
                $stateId,
                $cityId,
                $_REQUEST['id']
        ];

        $statement = $pdo->prepare("UPDATE tbl_user SET zip_code=?, phone=?, cpf=?, rg=?, office=?, cnpj=?, company_name=?, segment_id=?, deficiency_id=?, company_url=?, contact_name=?, product_categories=?, contact_role=?, contact_remuneration=?, state_id=?, city_id=? WHERE id=?");
        $statement->execute($data);
        $success_message = 'As informações do usuário foram atualizadas com sucesso.';
    }
}

if (isset($_POST['form_account'])) {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? false;
    $confirmPassword = $_POST['confirm_password'] ?? false;
    $receiveOffersByEmail = $_POST['receive_offers_by_email'] ?? null;

    $valid = 1;

    if (strlen($email ?? '') == 0) {
        $valid = 0;
        $error_message .= "O e-mail não pode estar vazio<br>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $valid = 0;
        $error_message .= "E-mail inválido<br>";
    } elseif (strlen($email ?? '') > 255) {
        $valid = 0;
        $error_message .= "O e-mail deve conter até 255 caracteres<br>";
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND id<>?");
        $statement->execute([$email, $_REQUEST['id']]);
        $count = $statement->rowCount();
        if ($count > 0) {
            $valid = 0;
            $error_message .= "O e-mail já está em uso<br>";
        }
    }

    if ($password !== false) {
        if (strlen($password ?? '') == 0) {
            $valid = 0;
            $error_message .= "A senha não pode estar vazia<br>";
        } elseif (strlen($password ?? '') > 255) {
            $valid = 0;
            $error_message .= "A senha deve conter até 255 caracteres<br>";
        }
    }

    if ($confirmPassword !== false) {
        if (strlen($confirmPassword ?? '') == 0) {
            $valid = 0;
            $error_message .= "A confirmação da senha não pode estar vazia<br>";
        } elseif (strlen($confirmPassword ?? '') > 255) {
            $valid = 0;
            $error_message .= "A confirmação da senha deve conter até 255 caracteres<br>";
        } elseif ($confirmPassword !== $password) {
            $valid = 0;
            $error_message .= "A confirmação da senha deve corresponder ao campo de senha<br>";
        }
    }

    if ($valid == 1) {
        if ($password and $confirmPassword) {
            $statement = $pdo->prepare("UPDATE tbl_user SET email=?, password=?, receive_offers_by_email=? WHERE id=?");
            $statement->execute([$email, password_hash($password, PASSWORD_ARGON2I), $receiveOffersByEmail, $_REQUEST['id']]);
        } else {
            $statement = $pdo->prepare("UPDATE tbl_user SET email=?, receive_offers_by_email=? WHERE id=?");
            $statement->execute([$email, $receiveOffersByEmail, $_REQUEST['id']]);
        }

        $success_message = 'Conta de usuário atualizada com sucesso.';
    }
}

if (isset($_POST['form_services'])) {
    $offers = $_POST['enable_offers'] ?? null;
    $inserts = $_POST['enable_inserts'] ?? null;
    $sponsored = $_POST['enable_sponsored'] ?? null;
    $banners = $_POST['enable_banners'] ?? null;
    $candidates = $_POST['enable_professionals'] ?? null;
    $courses = $_POST['enable_courses'] ?? null;

    $statement = $pdo->prepare("UPDATE tbl_user SET enable_offers=?, enable_inserts=?, enable_sponsored=?, enable_banners=?, enable_professionals=?, enable_courses=? WHERE id=?");
    $statement->execute([$offers, $inserts, $sponsored, $banners, $candidates, $courses, $_REQUEST['id']]);

    $success_message = 'Conta de usuário atualizada com sucesso.';
}

if (isset($_POST['form_plans'])) {
    foreach ($_POST as $key => $value) {
        if (strlen($value ?? '') == 0) {
            $_POST[$key] = null;
        } elseif (str_contains($key, 'total_views_')) {
            $_POST[$key] = str_replace(['.', ','], ['', '.'], $value);
        }
    }

    $data = [
            $_POST['plan_1'] ?? null,
            $_POST['plan_2'] ?? null,
            $_POST['plan_3'] ?? null,
            $_POST['plan_4'] ?? null,
            $_POST['plan_5'] ?? null,
            $_POST['plan_6'] ?? null,
            $_POST['plan_7'] ?? null,
            $_POST['plan_8'] ?? null,
            $_POST['plan_9'] ?? null,
            $_POST['plan_10'] ?? null,
            $_POST['plan_11'] ?? null,
            $_POST['plan_12'] ?? null,
            $_POST['total_views_plan_1'] ?? null,
            $_POST['total_views_plan_2'] ?? null,
            $_POST['total_views_plan_3'] ?? null,
            $_POST['total_views_plan_4'] ?? null,
            $_POST['total_views_plan_5'] ?? null,
            $_POST['total_views_plan_6'] ?? null,
            $_POST['total_views_plan_7'] ?? null,
            $_POST['total_views_plan_8'] ?? null,
            $_POST['total_views_plan_9'] ?? null,
            $_POST['total_views_plan_10'] ?? null,
            $_POST['total_views_plan_11'] ?? null,
            $_POST['total_views_plan_12'] ?? null,
            $_REQUEST['id'],
    ];

    try {
        $statement = $pdo->prepare("UPDATE tbl_plan_management 
                                             SET plan_1=?, plan_2=?, plan_3=?, plan_4=?, plan_5=?, plan_6=?, 
                                                 plan_7=?, plan_8=?, plan_9=?, plan_10=?, plan_11=?, plan_12=?,
                                                 total_views_plan_1=?, total_views_plan_2=?, total_views_plan_3=?, 
                                                 total_views_plan_4=?, total_views_plan_5=?, total_views_plan_6=?, 
                                                 total_views_plan_7=?, total_views_plan_8=?, total_views_plan_9=?, 
                                                 total_views_plan_10=?, total_views_plan_11=?, total_views_plan_12=? 
                                             WHERE user_id=?");
        $statement->execute($data);
        $success_message = 'Os Planos de Usuário foram atualizados com sucesso.';
    } catch (Exception $e) {
        $error_message = 'Os Planos de Usuário não podem ser atualizados.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$user = $statement->fetch(PDO::FETCH_ASSOC);
if (empty($user)) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_states ORDER BY state_name ASC");
$statement->execute();
$states = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->prepare('SELECT a.city_id, a.city_name
                                     FROM tbl_cities a
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id
                                     WHERE b.state_id=?');
$statement->execute([$user['state_id']]);
$cities = $statement->fetchAll();

$statement = $pdo->prepare('SELECT * FROM tbl_segments ORDER BY segment_name ASC');
$statement->execute();
$segments = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->prepare('SELECT * FROM tbl_deficiency ORDER BY FIELD(id, 0, id), name ASC');
$statement->execute();
$deficiencies = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $pdo->prepare('SELECT * FROM tbl_plans ORDER BY plan_id ASC');
$statement->execute();
$plans = $statement->fetchAll(PDO::FETCH_ASSOC);
$planValues = [];
foreach ($plans as $plan) {
    $planValues[$plan['plan_id']] = $plan['plan_value'];
}

$statement = $pdo->prepare("SELECT * FROM tbl_plan_management WHERE user_id=? AND is_active=1 ORDER BY created_at DESC");
$statement->execute([$_REQUEST['id']]);
$planManagement = $statement->fetch(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar <?= $user['name'] ?? 'User' ?></h1>
        </div>
        <div class="content-header-right">
            <a href="user.php" class="btn btn-primary btn-sm">Ver todos</a>
        </div>
    </section>

    <section class="content" style="min-height: auto; margin-bottom: -30px;">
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
            </div>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">

                <div class="nav-tabs-custom arr-nav">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <button class="nav-link active" id="tab_1" data-bs-toggle="tab" data-bs-target="#tab_pane_1"
                                    type="button" role="tab" aria-controls="tab_pane_1" aria-selected="true">Perfil
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_2" data-bs-toggle="tab" data-bs-target="#tab_pane_2"
                                    type="button" role="tab" aria-controls="tab_pane_2" aria-selected="false">Registro
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_3" data-bs-toggle="tab" data-bs-target="#tab_pane_3"
                                    type="button" role="tab" aria-controls="tab_pane_3" aria-selected="false">Acesso
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_4" data-bs-toggle="tab" data-bs-target="#tab_pane_4"
                                    type="button" role="tab" aria-controls="tab_pane_4" aria-selected="false">Serviços
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_5" data-bs-toggle="tab" data-bs-target="#tab_pane_5"
                                    type="button" role="tab" aria-controls="tab_pane_5" aria-selected="false">Plano
                                ativo
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_6" data-bs-toggle="tab" data-bs-target="#tab_pane_6"
                                    type="button" role="tab" aria-controls="tab_pane_6" aria-selected="false">Histórico
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_7" data-bs-toggle="tab" data-bs-target="#tab_pane_7"
                                    type="button" role="tab" aria-controls="tab_pane_7" aria-selected="false">Boletos
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tab_8" data-bs-toggle="tab" data-bs-target="#tab_pane_8"
                                    type="button" role="tab" aria-controls="tab_pane_8" aria-selected="false">Convidados
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">

                        <div class="tab-pane show active" id="tab_pane_1" role="tabpanel" aria-labelledby="tab_1"
                             tabindex="0">
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row mb-2">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Foto
                                                    existente</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <?php if (is_file('../assets/uploads/' . $user['photo'])) : ?>
                                                    <img src="../assets/uploads/<?= $user['photo'] ?>"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                <?php else: ?>
                                                    <img src="../assets/uploads/user-1.jpg" class="existing-photo"
                                                         style="height: 80px;" alt="">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-2">
                                                <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                        name="form_delete_photo_logo" <?= strlen($user['photo'] ?? '') > 0 ? '' : 'disabled' ?>>
                                                    Excluir foto existente
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"><strong>Nova
                                                    foto</strong></label>
                                            <div class="col-sm-6" style="padding-top: 6px;">
                                                <input type="file" name="photo">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="name"
                                                   class="col-sm-2 control-label text-end"><strong>Nome </strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="name" name="name"
                                                       value="<?= $user['name'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="role"
                                                   class="col-sm-2 control-label text-end"><strong>Papel </strong></label>
                                            <div class="col-auto">
                                                <select id="role" name="role" class="form-select"
                                                        onchange="change_families_or_services()">
                                                    <option value="Admin" <?= $user['role'] == 'Admin' ? 'selected' : '' ?>>
                                                        Administador(a)
                                                    </option>
                                                    <option value="Affiliate" <?= $user['role'] == 'Affiliate' ? 'selected' : '' ?>>
                                                        Afiliado(a)
                                                    </option>
                                                    <option value="Contractor" <?= $user['role'] == 'Contractor' ? 'selected' : '' ?>>
                                                        Contratante
                                                    </option>
                                                    <option value="Professional" <?= $user['role'] == 'Professional' ? 'selected' : '' ?>>
                                                        Profissional
                                                    </option>
                                                    <option value="Product Company" <?= $user['role'] == 'Product Company' ? 'selected' : '' ?>>
                                                        Fornecedor(a) de Produtos
                                                    </option>
                                                    <option value="Service Company" <?= $user['role'] == 'Service Company' ? 'selected' : '' ?>>
                                                        Fornecedor(a) de Serviços
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="family_or_service"
                                                   class="col-sm-2 control-label text-end"><strong>Família </strong></label>
                                            <div class="col-auto">
                                                <select id="family_or_service" name="family_or_service"
                                                        class="form-select">
                                                    <option value="" <?= is_null($user['family_or_service']) ? 'selected' : '' ?>>
                                                        Nenhuma
                                                    </option>
                                                    <?php
                                                    if ($user['role'] == 'Professional') {
                                                        $statement = $pdo->prepare("SELECT name FROM tbl_service ORDER BY name ASC");
                                                        $statement->execute();
                                                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                        $familiesOrServices = array_column($result, 'name');
                                                    } elseif ($user['role'] == 'Product Company') {
                                                        $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE product = 1 ORDER BY name ASC");
                                                        $statement->execute();
                                                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                        $familiesOrServices = array_column($result, 'name');
                                                    } elseif ($user['role'] == 'Service Company') {
                                                        $statement = $pdo->prepare("SELECT name FROM tbl_default_service_families WHERE service = 1 ORDER BY name ASC");
                                                        $statement->execute();
                                                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                        $familiesOrServices = array_column($result, 'name');
                                                    } else {
                                                        $familiesOrServices = [];
                                                    }
                                                    foreach ($familiesOrServices as $familyOrService): ?>
                                                        <option value="<?= $familyOrService ?>"<?= $familyOrService == $user['family_or_service'] ? ' selected' : '' ?>><?= $familyOrService ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan"
                                                   class="col-sm-2 control-label text-end"><strong>Plano </strong></label>
                                            <div class="col-sm-1">
                                                <select id="plan" name="plan" class="form-select">
                                                    <?php for ($i = 0; $i <= 3; $i++): ?>
                                                        <option value="<?= $i ?>" <?= $user['plan'] == $i ? 'selected' : '' ?>>
                                                            <?= $i ?>
                                                        </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="status"
                                                   class="col-sm-2 control-label text-end"><strong>Status </strong></label>
                                            <div class="col-auto">
                                                <select id="status" name="status" class="form-select">
                                                    <option value="Active" <?= $user['status'] == 'Active' ? 'selected' : '' ?>>
                                                        Ativo
                                                    </option>
                                                    <option value="inactive" <?= $user['status'] == 'Inactive' ? 'selected' : '' ?>>
                                                        Inativo
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="wanna_be_an_affiliate" value="1"
                                                               name="wanna_be_an_affiliate"<?= $user['wanna_be_an_affiliate'] ? ' checked' : '' ?>>
                                                        Sou um afiliado
                                                        <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="id" class="col-sm-2 control-label text-end"><strong>Código
                                                    de afiliado</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="id" readonly
                                                       value="<?= $user['id'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="pix_key" class="col-sm-2 control-label text-end"><strong>Chave
                                                    PIX</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="pix_key" name="pix_key"
                                                       value="<?= $user['pix_key'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="referral_affiliate_code"
                                                   class="col-sm-2 control-label text-end"><strong>Código do afiliado
                                                    indicador</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="referral_affiliate_code"
                                                       name="referral_affiliate_code"
                                                       value="<?= $user['referral_affiliate_code'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label text-end"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_profile">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>

                        <div class="tab-pane" id="tab_pane_2" role="tabpanel" aria-labelledby="tab_2" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="zip_code"
                                                   class="col-sm-2 control-label text-end"><strong>CEP </strong></label>
                                            <div class="col-sm-2">
                                                <input class="form-control zip_code" type="text" id="zip_code"
                                                       name="zip_code" value="<?= $user['zip_code']; ?>">
                                            </div>
                                            <label for="rg"
                                                   class="col-sm-1 control-label text-end"><strong>RG </strong></label>
                                            <div class="col-sm-2">
                                                <input class="form-control rg" type="text" id="rg" name="rg"
                                                       value="<?= $user['rg'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="cpf"
                                                   class="col-sm-2 control-label text-end"><strong>CPF </strong></label>
                                            <div class="col-sm-2">
                                                <input class="form-control cpf" type="text" id="cpf" name="cpf"
                                                       value="<?= $user['cpf'] ?>">
                                            </div>
                                            <label for="cnpj"
                                                   class="col-sm-1 control-label text-end"><strong>CNPJ </strong></label>
                                            <div class="col-sm-3">
                                                <input class="form-control cnpj" type="text" id="cnpj" name="cnpj"
                                                       value="<?= $user['cnpj'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="state_id"
                                                   class="col-sm-2 control-label text-end"><strong>Estado </strong></label>
                                            <div class="col-sm-6">
                                                <select name="state_id" id="state_id" class="form-select"
                                                        onchange="change_state();">
                                                    <option value="" <?= empty($user['state_id']) ? 'selected' : '' ?>>
                                                        nenhum
                                                    </option>
                                                    <?php foreach ($states as $state): ?>
                                                        <option value="<?= $state['state_id'] ?>" <?= $state['state_id'] == $user['state_id'] ? 'selected' : '' ?>><?= $state['state_name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="city_id"
                                                   class="col-sm-2 control-label text-end"><strong>Cidade </strong></label>
                                            <div class="col-sm-6">
                                                <select name="city_id" id="city_id" class="form-select"
                                                        onchange="change_city();">
                                                    <option value="" <?= empty($user['city_id']) ? 'selected' : '' ?>>
                                                        nenhuma
                                                    </option>
                                                    <?php foreach ($cities as $city): ?>
                                                        <option value="<?= $city['city_id'] ?>" <?= $city['city_id'] == $user['city_id'] ? 'selected' : '' ?>><?= $city['city_name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="neighborhood" class="col-sm-2 control-label text-end"><strong>Bairro </strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="neighborhood"
                                                       name="neighborhood" value="<?= $user['neighborhood'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="latitude" class="col-sm-2 control-label text-end"><strong>Latitude </strong></label>
                                            <div class="col-sm-2">
                                                <input class="form-control" type="text" name="latitude" id="latitude"
                                                       value="<?= $user['latitude'] ?>">
                                            </div>
                                            <label for="longitude" class="col-sm-1 control-label text-end"><strong>Longitude </strong></label>
                                            <div class="col-sm-2">
                                                <input class="form-control" type="text" name="longitude" id="longitude"
                                                       value="<?= $user['longitude'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="phone"
                                                   class="col-sm-2 control-label text-end"><strong>Telefone </strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="phone" name="phone"
                                                       value="<?= $user['phone'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="segment_id" class="col-sm-2 control-label text-end"><strong>Segmento </strong></label>
                                            <div class="col-sm-6">
                                                <select id="segment_id" name="segment_id" class="form-select">
                                                    <option value="" <?= empty($user['segment_id']) ? 'selected' : '' ?>>
                                                        nenhum
                                                    </option>
                                                    <?php foreach ($segments as $segment): ?>
                                                        <option value="<?= $segment['segment_id'] ?>"<?= $segment['segment_id'] == $user['segment_id'] ? ' selected' : '' ?>><?= $segment['segment_name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="deficiency_id"
                                                   class="col-sm-2 control-label text-end"><strong>Deficiência </strong></label>
                                            <div class="col-sm-6">
                                                <select id="deficiency_id" name="deficiency_id" class="form-select">
                                                    <option value="" <?= empty($user['deficiency_id']) ? 'selected' : '' ?>>
                                                        nenhuma
                                                    </option>
                                                    <?php foreach ($deficiencies as $deficiency): ?>
                                                        <option value="<?= $deficiency['id'] ?>"<?= $deficiency['id'] == $user['deficiency_id'] ? ' selected' : '' ?>><?= $deficiency['name'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="company_name" class="col-sm-2 control-label text-end"><strong>Nome
                                                    da empresa</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="company_name"
                                                       name="company_name" value="<?= $user['company_name'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="company_url" class="col-sm-2 control-label text-end"><strong>URL
                                                    da empresa</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="company_url"
                                                       name="company_url" value="<?= $user['company_url'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="office"
                                                   class="col-sm-2 control-label text-end"><strong>Local de
                                                    trabalho</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="office" name="office"
                                                       value="<?= $user['office'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_name" class="col-sm-2 control-label text-end"><strong>Contato
                                                    do local de trabalho</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="contact_name"
                                                       name="contact_name" value="<?= $user['contact_name'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_role" class="col-sm-2 control-label text-end"><strong>Cargo/posição
                                                    (última empresa)</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="contact_role"
                                                       name="contact_role" value="<?= $user['contact_role'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="contact_remuneration"
                                                   class="col-sm-2 control-label text-end"><strong>Remuneração total
                                                    (última empresa)</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="contact_remuneration"
                                                       name="contact_remuneration"
                                                       value="<?= $user['contact_remuneration'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="product_categories"
                                                   class="col-sm-2 control-label text-end"><strong>Categorias de
                                                    produtos</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="product_categories"
                                                       name="product_categories"
                                                       value="<?= $user['product_categories'] ?>">
                                            </div>
                                        </div>
                                        <div class="form- row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_info">
                                                    Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_3" role="tabpanel" aria-labelledby="tab_3" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="email"
                                                   class="col-sm-2 control-label text-end"><strong>E-mail</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control" type="text" id="email" name="email"
                                                       value="<?= $user['email'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="password"
                                                   class="col-sm-2 control-label text-end"><strong>Senha</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control password_profile" type="password"
                                                       id="password" name="password" value="" disabled="">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="confirm_password"
                                                   class="col-sm-2 control-label text-end"><strong>Confirme sua
                                                    senha</strong></label>
                                            <div class="col-sm-6">
                                                <input class="form-control password_profile" type="password"
                                                       id="confirm_password" name="confirm_password" value=""
                                                       disabled="">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="edit_password_profile"
                                                               name="edit_password">
                                                        Editar nova senha <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="receive_offers_by_email"
                                                               name="receive_offers_by_email"
                                                               value="1"<?= $user['receive_offers_by_email'] ? ' checked' : '' ?>>
                                                        Receber novas ofertas por e-mail <span
                                                                class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_account">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_4" role="tabpanel" aria-labelledby="tab_4" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_offers" name="enable_offers"
                                                               value="1"<?= $user['enable_offers'] ? ' checked' : '' ?>>
                                                        Habilitar ofertas <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_inserts" name="enable_inserts"
                                                               value="1"<?= $user['enable_inserts'] ? ' checked' : '' ?>>
                                                        Habilitar inserções <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_sponsored"
                                                               name="enable_sponsored"
                                                               value="1"<?= $user['enable_sponsored'] ? ' checked' : '' ?>>
                                                        Habilitar patrocinados <span
                                                                class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_banners" name="enable_banners"
                                                               value="1"<?= $user['enable_banners'] ? ' checked' : ''; ?>>
                                                        Habilitar banners <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_professionals"
                                                               name="enable_professionals"
                                                               value="1"<?= $user['enable_professionals'] ? ' checked' : ''; ?>>
                                                        Habilitar profissionais <span
                                                                class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col offset-sm-2">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" id="enable_courses" name="enable_courses"
                                                               value="1"<?= $user['enable_courses'] ? ' checked' : ''; ?>>
                                                        Habilitar cursos <span class="help-block text-danger"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_services">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_5" role="tabpanel" aria-labelledby="tab_5" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group row">
                                            <label for="" class="col-sm-3 control-label text-end"><strong>
                                                    Data de contratação:<br>
                                                    Dia de vencimento:<br>
                                                    Valor total do plano:
                                                </strong></label>
                                            <div class="col-sm-2">
                                                <p class="form-control-static">
                                                    <?= date('d/m/Y', strtotime($planManagement['created_at'] ?? '')) ?>
                                                    <br>
                                                    <?= !empty($planManagement['expiration_day']) ? 'Dia ' . $planManagement['expiration_day'] : 'Não definido' ?>
                                                    <br>
                                                    R$ <?= number_format($planManagement['total_value_per_month'] ?? 0, 2, ',', '.') ?>
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group row">
                                            <label for="plan_1" class="col-sm-4 control-label text-end"><strong>Cadastro
                                                    de vagas/oportunidades</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_1" name="plan_1" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_1']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_1']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['1'], 2, ',', '.') ?></strong></label>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_2" class="col-sm-4 control-label text-end"><strong>Procura
                                                    de plantões</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_2" name="plan_2" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_2']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_2']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['2'], 2, ',', '.'); ?></strong></label>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_3" class="col-sm-4 control-label text-end"><strong>Procura
                                                    de
                                                    profissionais</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_3" name="plan_3" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_3']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_3']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['3'], 2, ',', '.'); ?></strong></label>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_4" class="col-sm-4 control-label text-end"><strong>Cadastro
                                                    de
                                                    cursos</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_4" name="plan_4" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_4']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_4']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['4'], 2, ',', '.'); ?></strong></label>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_5" class="col-sm-4 control-label text-end"><strong>Banner
                                                    homepage (abaixo imagem)</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_5" name="plan_5" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_5']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_5']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['5'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_5" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_5" name="total_views_plan_5" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_5'] ? number_format($planManagement['total_views_plan_5'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_6" class="col-sm-4 control-label text-end"><strong>Banner
                                                    homepage (abaixo busca categorias)</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_6" name="plan_6" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_6']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_6']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['6'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_6" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_6" name="total_views_plan_6" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_6'] ? number_format($planManagement['total_views_plan_6'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_7" class="col-sm-4 control-label text-end"><strong>Banner
                                                    sessão parceiros</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_7" name="plan_7" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_7']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_7']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['7'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_7" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_7" name="total_views_plan_7" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_7'] ? number_format($planManagement['total_views_plan_7'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_8" class="col-sm-4 control-label text-end"><strong>Banner
                                                    página
                                                    procura por cargo (parte superior)</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_8" name="plan_8" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_8']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_8']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['8'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_8" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_8" name="total_views_plan_8" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_8'] ? number_format($planManagement['total_views_plan_8'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_9" class="col-sm-4 control-label text-end"><strong>Banner
                                                    página procura por cargo (parte inferior)</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_9" name="plan_9" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_9']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_9']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['9'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_9" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_9" name="total_views_plan_9" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_9'] ? number_format($planManagement['total_views_plan_9'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_10" class="col-sm-4 control-label text-end"><strong>Extra
                                                    1</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_10" name="plan_10" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_10']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_10']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['10'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_10" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_10" name="total_views_plan_10" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_10'] ? number_format($planManagement['total_views_plan_10'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_11" class="col-sm-4 control-label text-end"><strong>Extra
                                                    2</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_11" name="plan_11" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_11']) ? ' selected' : '' ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_11']) ? ' selected' : '' ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['11'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_11" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_11" name="total_views_plan_11" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_11'] ? number_format($planManagement['total_views_plan_11'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_12" class="col-sm-4 control-label text-end"><strong>Extra
                                                    3</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_12" name="plan_12" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_12']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_12']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['12'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_12" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_12" name="total_views_plan_12" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_12'] ? number_format($planManagement['total_views_plan_12'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="plan_13" class="col-sm-4 control-label text-end"><strong>Extra
                                                    4</strong></label>
                                            <div class="col-sm-2">
                                                <select id="plan_13" name="plan_13" class="form-select">
                                                    <option value="1"<?= !empty($planManagement['plan_13']) ? ' selected' : ''; ?>>
                                                        Habilitado
                                                    </option>
                                                    <option value=""<?= empty($planManagement['plan_13']) ? ' selected' : ''; ?>>
                                                        Desabilitado
                                                    </option>
                                                </select>
                                            </div>
                                            <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                    R$ <?= number_format($planValues['13'], 2, ',', '.') ?></strong></label>
                                            <label for="total_views_plan_13" class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                            <div class="col-sm-2">
                                                <input id="total_views_plan_13" name="total_views_plan_13" type="text"
                                                       class="form-control number"
                                                       value="<?= $planManagement['total_views_plan_13'] ? number_format($planManagement['total_views_plan_13'], 2, ',', '.') : null ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="" class="col-sm-2 control-label"></label>
                                            <div class="col-sm-6">
                                                <button type="submit" class="btn btn-success pull-left"
                                                        name="form_plans">Atualizar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_6" role="tabpanel" aria-labelledby="tab_6" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">

                                        <div class="box-body table-responsive">
                                            <table id="example6" class="table table-bordered table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th scope="col">SL</th>
                                                    <th scope="col">Ativo?</th>
                                                    <th scope="col">Contratação</th>
                                                    <th scope="col">Encerramento</th>
                                                    <th scope="col">Vencimento</th>
                                                    <th scope="col">Valor mensal</th>
                                                    <th scope="col">V1</th>
                                                    <th scope="col">V2</th>
                                                    <th scope="col">V3</th>
                                                    <th scope="col">V4</th>
                                                    <th scope="col">V5</th>
                                                    <th scope="col">V6</th>
                                                    <th scope="col">V7</th>
                                                    <th scope="col">V8</th>
                                                    <th scope="col">V9</th>
                                                    <th scope="col">V10</th>
                                                    <th scope="col">V11</th>
                                                    <th scope="col">V12</th>
                                                    <th scope="col">V13</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $statement = $pdo->prepare('SELECT * FROM tbl_plan_management WHERE user_id=? ORDER BY created_at DESC');
                                                $statement->execute([$_REQUEST['id']]);
                                                $plansManagement = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                if ($plansManagement):
                                                    foreach ($plansManagement as $i => $row): ?>
                                                        <tr>
                                                            <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                                            <td class="text-center">
                                                                <i class="<?= $row['is_active'] ? 'fa fa-check text-success' : 'fa fa-times text-danger' ?>"></i>
                                                            </td>
                                                            <td><?= $row['created_at'] ? date('d/m/Y H:i', strtotime($row['created_at'])) : null ?></td>
                                                            <td><?= $row['deleted_at'] ? date('d/m/Y H:i', strtotime($row['deleted_at'])) : null ?></td>
                                                            <td><?= $row['expiration_day'] ?></td>
                                                            <td><?= number_format($row['total_value_per_month'], 2, ',', '.') ?></td>

                                                            <?php foreach ($plans as $plan): ?>
                                                                <td><?= $row['plan_' . $plan['plan_id']] ? number_format($plan['plan_value'], 2, ',', '.') : null ?></td>
                                                            <?php endforeach; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="<?= count($plans) + 6 ?>"
                                                            class="text-center text-muted">Nenhum registro encontrado
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane" id="tab_pane_7" role="tabpanel" aria-labelledby="tab_7" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">

                                        <div class="box-body table-responsive">
                                            <table id="example6" class="table table-bordered table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th scope="col">SL</th>
                                                    <th scope="col">Mês/ano</th>
                                                    <th scope="col">valor</th>
                                                    <th scope="col">Data de emissão</th>
                                                    <th scope="col">Data de vencimento</th>
                                                    <th scope="col">Pago em</th>
                                                    <th scope="col">Enviado?</th>
                                                    <th scope="col">Ação</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $statement = $pdo->prepare('SELECT * FROM tbl_payments WHERE user_id=? ORDER BY created_at DESC');
                                                $statement->execute([$_REQUEST['id']]);
                                                $payments = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                if ($payments):
                                                    foreach ($payments as $i => $affiliate): ?>
                                                        <tr>
                                                            <th scope="row" class="text-end"><?= $i + 1 ?></th>
                                                            <td><?= $affiliate['issue_month'] . '/' . $affiliate['issue_year'] ?></td>
                                                            <td><?= number_format($affiliate['generated_value'], 2, ',', '.') ?></td>
                                                            <td class="text-center"><?= date('d/m/Y', strtotime($affiliate['created_at'])) ?></td>
                                                            <td class="text-center"><?= date('d/m/Y', strtotime($affiliate['due_date'])) ?></td>
                                                            <td class="text-center"><?= date('d/m/Y', strtotime($affiliate['payday'])) ?></td>
                                                            <td class="text-center">
                                                                <i class="<?= $affiliate['billet_sent'] ? 'fa fa-check text-success' : 'fa fa-times text-danger' ?>">
                                                            </td>
                                                            <td class="text-nowrap">
                                                                <div class="btn-block">
                                                                    <button onclick="send_billet_by_email(<?= $affiliate['id'] ?>)"
                                                                            class="btn btn-success btn-sm btnSendBilletByEmail">
                                                                        <i class="fa fa-email"></i> Enviar por e-mail
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center text-muted">Nenhum registro
                                                            encontrado
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="tab-pane" id="tab_pane_8" role="tabpanel" aria-labelledby="tab_8" tabindex="0">
                            <form class="form-horizontal" action="" method="post">
                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="table-responsive">
                                            <table id="example6" class="table table-bordered table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead class="thead-dark">
                                                <tr>
                                                    <th scope="col">Nome do indicado</th>
                                                    <th scope="col" class="text-center">Data de cadastro</th>
                                                    <th scope="col">Tipo de plano</th>
                                                    <th scope="col">Valor dos benefícios</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $statement = $pdo->prepare("SELECT name, 
                                                                                         DATE_FORMAT(created_at, '%d/%m/%Y') as created_at,
                                                                                         IF(plan > 0, plan, 'Gratuito') AS plan 
                                                                                  FROM tbl_user 
                                                                                  WHERE referral_affiliate_code=? 
                                                                                  ORDER BY created_at DESC");
                                                $statement->execute([$_REQUEST['id']]);
                                                $affiliates = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                if ($affiliates):
                                                    foreach ($affiliates as $i => $affiliate): ?>
                                                        <tr>
                                                            <td><?= $affiliate['name'] ?></td>
                                                            <td class="text-center"><?= $affiliate['created_at'] ?></td>
                                                            <td><?= $affiliate['plan'] ?></td>
                                                            <td><?= $affiliate['benefit_value'] ?? null ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center text-muted">Nenhum registro
                                                            encontrado
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>

<?php require_once('scripts_js.php'); ?>

    <script>

        function change_families_or_services() {
            const role = $('#role option:selected').val();
            const family_or_service = $('#family_or_service option:selected').val();

            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/searchFamiliesOrServicesByRole' ?>',
                data: {
                    role: $('#role').val(),
                    family_or_service: $('#family_or_service').val(),
                },
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    $('#role, #family_or_service').prop('disabled', true).find('option:selected').text('Wait...');
                },
                success: function ({families_or_services}) {
                    $('#family_or_service').html(families_or_services);
                },
                error: function () {
                    $('#family_or_service option:selected').text(family_or_service);
                },
                complete: function () {
                    $('#role option:selected').text(role);
                    $('#role, #family_or_service').prop('disabled', false);
                }
            });
        }

        function change_state() {
            const state_text = $('#state_id option:selected').text();

            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/searchCities' ?>',
                data: {
                    uf: $('#state_id').val(),
                    city: $('#city_id').val()
                },
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
                },
                success: function ({cities}) {
                    $('#city_id').html(cities);
                    $('#latitude, #longitude').val('');
                },
                complete: function () {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }

        function change_city() {
            const state_text = $('#state_id option:selected').text();

            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/getZipCode' ?>',
                data: {
                    city: $('#city_id').val()
                },
                type: 'GET',
                dataType: 'json',
                success: function ({latitude, longitude}) {
                    $('#latitude').val(latitude);
                    $('#longitude').val(longitude);
                },
                complete: function () {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }

        function send_billet_by_email(id) {
            $.ajax({
                url: '<?= BASE_URL . 'admin/Ajax.php/sendBilletByEmail' ?>',
                data: {'id': id},
                type: 'POST',
                dataType: 'json',
                beforeSend: function () {
                    $('.btnSendBilletByEmail').prop('disabled', true);
                },
                success: function (json) {
                    if (json.error) {
                        alert(json.error);
                    } else {
                        location.reload();
                    }
                },
                complete: function () {
                    $('.btnSendBilletByEmail').prop('disabled', false);
                }
            });
        }
    </script>

<?php require_once('footer.php'); ?>