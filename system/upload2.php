<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

$currentUser = Auth::requireLogin(3.0);

$employeeId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$upload = $_FILES['fileToUpload'] ?? null;

if ($employeeId <= 0 || $upload === null || !isset($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
    header('Location: employeetable.php');
    exit;
}

$employeeRepository = new EmployeeRepository($conn);
$employee = $employeeRepository->findById($employeeId);

if (!$employee) {
    header('Location: employeetable.php');
    exit;
}

if ((float) $currentUser['userLevel'] > 1.0 && (float) ($employee['userLevel'] ?? 0) !== 4.0) {
    header('Location: coordinatortable.php');
    exit;
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
$maxSize = 500000;
$originalName = (string) ($upload['name'] ?? '');
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$imageInfo = @getimagesize($upload['tmp_name']);

if ($imageInfo === false || !in_array($extension, $allowedExtensions, true) || (int) ($upload['size'] ?? 0) > $maxSize) {
    header('Location: employeedetail.php?employeeId=' . $employeeId);
    exit;
}

$safeBaseName = preg_replace('/[^A-Za-z0-9_-]/', '-', pathinfo($originalName, PATHINFO_FILENAME));
$safeBaseName = trim((string) $safeBaseName, '-');
$safeBaseName = $safeBaseName !== '' ? $safeBaseName : 'employee-image';
$fileName = $employeeId . '-' . $safeBaseName . '-' . uniqid('', false) . '.' . $extension;
$targetDirectory = __DIR__ . '/uploads/';
$targetPath = $targetDirectory . $fileName;

if (!is_dir($targetDirectory)) {
    mkdir($targetDirectory, 0775, true);
}

if (!move_uploaded_file($upload['tmp_name'], $targetPath)) {
    header('Location: employeedetail.php?employeeId=' . $employeeId);
    exit;
}

$employeeRepository->updateEmployeeUpload($employeeId, $fileName);

header('Location: employeedetail.php?employeeId=' . $employeeId);
exit;
