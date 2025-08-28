<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_company WHERE company_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_company WHERE company_id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$photo = $row['company_logo'];

// Unlink the photo
if (is_file('../assets/uploads/' . $photo)) {
    unlink('../assets/uploads/' . $photo);
}

// Delete from tbl_company
$statement = $pdo->prepare("DELETE FROM tbl_company WHERE company_id=?");
$statement->execute([$_REQUEST['id']]);

header('location: company.php');
