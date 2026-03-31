<?php
$serverName = 'localhost';
$defaultUsername = 'jeakadpz_admin';
$defaultPassword = 'V!d--$-l$yxU';
$defaultDatabase = 'jeakadpz_gohDb';

$httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$serverAddr = (string) ($_SERVER['SERVER_ADDR'] ?? '');
$remoteAddr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

$isLocalEnvironment =
    $httpHost === 'localhost'
    || $httpHost === '127.0.0.1'
    || strpos($httpHost, 'localhost:') === 0
    || strpos($httpHost, '127.0.0.1:') === 0
    || $serverAddr === '127.0.0.1'
    || $serverAddr === '::1'
    || $remoteAddr === '127.0.0.1'
    || $remoteAddr === '::1';

if ($isLocalEnvironment) {
    $defaultUsername = 'root';
    $defaultPassword = '';
    $defaultDatabase = 'gofdb';
}

$servername = getenv('DB_HOST') ?: $serverName;
$username = getenv('DB_USER') ?: $defaultUsername;
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : $defaultPassword;
$dbname = getenv('DB_NAME') ?: $defaultDatabase;

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Database connection error.');
}

$conn->set_charset('utf8mb4');
?>
