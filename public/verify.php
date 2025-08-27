<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Preventing the direct access of this page.
if (!isset($_REQUEST['email']) || !isset($_REQUEST['key'])) {
    header('location: index.php');
    exit;
}

// Check the data is valid or not.
$statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=? AND subs_hash=?");
$statement->execute([$_REQUEST['email'], $_REQUEST['key']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: index.php');
    exit;
}

// Remove the hash and making the subscriber active by updating database
$statement = $pdo->prepare("UPDATE tbl_subscriber SET subs_hash=?, subs_active=? WHERE subs_email=?");
$statement->execute(['', 1, $_REQUEST['email']]);

$statement = $pdo->prepare("SELECT color_front_end FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$color_front_end = $result['color_front_end'];

?>
    <style>
        a.btn-primary {
            background-color: <?= '#' . $color_front_end ?> !important;
        }
    </style>

    <div class="banner-slider" style="background: #333;">
        <div class="bg"></div>
        <div class="banner-table">
            <div class="banner-text">
                <h1>Confirmação de e-mail</h1>
            </div>
        </div>
    </div>

    <div class="login-area bg-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="login-form">
                        <h1 style="text-align: center;">Obrigado por confirmar o seu e-mail.</h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center">
                        <a class="btn btn-primary" href="<?= BASE_URL ?>">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>