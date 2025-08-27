<?php

require_once('header.php');

$statement = $pdo->prepare("SELECT color_front_end FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $color_front_end = $row['color_front_end'];
}

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(7));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
/*if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}*/
?>

<style>
    .container .btn-primary {
        border-radius: 10px !important;
        font-weight: bold;
        background-color: <?= '#' . $color_front_end ?>;
        border-color: <?= '#' . $color_front_end ?>;
    }
</style>

<!--Banner Start-->
<div class="banner-slider"
     style="background-image: url(<?= BASE_URL; ?>assets/uploads/<?= $banner; ?>)">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text text-white">
            <h2 class="d-none d-md-block"><?= $page_name; ?></h2>
            <h4 class="d-block d-md-none"><?= $page_name; ?></h4>
        </div>
    </div>
</div>
<!--Banner End-->


<div class="about-area">
    <div class="container">
        <div class="row-cols-12 m-4">
            <button type="button" class="btn btn-primary" onclick="previousPage();">
                <span class="d-block d-md-none"><i class="fa fa-chevron-left"></i> Voltar</span>
                <span class="d-none d-md-block">Fechar</span>
            </button>
        </div>
        <div class="row-cols-12 mx-4">
            <div class="about-text">
                <?= $page_content; ?>
            </div>
        </div>
        <div class="row-cols-12 m-4">
            <button type="button" class="btn btn-primary" onclick="window.close();">
                <span class="d-block d-md-none"><i class="fa fa-chevron-left"></i> Voltar</span>
                <span class="d-none d-md-block">Fechar</span>
            </button>
        </div>
    </div>
</div>

<?php require_once('scripts_js.php'); ?>

<script>
    function previousPage() {
        if (window.history.length === 1) {
            window.close();
        } else {
            window.history.back();
        }
    }
</script>

<?php require_once('footer.php'); ?>
