<?php
session_start();

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/footerfunctions.php';

$currentUser = Auth::requireLogin();

$paymentRepository = new PaymentRepository($conn);
$payments = $paymentRepository->listPaidPayments();
$total = 0.0;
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
                            <h3 class="mb-0">Paid Payments List</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Paid Payments List</li>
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
                                <div class="card-header">
                                    <h3 class="card-title">Members Paid Payment List</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" data-page-size="50" data-title="Paid Payments">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%" data-sort-index="0">#</th>
                                                <th style="width: 15%" data-sort-index="1">Member Name</th>
                                                <th style="width: 15%" data-sort-index="2">Referring Agent / Employee</th>
                                                <th style="width: 10%" data-sort-index="3">Due Date</th>
                                                <th style="width: 10%" data-sort-index="4">Payment Date</th>
                                                <th style="width: 10%" data-sort-index="5">OR Number</th>
                                                <th style="width: 7%" data-sort-index="6">Amount</th>
                                                <th style="width: 20%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($payments as $index => $payment) {
                                                $total += (float) $payment['amount'];
                                            ?>
                                                <tr class="align-middle">
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['memberName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['employeeName']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['dueDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['paymentDate']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['orNumber']); ?></td>
                                                    <td><?php echo htmlspecialchars((string) $payment['amount']); ?></td>
                                                    <td>
                                                        <?php if ((float) $currentUser['userLevel'] === 1.0) { ?>
                                                            <a class="btn btn-danger btn-sm" href="deletepayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>&action=deletepayment">Delete Payment</a>
                                                            <a class="btn btn-warning btn-sm" href="editpayment.php?paymentId=<?php echo (int) $payment['paymentId']; ?>&action=deletepayment">Edit Payment</a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="6" class="text-end"><strong>Total</strong></td>
                                                <td><strong><?php echo number_format($total, 2); ?></strong></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer clearfix"></div>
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
