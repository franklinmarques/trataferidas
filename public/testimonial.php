<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([5]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$page_name = $row['page_name'] ?? '';
$page_content = $row['page_content'] ?? '';
$banner = $row['banner'] ?? '';
$status = $row['status'] ?? '';

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_testimonial");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>

    <div class="banner-slider"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $banner ?>);">
        <div class="bg"></div>
        <div class="banner-table">
            <div class="banner-text">
                <h1><?= $page_name ?></h1>
            </div>
        </div>
    </div>

    <div class="testimonial-area testimonial-page">
        <div class="container">
            <div class="row">
                <div class="testimonial-gallery owl-carousel">
                    <?php foreach ($result as $row): ?>
                        <div class="testimonial-item">
                            <div class="testimonial-photo"
                                 style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>);"></div>
                            <div class="testimonial-text">
                                <h2><?= $row['name'] ?></h2>
                                <h3><?= $row['designation'] . '(' . $row['company'] . ')' ?></h3>
                                <div class="testimonial-pra">
                                    <p><?= $row['comment'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>