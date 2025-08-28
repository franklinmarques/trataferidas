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
$statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
$statement->execute([$_REQUEST['id']]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    if (is_file('../assets/uploads/' . $row['photo'])) {
        unlink('../assets/uploads/' . $row['photo']);
    }
}

// Delete from tbl_advertisement
$statement = $pdo->prepare("DELETE FROM tbl_advertisement WHERE adv_id=?");
$statement->execute([$_REQUEST['id']]);

header('location: advertisement.php');
