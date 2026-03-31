<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

Auth::requireExactUserLevel(1.0);

$paymentId = isset($_GET['paymentId']) ? (int) $_GET['paymentId'] : 0;

if ($paymentId > 0) {
    $paymentRepository = new PaymentRepository($conn);
    $paymentRepository->quickMarkPaid($paymentId, date('m/d/Y'));
}

header('Location: paymentdue.php');
exit;
