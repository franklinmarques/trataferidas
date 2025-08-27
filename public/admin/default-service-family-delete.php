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
$statement = $pdo->prepare("SELECT * FROM tbl_default_service_families WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Delete from tbl_default_services
$pdo->beginTransaction();
try {
    $statement = $pdo->prepare("DELETE FROM tbl_default_services WHERE family_id=?");
    $statement->execute([$_REQUEST['id']]);
    $statement = $pdo->prepare("DELETE FROM tbl_default_service_families WHERE id=?");
    $statement->execute([$_REQUEST['id']]);
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}

header('location: default-service-family.php');
