<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$paymentId = isset($_GET['paymentId']) ? (int) $_GET['paymentId'] : 0;
$action = isset($_GET['action']) ? (string) $_GET['action'] : '';

if ($paymentId > 0 && $action === 'deletepayment') {
    $paymentRepository = new PaymentRepository($conn);
    $paymentRepository->deletePayment($paymentId);
}

header('Location: ../system/paymentlist.php');
exit;
