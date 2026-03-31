<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : 0;

if ($employeeId > 0) {
    $employeeRepository = new EmployeeRepository($conn);
    $employeeRepository->deleteEmployee($employeeId);
}

header('Location: ../system/employeetable.php');
exit;
