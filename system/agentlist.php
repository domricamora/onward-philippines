<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$groupedPayments = $paymentRepository->listPaidPaymentsGroupedByEmployee();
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
                            <h3 class="mb-0">Payments List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Payments List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <h4 class="mb-2">Per Agent</h4>
                    <div class="row g-4 mb-4">
                        <?php foreach ($groupedPayments as $group) { ?>
                            <div class="col-xl-4 col-lg-6">
                                <div class="card page-card h-100">
                                    <div class="card-header">
                                        <h3 class="card-title"><?php echo htmlspecialchars((string) $group['employeeName']); ?></h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Date</th>
                                                        <th>Amt.</th>
                                                        <th>Member Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($group['payments'] as $payment) { ?>
                                                        <tr>
                                                            <td><?php echo (int) $payment['paymentId']; ?></td>
                                                            <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                            <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                            <td>
                                                                <a href="memberpaymentlist.php?memberId=<?php echo (int) $payment['memberId']; ?>">
                                                                    <?php echo htmlspecialchars((string) $payment['memberName']); ?>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once 'footer.php'; ?>
    </div>
    <?php renderFooterScripts(); ?>
</body>
</html>
