<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

// Preventing the direct access of this page.
if (!isset($_REQUEST['id'])) {
    header('location: ' . ADMIN_URL . 'logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_specialties WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: ' . ADMIN_URL . 'logout.php');
    exit;
}

// Delete from tbl_default_products
$statement = $pdo->prepare("DELETE FROM tbl_specialties WHERE id=?");
$statement->execute([$_REQUEST['id']]);

header('location: ' . ADMIN_URL . 'experience.php');
