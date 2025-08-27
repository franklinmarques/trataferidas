<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$settings = $statement->fetch(PDO::FETCH_ASSOC);

$statement = $pdo->prepare("SELECT name, email FROM tbl_user WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

$error_message = '';
$success_message = '';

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

if (isset($_POST['form1']) or isset($_POST['form2'])) {
    $valid = 1;

    $issueMonth = $_POST['issue_month'] ?? null;
    $issueYear = $_POST['issue_year'] ?? null;
    $generatedValue = $_POST['generated_value'] ?? null;
    $dueDate = $_POST['due_date'] ?? null;

    if (empty($issueMonth)) {
        $valid = 0;
        $error_message .= 'O mês de emissão é obrigatório.';
    } elseif (intval($issueMonth) < 1 or intval($issueMonth) > 12) {
        $valid = 0;
        $error_message .= 'O mês de emissão é inválido.';
    }

    if (empty($issueYear)) {
        $valid = 0;
        $error_message .= 'O ano de emissão é obrigatório.';
    }

    $originalGeneratedValue = $generatedValue;
    if ($generatedValue) {
        $generatedValue = str_replace(['.', ','], ['', '.'], $generatedValue);
    } else {
        $valid = 0;
        $error_message .= 'O valor do boleto é obrigatório.';
    }

    $originalDueDate = $dueDate;
    if ($dueDate) {
        $dueDate = date('Y-m-d', strtotime(str_replace('/', '-', $dueDate)));
        $arrDueDate = explode('-', $dueDate);
        if (checkdate($arrDueDate[1], $arrDueDate[2], $arrDueDate[0]) == false) {
            $valid = 0;
            $error_message .= 'A data de vencimento é inválida.';
        }
    } else {
        $valid = 0;
        $error_message .= 'A data de vencimento é obrigatória.';
    }

    try {
        $billetSent = isset($_POST['form2']) ? 1 : null;

        $pdo->beginTransaction();

        $statement = $pdo->prepare("INSERT INTO tbl_payments (user_id,issue_year,issue_month,generated_value,due_date,billet_sent,created_at) VALUES (?,?,?,?,?,?,NOW())");
        $statement->execute([$_REQUEST['id'], $issueYear, $issueMonth, $generatedValue, $dueDate, $billetSent]);

        if ($billetSent) {
            $mail = new PHPMailer(true);

            $mail->setLanguage('br');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->setFrom($settings['receive_email'], 'TrataFeridas');
            $mail->Subject = 'Boleto de pagamento';
            $mail->isHTML(true);
            $mail->msgHTML(file_get_contents('template_billet_email.php'), dirname(__DIR__));
            $mail->addAddress($user['email'], $user['name']);
            $mailMsgData = [
                    'name' => $user['name'],
                    'month_year' => $months[$issueMonth] . '/' . $issueYear,
                    'generated_value' => $originalGeneratedValue,
                    'due_date' => $originalDueDate,
            ];
            foreach ($mailMsgData as $field => $value) {
                $mail->Body = str_replace('{{' . $field . '}}', $value, $mail->Body);
            }
            $mail->CharSet = 'UTF-8';

            $emailSend = $mail->send();

            if (!$emailSend) {
                throw new \Exception('Erro ao enviar o e-mail.');
            }
        }

        $pdo->commit();
        $success_message = 'Boleto gerado com sucesso.';
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = 'O boleto não pode ser gerado.';
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Emitir boleto</h1>
        </div>
        <div class="content-header-right">
            <a href="user.php" class="btn btn-primary btn-sm">Ver todos</a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col">
                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p><?= $error_message ?></p>
                    </div>
                <?php elseif ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?= $success_message ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-horizontal" action="" method="post" autocomplete="off">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label text-end"><strong>Usuário</strong></label>
                                <div class="col-sm-4">
                                    <p class="form-control-static"><?= $user['name'] ?></p>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="issue_month"
                                       class="col-sm-3 control-label text-end"><strong>Mês/ano<span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <select id="issue_month" name="issue_month" class="form-select">
                                        <?php foreach ($months as $value => $name): ?>
                                            <option value="<?= $value ?>"<?= $value == date('m') ? ' selected' : '' ?>><?= $name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-1">
                                    <label for="issue_year"></label>
                                    <input type="text" class="form-control" id="issue_year" name="issue_year"
                                           value="<?= date('Y'); ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="generated_value" class="col-sm-3 control-label text-end"><strong>Valor
                                        (R$)<span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control money" id="generated_value"
                                           name="generated_value" maxlength="13">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="due_date" class="col-sm-3 control-label text-end"><strong>Data de
                                        vencimento<span>*</span></strong></label>
                                <div class="col-sm-2">
                                    <input type="text" class="form-control text-center date" id="due_date"
                                           name="due_date" placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
                                <div class="col-sm-9">
                                    <button type="submit" class="btn btn-sm btn-success" name="form1">Salvar boleto
                                    </button>
                                    <button type="submit" class="btn btn-sm btn-success" name="form2">Salvar boleto e
                                        enviar por e-mail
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