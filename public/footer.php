<?php

/**
 * @var PDO $pdo
 * @var string $error_message1
 * @var string $success_message1
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);

$footer_about = $row['footer_about'] ?? '';
$footer_copyright = $row['footer_copyright'] ?? '';
$contact_address = $row['contact_address'] ?? '';
$contact_email = $row['contact_email'] ?? '';
$contact_phone = $row['contact_phone'] ?? '';
$total_recent_news_footer = $row['total_recent_news_footer'] ?? '';
$total_popular_news_footer = $row['total_popular_news_footer'] ?? '';
$total_recent_news_sidebar = $row['total_recent_news_sidebar'] ?? '';
$total_popular_news_sidebar = $row['total_popular_news_sidebar'] ?? '';
$total_recent_news_home_page = $row['total_recent_news_home_page'] ?? '';
$newsletter_title = $row['newsletter_title'] ?? '';
$newsletter_text = $row['newsletter_text'] ?? '';
$newsletter_photo = $row['newsletter_photo'] ?? '';
$newsletter_status = $row['newsletter_status'] ?? '';
$color_front_end = $row['color_front_end'] ?? '102040';


if ($newsletter_status == 'Show' && isset($_POST['form_subscribe'])) {

    if (empty($_POST['email_subscribe'])) {
        $valid = 0;
        $error_message1 .= 'O endereço de e-mail não pode estar vazio';
    } else {
        if (filter_var($_POST['email_subscribe'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message1 .= 'O endereço de e-mail deve ser válido';
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=?");
            $statement->execute([$_POST['email_subscribe']]);
            $total = $statement->rowCount();
            if ($total) {
                $valid = 0;
                $error_message1 .= 'O endereço de e-mail já existe';
            } else {
                // Sending email to the requested subscriber for email confirmation
                // Getting activation key to send via email. also it will be saved to database until user click on the activation link.
                $key = md5(uniqid(rand(), true));

                // Getting current date
                $current_date = date('Y-m-d');

                // Getting current date and time
                $current_date_time = date('Y-m-d H:i:s');

                // Inserting data into the database
                $statement = $pdo->prepare("INSERT INTO tbl_subscriber (subs_email,subs_date,subs_date_time,subs_hash,subs_active) VALUES (?,?,?,?,?)");
                $statement->execute([$_POST['email_subscribe'], $current_date, $current_date_time, $key, 0]);

                // Sending Confirmation Email
                $to = $_POST['email_subscribe'];
                $subject = 'Confirmação de E-mail do Assinante';

                // Getting the url of the verification link
                $verification_url = BASE_URL . 'verify.php?email=' . $to . '&key=' . $key;

                $template = file_get_contents('template_email_subscriber.php');
                $message = str_replace(['{{ color }}', '{{ message }}'], [$color_front_end, $verification_url], $template);

                $headers = 'From: ' . $contact_email . "\r\n" .
                    'Reply-To: ' . $contact_email . "\r\n" .
                    'X-Mailer: PHP/' . phpversion() . "\r\n" .
                    "MIME-Version: 1.0\r\n" .
                    "Content-Type: text/html; charset=utf-8\r\n";

                // Sending the email
                mail($to, $subject, $message, $headers);

                $success_message1 = 'Verifique seu e-mail e confirme sua assinatura.';
            }
        }
    }
}


// Getting and showing all the social media icon URL from the database
$statement = $pdo->prepare("SELECT * FROM tbl_social");
$statement->execute();
$resultSocial = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_page");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$page_name_about = '';
$page_name_disclaimer = '';
$page_name = '';
$page_content = '';
$page_name_term = '';
$page_name_privacy = '';
foreach ($result as $row) {
    if ($row['page_id'] == 1) {
        $page_name_about = $row['page_name'];
    }
    if ($row['page_id'] == 6) {
        $page_name_disclaimer = $row['page_name'];
    }
    if ($row['page_id'] == 7) {
        $page_name = $row['page_name'];
        $page_content = $row['page_content'];
        $page_name_term = $row['page_name'];
    }
    if ($row['page_id'] == 8) {
        $page_name_privacy = $row['page_name'];
    }
}

if ($newsletter_status == 'Show'): ?>
    <div class="newsletter-area"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $newsletter_photo ?>);">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="newsletter-headline">
                        <h2><?= $newsletter_title ?></h2>
                        <?php if ($newsletter_text != ''): ?>
                            <p><?= nl2br($newsletter_text) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="newsletter-submit">
                        <?php if ($error_message1 != ''): ?>
                            <script>alert('<?= $error_message1 ?>')</script>
                        <?php endif; ?>
                        <?php if ($success_message1 != ''): ?>
                            <script>alert('<?= $success_message1 ?>')</script>
                        <?php endif; ?>
                        <form action="" method="post">
                            <input type="text" placeholder="Digite seu e-mail" name="email_subscribe" aria-label="...">
                            <input type="submit" value="Enviar" name="form_subscribe">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<div class="footer-area">
    <div class="container">
        <div class="row justify-content-around">
            <div class="col-md-6 col-sm-6">
                <div class="footer-item footer-service">
                    <h2>Contato</h2>
                    <ul>
                        <li>E-mail: <?= $contact_email ?></li>
                        <li>Fale conosco: <a href="contact.php"><u>clique aqui</u></a></li>
                        <li>Fale com o DPO: <a href="mailto:privacidade@trataferidas.com.br"><u>privacidade@trataferidas.com.br</u></a></li>
                        <!-- <li>WhatsApp: <a href="https://api.whatsapp.com/send?phone=5521981001725&text=teste" target="_blank">https://api.whatsapp.com</a></li> -->
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="footer-item footer-service">
                    <h2>Mídias Sociais</h2>
                    <div class="footer-social-link">
                        <ul>
                            <?php foreach ($resultSocial as $row):
                                if ($row['social_url'] != ''): ?>
                                    <li>
                                        <a href="<?= $row['social_url'] ?>"
                                           style="background: <?= $row['social_color'] ?> !important;">
                                            <i class="<?= $row['social_icon'] ?>"></i></a>
                                    </li>
                                <?php endif;
                            endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row copyright">
            <div class="col-md-6">
                <div class="left">
                    <p><?= $footer_copyright ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right">
                    <ul>
                        <li>
                            <a data-bs-toggle="modal" data-bs-target="#modal_terms"><?= $page_name_term ?></a>
                        </li>
                        <!--<li><a href="<?php /*= BASE_URL */?>como-funciona.php"><?php /*= $page_name_about */?></a>
                        </li>-->
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<div id="modal_terms" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title d-none d-md-block"><?= $page_name ?></h4>
                <h3 class="modal-title d-block d-md-none"><?= $page_name ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?= $page_content ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>


<?php
// Load More button working
// Finding out the total number of load more buttons to show in a page
global $count_child;
$cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
if ($cur_page == 'search.php') {
    if ($count_child > 6) {
//				$rest = $total_res-6;
        $rest = $count_child - 6;
        if ($rest % 2 == 0) {
            $final = $rest / 2;
        } else {
            $rest = $rest + 1;
            $final = $rest / 2;
        }
    } else {
        $final = 0;
    }
}

?>

</body>
</html>