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
$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$photo = $row['photo'];
$modalImageContent = $row['modal_image_content'];

// Unlink the photo
if (is_file('../assets/uploads/' . $photo)) {
    unlink('../assets/uploads/' . $photo);
}
// Unlink the modal image content
if (is_file('../assets/uploads/' . $modalImageContent)) {
    unlink('../assets/uploads/' . $modalImageContent);
}

// Delete from tbl_service
$statement = $pdo->prepare("DELETE FROM tbl_service WHERE id=?");
$statement->execute([$_REQUEST['id']]);

header('location: service.php');
