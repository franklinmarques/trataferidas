<?php

// Error Reporting Turn On
//error_reporting(E_ALL);
//ini_set('display_errors', 'On');
ini_set('error_reporting', E_ALL);
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Headers: *');
header('Access-Control-Allow-Credentials: true');

define('ROOT_PATH', dirname(__DIR__, 3));

include ROOT_PATH . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(ROOT_PATH)->safeLoad();

// Setting up the time zone
date_default_timezone_set('America/Sao_Paulo');

// Host Name
$dbhost = $_ENV['BD_HOST'] ?? '192.185.176.95';

// Database Name
$dbname = $_ENV['BD_NAME'] ?? 'abcbr304_trataferidas';

// Database Username
$dbuser = $_ENV['BD_USER'] ?? 'abcbr304_jobsfre';

// Database Password
$dbpass = $_ENV['BD_PASS'] ?? 'g6P7ygy3C9uberab@314';

// Defining base url
//define('BASE_URL', $_ENV['APP_URL'] ?? 'https://www.trataferidas.com.br/'); // If you use subdomain, mention that here

// Getting Admin url
//define('ADMIN_URL', BASE_URL . 'admin' . '/');
//define('APP_CUIDADOR_URL', BASE_URL . 'cuidador' . '/');

try {
    $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exception) {
    echo "Connection error :" . $exception->getMessage();
}
