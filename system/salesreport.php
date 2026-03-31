<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$dateRange = isset($_GET['dateRange']) ? (string) $_GET['dateRange'] : 'daily';
$payments = $paymentRepository->listSalesReportPayments($dateRange);
$totalAmount = 0.0;
?>
<!DOCTYPE html>
<html lang="en">
<?php include_once 'head.php'; ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <?php include_once 'header.php'; ?>
        <?php include_once 'sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Sales Report</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Sales Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-6 page-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="card-title mb-0">Sales Report</h3>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-primary btn-sm" href="salesreport.php?dateRange=daily">Daily</a>
                                        <a class="btn btn-outline-primary btn-sm" href="salesreport.php?dateRange=weekly">Weekly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="salesreport.php?dateRange=monthly">Monthly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="salesreport.php?dateRange=yearly">Yearly</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Sales Report">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">#</th>
                                                <th data-sort-index="1">Member Name</th>
                                                <th data-sort-index="2">Referring Agent / Employee</th>
                                                <th data-sort-index="3">Due Date</th>
                                                <th data-sort-index="4">Payment Date</th>
                                                <th data-sort-index="5">OR Number</th>
                                                <th data-sort-index="6">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $payment) {
                                                $totalAmount += (float) $payment['amount'];
                                            ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) $payment['memberId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['employeeName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['paymentDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['orNumber']); ?></td>
                                                    <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="6" class="text-end"><strong>Total</strong></td>
                                                <td><strong><?php echo number_format($totalAmount, 2); ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
</body>
</html>
