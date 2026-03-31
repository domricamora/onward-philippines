<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireExactUserLevel(1.0);

$paymentRepository = new PaymentRepository($conn);
$employeeRepository = new EmployeeRepository($conn);
$employeeId = isset($_GET['employeeId']) ? (int) $_GET['employeeId'] : 0;
$employeeName = $employeeId > 0 ? $employeeRepository->findNameById($employeeId) : '';
$payments = $employeeId > 0 ? $paymentRepository->listCoordinatorCollectibles($employeeId) : [];
$backUrl = 'coordinatoraccounts.php';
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
                            <h3 class="mb-0"><?php echo htmlspecialchars($employeeName !== '' ? $employeeName . '\'s Collectibles' : 'Coordinator Collectibles'); ?></h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Collectible Details</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6 page-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="card-title mb-0">Members To Collect</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" id="coordinator-collectibles-table" data-page-size="50" data-title="Coordinator Collectible Details">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">Member Name</th>
                                                <th data-sort-index="1">Address</th>
                                                <th data-sort-index="2">Number</th>
                                                <th data-sort-index="3">Collectible Amount</th>
                                                <th data-sort-index="4">Oldest Due Date</th>
                                                <th data-sort-index="5">Months Late</th>
                                                <th data-sort-index="6">Status</th>
                                                <th>Options</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $payment) { ?>
                                                <tr class="align-middle">
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['address']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberNumber']); ?></td>
                                                    <td><?php echo number_format((float) $payment['collectibleAmount'], 2); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['oldestDueDate']); ?></td>
                                                    <td><?php echo (int) $payment['monthsLate']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberStatus']); ?></td>
                                                    <td>
                                                        <a class="btn btn-warning btn-sm" href="memberpaymentlist.php?memberId=<?php echo (int) $payment['memberId']; ?>">Payment Schedule</a>
                                                        <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Pay Now</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix">
                                    <a class="btn btn-success" href="<?php echo htmlspecialchars($backUrl); ?>">Back To Coordinator List</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts('#coordinator-collectibles-table'); ?>
</body>
</html>
