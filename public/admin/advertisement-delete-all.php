<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

if ($_REQUEST) {
    header('location: logout.php');
    exit;
}

// Getting photo ID to unlink from folder
$statement = $pdo->prepare('SELECT * FROM tbl_advertisement WHERE company_id IS NULL');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    if (is_file('../assets/uploads/' . $row['photo'])) {
        unlink('../assets/uploads/' . $row['photo']);
    }
}

// Delete from tbl_advertisement
$statement = $pdo->prepare('DELETE FROM tbl_advertisement WHERE company_id IS NULL');
$statement->execute();

header('location: advertisement.php');
