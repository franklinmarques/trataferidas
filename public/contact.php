<?php

require_once('header.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([2]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$page_name = $result['page_name'] ?? null;
$page_content = $result['page_content'] ?? null;
$banner = $result['banner'] ?? null;
$status = $result['status'] ?? null;

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$contact_address = $row['contact_address'] ?? '';
$contact_email = $row['contact_email'] ?? '';
$contact_phone = $row['contact_phone'] ?? '';
$contact_map_iframe = $row['contact_map_iframe'] ?? '';


// After form submit checking everything for email sending
if (isset($_POST['form_contact'])) {
    $error_message = '';
    $success_message = '';

    $error_visitor_name = '';
    $error_visitor_phone = '';
    $error_visitor_email = '';
    $error_visitor_comment = '';

    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result as $row) {
        $receive_email = $row['receive_email'];
        $receive_email_subject = $row['receive_email_subject'];
        $receive_email_thank_you_message = $row['receive_email_thank_you_message'];
    }

    $valid = 1;

    if (empty($_POST['visitor_name'])) {
        $valid = 0;
        $error_visitor_name = 'Por favor, insira seu nome.';
        $error_message .= 'Por favor, insira seu nome.\n';
    }

    if (empty($_POST['visitor_phone'])) {
        $valid = 0;
        $error_visitor_phone = 'Por favor, digite seu número de telefone.';
        $error_message .= 'Por favor, digite seu número de telefone.\n';
    }


    if (empty($_POST['visitor_email'])) {
        $valid = 0;
        $error_visitor_email = 'Por favor, digite o seu endereço de e-mail.';
        $error_message .= 'Por favor, digite o seu endereço de e-mail.\n';
    } else {
        // Email validation check
        if (!filter_var($_POST['visitor_email'], FILTER_VALIDATE_EMAIL)) {
            $valid = 0;
            $error_visitor_email = 'Por favor insira um endereço de e-mail válido.';
            $error_message .= 'Por favor insira um endereço de e-mail válido.\n';
        }
    }

    if (empty($_POST['visitor_comment'])) {
        $valid = 0;
        $error_visitor_comment = 'Por favor, insira seu comentário.';
        $error_message .= 'Por favor insira seu comentário.\n';
    }

    if ($valid == 1) {

        $visitor_name = strip_tags($_POST['visitor_name']);
        $visitor_email = strip_tags($_POST['visitor_email']);
        $visitor_phone = strip_tags($_POST['visitor_phone']);
        $visitor_comment = strip_tags($_POST['visitor_comment']);

        $mail = new PHPMailer(true);
        $mail->Mailer = $_ENV['MAIL_MAILER'];
        $mail->SMTPAuth = $_ENV['MAIL_SMTP_AUTH'] === 'true';
        $mail->Host = $_ENV['MAIL_HOST'];
        $mail->Port = intval($_ENV['MAIL_PORT']);
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];

        try {
            $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE role=? ORDER BY id ASC");
            $statement->execute(['Admin']);
            $admin = $statement->fetch(PDO::FETCH_ASSOC);

            $mail->setLanguage('br');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->setFrom($receive_email, 'TrataFeridas');
            $mail->Subject = 'Fale Conosco';
            $mail->isHTML(true);
            $mail->msgHTML(file_get_contents('template_email_contact.php'), __DIR__);
            $mail->addAddress($receive_email, 'TrataFeridas');
            $rows = [
                'visitor_name' => $visitor_name,
                'visitor_phone' => $visitor_phone,
                'visitor_email' => $visitor_email,
                'visitor_comment' => $visitor_comment,
            ];
            foreach ($rows as $k => $row) {
                $mail->Body = str_replace('{{' . $k . '}}', $row, $mail->Body);
            }
            $mail->CharSet = 'UTF-8';
            $mail->send();
            $success_message = $receive_email_thank_you_message;
        } catch (Exception $e) {
            $error_message = $mail->ErrorInfo;
        }
    }
}

?>

    <style>
        .form-control {
            border: 1px solid<?= '#' . $color_front_end ?>;
            border-radius: .25rem !important;
        }

        .contact-head {
            font-family: "Times New Roman", serif;
            font-style: italic;
            font-weight: bold;
            font-size: 1.7rem !important;
            color: #041066;
        }

        @media only screen and (max-width: 767px) {
            .contact-head {
                font-size: 1.3rem !important;
            }
        }

    </style>

    <hr style="margin: 0; border: 1px solid <?= '#' . $color_front_end ?>;">

    <div class="contact-area">
        <div class="container">
            <div class="row">
                <div class="col-md-6">

                    <h4 class="contact-head">Preencha os campos abaixo</h4>
                    <div class="row">
                        <div class="col">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger" role="alert">
                                    Erro ao enviar mensagem.
                                </div>
                            <?php elseif (!empty($success_message)): ?>
                                <div class="alert alert-success" role="alert">
                                    <?= nl2br($success_message) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="contact-form">

                        <form action="<?= BASE_URL . 'contact.php' ?>" method="post">
                            <?php $csrf->echoInputField(); ?>
                            <div class="form-group mb-3">
                                <label for="visitor_name">Nome completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="visitor_name" id="visitor_name"
                                       placeholder="Nome completo">
                                <span class="help-block text-danger"><?= $error_visitor_name ?? '' ?></span>
                            </div>

                            <div class="form-group mb-3">
                                <label for="visitor_phone">Número de telefone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="visitor_phone" id="visitor_phone"
                                       placeholder="Número de telefone">
                                <span class="help-block text-danger"><?= $error_visitor_phone ?? '' ?></span>
                            </div>

                            <div class="form-group mb-3">
                                <label for="visitor_email">E-mail <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="visitor_email" id="visitor_email"
                                       placeholder="E-mail">
                                <span class="help-block text-danger"><?= $error_visitor_email ?? '' ?></span>
                            </div>


                            <div class="form-group mb-3">
                                <label for="visitor_comment">Mensagem <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="visitor_comment" id="visitor_comment"
                                          rows="3"></textarea>
                                <span class="help-block text-danger"><?= $error_visitor_comment ?? '' ?></span>
                            </div>

                            <button type="submit" class="btn btn-primary" name="form_contact">Enviar</button>
                        </form>
                    </div>
                </div>

                <!--<div class="col-md-6">
                    <h3 class="contact-head">Encontre-nos no mapa</h3>
                    <div class="map-area">
                        <?php /*= $contact_map_iframe; */ ?>
                    </div>
                </div>-->
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>