<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$sortBy = isset($_GET['sortby']) && $_GET['sortby'] === 'memberId' ? 'memberId' : 'dueDate';
$payments = $paymentRepository->listUnpaidPayments($sortBy);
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
                            <h3 class="mb-0">Unpaid Accounts</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Unpaid Accounts</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4 page-card">
                                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="card-title mb-0">Unpaid Membership Payments</h3>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a class="btn btn-outline-primary btn-sm" href="unpaidaccounts.php?sortby=memberId">Sort by Member ID</a>
                                        <a class="btn btn-outline-primary btn-sm" href="unpaidaccounts.php?sortby=dueDate">Sort by Due Date</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped align-middle" data-page-size="50" data-title="Unpaid Accounts">
                                        <thead>
                                            <tr>
                                                <th data-sort-index="0">Member ID</th>
                                                <th data-sort-index="1">Member Name</th>
                                                <th data-sort-index="2">Due Amount</th>
                                                <th data-sort-index="3">Due Date</th>
                                                <th data-sort-index="4">Paid Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $payment) { ?>
                                                <tr>
                                                    <td><?php echo (int) $payment['memberId']; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo number_format((float) $payment['amount'], 2); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td><?php echo number_format((float) $payment['paidAmount'], 2); ?></td>
                                                    <td>
                                                        <a class="btn btn-success btn-sm" href="addpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>">Pay Now</a>
                                                    </td>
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
