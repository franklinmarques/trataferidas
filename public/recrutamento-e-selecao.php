<?php

require_once('header.php');

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(11));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}
?>

    <!--Banner Start-->
    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $banner; ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?= $page_name; ?></h1>
            </div>
        </div>
    </div>
    <!--Banner End-->


    <div class="about-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="about-text">
                        <?= $page_content; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>