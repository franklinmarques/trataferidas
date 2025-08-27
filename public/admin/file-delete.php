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
$statement = $pdo->prepare("SELECT * FROM tbl_file WHERE file_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_file WHERE file_id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$file_name = $row['file_name'] ?? '';

// Unlink the photo
if (is_file('../assets/uploads/' . $file_name)) {
    unlink('../assets/uploads/' . $file_name);
}

// Delete from tbl_photo
$statement = $pdo->prepare("DELETE FROM tbl_file WHERE file_id=?");
$statement->execute([$_REQUEST['id']]);

header('location: file.php');
