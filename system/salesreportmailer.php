<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

$paymentRepository = new PaymentRepository($conn);
$payments = $paymentRepository->listSalesReportPayments('daily');
$totalAmount = 0.0;

$rows = '';

foreach ($payments as $payment) {
    $amount = (float) ($payment['amount'] ?? 0);
    $totalAmount += $amount;
    $rows .= '<tr>';
    $rows .= '<td>' . (int) ($payment['paymentId'] ?? 0) . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($payment['memberName'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($payment['employeeName'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '<td>' . number_format($amount, 2) . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($payment['processedby'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '</tr>';
}

if ($rows === '') {
    $rows = '<tr><td colspan="5">No paid sales found for ' . date('m/d/Y') . '.</td></tr>';
}

$rows .= '<tr><td colspan="5" align="right"><strong>Total Sales: ' . number_format($totalAmount, 2) . '</strong></td></tr>';

$message = '<html><head><title>Daily Sales Report</title><style>
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:8px;text-align:left}
th{background-color:#f2f2f2}
</style></head><body><table><thead><tr><th>Transaction Id</th><th>Member Name</th><th>Referring Agent</th><th>Amount</th><th>Processed By</th></tr></thead><tbody>' . $rows . '</tbody></table></body></html>';

$to = 'markkadile@onwardphilippines.com, laikadile@onwardphilippines.com, nick@onwardphilippines.com';
$subject = 'Daily Sales Report';
$headers = 'From: info@onwardphilippines.com' . "\r\n";
$headers .= 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";

echo mail($to, $subject, $message, $headers) ? 'Email sent successfully.' : 'Email sending failed.';
