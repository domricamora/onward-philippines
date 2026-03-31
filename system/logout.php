<?php
require_once __DIR__ . '/bootstrap.php';

Auth::start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::validateLogoutRequest($_POST['logout_token'] ?? null)) {
    header('Location: ./index.php');
    exit;
}

$currentUser = Auth::currentUser();

if ($currentUser !== null) {
    $systemLogRepository = new SystemLogRepository($conn);
    $systemLogRepository->logAction((string) ($currentUser['fullName'] ?? ''), 'Logged Out');
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

Auth::logout();

header('Location: ../index.php');
exit;
