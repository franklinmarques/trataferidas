<?php

use App\Services\Container;

ob_start();

include('../../bootstrap.php');
//include 'inc/config.php';
//include('inc/CSRF_Protect.php');

$container = new Container();
$pdo = $container->get('pdo');
$csrf = $container->get('csrf');
$csrf::setSession();
//CSRF_Protect::setSession();

$statement = $pdo->prepare("UPDATE tbl_system_access SET deleted_at = NOW() WHERE session_id=?");
$statement->execute([session_id()]);

unset($_SESSION['user']);
//CSRF_Protect::setCookie(strtotime('-1 hour'));
$csrf::setCookie(strtotime('-1 hour'));

header('location: login.php'); 
