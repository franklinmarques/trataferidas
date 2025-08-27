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
$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
if ($total == 0) {
    header('location: logout.php');
    exit;
}

// Delete from tbl_offer_category
$statement = $pdo->prepare("DELETE FROM tbl_courses_knowledge_areas WHERE id=?");
$statement->execute([$_REQUEST['id']]);

header('location: course-knowledge-area.php');
