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
$statement = $pdo->prepare("SELECT * FROM tbl_default_products WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Delete from tbl_default_products
$statement = $pdo->prepare("DELETE FROM tbl_default_products WHERE id=?");
$statement->execute([$_REQUEST['id']]);

header('location: default-product.php');
