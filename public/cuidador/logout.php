<?php

use App\Services\Container;

ob_start();
include('../../bootstrap.php');
//include '../admin/inc/config.php';
//include('../admin/inc/CSRF_Protect.php');

$container = new Container();
$csrf = $container->get('csrf');
$csrf::setSession();
unset($_SESSION['user']);
$csrf::setCookie(strtotime('-1 hour'));

header('location: ' . BASE_URL . 'cuidador/login.php');
