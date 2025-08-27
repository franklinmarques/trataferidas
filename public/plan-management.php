<?php

require_once('header.php');


$statement = $pdo->prepare("SELECT * FROM tbl_plans ORDER BY plan_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$plan_id = [];
$plan_category = [];
$plan_description = [];
$plan_value = [];
$plan_has_view_counter = [];

foreach ($result as $row) {
    $plan_id[strval($row['plan_id'])] = $row['plan_id'];
    $plan_category[strval($row['plan_id'])] = $row['plan_category'];
    $plan_description[strval($row['plan_id'])] = $row['plan_description'];
    $plan_value[strval($row['plan_id'])] = $row['plan_value'];
    $plan_has_view_counter[strval($row['plan_id'])] = $row['plan_has_view_counter'];
}


if (isset($_POST['form1'])) {

    $email = $_POST['email'] ?? null;
    $expiration_day = $_POST['expiration_day'] ?? null;

    $error_message = '';
    $success_message = '';

    if (strlen($email) == 0) {
        $error_message .= 'Por favor, digite o seu endereço de e-mail' . chr(10);
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message .= 'Por favor insira um endereço de e-mail válido' . chr(10);
        }
    }

    if (strlen($expiration_day) == 0) {
        $error_message .= 'Por favor, insira o dia de vencimento.' . chr(10);
    } elseif ($expiration_day < 1) {
        $error_message .= 'O dia de vencimento não deve ser menor do que 1.' . chr(10);
    } elseif ($expiration_day > 31) {
        $error_message .= 'O dia de vencimento não deve ser maior do que 31.' . chr(10);
    }

    $plans = [
        '1' => $_POST['plan_1'] ?? null,
        '2' => $_POST['plan_2'] ?? null,
        '3' => $_POST['plan_3'] ?? null,
        '4' => $_POST['plan_4'] ?? null,
        '5' => $_POST['plan_5'] ?? null,
        '6' => $_POST['plan_6'] ?? null,
        '7' => $_POST['plan_7'] ?? null,
        '8' => $_POST['plan_8'] ?? null,
        '9' => $_POST['plan_9'] ?? null,
        '10' => $_POST['plan_10'] ?? null,
        '11' => $_POST['plan_11'] ?? null,
        '12' => $_POST['plan_12'] ?? null,
        '13' => $_POST['plan_13'] ?? null,
    ];

    $total_value_per_month = array_sum(array_filter($plans));

    $data = [
        $_SESSION['user']['id'],
        $email,
        $expiration_day,
        is_null($plans['1']) ? null : 1,
        is_null($plans['2']) ? null : 1,
        is_null($plans['3']) ? null : 1,
        is_null($plans['4']) ? null : 1,
        is_null($plans['5']) ? null : 1,
        is_null($plans['6']) ? null : 1,
        is_null($plans['7']) ? null : 1,
        is_null($plans['8']) ? null : 1,
        is_null($plans['9']) ? null : 1,
        is_null($plans['10']) ? null : 1,
        is_null($plans['11']) ? null : 1,
        is_null($plans['12']) ? null : 1,
        is_null($plans['13']) ? null : 1,
        $total_value_per_month
    ];

    if (strlen($error_message) == 0) {
        try {
            $pdo->beginTransaction();

            $statement = $pdo->prepare("SELECT id FROM tbl_plan_management WHERE user_id=? AND is_active=1 ORDER BY created_at DESC LIMIT 1");
            $statement->execute([$_SESSION['user']['id']]);
            $result = $statement->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $statement = $pdo->prepare("UPDATE tbl_plan_management SET deleted_at=NOW(), is_active = NULL WHERE id = ?");
                $statement->execute([$result['id']]);
            }

            $statement = $pdo->prepare("INSERT INTO tbl_plan_management (user_id, email, expiration_day, plan_1, plan_2, plan_3, plan_4, plan_5, plan_6, plan_7, plan_8, plan_9, plan_10, plan_11, plan_12, plan_13, total_value_per_month, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,NOW())");
            $statement->execute($data);

            $pdo->commit();
            $success_message = 'Contratação de serviços realizada com sucesso!';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = 'Não foi possível contratar o servico, tente novamente.';
        }
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $result['color_front_end'];

$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=9");
$statement->execute();
$page = $statement->fetch(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_plan_management WHERE user_id=? AND is_active=1 ORDER BY created_at DESC LIMIT 1");
$statement->execute([$_SESSION['user']['id']]);
$planManagement = $statement->fetch(PDO::FETCH_ASSOC);

?>

<style>

    .list-group-item {
        padding: .3rem 1.25rem;
    }

    .container > hr {
        border-top: 1px solid<?= '#' . $color_front_end; ?>;
    }

    .banner-text h1 {
        font-size: 36px;
    }

    #title {
        color: <?= '#' . $color_front_end; ?> !important;
    }

    .categories ul li {
        margin: 5px 20px;
    }

    .categories ul li a {
        font-size: .8rem;
        font-weight: bold;
    }


    .card {
        width: 100%;
        border-width: 0;
        border-radius: .8rem;
        -webkit-box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
        -moz-box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
        box-shadow: 0px 4px 32px 0px rgba(0, 0, 0, 0.5);
    }

    .card-header {
        min-height: 48px;
        /*vertical-align: middle !important;*/
        background-color: <?= '#' . $color_front_end; ?> !important;
        border-color: <?= '#' . $color_front_end; ?> !important;
        -webkit-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
        -moz-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
        box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, 0.3);
    }

    .card-body {
        min-height: 430px;
    }

    .card-body .card-title {
        color: <?= '#' . $color_front_end; ?> !important;
    }

    .card-header:first-child {
        border-top-right-radius: inherit;
        border-top-left-radius: inherit;
    }

    .card-footer:last-child {
        border-bottom-right-radius: inherit;
        border-bottom-left-radius: inherit;
    }

    .card-footer .btn {
        border-radius: 8px;
    }

    .list-group {
        padding-bottom: 10px;
    }

    input.form-control {
        border-radius: .5rem;
    }

    @media only screen and (max-width: 767px) {
        .nav-tabs .nav-item a.nav-link h5 {
            font-size: 11px;
        }

        .table {
            font-size: 11px;
        }

        .table tbody ul li {
            padding-left: 5px;
            padding-right: 5px;
        }

        .card-body {
            min-height: auto;
        }
    }

</style>


<!--Banner Start-->
<div class="banner-slider d-none d-md-block"
     style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $page['banner']; ?>); background-size: 100% 100%;">
    <div class="bg" style="opacity: 0.1;"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <h1></h1>
        </div>
    </div>
</div>
<!--Banner End-->


<div class="about-area">
    <div class="container">
        <!--<div class="headline">
            <div class="row">
                <div class="col text-center ">
                    <h6><strong>Solicite contato: um consultor entrará em contato em até 1 dia útil.</strong></h6>
                </div>
            </div>
        </div>
        <hr>-->

        <br>
        <div class="row">
            <div class="col">
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= nl2br($error_message) ?>
                    </div>
                <?php elseif (!empty($success_message)): ?>
                    <div class="alert alert-success" role="alert">
                        <?= nl2br($success_message) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 p-4">
                <form action="" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <div class="card">
                        <div class="card-header bg-primary text-center text-light align-items-center">
                            <h3 class="card-title"><strong>PAINEL DE GESTÃO DA CONTA</strong></h3>
                        </div>
                        <div class="card-body" style="padding: 0.8rem;">

                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <h5 class="card-title text-primary">Recrutamento - Seleção</h5>
                                        </div>
                                        <div class="col-auto">
                                            <small>Selecionar serviços desejados</small>
                                        </div>
                                    </div>
                                    <ul class="list-group list-group-flush text-left">
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['1']; ?>
                                                    (R$ <?= number_format($plan_value['1'], 2, ',', '.'); ?>)
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_1"
                                                               value="<?= floatval($plan_value['1']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['1']) > 0 == false ? 'checked' : (!empty($planManagement['plan_1']) ? 'checked' : '') . ' id="plan_1"'; ?>>
                                                        <label class="custom-control-label" for="plan_1"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['2']; ?>
                                                    (R$ <?= number_format($plan_value['2'], 2, ',', '.'); ?>)
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_2"
                                                               value="<?= floatval($plan_value['2']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['2']) > 0 == false ? 'checked' : (!empty($planManagement['plan_2']) ? 'checked' : '') . ' id="plan_2"'; ?>>
                                                        <label class="custom-control-label" for="plan_2"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['3']; ?>
                                                    (R$ <?= number_format($plan_value['3'], 2, ',', '.'); ?>)<span
                                                            class="text-danger"><strong> *(1)</strong></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_3"
                                                               value="<?= floatval($plan_value['3']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['3']) > 0 == false ? 'checked' : (!empty($planManagement['plan_3']) ? 'checked' : '') . ' id="plan_3"'; ?>>
                                                        <label class="custom-control-label" for="plan_3"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <br>
                                    <h5 class="card-title text-primary">Publicidade (R$/mês)</h5>
                                    <ul class="list-group list-group-flush text-left">
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['4']; ?>
                                                    - R$ <?= number_format($plan_value['4'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_4"
                                                               value="<?= floatval($plan_value['4']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['4']) > 0 == false ? 'checked' : (!empty($planManagement['plan_4']) ? 'checked' : '') . ' id="plan_4"'; ?>>
                                                        <label class="custom-control-label" for="plan_4"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['5']; ?>
                                                    - R$ <?= number_format($plan_value['5'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_5"
                                                               value="<?= floatval($plan_value['5']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['5']) > 0 == false ? 'checked' : (!empty($planManagement['plan_5']) ? 'checked' : '') . ' id="plan_5"'; ?>>
                                                        <label class="custom-control-label" for="plan_5"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['6']; ?>
                                                    - R$ <?= number_format($plan_value['6'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span></div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_6"
                                                               value="<?= floatval($plan_value['6']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['6']) > 0 == false ? 'checked' : (!empty($planManagement['plan_6']) ? 'checked' : '') . ' id="plan_6"'; ?>>
                                                        <label class="custom-control-label" for="plan_6"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['7']; ?>
                                                    - R$ <?= number_format($plan_value['7'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span></div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_7"
                                                               value="<?= floatval($plan_value['7']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['7']) > 0 == false ? 'checked' : (!empty($planManagement['plan_7']) ? 'checked' : '') . ' id="plan_7"'; ?>>
                                                        <label class="custom-control-label" for="plan_7"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['8']; ?>
                                                    - R$ <?= number_format($plan_value['8'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_8"
                                                               value="<?= floatval($plan_value['8']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['8']) > 0 == false ? 'checked' : (!empty($planManagement['plan_8']) ? 'checked' : '') . ' id="plan_8"'; ?>>
                                                        <label class="custom-control-label" for="plan_8"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row justify-content-between">
                                                <div class="col"><i
                                                            class="fa fa-check text-success"></i>&ensp;<?= $plan_description['9']; ?>
                                                    - R$ <?= number_format($plan_value['9'], 2, ',', '.'); ?><span
                                                            class="text-danger"><strong> *(2)</strong></span></div>
                                                <div class="col-auto">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="plan_9"
                                                               value="<?= floatval($plan_value['9']); ?>"
                                                               class="custom-control-input plan" <?= intval($plan_value['9']) > 0 == false ? 'checked' : (!empty($planManagement['plan_9']) ? 'checked' : '') . ' id="plan_9"'; ?>>
                                                        <label class="custom-control-label" for="plan_9"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="row form-group text-end">
                                        <label for="plan_email" class="col col-form-label">Total mensal
                                            (R$)</label>
                                        <div class="col-4">
                                            <input type="text" class="form-control money"
                                                   id="total_value_per_month" readonly>
                                        </div>
                                    </div>
                                    <p class="text-danger"><strong>&emsp;* Gratuito até 06/2021<br>&emsp;* (2) -
                                            Gratuito até 31/12/2020</strong></p></strong></p>
                                    <!--                                    <p class="text-danger"><strong>&emsp;* (1) - Gratuito por tempo indeterminado<br>&emsp;* (2) - Gratuito até 31/12/2020</strong></p>-->
                                </div>
                                <div class="col-12 col-md">
                                    <h5 class="card-title text-primary">Contratação</h5>
                                    <p style="font-size:16px;">Para contratar serviços, selecione os itens desejados e
                                        preencha a data de pagamento mensal e endereço de e-mail para recebimento da
                                        fatura.</p>
                                    <div class="row form-group">
                                        <label for="plan_date" class="col-auto col-form-label">Dia de
                                            vencimento</label>
                                        <div class="col-2">
                                            <input type="text" class="form-control text-center date" id="plan_date"
                                                   name="expiration_day" placeholder="dd"
                                                   value="<?= strlen($planManagement['expiration_day']) > 0 ? $planManagement['expiration_day'] : 10 ?>">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label for="plan_email" class="col-auto col-form-label">Email para envio de
                                            boleto</label>
                                        <div class="col">
                                            <input type="text" class="form-control" name="email" id="plan_email"
                                                   value="<?= $planManagement['email'] ?>">
                                        </div>
                                    </div>
                                    <br>
                                    <h5 class="card-title text-primary">Cancelamento</h5>
                                    <p style="font-size:16px;">Para cancelar um serviço, basta deselecionar o item. O
                                        próximo pagamento não incluirá mais o valor do mesmo.</p>
                                    <p style="font-size:16px;">O valor a ser faturado será proporcional ao uso dos
                                        serviços.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center">
                            <button type="submit" name="form1" class="btn btn-info">Contratar/gerenciar serviços
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php
require_once('scripts_js.php');
?>

<script src="<?= BASE_URL; ?>js/inputmask.js"></script>
<script src="<?= BASE_URL; ?>js/inputmask.extensions.js"></script>
<script src="<?= BASE_URL; ?>js/inputmask.date.extensions.js"></script>

<script>
    $(document).ready(function () {
        $('.plan:first').trigger('change');
    });

    $('.date').inputmask({
        'alias': 'datetime',
        'inputFormat': 'dd',
        'placeholder': 'dd',
        'showMaskOnHover': false,
        'showMaskOnFocus': false
    });

    $('.plan').on('change', function () {
        let total_value_per_month = 0;
        $('.plan:checked').each(function (key, elem) {
            total_value_per_month = total_value_per_month + parseFloat(elem.value);
        });
        $('#total_value_per_month').val(total_value_per_month.toLocaleString('pt-BR', {
            'minimumFractionDigits': 2,
            'maximumFractionDigits': 2
        }));
    });
</script>

<?php
require_once('footer.php');
?>
