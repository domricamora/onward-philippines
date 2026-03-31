<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireExactUserLevel(1.0);

$reportRepository = new ReportRepository($conn);
$dateRange = isset($_GET['dateRange']) ? (string) $_GET['dateRange'] : 'all';
$logs = $reportRepository->listSystemLogs($dateRange);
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
                            <h3 class="mb-0">Audit Log</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Audit Log</li>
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
                                    <h3 class="card-title mb-0">All Audit Logs, Including Login and Logout</h3>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-primary btn-sm" href="systemlog.php?dateRange=all">All</a>
                                        <a class="btn btn-outline-primary btn-sm" href="systemlog.php?dateRange=daily">Daily</a>
                                        <a class="btn btn-outline-primary btn-sm" href="systemlog.php?dateRange=weekly">Weekly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="systemlog.php?dateRange=monthly">Monthly</a>
                                        <a class="btn btn-outline-primary btn-sm" href="systemlog.php?dateRange=yearly">Yearly</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Audit Log">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">Log ID</th>
                                                <th data-sort-index="1">Employee Name</th>
                                                <th data-sort-index="2">Date</th>
                                                <th data-sort-index="3">Time</th>
                                                <th data-sort-index="4">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($logs as $log) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo (int) ($log['logId'] ?? 0); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($log['name'] ?? '')); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($log['date'] ?? '')); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($log['time'] ?? '')); ?></td>
                                                    <td><?php echo htmlspecialchars((string) ($log['action'] ?? '')); ?></td>
                                                </tr>
                                            <?php } ?>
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
