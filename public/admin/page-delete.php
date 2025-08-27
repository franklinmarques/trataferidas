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
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$banner = $row['banner'] ?? '';

// Unlink the banner
if (is_file('../assets/uploads/' . $banner)) {
    unlink('../assets/uploads/' . $banner);
}

// Delete from tbl_page
$statement = $pdo->prepare("DELETE FROM tbl_page WHERE page_id=?");
$statement->execute([$_REQUEST['id']]);

header('location: page.php');
