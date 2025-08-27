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
$statement = $pdo->prepare("SELECT * FROM tbl_testimonial WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_testimonial WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
$photo = $row['photo'] ?? '';

// Unlink the photo
if (is_file('../assets/uploads/' . $photo)) {
    unlink('../assets/uploads/' . $photo);
}

// Delete from tbl_testimonial
$statement = $pdo->prepare("DELETE FROM tbl_testimonial WHERE id=?");
$statement->execute([$_REQUEST['id']]);

header('location: testimonial.php');
