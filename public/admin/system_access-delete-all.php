<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

if ($_REQUEST) {
    header('location: logout.php');
    exit;
}

// Delete from tbl_advertisement
$statement = $pdo->prepare('DELETE FROM tbl_system_access WHERE session_id != ? AND deleted_at IS NOT NULL');
$statement->execute([session_id()]);

header('location: system-access.php');
