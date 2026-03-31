<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$memberId = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$upload = $_FILES['fileToUpload'] ?? null;

if ($memberId <= 0 || $upload === null || !isset($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
    header('Location: membertable.php');
    exit;
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
$maxSize = 500000;
$originalName = (string) ($upload['name'] ?? '');
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$imageInfo = @getimagesize($upload['tmp_name']);

if ($imageInfo === false || !in_array($extension, $allowedExtensions, true) || (int) ($upload['size'] ?? 0) > $maxSize) {
    header('Location: memberdetail.php?memberId=' . $memberId);
    exit;
}

$safeBaseName = preg_replace('/[^A-Za-z0-9_-]/', '-', pathinfo($originalName, PATHINFO_FILENAME));
$safeBaseName = trim((string) $safeBaseName, '-');
$safeBaseName = $safeBaseName !== '' ? $safeBaseName : 'member-image';
$fileName = $memberId . '-' . $safeBaseName . '-' . uniqid('', false) . '.' . $extension;
$targetDirectory = __DIR__ . '/uploads/';
$targetPath = $targetDirectory . $fileName;

if (!is_dir($targetDirectory)) {
    mkdir($targetDirectory, 0775, true);
}

if (!move_uploaded_file($upload['tmp_name'], $targetPath)) {
    header('Location: memberdetail.php?memberId=' . $memberId);
    exit;
}

$memberRepository = new MemberRepository($conn);
$memberRepository->updateMemberUpload($memberId, $fileName);

header('Location: memberdetail.php?memberId=' . $memberId);
exit;
