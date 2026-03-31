<?php
session_start();

require_once __DIR__ . '/bootstrap.php';

$reportRepository = new ReportRepository($conn);
$logs = $reportRepository->listSystemLogs('daily');
$rows = '';

foreach ($logs as $log) {
    $rows .= '<tr>';
    $rows .= '<td>' . (int) ($log['logId'] ?? 0) . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($log['name'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($log['date'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($log['time'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '<td>' . htmlspecialchars((string) ($log['action'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
    $rows .= '</tr>';
}

if ($rows === '') {
    $rows = '<tr><td colspan="5">No system log entries found for ' . date('m/d/Y') . '.</td></tr>';
}

$message = '<html><head><title>Daily System Log</title><style>
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:8px;text-align:left}
th{background-color:#f2f2f2}
</style></head><body><table><thead><tr><th>Log Id</th><th>Employee Name</th><th>Date</th><th>Time</th><th>Action</th></tr></thead><tbody>' . $rows . '</tbody></table></body></html>';

$to = 'markkadile@onwardphilippines.com, laikadile@onwardphilippines.com, nick@onwardphilippines.com';
$subject = 'Daily System Log';
$headers = 'From: info@onwardphilippines.com' . "\r\n";
$headers .= 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";

echo mail($to, $subject, $message, $headers) ? 'Email sent successfully.' : 'Email sending failed.';
