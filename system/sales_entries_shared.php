<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin();

$reportRepository = new ReportRepository($conn);
$dateRange = isset($_GET['dateRange']) ? (string) $_GET['dateRange'] : 'daily';
$salesType = isset($salesType) ? $salesType : null;
$reportTitle = isset($reportTitle) ? (string) $reportTitle : 'Sales Report';
$reportFile = isset($reportFile) ? (string) $reportFile : 'salesreport.php';
$reportRows = $reportRepository->listSalesEntries($dateRange, $salesType);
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
                            <h3 class="mb-0"><?php echo htmlspecialchars($reportTitle); ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($reportTitle); ?></li>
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
                                    <h3 class="card-title mb-0"><?php echo htmlspecialchars($reportTitle); ?></h3>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-primary btn-sm" href="<?php echo htmlspecialchars($reportFile); ?>?dateRange=daily">Daily</a>
                                        <a class="btn btn-outline-primary btn-sm" href="<?php echo htmlspecialchars($reportFile); ?>?dateRange=weekly">Weekly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="<?php echo htmlspecialchars($reportFile); ?>?dateRange=monthly">Monthly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="<?php echo htmlspecialchars($reportFile); ?>?dateRange=yearly">Yearly</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="<?php echo htmlspecialchars($reportTitle); ?>">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">Sales ID</th>
                                                <th data-sort-index="1">ID</th>
                                                <th data-sort-index="2">Name</th>
                                                <th data-sort-index="3">Payment Date</th>
                                                <th data-sort-index="4">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($reportRows as $reportRow) {
                                                $totalAmount += (float) ($reportRow['amount'] ?? 0);
                                            ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) ($reportRow['salesId'] ?? 0); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($reportRow['id'] ?? '')); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($reportRow['name'] ?? '')); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($reportRow['paydate'] ?? '')); ?></td>
                                                    <td><?php echo number_format((float) ($reportRow['amount'] ?? 0), 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="4" class="text-end"><strong>Total</strong></td>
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
