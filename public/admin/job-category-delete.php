<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Preventing the direct access of this page.
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_job_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Delete from tbl_job_category
$statement = $pdo->prepare("DELETE FROM tbl_job_category WHERE category_id=?");
$statement->execute([$_REQUEST['id']]);

header('location: job-category.php');
