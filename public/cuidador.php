<?php

ob_start();
include 'admin/inc/config.php';
include('admin/inc/CSRF_Protect.php');

$guestRoutes = [
    '/cuidador/login',
    '/cuidador/login.php',
    '/cuidador/esqueci-minha-senha',
    '/cuidador/esqueci-minha-senha.php',
];
if (!isset($_SESSION['user']) and !in_array($_SERVER['REQUEST_URI'], $guestRoutes)) {
    header('location: ' . APP_CUIDADOR_URL . 'login.php');
} else {
    header('location: ' . APP_CUIDADOR_URL . 'index.php');
}
