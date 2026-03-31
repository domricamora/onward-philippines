<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$paymentRepository = new PaymentRepository($conn);
$membershipId = isset($_GET['membershipId']) ? (int) $_GET['membershipId'] : 0;
$memberId = isset($_GET['memberId']) ? (int) $_GET['memberId'] : 0;
$action = isset($_GET['action']) ? (string) $_GET['action'] : '';

$status = $action === 'use' ? 'used' : '';
$paymentRepository->setMembershipUsageStatus($membershipId, $status);

header('Location: membershipdetail.php?memberId=' . $memberId);
exit;
